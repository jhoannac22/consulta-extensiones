<nav class="flex gap-6 overflow-x-auto border-b border-slate-200">
    @can('settings.rrhh')
        <a href="{{ route('admin.settings.rrhh') }}" class="border-b-2 px-1 pb-3 text-sm whitespace-nowrap {{ request()->routeIs('admin.settings.rrhh') ? 'border-blue-600 font-medium text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-800' }}">API RRHH</a>
    @endcan
    @can('settings.mail')
        <a href="{{ route('admin.settings.mail') }}" class="border-b-2 px-1 pb-3 text-sm {{ request()->routeIs('admin.settings.mail') ? 'border-blue-600 font-medium text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-800' }}">Correo</a>
    @endcan
    @can('settings.ldap')
        <a href="{{ route('admin.settings.ldap') }}" class="border-b-2 px-1 pb-3 text-sm whitespace-nowrap {{ request()->routeIs('admin.settings.ldap') ? 'border-blue-600 font-medium text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-800' }}">Active Directory</a>
    @endcan
    @can('sync.run')
        <a href="{{ route('admin.sync') }}" class="border-b-2 px-1 pb-3 text-sm {{ request()->routeIs('admin.sync') ? 'border-blue-600 font-medium text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-800' }}">Sincronización</a>
    @endcan
</nav>
