<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Directory\ActiveDirectoryGateway;
use App\Services\Settings\SettingRepository;
use App\Support\RoleName;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_administration_and_can_open_the_directory(): void
    {
        $this->get('/')->assertOk();
        $this->get(route('admin.home'))->assertRedirect(route('login'));
    }

    public function test_sidebar_shows_only_configuration_roles_and_audit_and_tabs_group_settings(): void
    {
        $admin = $this->userWithRole(RoleName::Administrator);

        $this->actingAs($admin)
            ->get(route('admin.settings.mail'))
            ->assertOk()
            ->assertSeeInOrder(['Configuración', 'Roles y Permisos', 'Bitácora'])
            ->assertSeeInOrder(['API RRHH', 'Correo', 'Active Directory', 'Sincronización', 'Usuarios'])
            ->assertDontSee('>Inicio<', false)
            ->assertDontSee('>Extensiones<', false);

        $manager = $this->userWithRole(RoleName::ExtensionManager);

        $this->actingAs($manager)
            ->get(route('admin.sync'))
            ->assertOk()
            ->assertSee('Sincronización')
            ->assertDontSee('API RRHH');
    }

    public function test_admin_root_redirects_to_first_available_section(): void
    {
        $admin = $this->userWithRole(RoleName::Administrator);

        $this->actingAs($admin)->get(route('admin.home'))->assertRedirect(route('admin.settings.rrhh'));
    }

    public function test_extension_manager_cannot_open_configuration_or_roles(): void
    {
        $user = $this->userWithRole(RoleName::ExtensionManager);

        $this->actingAs($user)->get(route('admin.settings.rrhh'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.roles'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.extensions'))->assertOk();
        $this->actingAs($user)->get(route('admin.sync'))->assertOk();
    }

    public function test_configurator_cannot_manage_users(): void
    {
        $user = $this->userWithRole(RoleName::Configurator);

        $this->actingAs($user)->get(route('admin.settings.mail'))->assertOk();
        $this->actingAs($user)->get(route('admin.users'))->assertForbidden();
    }

    public function test_local_administrator_can_sign_in(): void
    {
        $this->userWithRole(RoleName::Administrator);
        $admin = User::factory()->create([
            'email' => 'admin@directorio.local',
            'password' => 'password',
        ]);
        $admin->assignRole(RoleName::Administrator);

        $this->post(route('login.store'), [
            'username' => 'admin@directorio.local',
            'password' => 'password',
        ])->assertRedirect(route('admin.home'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_active_directory_login_requires_a_provisioned_user(): void
    {
        $this->userWithRole(RoleName::Administrator);
        app(SettingRepository::class)->put('ldap', $this->ldapConfig());

        $this->mock(ActiveDirectoryGateway::class, function ($mock): void {
            $mock->shouldReceive('authenticate')->once()->andReturn(true);
        });

        $this->post(route('login.store'), [
            'username' => 'jdoe',
            'password' => 'secreta',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_provisioned_active_directory_user_can_sign_in(): void
    {
        $user = $this->userWithRole(RoleName::Configurator);
        $user->update([
            'auth_source' => 'ad',
            'ad_username' => 'jdoe',
            'password' => null,
        ]);
        app(SettingRepository::class)->put('ldap', $this->ldapConfig());

        $this->mock(ActiveDirectoryGateway::class, function ($mock): void {
            $mock->shouldReceive('authenticate')->once()->withArgs(function (array $config, string $username): bool {
                return $username === 'jdoe' && ($config['host'] ?? null) === 'ad.institucion.local';
            })->andReturn(true);
        });

        $this->post(route('login.store'), [
            'username' => 'jdoe',
            'password' => 'secreta',
        ])->assertRedirect(route('admin.home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_local_login_still_works_when_active_directory_is_unreachable(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@directorio.local',
            'password' => 'password',
        ]);
        app(SettingRepository::class)->put('ldap', $this->ldapConfig());

        $this->mock(ActiveDirectoryGateway::class, function ($mock): void {
            $mock->shouldReceive('authenticate')->once()->andThrow(new RuntimeException('down'));
        });

        $this->post(route('login.store'), [
            'username' => 'admin@directorio.local',
            'password' => 'password',
        ])->assertRedirect(route('admin.home'));

        $this->assertAuthenticatedAs($admin);
    }

    /**
     * @return array<string, mixed>
     */
    private function ldapConfig(): array
    {
        return [
            'enabled' => true,
            'host' => 'ad.institucion.local',
            'port' => 389,
            'tls' => false,
            'base_dn' => 'dc=institucion,dc=local',
            'bind_username' => 'cn=lector,dc=institucion,dc=local',
            'bind_password' => 'clave',
            'user_filter' => '(sAMAccountName={username})',
        ];
    }
}
