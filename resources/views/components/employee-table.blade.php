@props(['employees'])

<div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
    <table class="w-full text-left text-sm">
        <thead class="hidden border-b border-slate-200 bg-slate-50/80 text-xs font-semibold uppercase tracking-wide text-slate-500 md:table-header-group">
            <tr>
                <th scope="col" class="px-5 py-3">Nombre</th>
                <th scope="col" class="px-5 py-3">Puesto</th>
                <th scope="col" class="px-5 py-3">Dirección</th>
                <th scope="col" class="px-5 py-3">Dependencia</th>
                <th scope="col" class="px-5 py-3 text-right">Extensión</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($employees as $employee)
                <tr wire:key="employee-{{ $employee->id }}" class="hover:bg-brand-soft/40">
                    <th scope="row" class="px-5 py-3.5 font-medium text-ink">
                        {{ $employee->full_name }}
                        <span class="mt-0.5 block text-xs font-normal text-slate-500 md:hidden">{{ $employee->position ?: 'Sin puesto' }}</span>
                        <span class="block text-xs font-normal text-slate-500 md:hidden">{{ $employee->direction_name ?: 'Sin dirección' }}</span>
                    </th>
                    <td class="hidden px-5 py-3.5 text-slate-700 md:table-cell">{{ $employee->position ?: 'Sin puesto' }}</td>
                    <td class="hidden px-5 py-3.5 text-slate-700 md:table-cell">{{ $employee->direction_name ?: 'Sin dirección' }}</td>
                    <td class="hidden px-5 py-3.5 text-slate-700 md:table-cell">
                        @if ($employee->dependency_type)
                            {{ $employee->dependency_type->label() }} · {{ $employee->dependency_name }}
                        @else
                            Sin dependencia
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-right">
                        <span class="inline-block rounded-lg bg-brand-soft px-3 py-1 text-base font-semibold tabular-nums text-brand">{{ $employee->displayExtension() }}</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
