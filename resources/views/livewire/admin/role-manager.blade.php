<div>
    <h1 class="text-2xl font-semibold text-ink">Roles y permisos</h1>
    <p class="mt-2 text-sm text-slate-600">Defina qué puede hacer cada perfil dentro de la administración.</p>
    @error('name') <p class="mt-4 text-sm text-red-700">{{ $message }}</p> @enderror

    <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_20rem]">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-medium">Rol</th>
                        <th class="px-4 py-3 font-medium">Permisos</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-3 font-medium">{{ $role->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $role->permissions->count() }}</td>
                            <td class="px-4 py-3 text-right">
                                <button type="button" wire:click="edit({{ $role->id }})" class="text-brand">Editar</button>
                                @if (! in_array($role->name, \App\Support\RoleName::system(), true))
                                    <button type="button" wire:click="delete({{ $role->id }})" class="ml-3 text-red-700">Eliminar</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <form wire:submit="save" class="space-y-3 rounded-2xl border border-slate-200 bg-white p-5">
            <h2 class="font-medium">{{ $editingId ? 'Editar rol' : 'Nuevo rol' }}</h2>
            <label class="block text-sm">Nombre
                <input wire:model="name" type="text" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30" @disabled($editingId && in_array($name, \App\Support\RoleName::system(), true))>
            </label>
            <fieldset class="space-y-2">
                <legend class="text-sm font-medium">Permisos</legend>
                @foreach ($permissions as $permission => $label)
                    <label class="flex items-start gap-2 text-sm">
                        <input type="checkbox" value="{{ $permission }}" wire:model="selectedPermissions" class="mt-1 rounded border-slate-300 text-brand" @disabled($name === $administrator)>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </fieldset>
            <div class="flex gap-2">
                <button type="submit" class="rounded-lg bg-brand px-4 py-2 text-sm font-medium text-white">Guardar</button>
                @if ($editingId)
                    <button type="button" wire:click="cancel" class="rounded-lg border border-slate-300 px-4 py-2 text-sm">Cancelar</button>
                @endif
            </div>
        </form>
    </div>
</div>
