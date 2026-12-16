@props(['employee'])

<article class="group flex flex-col rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card hover:border-brand/30 hover:shadow-card-hover">
    <header class="flex items-center gap-3">
        <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-brand-soft text-sm font-semibold text-brand" aria-hidden="true">{{ \Illuminate\Support\Str::of($employee->full_name)->explode(' ')->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') }}</span>
        <h2 class="text-base font-semibold leading-snug text-ink">{{ $employee->full_name }}</h2>
    </header>
    <dl class="mt-4 flex-1 space-y-2 text-sm">
        <div class="flex justify-between gap-4">
            <dt class="text-slate-500">Puesto</dt>
            <dd class="text-right font-medium text-slate-800">{{ $employee->position ?: 'Sin puesto' }}</dd>
        </div>
        <div class="flex justify-between gap-4">
            <dt class="text-slate-500">Dirección</dt>
            <dd class="text-right font-medium text-slate-800">{{ $employee->direction_name ?: 'Sin dirección' }}</dd>
        </div>
        <div class="flex justify-between gap-4">
            <dt class="text-slate-500">Dependencia</dt>
            <dd class="text-right font-medium text-slate-800">
                @if ($employee->dependency_type)
                    {{ $employee->dependency_type->label() }} · {{ $employee->dependency_name }}
                @else
                    Sin dependencia
                @endif
            </dd>
        </div>
    </dl>
    <div class="mt-5 flex items-center justify-between rounded-xl bg-brand-soft/70 px-4 py-3">
        <p class="text-xs font-medium uppercase tracking-wide text-brand-dark">Extensión</p>
        <p class="text-2xl font-semibold tabular-nums text-brand">{{ $employee->displayExtension() }}</p>
    </div>
</article>
