<div>
    <h1 class="text-3xl font-semibold text-ink">Directorio de extensiones</h1>
    <p class="mt-2 max-w-2xl text-sm text-slate-600">Consulte el nombre, la dirección, la dependencia, el puesto y la extensión de las personas de la institución.</p>

    @if ($throttled)
        <p class="mt-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">Demasiadas consultas. Espere un momento e intente de nuevo.</p>
    @elseif (! $synced)
        <p class="mt-6 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700">El directorio todavía no está disponible.</p>
    @else
        <div class="mt-6 flex gap-2">
            <button type="button" wire:click="showSearch" class="rounded-full px-4 py-2 text-sm font-medium {{ $view === 'search' ? 'bg-ink text-white' : 'bg-white text-slate-700' }}">Buscar</button>
            <button type="button" wire:click="showTree" class="rounded-full px-4 py-2 text-sm font-medium {{ $view === 'tree' ? 'bg-ink text-white' : 'bg-white text-slate-700' }}">Organigrama</button>
        </div>

        @if ($view === 'search')
            <label class="mt-4 block">
                <span class="sr-only">Buscar</span>
                <input wire:model.live.debounce.300ms="search" type="search" placeholder="Nombre, puesto o extensión" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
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
                    <div class="grid gap-4 md:grid-cols-2">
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
