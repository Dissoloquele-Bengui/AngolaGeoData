<?php

namespace Database\Factories;

use App\Models\Municipio;
use App\Models\Provincia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Municipio>
 *
 * Factory para Município.
 * Gerada automaticamente — ajustar valores de Faker conforme necessário.
 *
 * Uso básico:
 *   Municipio::factory()->create()
 *   Municipio::factory(10)->create()
 *   Municipio::factory()->for(Provincia::factory())->create()
 */
class MunicipioFactory extends Factory
{
    protected $model = Municipio::class;

    // ────────────────────────────────────────────────────────────
    // DEFINITION
    // ────────────────────────────────────────────────────────────

    public function definition(): array
    {
        return [
            // FK: it_id_provincia → Provincia
            'it_id_provincia' => Provincia::factory(),
            'vc_nome' => $this->faker->name(),
            'vc_administrador' => $this->faker->optional()->word(),
            'dt_data_fundacao' => $this->faker->optional()->dateTimeBetween('-1 year', 'now')?->format('Y-m-d'),
            'it_numero_comunas' => $this->faker->optional()->numberBetween(1, 999),
            'it_numero_distritos' => $this->faker->optional()->numberBetween(1, 999),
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

    // ────────────────────────────────────────────────────────────
    // ESTADOS — relações belongsTo
    // ────────────────────────────────────────────────────────────

    /**
     * Associar a um Provincia existente.
     */
    public function forProvincia(Provincia $model): static
    {
        return $this->state(fn(array $attrs) => [
            'it_id_provincia' => $model->id,
        ]);
    }

}