<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Services\Audit\AuditLogger;
use App\Support\RoleName;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

#[Layout('layouts.admin')]
#[Title('Usuarios')]
class UserManager extends Component
{
    use WithPagination;

    public string $name = '';

    public string $email = '';

    public string $authSource = 'local';

    public string $adUsername = '';

    public string $password = '';

    public string $role = '';

    public bool $active = true;

    public ?int $editingId = null;

    public function mount(): void
    {
        $this->authorize('viewAny', User::class);
    }

    public function edit(int $userId): void
    {
        $user = User::query()->findOrFail($userId);
        $this->authorize('update', $user);
        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->authSource = $user->auth_source;
        $this->adUsername = (string) $user->ad_username;
        $this->role = (string) $user->roles->first()?->name;
        $this->active = $user->active;
        $this->password = '';
    }

    public function save(AuditLogger $audit): void
    {
        $user = $this->editingId ? User::query()->findOrFail($this->editingId) : new User;
        $this->authorize($this->editingId ? 'update' : 'create', $this->editingId ? $user : User::class);

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->editingId)],
            'authSource' => ['required', 'in:local,ad'],
            'adUsername' => ['nullable', 'required_if:authSource,ad', 'string', 'max:255', Rule::unique('users', 'ad_username')->ignore($this->editingId)],
            'password' => [$this->editingId || $this->authSource === 'ad' ? 'nullable' : 'required', 'string', 'min:8'],
            'role' => ['required', 'string', Rule::exists('roles', 'name')],
            'active' => ['boolean'],
        ], [
            'name.required' => 'Indique el nombre.',
            'email.required' => 'Indique el correo.',
            'email.unique' => 'Ese correo ya está registrado.',
            'adUsername.required_if' => 'Indique el usuario de Active Directory.',
            'adUsername.unique' => 'Ese usuario de Active Directory ya está registrado.',
            'password.required' => 'Indique una contraseña para la cuenta local.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'role.required' => 'Seleccione un rol.',
        ]);

        if ($user->exists && $user->is(auth()->user()) && ! $validated['active']) {
            $this->addError('active', 'No puede desactivar su propio usuario.');

            return;
        }

        if ($user->exists && $user->hasRole(RoleName::Administrator) && $validated['role'] !== RoleName::Administrator) {
            $remaining = User::query()->role(RoleName::Administrator)->whereKeyNot($user->id)->count();

            if ($remaining === 0) {
                $this->addError('role', 'Debe permanecer al menos un administrador.');

                return;
            }
        }

        $before = $user->exists ? $this->snapshot($user) : null;

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'auth_source' => $validated['authSource'],
            'ad_username' => $validated['authSource'] === 'ad' ? $validated['adUsername'] : null,
            'active' => $validated['active'],
        ]);

        if ($validated['authSource'] === 'local' && $validated['password'] !== '') {
            $user->password = $validated['password'];
        }

        if ($validated['authSource'] === 'ad') {
            $user->password = null;
        }

        $user->save();
        $user->syncRoles([$validated['role']]);
        $user->unsetRelation('roles');
        $audit->record($before === null ? 'users.created' : 'users.updated', $user, $before, $this->snapshot($user));
        $this->resetForm();
    }

    public function delete(int $userId, AuditLogger $audit): void
    {
        $user = User::query()->findOrFail($userId);
        $this->authorize('delete', $user);

        if ($user->is(auth()->user())) {
            $this->addError('name', 'No puede eliminar su propio usuario.');

            return;
        }

        if ($user->hasRole(RoleName::Administrator) && User::query()->role(RoleName::Administrator)->count() <= 1) {
            $this->addError('name', 'Debe permanecer al menos un administrador.');

            return;
        }

        $audit->record('users.deleted', $user, $this->snapshot($user), null);
        $user->delete();
        $this->resetForm();
    }

    public function cancel(): void
    {
        $this->resetForm();
    }

    public function render(): View
    {
        return view('livewire.admin.user-manager', [
            'users' => User::query()->with('roles')->orderBy('name')->paginate(12),
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * @return array{name: string, email: string, auth_source: string, ad_username: ?string, active: bool, role: ?string}
     */
    private function snapshot(User $user): array
    {
        return [
            'name' => $user->name,
            'email' => $user->email,
            'auth_source' => $user->auth_source,
            'ad_username' => $user->ad_username,
            'active' => $user->active,
            'role' => $user->roles->first()?->name,
        ];
    }

    private function resetForm(): void
    {
        $this->reset(['name', 'email', 'authSource', 'adUsername', 'password', 'role', 'active', 'editingId']);
        $this->authSource = 'local';
        $this->active = true;
        $this->resetValidation();
    }
}
