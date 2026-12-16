@props(['employee'])

<article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
    <h2 class="text-lg font-semibold text-ink">{{ $employee->full_name }}</h2>
    <dl class="mt-4 space-y-2 text-sm">
        <div class="flex justify-between gap-4">
            <dt class="text-slate-500">Puesto</dt>
            <dd class="text-right font-medium">{{ $employee->position ?: 'Sin puesto' }}</dd>
        </div>
        <div class="flex justify-between gap-4">
            <dt class="text-slate-500">Dirección</dt>
            <dd class="text-right font-medium">{{ $employee->direction_name ?: 'Sin dirección' }}</dd>
        </div>
        <div class="flex justify-between gap-4">
            <dt class="text-slate-500">Dependencia</dt>
            <dd class="text-right font-medium">
                @if ($employee->dependency_type)
                    {{ $employee->dependency_type->label() }} · {{ $employee->dependency_name }}
                @else
                    Sin dependencia
                @endif
            </dd>
        </div>
    </dl>
    <p class="mt-5 text-xs uppercase tracking-wide text-slate-500">Extensión</p>
    <p class="text-3xl font-semibold text-brand">{{ $employee->displayExtension() }}</p>
</article>
