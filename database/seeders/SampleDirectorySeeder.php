<?php

namespace Database\Seeders;

use App\Enums\OrganizationalUnitType;
use App\Models\Employee;
use App\Models\OrganizationalUnit;
use App\Models\SyncRun;
use Illuminate\Database\Seeder;

class SampleDirectorySeeder extends Seeder
{
    public function run(): void
    {
        $direction = OrganizationalUnit::query()->updateOrCreate(
            ['external_id' => 'demo-direccion'],
            [
                'name' => 'Dirección General',
                'type' => OrganizationalUnitType::Direccion,
                'sort_order' => 1,
                'active' => true,
                'synced_at' => now(),
            ],
        );

        $unit = OrganizationalUnit::query()->updateOrCreate(
            ['external_id' => 'demo-unidad'],
            [
                'parent_id' => $direction->id,
                'name' => 'Unidad de Talento Humano',
                'type' => OrganizationalUnitType::Unidad,
                'sort_order' => 1,
                'active' => true,
                'synced_at' => now(),
            ],
        );

        Employee::query()->updateOrCreate(
            ['external_id' => 'demo-ana'],
            [
                'full_name' => 'Ana López Martínez',
                'position' => 'Analista de personal',
                'organizational_unit_id' => $unit->id,
                'extension_api' => '210',
                'direction_name' => 'Dirección General',
                'dependency_name' => 'Unidad de Talento Humano',
                'dependency_type' => OrganizationalUnitType::Unidad,
                'active' => true,
                'synced_at' => now(),
            ],
        );

        SyncRun::query()->create([
            'started_at' => now(),
            'finished_at' => now(),
            'status' => 'success',
            'units_count' => 2,
            'employees_count' => 1,
        ]);
    }
}
