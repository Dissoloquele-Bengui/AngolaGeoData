<?php

namespace Tests\Feature;

use App\Models\Provincia;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Comportamentos de que o arranque em Docker depende (docker/entrypoint.sh).
 */
class DeployTest extends TestCase
{
    use RefreshDatabase;

    public function test_seed_inicial_corre_so_numa_base_de_dados_vazia(): void
    {
        $this->artisan('app:seed-inicial')
            ->expectsOutputToContain('a correr o seed inicial')
            ->assertSuccessful();
        $this->assertSame(21, Provincia::count());

        // Edição feita no painel depois do primeiro arranque.
        Provincia::find(11)->update(['vc_capital' => 'EDITADA NO PAINEL']);

        $this->artisan('app:seed-inicial')
            ->expectsOutputToContain('seed ignorado')
            ->assertSuccessful();
        $this->assertSame('EDITADA NO PAINEL', Provincia::find(11)->vc_capital);
    }

    public function test_utilizadores_iniciais_usam_as_credenciais_da_configuracao(): void
    {
        // Com config:cache o env() devolve null fora de config/: o UserSeeder
        // tem de ler config('seed.*') para respeitar o .env em produção.
        config([
            'seed.super_admin.email'    => 'sa@exemplo.ao',
            'seed.super_admin.password' => 'Segredo-SA',
            'seed.admin.email'          => 'admin@exemplo.ao',
            'seed.admin.password'       => 'Segredo-Admin',
        ]);

        $this->artisan('app:seed-inicial')->assertSuccessful();

        $sa = User::where('email', 'sa@exemplo.ao')->firstOrFail();
        $this->assertTrue(Hash::check('Segredo-SA', $sa->password));
        $this->assertTrue(Hash::check('Segredo-Admin', User::where('email', 'admin@exemplo.ao')->firstOrFail()->password));
        $this->assertFalse(User::where('email', 'superadmin@app.com')->exists());
    }
}
