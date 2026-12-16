<?php

namespace App\Services\Rrhh;

use App\Enums\OrganizationalUnitType;
use App\Mail\DirectorySyncFailed;
use App\Models\Employee;
use App\Models\OrganizationalUnit;
use App\Models\SyncRun;
use App\Models\User;
use App\Services\Mail\MailConfigurator;
use App\Services\Settings\SettingRepository;
use App\Support\RoleName;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SyncDirectory
{
    public function __construct(
        private RrhhClient $client,
        private MailConfigurator $mail,
        private SettingRepository $settings,
    ) {}

    public function handle(): SyncResult
    {
        $run = SyncRun::query()->create([
            'started_at' => now(),
            'status' => 'running',
        ]);

        try {
            $config = $this->settings->get('rrhh');

            if (($config['enabled'] ?? true) !== true) {
                throw new RrhhException('La integración con RRHH está deshabilitada.');
            }

            $units = $this->client->organigram();
            $employees = $this->client->employees();

            if ($employees === [] && Employee::query()->where('active', true)->exists()) {
                throw new RrhhException('La API no devolvió empleados. El directorio anterior se conservó.');
            }

            $this->persist($units, $employees);

            $run->update([
                'status' => 'success',
                'finished_at' => now(),
                'units_count' => count($units),
                'employees_count' => count($employees),
                'error_message' => null,
            ]);

            return new SyncResult(true, 'Sincronización completa.');
        } catch (Throwable $exception) {
            $message = $exception instanceof RrhhException
                ? $exception->getMessage()
                : 'La sincronización no se completó.';

            if (! $exception instanceof RrhhException) {
                report($exception);
            }

            $run->update([
                'status' => 'failed',
                'finished_at' => now(),
                'error_message' => $message,
            ]);

            $this->notify($message);

            return new SyncResult(false, $message);
        }
    }

    /**
     * @param  list<array{external_id: string, parent_external_id: ?string, name: string, type: OrganizationalUnitType, sort_order: int}>  $unitRows
     * @param  list<array{external_id: string, full_name: string, position: ?string, extension: ?string, unit_external_id: ?string, active: bool}>  $employeeRows
     */
    private function persist(array $unitRows, array $employeeRows): void
    {
        DB::transaction(function () use ($unitRows, $employeeRows): void {
            $syncedAt = now();

            OrganizationalUnit::query()->update(['active' => false]);

            foreach ($unitRows as $row) {
                OrganizationalUnit::query()->updateOrCreate(
                    ['external_id' => $row['external_id']],
                    [
                        'name' => $row['name'] !== '' ? $row['name'] : 'Sin nombre',
                        'type' => $row['type'],
                        'sort_order' => $row['sort_order'],
                        'active' => true,
                        'synced_at' => $syncedAt,
                    ],
                );
            }

            /** @var Collection<string, OrganizationalUnit> $units */
            $units = OrganizationalUnit::query()->get()->keyBy('external_id');

            foreach ($unitRows as $row) {
                $unit = $units->get($row['external_id']);
                $parent = $row['parent_external_id'] !== null
                    ? $units->get($row['parent_external_id'])
                    : null;

                if ($unit === null) {
                    continue;
                }

                $parentId = $parent !== null && $parent->id !== $unit->id ? $parent->id : null;

                if ($unit->parent_id !== $parentId) {
                    $unit->parent_id = $parentId;
                    $unit->save();
                }
            }

            /** @var Collection<int, OrganizationalUnit> $unitsById */
            $unitsById = $units->keyBy('id');

            Employee::query()->update(['active' => false]);

            foreach ($employeeRows as $row) {
                $unit = $row['unit_external_id'] !== null
                    ? $units->get($row['unit_external_id'])
                    : null;
                $placement = $unit instanceof OrganizationalUnit
                    ? $this->placement($unit, $unitsById)
                    : [
                        'direction_name' => null,
                        'dependency_name' => null,
                        'dependency_type' => null,
                    ];

                Employee::query()->updateOrCreate(
                    ['external_id' => $row['external_id']],
                    [
                        'full_name' => $row['full_name'] !== '' ? $row['full_name'] : 'Sin nombre',
                        'position' => $row['position'],
                        'organizational_unit_id' => $unit?->id,
                        'extension_api' => $row['extension'],
                        'direction_name' => $placement['direction_name'],
                        'dependency_name' => $placement['dependency_name'],
                        'dependency_type' => $placement['dependency_type'],
                        'active' => $row['active'],
                        'synced_at' => $syncedAt,
                    ],
                );
            }
        });
    }

    /**
     * @param  Collection<int, OrganizationalUnit>  $unitsById
     * @return array{direction_name: string, dependency_name: string, dependency_type: OrganizationalUnitType}
     */
    private function placement(OrganizationalUnit $unit, Collection $unitsById): array
    {
        $direction = null;
        $current = $unit;
        $seen = [];

        for ($guard = 0; $guard < 20 && ! isset($seen[$current->id]); $guard++) {
            $seen[$current->id] = true;

            if ($current->type === OrganizationalUnitType::Direccion) {
                $direction = $current;
                break;
            }

            if ($current->parent_id === null) {
                break;
            }

            $parent = $unitsById->get($current->parent_id);

            if (! $parent instanceof OrganizationalUnit) {
                break;
            }

            $current = $parent;
        }

        return [
            'direction_name' => $direction->name ?? $unit->name,
            'dependency_name' => $unit->name,
            'dependency_type' => $unit->type,
        ];
    }

    private function notify(string $message): void
    {
        try {
            if (! $this->mail->apply()) {
                return;
            }

            $recipients = User::query()
                ->role(RoleName::Administrator)
                ->where('active', true)
                ->pluck('email');

            foreach ($recipients as $email) {
                Mail::to($email)->send(new DirectorySyncFailed($message));
            }
        } catch (Throwable $exception) {
            Log::warning('No se pudo avisar el fallo de sincronización.', [
                'exception' => $exception,
            ]);
        }
    }
}
