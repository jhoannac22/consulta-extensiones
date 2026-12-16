<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $title ?? 'Administración' }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="min-h-screen bg-surface text-slate-900 antialiased">
        <div class="md:grid md:min-h-screen md:grid-cols-[16.5rem_1fr]">
            <aside class="flex flex-col bg-gradient-to-b from-ink to-[#0b1a2f] text-white md:sticky md:top-0 md:h-screen">
                <div class="px-5 py-6">
                    <a href="{{ route('directory') }}" class="block text-base font-semibold tracking-wide">Directorio</a>
                    <p class="mt-0.5 text-xs text-white/60">Administración</p>
                </div>
                <nav class="flex flex-wrap gap-1 px-3 pb-4 md:flex-1 md:flex-col md:flex-nowrap" aria-label="Administración">
                    @php($configurationUrl = \App\Support\AdminNavigation::configurationUrl(auth()->user()))
                    @if ($configurationUrl)
                        <a href="{{ $configurationUrl }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.settings.*', 'admin.sync', 'admin.users') ? 'bg-white/15 text-white shadow-sm' : 'text-white/75 hover:bg-white/10 hover:text-white' }}" @if(request()->routeIs('admin.settings.*', 'admin.sync', 'admin.users')) aria-current="page" @endif><svg class="size-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/></svg>Configuración</a>
                    @endif
                    @can('roles.manage')
                        <a href="{{ route('admin.roles') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.roles') ? 'bg-white/15 text-white shadow-sm' : 'text-white/75 hover:bg-white/10 hover:text-white' }}" @if(request()->routeIs('admin.roles')) aria-current="page" @endif><svg class="size-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>Roles y Permisos</a>
                    @endcan
                    @can('audit.view')
                        <a href="{{ route('admin.audit') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.audit') ? 'bg-white/15 text-white shadow-sm' : 'text-white/75 hover:bg-white/10 hover:text-white' }}" @if(request()->routeIs('admin.audit')) aria-current="page" @endif><svg class="size-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg>Bitácora</a>
                    @endcan
                </nav>
                <form method="POST" action="{{ route('admin.logout') }}" class="border-t border-white/10 px-3 py-4">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm text-white/75 hover:bg-white/10 hover:text-white"><svg class="size-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>Cerrar sesión</button>
                </form>
            </aside>
            <div class="min-w-0 px-4 py-6 md:px-10 md:py-10">
                {{ $slot }}
            </div>
        </div>
        @livewireScripts
    </body>
</html>
