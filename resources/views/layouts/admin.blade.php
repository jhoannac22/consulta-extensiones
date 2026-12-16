<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $title ?? 'Administración' }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
        <div class="md:grid md:min-h-screen md:grid-cols-[16rem_1fr]">
            <aside class="bg-ink text-white">
                <div class="flex items-center justify-between px-4 py-5 md:block">
                    <a href="{{ route('directory') }}" class="block text-sm font-semibold">Directorio</a>
                    <p class="mt-1 text-xs text-white/70">Administración</p>
                </div>
                <nav class="flex flex-wrap gap-1 px-3 pb-4 md:flex-col md:flex-nowrap">
                    @php($configurationUrl = \App\Support\AdminNavigation::configurationUrl(auth()->user()))
                    @if ($configurationUrl)
                        <a href="{{ $configurationUrl }}" class="rounded-lg px-3 py-2 text-sm hover:bg-white/10 {{ request()->routeIs('admin.settings.*', 'admin.sync', 'admin.users') ? 'bg-white/15' : '' }}">Configuración</a>
                    @endif
                    @can('roles.manage')
                        <a href="{{ route('admin.roles') }}" class="rounded-lg px-3 py-2 text-sm hover:bg-white/10 {{ request()->routeIs('admin.roles') ? 'bg-white/15' : '' }}">Roles y Permisos</a>
                    @endcan
                    @can('audit.view')
                        <a href="{{ route('admin.audit') }}" class="rounded-lg px-3 py-2 text-sm hover:bg-white/10 {{ request()->routeIs('admin.audit') ? 'bg-white/15' : '' }}">Bitácora</a>
                    @endcan
                </nav>
                <form method="POST" action="{{ route('admin.logout') }}" class="px-3 pb-5">
                    @csrf
                    <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm text-white/80 hover:bg-white/10">Cerrar sesión</button>
                </form>
            </aside>
            <div class="px-4 py-6 md:px-8 md:py-8">
                {{ $slot }}
            </div>
        </div>
        @livewireScripts
    </body>
</html>
