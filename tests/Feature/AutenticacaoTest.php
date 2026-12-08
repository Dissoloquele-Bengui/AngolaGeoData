<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\ActionSeeder;
use Database\Seeders\MenuGroupSeeder;
use Database\Seeders\MenuSeeder;
use Database\Seeders\ModuleSeeder;
use Database\Seeders\RoleMenuPermissionSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * Login, recuperação de password e contas de utilizador do painel.
 * (Substitui os testes de origem do Jetstream, que testavam ecrãs que
 * esta aplicação não tem.)
 */
class AutenticacaoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed([RoleSeeder::class, ActionSeeder::class, UserSeeder::class, ModuleSeeder::class,
                     MenuGroupSeeder::class, MenuSeeder::class, RoleMenuPermissionSeeder::class]);
    }

    private function superAdmin(): User
    {
        return User::where('email', config('seed.super_admin.email'))->firstOrFail();
    }

    public function test_ecra_de_login_abre(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_login_com_credenciais_certas_entra_no_painel(): void
    {
        $this->post('/login', ['email' => config('seed.admin.email'), 'password' => config('seed.admin.password')])
            ->assertRedirect(route('system.dashboard.index'));
        $this->assertAuthenticated();
    }

    public function test_login_com_password_errada_falha(): void
    {
        $this->post('/login', ['email' => config('seed.admin.email'), 'password' => 'errada']);
        $this->assertGuest();
    }

    public function test_nao_ha_registo_publico_nem_ecras_do_jetstream(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', ['name' => 'X', 'email' => 'x@x.ao', 'password' => 'Password123!', 'password_confirmation' => 'Password123!'])
            ->assertNotFound();
        $this->actingAs($this->superAdmin())->get('/user/profile')->assertNotFound();
        $this->assertSame(2, User::count());
    }

    public function test_recuperacao_de_password_completa(): void
    {
        Notification::fake();
        $user = User::where('email', config('seed.admin.email'))->firstOrFail();

        $this->get('/forgot-password')->assertOk();
        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $n) use ($user) {
            $this->get('/reset-password/' . $n->token)->assertOk();

            $this->post('/reset-password', [
                'token' => $n->token,
                'email' => $user->email,
                'password' => 'Nova-Password-123',
                'password_confirmation' => 'Nova-Password-123',
            ])->assertSessionHasNoErrors();

            return true;
        });

        $this->post('/login', ['email' => $user->email, 'password' => 'Nova-Password-123']);
        $this->assertAuthenticated();
    }

    public function test_utilizador_criado_no_painel_consegue_entrar(): void
    {
        // O CRUD preenche vc_name/vc_email/vc_password; o login usa name/email/password.
        $this->actingAs($this->superAdmin())
            ->post(route('sistema.user.store'), [
                'vc_name' => 'Gestora de Dados',
                'vc_email' => 'gestora@exemplo.ao',
                'vc_password' => 'Segredo-123',
                'vc_confirm_password' => 'Segredo-123',
                'en_status' => 'active',
                'it_id_role' => Role::where('vc_name', 'admin')->value('id'),
            ])
            ->assertSessionHasNoErrors();

        auth()->logout();
        $this->post('/login', ['email' => 'gestora@exemplo.ao', 'password' => 'Segredo-123'])
            ->assertRedirect(route('system.dashboard.index'));
        $this->assertAuthenticated();
    }

    public function test_alterar_perfil_e_password_no_painel(): void
    {
        $sa = $this->superAdmin();

        $this->actingAs($sa)->put(route('system.profile.update'), ['name' => 'Nome Novo', 'email' => 'novo@exemplo.ao'])
            ->assertSessionHasNoErrors();
        $this->actingAs($sa->fresh())->put(route('system.profile.password'), [
            'current_password' => config('seed.super_admin.password'),
            'password' => 'Outra-Password-456',
            'password_confirmation' => 'Outra-Password-456',
        ])->assertSessionHasNoErrors();

        $sa = $sa->fresh();
        $this->assertSame('Nome Novo', $sa->vc_name);           // sincronizado
        $this->assertSame('novo@exemplo.ao', $sa->vc_email);

        auth()->logout();
        $this->post('/login', ['email' => 'novo@exemplo.ao', 'password' => 'Outra-Password-456']);
        $this->assertAuthenticated();
    }
}
