<div>
    <x-settings-tabs />
    <h1 class="mt-6 text-2xl font-semibold text-ink">Usuarios</h1>
    <p class="mt-2 text-sm text-slate-600">Las cuentas locales usan correo y contraseña. Las cuentas de Active Directory deben existir aquí con su usuario de red y un rol.</p>
    @error('name') <p class="mt-4 text-sm text-red-700">{{ $message }}</p> @enderror
    @error('active') <p class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
    @error('role') <p class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror

    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_22rem]">
        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-medium">Nombre</th>
                        <th class="px-4 py-3 font-medium">Acceso</th>
                        <th class="px-4 py-3 font-medium">Rol</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-3">
                                <span class="font-medium">{{ $user->name }}</span>
                                <span class="block text-xs text-slate-500">{{ $user->email }}</span>
                            </td>
                            <td class="px-4 py-3">{{ $user->auth_source === 'ad' ? 'Active Directory' : 'Local' }}{{ $user->active ? '' : ' · inactivo' }}</td>
                            <td class="px-4 py-3">{{ $user->roles->first()?->name }}</td>
                            <td class="px-4 py-3 text-right">
                                <button type="button" wire:click="edit({{ $user->id }})" class="text-brand">Editar</button>
                                <button type="button" wire:click="delete({{ $user->id }})" class="ml-3 text-red-700">Eliminar</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-4 py-3">{{ $users->links() }}</div>
        </div>

        <form wire:submit="save" class="space-y-3 rounded-2xl border border-slate-200 bg-white p-5">
            <h2 class="font-medium">{{ $editingId ? 'Editar usuario' : 'Nuevo usuario' }}</h2>
            <label class="block text-sm">Nombre
                <input wire:model="name" type="text" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
            </label>
            <label class="block text-sm">Correo
                <input wire:model="email" type="email" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
            </label>
            @error('email') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            <label class="block text-sm">Tipo
                <select wire:model.live="authSource" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="local">Local</option>
                    <option value="ad">Active Directory</option>
                </select>
            </label>
            @if ($authSource === 'ad')
                <label class="block text-sm">Usuario de red
                    <input wire:model="adUsername" type="text" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
                </label>
                @error('adUsername') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            @else
                <label class="block text-sm">Contraseña
                    <input wire:model="password" type="password" autocomplete="new-password" placeholder="{{ $editingId ? 'Dejar en blanco para no cambiarla' : '' }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
                </label>
                @error('password') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            @endif
            <label class="block text-sm">Rol
                <select wire:model="role" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Seleccione</option>
                    @foreach ($roles as $item)
                        <option value="{{ $item->name }}">{{ $item->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="flex items-center gap-2 text-sm">
                <input wire:model="active" type="checkbox" class="rounded border-slate-300 text-brand">
                Activo
            </label>
            <div class="flex gap-2">
                <button type="submit" class="rounded-lg bg-brand px-4 py-2 text-sm font-medium text-white">Guardar</button>
                @if ($editingId)
                    <button type="button" wire:click="cancel" class="rounded-lg border border-slate-300 px-4 py-2 text-sm">Cancelar</button>
                @endif
            </div>
        </form>
    </div>
</div>
