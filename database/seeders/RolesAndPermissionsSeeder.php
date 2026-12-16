<?php

namespace Database\Seeders;

use App\Support\PermissionName;
use App\Support\RoleName;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (PermissionName::all() as $permission) {
            Permission::findOrCreate($permission);
        }

        Role::findOrCreate(RoleName::Administrator)
            ->syncPermissions(PermissionName::all());

        Role::findOrCreate(RoleName::Configurator)
            ->syncPermissions([
                PermissionName::SettingsRrhh,
                PermissionName::SettingsMail,
                PermissionName::SettingsLdap,
            ]);

        Role::findOrCreate(RoleName::ExtensionManager)
            ->syncPermissions([
                PermissionName::ExtensionsView,
                PermissionName::ExtensionsOverride,
                PermissionName::SyncRun,
            ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
