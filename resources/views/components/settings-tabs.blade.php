<nav class="flex gap-6 overflow-x-auto border-b border-slate-200">
    @foreach (\App\Support\AdminNavigation::configurationTabs() as $permission => [$route, $label])
        @can($permission)
            <a href="{{ route($route) }}" class="border-b-2 px-1 pb-3 text-sm whitespace-nowrap {{ request()->routeIs($route) ? 'border-blue-600 font-medium text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-800' }}">{{ $label }}</a>
        @endcan
    @endforeach
</nav>
