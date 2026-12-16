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
                    <a href="{{ route('admin.home') }}" class="rounded-lg px-3 py-2 text-sm hover:bg-white/10 {{ request()->routeIs('admin.home') ? 'bg-white/15' : '' }}">Inicio</a>
                    @canany(['settings.rrhh', 'settings.mail', 'settings.ldap', 'sync.run'])
                        <div class="w-full">
                            <p class="px-3 pt-3 pb-1 text-xs font-semibold tracking-wide text-white/50">Configuración</p>
                            @can('settings.rrhh')
                                <a href="{{ route('admin.settings.rrhh') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-white/10 md:pl-6 {{ request()->routeIs('admin.settings.rrhh') ? 'bg-white/15' : '' }}">API RRHH</a>
                            @endcan
                            @can('settings.mail')
                                <a href="{{ route('admin.settings.mail') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-white/10 md:pl-6 {{ request()->routeIs('admin.settings.mail') ? 'bg-white/15' : '' }}">Correo</a>
                            @endcan
                            @can('settings.ldap')
                                <a href="{{ route('admin.settings.ldap') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-white/10 md:pl-6 {{ request()->routeIs('admin.settings.ldap') ? 'bg-white/15' : '' }}">Active Directory</a>
                            @endcan
                            @can('sync.run')
                                <a href="{{ route('admin.sync') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-white/10 md:pl-6 {{ request()->routeIs('admin.sync') ? 'bg-white/15' : '' }}">Sincronización</a>
                            @endcan
                        </div>
                    @endcanany
                    @can('roles.manage')
                        <a href="{{ route('admin.roles') }}" class="rounded-lg px-3 py-2 text-sm hover:bg-white/10 {{ request()->routeIs('admin.roles') ? 'bg-white/15' : '' }}">Roles</a>
                    @endcan
                    @can('users.manage')
                        <a href="{{ route('admin.users') }}" class="rounded-lg px-3 py-2 text-sm hover:bg-white/10 {{ request()->routeIs('admin.users') ? 'bg-white/15' : '' }}">Usuarios</a>
                    @endcan
                    @can('extensions.view')
                        <a href="{{ route('admin.extensions') }}" class="rounded-lg px-3 py-2 text-sm hover:bg-white/10 {{ request()->routeIs('admin.extensions') ? 'bg-white/15' : '' }}">Extensiones</a>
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
