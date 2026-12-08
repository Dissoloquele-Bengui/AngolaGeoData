<?php

namespace Database\Factories;

use App\Models\Provincia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Provincia>
 *
 * Factory para Província.
 * Gerada automaticamente — ajustar valores de Faker conforme necessário.
 *
 * Uso básico:
 *   Provincia::factory()->create()
 *   Provincia::factory(10)->create()
 */
class ProvinciaFactory extends Factory
{
    protected $model = Provincia::class;

    // ────────────────────────────────────────────────────────────
    // DEFINITION
    // ────────────────────────────────────────────────────────────

    public function definition(): array
    {
        return [
            'it_codigo' => $this->faker->numberBetween(1, 999),
            'vc_nome' => $this->faker->name(),
            'vc_capital' => $this->faker->optional()->word(),
            'vc_linguas' => $this->faker->optional()->word(),
            'vc_etnias' => $this->faker->optional()->word(),
            'vc_extensao' => $this->faker->optional()->word(),
            'it_populacao' => $this->faker->optional()->numberBetween(1, 999),
            'dt_data_fundacao' => $this->faker->optional()->dateTimeBetween('-1 year', 'now')?->format('Y-m-d'),
            'it_numero_municipios' => $this->faker->optional()->numberBetween(1, 999),
        ];
    }

    // ────────────────────────────────────────────────────────────
    // SOFT DELETE
    // ────────────────────────────────────────────────────────────

    /**
     * Registo no lixo (soft deleted).
     */
    public function trashed(): static
    {
        return $this->state(fn(array $attrs) => [
            'deleted_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ]);
    }

}