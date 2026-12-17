<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $title ?? config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="flex min-h-screen flex-col bg-surface text-slate-900 antialiased">
        <header class="sticky top-0 z-10 border-b border-slate-200/70 bg-white/85 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3">
                <a href="{{ route('directory') }}" class="flex items-center gap-3">
                    <span class="flex size-9 items-center justify-center rounded-xl bg-brand text-white shadow-sm" aria-hidden="true">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
                    </span>
                    <span class="text-sm font-semibold tracking-wide text-ink">Consulta institucional</span>
                </a>
                <a href="{{ auth()->check() ? route('admin.home') : route('login') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 hover:border-brand/40 hover:text-brand">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                    Administración
                </a>
            </div>
        </header>
        <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-10">
            {{ $slot }}
        </main>
        <footer class="border-t border-slate-200/70 py-6 text-center text-xs text-slate-500">
            Directorio de extensiones telefónicas
        </footer>
        @livewireScripts
    </body>
</html>
