<?php

namespace Database\Factories;

use App\Models\Governador;
use App\Models\Provincia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Governador>
 *
 * Factory para Governador.
 * Gerada automaticamente — ajustar valores de Faker conforme necessário.
 *
 * Uso básico:
 *   Governador::factory()->create()
 *   Governador::factory(10)->create()
 *   Governador::factory()->for(Provincia::factory())->create()
 */
class GovernadorFactory extends Factory
{
    protected $model = Governador::class;

    // ────────────────────────────────────────────────────────────
    // DEFINITION
    // ────────────────────────────────────────────────────────────

    public function definition(): array
    {
        return [
            // FK: it_id_provincia → Provincia
            'it_id_provincia' => Provincia::factory(),
            'vc_nome' => $this->faker->name(),
            'dt_data_nomeacao' => $this->faker->optional()->dateTimeBetween('-1 year', 'now')?->format('Y-m-d'),
            'vc_imagem' => $this->faker->optional()->word(),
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