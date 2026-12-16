<div>
    <h1 class="text-3xl font-semibold tracking-tight text-ink">Directorio de extensiones</h1>
    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">Consulte el nombre, la dirección, la dependencia, el puesto y la extensión de las personas de la institución.</p>

    @if ($throttled)
        <p class="mt-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">Demasiadas consultas. Espere un momento e intente de nuevo.</p>
    @elseif (! $synced)
        <p class="mt-6 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-card">El directorio todavía no está disponible.</p>
    @else
        <div class="mt-6 inline-flex gap-1 rounded-xl border border-slate-200 bg-white p-1 shadow-sm" role="group" aria-label="Modo de consulta">
            <button type="button" wire:click="showSearch" aria-pressed="{{ $view === 'search' ? 'true' : 'false' }}" class="rounded-lg px-4 py-1.5 text-sm font-medium {{ $view === 'search' ? 'bg-brand text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">Buscar</button>
            <button type="button" wire:click="showTree" aria-pressed="{{ $view === 'tree' ? 'true' : 'false' }}" class="rounded-lg px-4 py-1.5 text-sm font-medium {{ $view === 'tree' ? 'bg-brand text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">Organigrama</button>
        </div>

        @if ($view === 'search')
            <label class="relative mt-4 block">
                <span class="sr-only">Buscar</span>
                <svg class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                <input wire:model.live.debounce.300ms="search" type="search" placeholder="Nombre, puesto o extensión" class="w-full rounded-xl border border-slate-200 bg-white py-3.5 pl-12 pr-4 text-sm shadow-sm outline-none placeholder:text-slate-400 focus:border-brand focus:ring-4 focus:ring-brand/10">
            </label>
        @endif

        <div class="mt-6 grid gap-6 lg:grid-cols-[18rem_1fr]">
            @if ($view === 'tree')
                <div class="space-y-2">
                    @forelse ($tree as $node)
                        <x-org-branch :node="$node" :selected="$unitId" />
                    @empty
                        <p class="text-sm text-slate-600">El organigrama todavía no tiene dependencias.</p>
                    @endforelse
                </div>
            @endif

            <div class="{{ $view === 'search' ? 'lg:col-span-2' : '' }}">
                @if ($hint)
                    <p class="text-sm text-slate-600">{{ $hint }}</p>
                @elseif ($employees !== null && $employees->isEmpty())
                    <p class="text-sm text-slate-600">No hay empleados que coincidan con la búsqueda.</p>
                @elseif ($employees !== null)
                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($employees as $employee)
                            <x-employee-card :employee="$employee" />
                        @endforeach
                    </div>
                    <div class="mt-6">{{ $employees->links() }}</div>
                @endif
            </div>
        </div>
    @endif
</div>
