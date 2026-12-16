<?php

namespace App\Support;

final class PermissionName
{
    public const SettingsRrhh = 'settings.rrhh';

    public const SettingsMail = 'settings.mail';

    public const SettingsLdap = 'settings.ldap';

    public const UsersManage = 'users.manage';

    public const RolesManage = 'roles.manage';

    public const ExtensionsView = 'extensions.view';

    public const ExtensionsOverride = 'extensions.override';

    public const SyncRun = 'sync.run';

    public const AuditView = 'audit.view';

    /**
     * @return list<string>
     */
    public static function all(): array
    {
        return [
            self::SettingsRrhh,
            self::SettingsMail,
            self::SettingsLdap,
            self::UsersManage,
            self::RolesManage,
            self::ExtensionsView,
            self::ExtensionsOverride,
            self::SyncRun,
            self::AuditView,
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            self::SettingsRrhh => 'Configurar API de RRHH',
            self::SettingsMail => 'Configurar correo electrónico',
            self::SettingsLdap => 'Configurar Active Directory',
            self::UsersManage => 'Administrar usuarios',
            self::RolesManage => 'Administrar roles y permisos',
            self::ExtensionsView => 'Ver el directorio interno',
            self::ExtensionsOverride => 'Corregir extensiones',
            self::SyncRun => 'Ejecutar sincronización',
            self::AuditView => 'Ver bitácora',
        ];
    }
}
