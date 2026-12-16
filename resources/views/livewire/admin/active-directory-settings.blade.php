<div class="mx-auto max-w-3xl">
    <x-settings-tabs />
    <h1 class="mt-6 text-2xl font-semibold text-ink">Active Directory</h1>
    <p class="mt-2 text-sm text-slate-600">El ingreso interno intenta Active Directory cuando está habilitado. Si el directorio no responde, se acepta el usuario local de emergencia.</p>

    @if ($status !== '')
        <p class="mt-4 rounded-xl px-4 py-3 text-sm {{ $statusOk ? 'bg-emerald-50 text-emerald-900' : 'bg-red-50 text-red-800' }}">{{ $status }}</p>
    @endif

    <form wire:submit="save" class="mt-6 space-y-4 rounded-2xl border border-slate-200 bg-white p-5">
        <label class="flex items-center gap-2 text-sm font-medium">
            <input wire:model="enabled" type="checkbox" class="rounded border-slate-300 text-brand">
            Habilitar ingreso con Active Directory
        </label>
        <div class="grid gap-4 sm:grid-cols-[1fr_8rem]">
            <label class="block text-sm font-medium">Servidor
                <input wire:model="host" type="text" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
            </label>
            <label class="block text-sm font-medium">Puerto
                <input wire:model="port" type="number" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
            </label>
        </div>
        @error('host') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
        <label class="flex items-center gap-2 text-sm">
            <input wire:model="tls" type="checkbox" class="rounded border-slate-300 text-brand">
            Usar TLS
        </label>
        <label class="block text-sm font-medium">Base DN
            <input wire:model="baseDn" type="text" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
        </label>
        @error('baseDn') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
        <label class="block text-sm font-medium">Usuario de enlace
            <input wire:model="bindUsername" type="text" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
        </label>
        @error('bindUsername') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
        <label class="block text-sm font-medium">Contraseña de enlace
            <input wire:model="bindPassword" type="password" autocomplete="off" placeholder="{{ $hasPassword ? 'Contraseña guardada' : '' }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
        </label>
        @error('bindPassword') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
        <label class="block text-sm font-medium">Filtro de usuario
            <input wire:model="userFilter" type="text" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-mono text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
        </label>
        @error('userFilter') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
        <div class="flex flex-wrap gap-2">
            <button type="submit" class="rounded-lg bg-brand px-4 py-2 text-sm font-medium text-white hover:bg-brand-dark">Guardar</button>
            <button type="button" wire:click="testConnection" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium">Probar conexión</button>
        </div>
    </form>
</div>
