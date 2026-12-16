<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $title ?? config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4">
                <a href="{{ route('directory') }}" class="text-sm font-semibold tracking-wide text-ink">Consulta institucional</a>
                @auth
                    <a href="{{ route('admin.home') }}" class="text-sm font-medium text-brand hover:text-brand-dark">Administración</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-brand hover:text-brand-dark">Administración</a>
                @endauth
            </div>
        </header>
        <main class="mx-auto max-w-6xl px-4 py-8">
            {{ $slot }}
        </main>
        @livewireScripts
    </body>
</html>
