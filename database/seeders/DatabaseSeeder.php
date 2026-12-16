<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\RoleName;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        $administrator = User::query()->firstOrCreate(
            ['email' => 'admin@directorio.local'],
            [
                'name' => 'Administrador',
                'password' => (string) env('ADMIN_INITIAL_PASSWORD', 'password'),
                'auth_source' => 'local',
                'active' => true,
                'email_verified_at' => now(),
            ],
        );

        $administrator->assignRole(RoleName::Administrator);
    }
}
