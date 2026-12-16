<?php

namespace App\Livewire\Admin;

use App\Models\Employee;
use App\Services\Audit\AuditLogger;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Extensiones')]
class ExtensionManager extends Component
{
    use WithPagination;

    public string $search = '';

    public ?int $selectedId = null;

    public string $override = '';

    public function mount(): void
    {
        $this->authorize('viewAny', Employee::class);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function select(int $employeeId): void
    {
        $employee = Employee::query()->findOrFail($employeeId);
        $this->authorize('update', $employee);
        $this->selectedId = $employee->id;
        $this->override = (string) $employee->extension_override;
    }

    public function saveOverride(AuditLogger $audit): void
    {
        if ($this->selectedId === null) {
            return;
        }

        $employee = Employee::query()->findOrFail($this->selectedId);
        $this->authorize('update', $employee);

        $validated = $this->validate([
            'override' => ['required', 'string', 'max:20'],
        ], [
            'override.required' => 'Indique la extensión corregida.',
        ]);

        $before = ['extension_override' => $employee->extension_override];
        $employee->extension_override = $validated['override'];
        $employee->save();
        $audit->record('extensions.overridden', $employee, $before, [
            'extension_override' => $employee->extension_override,
        ]);
    }

    public function restore(AuditLogger $audit): void
    {
        if ($this->selectedId === null) {
            return;
        }

        $employee = Employee::query()->findOrFail($this->selectedId);
        $this->authorize('update', $employee);

        $before = ['extension_override' => $employee->extension_override];
        $employee->extension_override = null;
        $employee->save();
        $this->override = '';
        $audit->record('extensions.restored', $employee, $before, [
            'extension_override' => null,
        ]);
    }

    public function render(): View
    {
        $term = trim($this->search);
        $employees = Employee::query()
            ->when($term !== '', fn ($query) => $query->matching($term))
            ->orderBy('full_name')
            ->paginate(12);

        return view('livewire.admin.extension-manager', [
            'employees' => $employees,
            'selected' => $this->selectedId ? Employee::query()->find($this->selectedId) : null,
        ]);
    }
}
