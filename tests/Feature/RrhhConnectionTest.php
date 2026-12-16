<?php

namespace Tests\Feature;

use App\Livewire\Admin\RrhhConnection;
use App\Services\Settings\SettingRepository;
use App\Support\RoleName;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class RrhhConnectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_token_is_stored_encrypted(): void
    {
        $admin = $this->userWithRole(RoleName::Administrator);

        Livewire::actingAs($admin)
            ->test(RrhhConnection::class)
            ->set('baseUrl', 'https://rrhh.example.test/api/v1')
            ->set('token', 'token-secreto')
            ->set('timeout', 15)
            ->set('enabled', true)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('•••••••• (sin cambios)');

        $stored = DB::table('settings')->where('key', 'rrhh')->value('value');
        $settings = app(SettingRepository::class)->get('rrhh');

        $this->assertIsString($stored);
        $this->assertStringNotContainsString('token-secreto', $stored);
        $this->assertSame('token-secreto', $settings['token']);
        $this->assertSame('https://rrhh.example.test', $settings['base_url']);
        $this->assertSame(15, $settings['timeout']);
        $this->assertTrue($settings['enabled']);
    }

    public function test_employee_lookup_shows_every_field_returned_by_rrhh(): void
    {
        $admin = $this->userWithRole(RoleName::Administrator);
        Http::fake([
            'https://rrhh.example.test/api/v1/empleados*' => Http::response([
                'data' => [[
                    'id' => '10',
                    'nombre_completo' => 'Ana López',
                    'puesto' => 'Analista',
                    'extension' => '210',
                    'correo' => 'ana@institucion.test',
                    'usuario_ad' => 'alopez',
                ]],
            ]),
        ]);

        Livewire::actingAs($admin)
            ->test(RrhhConnection::class)
            ->set('baseUrl', 'https://rrhh.example.test')
            ->set('token', 'token-secreto')
            ->set('lookup', 'alopez')
            ->call('consult')
            ->assertSee('Ana López')
            ->assertSee('correo')
            ->assertSee('ana@institucion.test')
            ->assertSee('usuario_ad')
            ->assertSee('alopez');
    }

    public function test_probe_reports_a_rejected_token(): void
    {
        $admin = $this->userWithRole(RoleName::Administrator);
        Http::fake([
            'https://rrhh.example.test/*' => Http::response(['message' => 'no'], 401),
        ]);

        Livewire::actingAs($admin)
            ->test(RrhhConnection::class)
            ->set('baseUrl', 'https://rrhh.example.test')
            ->set('token', 'token-secreto')
            ->call('probe')
            ->assertSee('El token fue rechazado');
    }

    public function test_probe_reports_an_unreachable_api(): void
    {
        $admin = $this->userWithRole(RoleName::Administrator);
        Http::fake(function (): void {
            throw new ConnectionException('down');
        });

        Livewire::actingAs($admin)
            ->test(RrhhConnection::class)
            ->set('baseUrl', 'https://rrhh.example.test')
            ->set('token', 'token-secreto')
            ->call('probe')
            ->assertSee('La dirección de la API no responde.');
    }
}
