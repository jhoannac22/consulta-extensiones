<div class="mx-auto max-w-5xl">
    <x-settings-tabs />

    @if ($status !== '')
        <p class="mt-4 rounded-lg px-4 py-3 text-sm {{ $statusOk ? 'bg-emerald-50 text-emerald-900' : 'bg-red-50 text-red-800' }}">{{ $status }}</p>
    @endif

    <section class="mt-6 rounded-xl border border-slate-200 bg-white px-6 py-6 shadow-sm">
        <h1 class="text-sm font-semibold tracking-wide text-slate-800">CONEXIÓN CON RRHH</h1>
        <p class="mt-1 text-sm text-slate-500">Trae empleados y organigrama desde la API de consulta de RRHH para el directorio de extensiones.</p>

        <form wire:submit="save" class="mt-5">
            <label class="flex items-center gap-2 text-sm text-slate-800">
                <input wire:model="enabled" type="checkbox" class="size-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                Habilitar la integración con RRHH
            </label>
            <p class="mt-2 text-sm text-slate-500">Si está habilitado, la sincronización actualiza empleados y organigrama. La corrección local de una extensión se conserva.</p>

            <label class="mt-6 block text-sm font-medium text-slate-800">
                URL base de RRHH
                <input wire:model="baseUrl" type="url" placeholder="http://srv-dev:84" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </label>
            <p class="mt-1 text-xs text-slate-500">Sin /api/v1 al final; se agrega automáticamente.</p>
            @error('baseUrl') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror

            <div class="mt-5 grid gap-4 sm:grid-cols-[1fr_12rem]">
                <div>
                    <label class="block text-sm font-medium text-slate-800">
                        Token de acceso (Bearer)
                        <input wire:model="token" type="password" autocomplete="off" placeholder="{{ $hasToken ? '•••••••• (sin cambios)' : '' }}" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </label>
                    <p class="mt-1 text-xs text-slate-500">Se guarda cifrado. Déjalo vacío para conservar el actual.</p>
                    @error('token') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-800">
                        Timeout (segundos)
                        <input wire:model="timeout" type="number" min="1" max="120" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </label>
                    @error('timeout') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-8 flex items-center justify-between gap-3 border-t border-slate-200 pt-5">
                <button type="button" wire:click="probe" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-800 hover:bg-slate-50">Probar conexión</button>
                <button type="submit" class="rounded-lg bg-slate-950 px-5 py-2 text-sm font-semibold tracking-wide text-white hover:bg-slate-800">GUARDAR</button>
            </div>
            <p class="mt-3 text-xs text-slate-500">El token puede estar restringido por IP en RRHH; «Probar conexión» debe ejecutarse desde el servidor autorizado.</p>
        </form>
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white px-6 py-6 shadow-sm">
        <h2 class="text-sm font-semibold tracking-wide text-slate-800">CONSULTAR EMPLEADO</h2>
        <p class="mt-1 text-sm text-slate-500">Escribe un código, usuario de AD, correo o nombre para ver todos los datos que RRHH devuelve de esa persona.</p>

        <form wire:submit="consult" class="mt-5 flex flex-col gap-3 sm:flex-row">
            <label class="sr-only" for="lookup">Consulta</label>
            <input id="lookup" wire:model="lookup" type="search" placeholder="Código, usuario, correo o nombre..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            <button type="submit" class="shrink-0 rounded-lg bg-blue-500 px-5 py-2 text-sm font-medium text-white hover:bg-blue-600">Consultar</button>
        </form>
        @error('lookup') <p class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
        @if ($lookupMessage !== '')
            <p class="mt-4 text-sm text-slate-600">{{ $lookupMessage }}</p>
        @endif

        <div class="mt-5 space-y-4">
            @foreach ($lookupRows as $row)
                <dl class="divide-y divide-slate-100 rounded-lg border border-slate-200">
                    @foreach ($row as $field => $value)
                        <div class="grid gap-1 px-4 py-3 sm:grid-cols-[14rem_1fr] sm:gap-4">
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">{{ $field }}</dt>
                            <dd class="text-sm break-words text-slate-900">{{ is_scalar($value) || $value === null ? ($value === null || $value === '' ? '—' : $value) : json_encode($value, JSON_UNESCAPED_UNICODE) }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endforeach
        </div>
    </section>
</div>
