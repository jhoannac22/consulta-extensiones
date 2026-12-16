<?php

namespace Database\Factories;

use App\Enums\OrganizationalUnitType;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'external_id' => fake()->unique()->bothify('EMP-####'),
            'full_name' => fake()->name(),
            'position' => 'Analista',
            'extension_api' => (string) fake()->numberBetween(100, 999),
            'direction_name' => 'Dirección General',
            'dependency_name' => 'Unidad de Talento',
            'dependency_type' => OrganizationalUnitType::Unidad,
            'active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (): array => [
            'active' => false,
        ]);
    }
}
