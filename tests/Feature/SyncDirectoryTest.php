<?php

namespace Tests\Feature;

use App\Mail\DirectorySyncFailed;
use App\Models\Employee;
use App\Services\Settings\SettingRepository;
use App\Support\RoleName;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SyncDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_sync_imports_the_directory_and_keeps_a_local_correction(): void
    {
        $this->userWithRole(RoleName::Administrator);
        $this->configureRrhh();
        $this->fakeDirectory('210');

        $this->artisan('rrhh:sync')->assertSuccessful();

        $employee = Employee::query()->where('external_id', 'e1')->first();
        $this->assertNotNull($employee);
        $this->assertSame('Ana López', $employee->full_name);
        $this->assertSame('Dirección General', $employee->direction_name);
        $this->assertSame('Unidad de Talento', $employee->dependency_name);
        $this->assertSame('210', $employee->extension_api);
        $this->assertSame('Dirección General', $employee->organizationalUnit->parent->name);

        $employee->update(['extension_override' => '555']);
        $this->fakeDirectory('211');

        $this->artisan('rrhh:sync')->assertSuccessful();

        $employee->refresh();
        $this->assertSame('211', $employee->extension_api);
        $this->assertSame('555', $employee->extension_override);
        $this->assertSame('555', $employee->displayExtension());
    }

    public function test_failed_sync_keeps_the_previous_directory_and_notifies_administrators(): void
    {
        $admin = $this->userWithRole(RoleName::Administrator);
        $this->configureRrhh();
        app(SettingRepository::class)->put('mail', [
            'host' => 'smtp.test',
            'port' => 587,
            'encryption' => 'tls',
            'username' => '',
            'password' => '',
            'from_address' => 'directorio@institucion.test',
            'from_name' => 'Directorio',
        ]);

        $this->fakeDirectory('210');
        $this->artisan('rrhh:sync')->assertSuccessful();

        Mail::fake();
        Http::swap(new Factory);
        Http::fake(function (): void {
            throw new ConnectionException('down');
        });

        $this->artisan('rrhh:sync')->assertFailed();

        $this->assertDatabaseHas('employees', [
            'external_id' => 'e1',
            'full_name' => 'Ana López',
            'active' => true,
        ]);
        $this->assertDatabaseHas('sync_runs', [
            'status' => 'failed',
        ]);
        Mail::assertSent(DirectorySyncFailed::class, function (DirectorySyncFailed $mail) use ($admin): bool {
            return $mail->hasTo($admin->email);
        });
    }

    private function configureRrhh(): void
    {
        app(SettingRepository::class)->put('rrhh', [
            'base_url' => 'https://rrhh.test',
            'token' => 'token-de-prueba',
        ]);
    }

    private function fakeDirectory(string $extension): void
    {
        Http::swap(new Factory);
        Http::fake([
            'https://rrhh.test/api/v1/organigrama*' => Http::response([
                ['id' => 'd1', 'parent_id' => null, 'nombre' => 'Dirección General', 'tipo' => 'direccion', 'orden' => 1],
                ['id' => 'u1', 'parent_id' => 'd1', 'nombre' => 'Unidad de Talento', 'tipo' => 'unidad', 'orden' => 1],
            ]),
            'https://rrhh.test/api/v1/empleados*' => Http::response([
                'data' => [[
                    'id' => 'e1',
                    'nombre_completo' => 'Ana López',
                    'puesto' => 'Analista',
                    'extension' => $extension,
                    'unidad_id' => 'u1',
                    'activo' => true,
                ]],
                'meta' => ['current_page' => 1, 'last_page' => 1],
            ]),
        ]);
    }
}
