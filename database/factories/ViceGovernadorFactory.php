<?php

namespace Database\Factories;

use App\Models\ViceGovernador;
use App\Models\Provincia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ViceGovernador>
 *
 * Factory para Vice-Governador.
 * Gerada automaticamente — ajustar valores de Faker conforme necessário.
 *
 * Uso básico:
 *   ViceGovernador::factory()->create()
 *   ViceGovernador::factory(10)->create()
 *   ViceGovernador::factory()->for(Provincia::factory())->create()
 */
class ViceGovernadorFactory extends Factory
{
    protected $model = ViceGovernador::class;

    // ────────────────────────────────────────────────────────────
    // DEFINITION
    // ────────────────────────────────────────────────────────────

    public function definition(): array
    {
        return [
            // FK: it_id_provincia → Provincia
            'it_id_provincia' => Provincia::factory(),
            'vc_nome' => $this->faker->name(),
            'vc_setor' => $this->faker->optional()->word(),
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