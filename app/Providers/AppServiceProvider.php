<?php

namespace App\Providers;

use App\Models\User;
use App\Policies\RolePolicy;
use App\Services\Directory\ActiveDirectoryGateway;
use App\Services\Directory\LdapActiveDirectoryGateway;
use App\Services\Rrhh\HttpRrhhClient;
use App\Services\Rrhh\RrhhClient;
use App\Support\RoleName;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Role;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(RrhhClient::class, HttpRrhhClient::class);
        $this->app->bind(ActiveDirectoryGateway::class, LdapActiveDirectoryGateway::class);
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        Gate::policy(Role::class, RolePolicy::class);

        Gate::before(function (User $user): ?bool {
            return $user->hasRole(RoleName::Administrator) ? true : null;
        });

        RateLimiter::for('directory', function (Request $request): Limit {
            return Limit::perMinute(60)->by($request->ip() ?: 'directory');
        });

        RateLimiter::for('login', function (Request $request): Limit {
            return Limit::perMinute(10)->by($request->ip() ?: 'login');
        });
    }
}
