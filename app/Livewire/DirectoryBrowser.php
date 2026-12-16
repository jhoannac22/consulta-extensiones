<?php

namespace App\Livewire;

use App\Models\Employee;
use App\Models\OrganizationalUnit;
use App\Models\SyncRun;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.public')]
#[Title('Directorio de extensiones')]
class DirectoryBrowser extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'vista')]
    public string $view = 'search';

    #[Url(as: 'unidad')]
    public ?int $unitId = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function showSearch(): void
    {
        $this->view = 'search';
        $this->resetPage();
    }

    public function showTree(): void
    {
        $this->view = 'tree';
        $this->resetPage();
    }

    public function selectUnit(int $unitId): void
    {
        $this->unitId = $unitId;
        $this->view = 'tree';
        $this->resetPage();
    }

    public function render(): View
    {
        $throttled = $this->throttled();
        $synced = SyncRun::query()->where('status', 'success')->exists();
        $employees = null;
        $hint = null;

        if (! $throttled && $this->view === 'search') {
            $term = trim($this->search);

            if (mb_strlen($term) < 2) {
                $hint = 'Escriba al menos dos caracteres para buscar por nombre, puesto o extensión.';
            } else {
                $employees = Employee::query()->active()->matching($term)->orderBy('full_name')->paginate(12);
            }
        }

        if (! $throttled && $this->view === 'tree') {
            if ($this->unitId === null) {
                $hint = 'Seleccione una dirección, unidad, departamento o sección.';
            } else {
                $employees = Employee::query()
                    ->active()
                    ->whereIn('organizational_unit_id', $this->unitIds($this->unitId))
                    ->orderBy('full_name')
                    ->paginate(12);
            }
        }

        return view('livewire.directory-browser', [
            'employees' => $employees,
            'tree' => $this->view === 'tree' ? $this->tree() : [],
            'throttled' => $throttled,
            'synced' => $synced || Employee::query()->active()->exists(),
            'hint' => $hint,
        ]);
    }

    private function throttled(): bool
    {
        $key = 'directory-search:'.(request()->ip() ?: 'directory');

        if (RateLimiter::tooManyAttempts($key, 60)) {
            return true;
        }

        RateLimiter::hit($key, 60);

        return false;
    }

    /**
     * @return list<array{id: int, name: string, type: string, children: list<array<string, mixed>>}>
     */
    private function tree(): array
    {
        $units = OrganizationalUnit::query()
            ->where('active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $byParent = $units->groupBy(fn (OrganizationalUnit $unit): int => $unit->parent_id ?? 0);

        return $this->branch($byParent, 0);
    }

    /**
     * @param  Collection<int, Collection<int, OrganizationalUnit>>  $byParent
     * @return list<array{id: int, name: string, type: string, children: list<array<string, mixed>>}>
     */
    private function branch(Collection $byParent, int $parentId): array
    {
        return ($byParent->get($parentId) ?? collect())
            ->map(function (OrganizationalUnit $unit) use ($byParent): array {
                return [
                    'id' => $unit->id,
                    'name' => $unit->name,
                    'type' => $unit->type->label(),
                    'children' => $this->branch($byParent, $unit->id),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return list<int>
     */
    private function unitIds(int $unitId): array
    {
        $units = OrganizationalUnit::query()->where('active', true)->get(['id', 'parent_id']);
        $children = $units->groupBy('parent_id');
        $ids = [];
        $stack = [$unitId];

        while ($stack !== []) {
            $current = array_pop($stack);
            $ids[] = $current;

            foreach ($children->get($current, collect()) as $child) {
                $stack[] = $child->id;
            }
        }

        return $ids;
    }
}
