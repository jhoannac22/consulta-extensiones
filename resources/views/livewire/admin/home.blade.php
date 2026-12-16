<div>
    <h1 class="text-2xl font-semibold text-ink">Administración</h1>
    <p class="mt-2 text-sm text-slate-600">Configure la institución y mantenga el directorio de extensiones.</p>

    @canany(['settings.rrhh', 'settings.mail', 'settings.ldap', 'sync.run'])
        <section class="mt-6">
            <h2 class="text-sm font-semibold tracking-wide text-slate-500">Configuración</h2>
            <div class="mt-3 grid gap-4 sm:grid-cols-2">
                @can('settings.rrhh')
                    <a href="{{ route('admin.settings.rrhh') }}" class="rounded-2xl border border-slate-200 bg-white p-5 hover:border-brand">API RRHH</a>
                @endcan
                @can('settings.mail')
                    <a href="{{ route('admin.settings.mail') }}" class="rounded-2xl border border-slate-200 bg-white p-5 hover:border-brand">Correo</a>
                @endcan
                @can('settings.ldap')
                    <a href="{{ route('admin.settings.ldap') }}" class="rounded-2xl border border-slate-200 bg-white p-5 hover:border-brand">Active Directory</a>
                @endcan
                @can('sync.run')
                    <a href="{{ route('admin.sync') }}" class="rounded-2xl border border-slate-200 bg-white p-5 hover:border-brand">Sincronización</a>
                @endcan
            </div>
        </section>
    @endcanany

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        @can('roles.manage')
            <a href="{{ route('admin.roles') }}" class="rounded-2xl border border-slate-200 bg-white p-5 hover:border-brand">Roles y permisos</a>
        @endcan
        @can('users.manage')
            <a href="{{ route('admin.users') }}" class="rounded-2xl border border-slate-200 bg-white p-5 hover:border-brand">Usuarios</a>
        @endcan
        @can('extensions.view')
            <a href="{{ route('admin.extensions') }}" class="rounded-2xl border border-slate-200 bg-white p-5 hover:border-brand">Extensiones</a>
        @endcan
        @can('audit.view')
            <a href="{{ route('admin.audit') }}" class="rounded-2xl border border-slate-200 bg-white p-5 hover:border-brand">Bitácora</a>
        @endcan
    </div>
</div>
