<div>
    <x-settings-tabs />
    <h1 class="mt-6 text-2xl font-semibold text-ink">Sincronización</h1>
    <p class="mt-2 text-sm text-slate-600">También se ejecuta una vez al día. Si falla, el directorio anterior permanece.</p>
    @if ($status !== '')
        <p class="mt-4 rounded-xl px-4 py-3 text-sm {{ $statusOk ? 'bg-emerald-50 text-emerald-900' : 'bg-red-50 text-red-800' }}">{{ $status }}</p>
    @endif
    <button type="button" wire:click="sync" class="mt-4 rounded-lg bg-brand px-4 py-2 text-sm font-medium text-white">Sincronizar ahora</button>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-medium">Inicio</th>
                    <th class="px-4 py-3 font-medium">Estado</th>
                    <th class="px-4 py-3 font-medium">Unidades</th>
                    <th class="px-4 py-3 font-medium">Empleados</th>
                    <th class="px-4 py-3 font-medium">Detalle</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($runs as $run)
                    <tr class="border-t border-slate-100">
                        <td class="px-4 py-3">{{ $run->started_at?->timezone(config('app.timezone'))->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">{{ $run->status === 'success' ? 'Completa' : ($run->status === 'failed' ? 'Fallida' : 'En curso') }}</td>
                        <td class="px-4 py-3">{{ $run->units_count ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $run->employees_count ?? '—' }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $run->error_message }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-slate-500">Todavía no hay sincronizaciones.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
