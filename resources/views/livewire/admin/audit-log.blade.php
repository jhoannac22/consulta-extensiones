<div>
    <h1 class="text-2xl font-semibold text-ink">Bitácora</h1>
    <p class="mt-2 text-sm text-slate-600">Cambios de configuración, usuarios, roles y extensiones. Los secretos no se muestran.</p>
    <div class="mt-6 space-y-3">
        @forelse ($entries as $entry)
            <article class="rounded-2xl border border-slate-200 bg-white p-4 text-sm">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <h2 class="font-medium text-ink">{{ $entry->action }}</h2>
                    <time class="text-xs text-slate-500">{{ $entry->created_at?->timezone(config('app.timezone'))->format('d/m/Y H:i') }}</time>
                </div>
                <p class="mt-1 text-slate-600">{{ $entry->user?->name ?? 'Sistema' }}</p>
            </article>
        @empty
            <p class="text-sm text-slate-600">Todavía no hay registros.</p>
        @endforelse
    </div>
</div>
