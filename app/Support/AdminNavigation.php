<?php

namespace App\Support;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Gate;

final class AdminNavigation
{
    /**
     * Pestañas de la sección Configuración: permiso => [ruta, etiqueta].
     *
     * @return array<string, array{0: string, 1: string}>
     */
    public static function configurationTabs(): array
    {
        return [
            PermissionName::SettingsRrhh => ['admin.settings.rrhh', 'API RRHH'],
            PermissionName::SettingsMail => ['admin.settings.mail', 'Correo'],
            PermissionName::SettingsLdap => ['admin.settings.ldap', 'Active Directory'],
            PermissionName::SyncRun => ['admin.sync', 'Sincronización'],
            PermissionName::UsersManage => ['admin.users', 'Usuarios'],
        ];
    }

    /**
     * Primera pestaña de Configuración a la que el usuario puede entrar.
     */
    public static function configurationUrl(?Authenticatable $user): ?string
    {
        foreach (self::configurationTabs() as $permission => [$route]) {
            if (Gate::forUser($user)->allows($permission)) {
                return route($route);
            }
        }

        return null;
    }

    /**
     * Primera página de administración disponible para el usuario.
     */
    public static function landingUrl(?Authenticatable $user): ?string
    {
        $gate = Gate::forUser($user);

        return self::configurationUrl($user)
            ?? ($gate->allows(PermissionName::RolesManage) ? route('admin.roles') : null)
            ?? ($gate->allows(PermissionName::AuditView) ? route('admin.audit') : null)
            ?? ($gate->allows(PermissionName::ExtensionsView) ? route('admin.extensions') : null);
    }
}
