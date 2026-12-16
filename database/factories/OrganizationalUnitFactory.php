<?php

namespace Database\Factories;

use App\Enums\OrganizationalUnitType;
use App\Models\OrganizationalUnit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrganizationalUnit>
 */
class OrganizationalUnitFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'external_id' => fake()->unique()->bothify('OU-####'),
            'name' => fake()->company(),
            'type' => OrganizationalUnitType::Unidad,
            'sort_order' => 0,
            'active' => true,
        ];
    }

    public function direccion(): static
    {
        return $this->state(fn (): array => [
            'type' => OrganizationalUnitType::Direccion,
        ]);
    }
}
