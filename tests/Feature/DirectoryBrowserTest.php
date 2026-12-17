<?php

namespace Tests\Feature;

use App\Livewire\DirectoryBrowser;
use App\Models\Employee;
use App\Models\OrganizationalUnit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DirectoryBrowserTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_directory_explains_that_it_is_not_available(): void
    {
        $this->get('/')->assertOk()->assertSee('El directorio todavía no está disponible.');
    }

    public function test_search_shows_name_direction_dependency_position_and_extension(): void
    {
        $direction = OrganizationalUnit::factory()->direccion()->create([
            'name' => 'Dirección General',
        ]);
        $unit = OrganizationalUnit::factory()->create([
            'name' => 'Unidad de Talento',
            'parent_id' => $direction->id,
        ]);
        Employee::factory()->create([
            'full_name' => 'Ana López',
            'position' => 'Analista de personal',
            'organizational_unit_id' => $unit->id,
            'direction_name' => 'Dirección General',
            'dependency_name' => 'Unidad de Talento',
            'extension_api' => '210',
        ]);
        Employee::factory()->inactive()->create([
            'full_name' => 'Persona inactiva',
            'extension_api' => '210',
        ]);

        $this->get('/?q=Ana')
            ->assertOk()
            ->assertSee('Ana López')
            ->assertSee('Analista de personal')
            ->assertSee('Dirección General')
            ->assertSee('Unidad')
            ->assertSee('Unidad de Talento')
            ->assertSee('210')
            ->assertDontSee('Persona inactiva');
    }

    public function test_search_uses_the_local_extension_correction(): void
    {
        Employee::factory()->create([
            'full_name' => 'Ana López',
            'extension_api' => '210',
            'extension_override' => '555',
        ]);

        $this->get('/?q=555')
            ->assertOk()
            ->assertSee('Ana López')
            ->assertSee('555')
            ->assertDontSee('210');
    }

    public function test_organigram_lists_employees_in_the_selected_branch(): void
    {
        $direction = OrganizationalUnit::factory()->direccion()->create(['name' => 'Dirección General']);
        $unit = OrganizationalUnit::factory()->create([
            'name' => 'Unidad de Talento',
            'parent_id' => $direction->id,
        ]);
        Employee::factory()->create([
            'full_name' => 'Ana López',
            'organizational_unit_id' => $unit->id,
        ]);

        Livewire::test(DirectoryBrowser::class)
            ->call('selectUnit', $direction->id)
            ->assertSee('Ana López')
            ->assertSee('Dirección General');
    }

    public function test_home_lists_all_active_employees_without_searching(): void
    {
        Employee::factory()->create(['full_name' => 'Ana López']);
        Employee::factory()->create(['full_name' => 'Bruno Pérez']);
        Employee::factory()->inactive()->create(['full_name' => 'Persona inactiva']);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Nombre', 'Puesto', 'Dirección', 'Dependencia', 'Extensión', 'Ana López', 'Bruno Pérez'])
            ->assertSee('2 personas')
            ->assertDontSee('Persona inactiva');
    }

    public function test_search_filters_the_full_listing(): void
    {
        Employee::factory()->create(['full_name' => 'Ana López']);
        Employee::factory()->create(['full_name' => 'Bruno Pérez']);

        Livewire::test(DirectoryBrowser::class)
            ->set('search', 'Bruno')
            ->assertSee('Bruno Pérez')
            ->assertDontSee('Ana López');
    }
}
