<?php

namespace App\Livewire\Admin;

use App\Services\Audit\AuditLogger;
use App\Support\PermissionName;
use App\Support\RoleName;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Role;

#[Layout('layouts.admin')]
#[Title('Roles y permisos')]
class RoleManager extends Component
{
    public string $name = '';

    /** @var list<string> */
    public array $selectedPermissions = [];

    public ?int $editingId = null;

    public function mount(): void
    {
        $this->authorize('viewAny', Role::class);
    }

    public function edit(int $roleId): void
    {
        $role = Role::query()->findOrFail($roleId);
        $this->authorize('update', $role);
        $this->editingId = $role->id;
        $this->name = $role->name;
        $this->selectedPermissions = $role->name === RoleName::Administrator
            ? PermissionName::all()
            : $role->permissions->pluck('name')->all();
    }

    public function save(AuditLogger $audit): void
    {
        $role = $this->editingId ? Role::query()->findOrFail($this->editingId) : new Role;
        $this->authorize($this->editingId ? 'update' : 'create', $this->editingId ? $role : Role::class);

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('roles', 'name')->ignore($this->editingId)],
            'selectedPermissions' => ['array'],
            'selectedPermissions.*' => ['string', Rule::in(PermissionName::all())],
        ], [
            'name.required' => 'Indique el nombre del rol.',
            'name.unique' => 'Ya existe un rol con ese nombre.',
        ]);

        if ($role->exists && in_array($role->name, RoleName::system(), true) && $validated['name'] !== $role->name) {
            $this->addError('name', 'El nombre de un rol del sistema no se puede cambiar.');

            return;
        }

        $before = $role->exists ? ['name' => $role->name, 'permissions' => $role->permissions->pluck('name')->all()] : null;
        $permissions = $role->name === RoleName::Administrator || $validated['name'] === RoleName::Administrator
            ? PermissionName::all()
            : $validated['selectedPermissions'];

        $role->fill([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ])->save();
        $role->syncPermissions($permissions);

        $audit->record($before === null ? 'roles.created' : 'roles.updated', $role, $before, [
            'name' => $role->name,
            'permissions' => $permissions,
        ]);

        $this->resetForm();
    }

    public function delete(int $roleId, AuditLogger $audit): void
    {
        $role = Role::query()->findOrFail($roleId);
        $this->authorize('delete', $role);

        if (in_array($role->name, RoleName::system(), true)) {
            $this->addError('name', 'Este rol del sistema no se puede eliminar.');

            return;
        }

        $audit->record('roles.deleted', $role, ['name' => $role->name], null);
        $role->delete();
        $this->resetForm();
    }

    public function cancel(): void
    {
        $this->resetForm();
    }

    public function render(): View
    {
        return view('livewire.admin.role-manager', [
            'roles' => Role::query()->with('permissions')->orderBy('name')->get(),
            'permissions' => PermissionName::labels(),
            'administrator' => RoleName::Administrator,
        ]);
    }

    private function resetForm(): void
    {
        $this->reset(['name', 'selectedPermissions', 'editingId']);
        $this->resetValidation();
    }
}
