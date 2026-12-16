<?php

namespace Tests\Feature;

use App\Livewire\Admin\ExtensionManager;
use App\Models\Employee;
use App\Services\Rrhh\SyncDirectory;
use App\Services\Settings\SettingRepository;
use App\Support\RoleName;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class ExtensionOverrideTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_correct_an_extension_and_restore_the_api_value(): void
    {
        $manager = $this->userWithRole(RoleName::ExtensionManager);
        $employee = Employee::factory()->create([
            'full_name' => 'Ana López',
            'extension_api' => '210',
        ]);

        Livewire::actingAs($manager)
            ->test(ExtensionManager::class)
            ->call('select', $employee->id)
            ->set('override', '555')
            ->call('saveOverride')
            ->assertHasNoErrors();

        $this->assertSame('555', $employee->refresh()->extension_override);

        app(SettingRepository::class)->put('rrhh', [
            'base_url' => 'https://rrhh.test',
            'token' => 'token-de-prueba',
        ]);
        Http::fake([
            'https://rrhh.test/api/v1/organigrama*' => Http::response([]),
            'https://rrhh.test/api/v1/empleados*' => Http::response([[
                'id' => $employee->external_id,
                'nombre_completo' => 'Ana López',
                'puesto' => 'Analista',
                'extension' => '211',
                'unidad_id' => null,
                'activo' => true,
            ]]),
        ]);

        $result = app(SyncDirectory::class)->handle();

        $this->assertTrue($result->successful);
        $employee->refresh();
        $this->assertSame('211', $employee->extension_api);
        $this->assertSame('555', $employee->extension_override);

        Livewire::actingAs($manager)
            ->test(ExtensionManager::class)
            ->call('select', $employee->id)
            ->call('restore');

        $this->assertNull($employee->refresh()->extension_override);
        $this->assertSame('211', $employee->displayExtension());
    }
}
