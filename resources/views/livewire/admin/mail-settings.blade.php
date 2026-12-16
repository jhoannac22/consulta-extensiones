<div class="mx-auto max-w-3xl">
    <x-settings-tabs />
    <h1 class="mt-6 text-2xl font-semibold text-ink">Correo electrónico</h1>
    <p class="mt-2 text-sm text-slate-600">Se usa para avisar fallos de sincronización y para restablecer la contraseña del administrador local.</p>

    @if ($status !== '')
        <p class="mt-4 rounded-xl px-4 py-3 text-sm {{ $statusOk ? 'bg-emerald-50 text-emerald-900' : 'bg-red-50 text-red-800' }}">{{ $status }}</p>
    @endif

    <form wire:submit="save" class="mt-6 space-y-4 rounded-2xl border border-slate-200 bg-white p-5">
        <div class="grid gap-4 sm:grid-cols-2">
            <label class="block text-sm font-medium">Servidor
                <input wire:model="host" type="text" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
            </label>
            <label class="block text-sm font-medium">Puerto
                <input wire:model="port" type="number" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
            </label>
        </div>
        @error('host') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
        <label class="block text-sm font-medium">Cifrado
            <select wire:model="encryption" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="tls">TLS</option>
                <option value="ssl">SSL</option>
                <option value="none">Ninguno</option>
            </select>
        </label>
        <label class="block text-sm font-medium">Usuario
            <input wire:model="username" type="text" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
        </label>
        <label class="block text-sm font-medium">Contraseña
            <input wire:model="password" type="password" autocomplete="off" placeholder="{{ $hasPassword ? 'Contraseña guardada' : '' }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
        </label>
        <label class="block text-sm font-medium">Remitente
            <input wire:model="fromAddress" type="email" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
        </label>
        @error('fromAddress') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
        <label class="block text-sm font-medium">Nombre del remitente
            <input wire:model="fromName" type="text" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
        </label>
        @error('fromName') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
        <button type="submit" class="rounded-lg bg-brand px-4 py-2 text-sm font-medium text-white hover:bg-brand-dark">Guardar</button>
    </form>

    <form wire:submit="sendTest" class="mt-4 space-y-3 rounded-2xl border border-slate-200 bg-white p-5">
        <label class="block text-sm font-medium">Correo de prueba
            <input wire:model="testRecipient" type="email" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
        </label>
        @error('testRecipient') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
        <button type="submit" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium">Enviar prueba</button>
    </form>
</div>
