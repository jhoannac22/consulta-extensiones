<div>
    <h1 class="text-2xl font-semibold text-ink">Extensiones</h1>
    <p class="mt-2 text-sm text-slate-600">La extensión visible es la corrección local. Si no hay corrección, se muestra el valor que llegó de RRHH. Una sincronización no borra la corrección.</p>

    <label class="mt-4 block max-w-md">
        <span class="sr-only">Buscar empleado</span>
        <input wire:model.live.debounce.300ms="search" type="search" placeholder="Buscar empleado" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
    </label>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_20rem]">
        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-medium">Empleado</th>
                        <th class="px-4 py-3 font-medium">API</th>
                        <th class="px-4 py-3 font-medium">Corrección</th>
                        <th class="px-4 py-3 font-medium">Visible</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employees as $employee)
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-3">
                                <button type="button" wire:click="select({{ $employee->id }})" class="text-left">
                                    <span class="font-medium text-ink">{{ $employee->full_name }}</span>
                                    <span class="block text-xs text-slate-500">{{ $employee->position }} · {{ $employee->direction_name }}</span>
                                </button>
                            </td>
                            <td class="px-4 py-3">{{ $employee->extension_api ?: '—' }}</td>
                            <td class="px-4 py-3">{{ $employee->extension_override ?: '—' }}</td>
                            <td class="px-4 py-3 font-semibold text-brand">{{ $employee->displayExtension() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-4 py-3">{{ $employees->links() }}</div>
        </div>

        @if ($selected)
            <form wire:submit="saveOverride" class="space-y-3 rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="font-medium">{{ $selected->full_name }}</h2>
                <p class="text-sm text-slate-600">Valor de la API: {{ $selected->extension_api ?: 'sin dato' }}</p>
                <label class="block text-sm">Corrección local
                    <input wire:model="override" type="text" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
                </label>
                @error('override') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                <div class="flex gap-2">
                    <button type="submit" class="rounded-lg bg-brand px-4 py-2 text-sm font-medium text-white">Guardar corrección</button>
                    <button type="button" wire:click="restore" class="rounded-lg border border-slate-300 px-4 py-2 text-sm">Volver al valor de la API</button>
                </div>
            </form>
        @endif
    </div>
</div>
