<?php

namespace Database\Factories;

use App\Models\Distrito;
use App\Models\Municipio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Distrito>
 *
 * Factory para Distrito.
 * Gerada automaticamente — ajustar valores de Faker conforme necessário.
 *
 * Uso básico:
 *   Distrito::factory()->create()
 *   Distrito::factory(10)->create()
 *   Distrito::factory()->for(Municipio::factory())->create()
 */
class DistritoFactory extends Factory
{
    protected $model = Distrito::class;

    // ────────────────────────────────────────────────────────────
    // DEFINITION
    // ────────────────────────────────────────────────────────────

    public function definition(): array
    {
        return [
            // FK: it_id_municipio → Municipio
            'it_id_municipio' => Municipio::factory(),
            'vc_nome' => $this->faker->name(),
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
     * Associar a um Municipio existente.
     */
    public function forMunicipio(Municipio $model): static
    {
        return $this->state(fn(array $attrs) => [
            'it_id_municipio' => $model->id,
        ]);
    }

}