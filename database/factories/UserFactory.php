<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 *
 * Factory para Utilizador.
 * Gerada automaticamente — ajustar valores de Faker conforme necessário.
 *
 * Estados disponíveis (campos enum):
 *   en_status: active, suspended, pending
 *   ->active()
 *   ->suspended()
 *   ->pending()
 *
 * Uso básico:
 *   User::factory()->create()
 *   User::factory(10)->create()
 *   User::factory()->active()->create()
 *   User::factory()->for(Role::factory())->create()
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    // ────────────────────────────────────────────────────────────
    // DEFINITION
    // ────────────────────────────────────────────────────────────

    public function definition(): array
    {
        static $password;
        return [
            'name'              => fake()->name(),
            'email'             => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'          => $password ??= Hash::make('password'),
            'remember_token'    => Str::random(10),
            'vc_name' => $this->faker->name(),
            'vc_email' => $this->faker->unique()->safeEmail(),
            'vc_password' => $password ??= Hash::make('password'),
            'fp_profile_photo_path' => null,
            'en_status' => $this->faker->randomElement(["active", "suspended", "pending"]),
            // FK: it_id_role → Role
            'it_id_role' => $this->faker->boolean(80)
                ? Role::factory()
                : null,
            // Colunas base do Laravel (name/email/password) — mantidas em
            // sincronia com vc_name/vc_email/vc_password acima, porque o
            // login (Fortify) e o resto da aplicação usam colunas diferentes
            // consoante o ponto de entrada.
            'name'     => $this->faker->name(),
            'email'    => $this->faker->unique()->safeEmail(),
            'password' => $password ??= Hash::make('password'),
        ];
    }

    // ────────────────────────────────────────────────────────────
    // ESTADOS ESPECIAIS — User
    // ────────────────────────────────────────────────────────────

    /**
     * Utilizador com email verificado.
     */
    public function verified(): static
    {
        return $this->state(fn(array $attrs) => [
            'email_verified_at' => now(),
        ]);
    }

    /**
     * Utilizador sem email verificado.
     */
    public function unverified(): static
    {
        return $this->state(fn(array $attrs) => [
            'email_verified_at' => null,
        ]);
    }

    // ────────────────────────────────────────────────────────────
    // ESTADOS — campos enum
    // ────────────────────────────────────────────────────────────

    // ── en_status ────────────────────────────────────────────
    /**
     * Estado: en_status = 'active'
     */
    public function active(): static
    {
        return $this->state(fn(array $attrs) => [
            'en_status' => 'active',
        ]);
    }

    /**
     * Estado: en_status = 'suspended'
     */
    public function suspended(): static
    {
        return $this->state(fn(array $attrs) => [
            'en_status' => 'suspended',
        ]);
    }

    /**
     * Estado: en_status = 'pending'
     */
    public function pending(): static
    {
        return $this->state(fn(array $attrs) => [
            'en_status' => 'pending',
        ]);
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
     * Associar a um Role existente.
     */
    public function forRole(Role $model): static
    {
        return $this->state(fn(array $attrs) => [
            'it_id_role' => $model->id,
        ]);
    }

}