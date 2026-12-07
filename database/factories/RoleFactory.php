<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Role>
 *
 * Factory para Papel.
 * Gerada automaticamente — ajustar valores de Faker conforme necessário.
 *
 * Uso básico:
 *   Role::factory()->create()
 *   Role::factory(10)->create()
 */
class RoleFactory extends Factory
{
    protected $model = Role::class;

    // ────────────────────────────────────────────────────────────
    // DEFINITION
    // ────────────────────────────────────────────────────────────

    public function definition(): array
    {
        return [
            'vc_name' => $this->faker->name(),
            'tx_description' => $this->faker->optional()->paragraph(),
        ];
    }

}