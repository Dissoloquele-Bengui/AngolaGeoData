<?php

namespace Tests\Feature;

use App\Jobs\RunScraperJob;
use App\Models\Governador;
use App\Models\Menu;
use App\Models\Municipio;
use App\Models\Provincia;
use App\Models\Role;
use App\Models\RoleMenuPermission;
use App\Models\ScraperRun;
use App\Models\User;
use App\Services\Auth\PermissionResolver;
use App\Services\Scraper\ScraperService;
use Database\Seeders\ActionSeeder;
use Database\Seeders\AngolaGeoDataSeeder;
use Database\Seeders\MenuGroupSeeder;
use Database\Seeders\MenuSeeder;
use Database\Seeders\ModuleSeeder;
use Database\Seeders\RoleMenuPermissionSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Tests\TestCase;

/**
 * Painel de administração: RBAC (vindo do banco-sol) e recolha de dados (scraper).
 */
class PainelAdminTest extends TestCase
{
    use RefreshDatabase;

    private string $tmp;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RoleSeeder::class, ActionSeeder::class, UserSeeder::class,
            ModuleSeeder::class, MenuGroupSeeder::class, MenuSeeder::class,
            RoleMenuPermissionSeeder::class,
        ]);

        $this->tmp = sys_get_temp_dir() . '/agd_' . uniqid();
        mkdir($this->tmp);
        config(['scraper.data_file' => "{$this->tmp}/angola_municipios.json"]);
    }

    protected function tearDown(): void
    {
        array_map('unlink', glob("{$this->tmp}/*") ?: []);
        @rmdir($this->tmp);
        parent::tearDown();
    }

    private function utilizador(string $papel): User
    {
        return User::where('it_id_role', Role::where('vc_name', $papel)->value('id'))->firstOrFail();
    }

    private function leitorSemPermissoes(): User
    {
        $role = Role::create(['vc_name' => 'leitor']);
        return User::factory()->create(['it_id_role' => $role->id]);
    }

    /** Escreve um "scraper" falso que grava $dados no ficheiro de dados e sai com $codigo. */
    private function scraperFalso(array $dados, int $codigo = 0): void
    {
        $json = var_export(json_encode(['provinces' => $dados], JSON_UNESCAPED_UNICODE), true);
        $destino = var_export(config('scraper.data_file'), true);
        file_put_contents("{$this->tmp}/scraper.py", <<<PY
import sys
print("a recolher...")
if {$codigo} == 0:
    open({$destino}, "w", encoding="utf-8").write({$json})
    print("Scraping concluído.")
sys.exit({$codigo})
PY);
        config(['scraper.script' => "{$this->tmp}/scraper.py"]);
    }

    private function provincia(array $extra = []): array
    {
        return array_merge([
            'it_id_provincia' => 11, 'vc_nome' => 'LUANDA', 'vc_capital' => 'INGOMBOTA',
            'vc_linguas' => 'Português', 'vc_etnias' => 'Ambundu', 'vc_extensao' => '18.826 km²',
            'vc_densidade_populacional' => '00', 'vc_data_fundacao_provincia' => '25-01-1576',
            'vc_governador' => ['vc_nome' => 'Governador A', 'vc_data_nomeacao' => '31/10/2024', 'vc_imagem' => 'https://exemplo/a.jpg'],
            'vc_vice_governadores' => [['vc_nome' => 'Vice A', 'vc_setor' => 'Sector', 'vc_data_nomeacao' => '11/10/2022', 'vc_imagem' => '']],
            'municipalities' => [[
                'vc_nome' => 'BELAS', 'vc_comunas' => ['Benfica', 'Ramiros'], 'vc_distritos' => [],
                'vc_data_fundacao' => '', 'vc_administrador' => 'Administrador A',
            ]],
        ], $extra);
    }

    // ── RBAC ────────────────────────────────────────────────────────────

    public function test_super_admin_acede_aos_ecras_de_rbac(): void
    {
        $sa = $this->utilizador('super-admin');
        foreach (['role', 'action', 'module', 'group', 'menu'] as $r) {
            $this->actingAs($sa)->get(route("sistema.{$r}.index"))->assertOk();
        }
    }

    public function test_admin_gere_dados_nacionais_mas_nao_o_rbac(): void
    {
        $admin = $this->utilizador('admin');

        $this->actingAs($admin)->get(route('geografia.provincia.index'))->assertOk();
        $this->actingAs($admin)->get(route('geografia.scraper.index'))->assertOk();
        foreach (['role', 'action', 'module', 'group', 'menu'] as $r) {
            $this->actingAs($admin)->get(route("sistema.{$r}.index"))->assertForbidden();
        }
    }

    public function test_matriz_do_papel_sincroniza_permissoes_e_limpa_a_cache(): void
    {
        $sa = $this->utilizador('super-admin');
        $admin = Role::where('vc_name', 'admin')->first();
        $menu = Menu::where('vc_route_name', 'geografia.provincia.index')->value('id');
        $read = \App\Models\Action::where('vc_name', 'read')->value('id');

        $this->assertTrue(PermissionResolver::allows($this->utilizador('admin'), 'geografia.provincia.read'));

        // Grava a matriz só com "ler províncias".
        $this->actingAs($sa)
            ->post(route('sistema.role.update', $admin->id), [
                'vc_name' => 'admin',
                'role_menu_permissions' => [$menu => [$read => '1']],
            ])
            ->assertRedirect();

        $this->assertSame(1, RoleMenuPermission::where('it_id_role', $admin->id)->count());
        $adminUser = $this->utilizador('admin');
        $this->assertTrue(PermissionResolver::allows($adminUser, 'geografia.provincia.read'));
        $this->assertFalse(PermissionResolver::allows($adminUser, 'geografia.provincia.delete'));
        $this->assertFalse(PermissionResolver::allows($adminUser, 'geografia.municipio.read'));
    }

    // ── Recolha de dados (scraper) ──────────────────────────────────────

    public function test_sem_permissao_nao_ve_nem_corre_o_scraper(): void
    {
        $leitor = $this->leitorSemPermissoes();

        $this->actingAs($leitor)->get(route('geografia.scraper.index'))->assertForbidden();
        $this->actingAs($leitor)->post(route('geografia.scraper.store'))->assertForbidden();
        $this->assertSame(0, ScraperRun::count());
    }

    public function test_iniciar_poe_o_job_na_fila_e_recusa_segunda_execucao(): void
    {
        Bus::fake();
        $admin = $this->utilizador('admin');

        $this->actingAs($admin)
            ->post(route('geografia.scraper.store'), ['bl_importar' => '1'])
            ->assertRedirect(route('geografia.scraper.show', 1));

        $run = ScraperRun::firstOrFail();
        $this->assertSame(ScraperRun::PENDENTE, $run->en_status);
        $this->assertTrue($run->bl_importar);
        $this->assertSame($admin->id, $run->it_id_user);
        Bus::assertDispatched(RunScraperJob::class, fn ($job) => $job->runId === $run->id);

        $this->actingAs($admin)
            ->post(route('geografia.scraper.store'))
            ->assertSessionHas('toast_error');
        $this->assertSame(1, ScraperRun::count());
    }

    public function test_execucao_com_sucesso_grava_resumo_e_importa(): void
    {
        $this->scraperFalso([$this->provincia()]);
        $run = ScraperRun::create(['en_status' => ScraperRun::PENDENTE, 'bl_importar' => true]);

        $run = app(ScraperService::class)->executar($run);

        $this->assertSame(ScraperRun::SUCESSO, $run->en_status, (string) $run->lt_output);
        $this->assertSame(0, $run->it_exit_code);
        $this->assertSame(['provincias' => 1, 'municipios' => 1, 'comunas' => 2, 'distritos' => 0], $run->js_resumo);
        $this->assertStringContainsString('a recolher...', $run->lt_output);
        $this->assertNotNull($run->ts_imported_at);
        $this->assertSame('LUANDA', Provincia::find(11)?->vc_nome);
        $this->assertSame(2, Municipio::where('vc_nome', 'BELAS')->first()->it_numero_comunas);
    }

    public function test_execucao_que_falha_fica_registada_e_nao_importa(): void
    {
        $this->scraperFalso([], 3);
        $run = ScraperRun::create(['en_status' => ScraperRun::PENDENTE, 'bl_importar' => true]);

        $run = app(ScraperService::class)->executar($run);

        $this->assertSame(ScraperRun::FALHOU, $run->en_status);
        $this->assertSame(3, $run->it_exit_code);
        $this->assertNull($run->ts_imported_at);
        $this->assertSame(0, Provincia::count());
    }

    public function test_pagina_da_execucao_e_estado_em_json(): void
    {
        $admin = $this->utilizador('admin');
        $run = ScraperRun::create(['en_status' => ScraperRun::EM_CURSO, 'lt_output' => 'linha 1', 'ts_started_at' => now()]);

        $this->actingAs($admin)->get(route('geografia.scraper.show', $run->id))->assertOk()->assertSee('linha 1');
        $this->actingAs($admin)->getJson(route('geografia.scraper.status', $run->id))
            ->assertOk()
            ->assertJson(['en_status' => 'running', 'terminou' => false, 'lt_output' => 'linha 1']);
    }

    // ── Importação (AngolaGeoDataSeeder) ────────────────────────────────

    public function test_importacao_nao_apaga_valores_quando_a_fonte_vem_vazia_e_substitui_o_governador(): void
    {
        file_put_contents(config('scraper.data_file'), json_encode(['provinces' => [$this->provincia()]]));
        $this->seed(AngolaGeoDataSeeder::class);

        // Nova recolha: a fonte deixou de publicar o administrador e a área,
        // e mudou o governador.
        $nova = $this->provincia([
            'vc_extensao' => '00 km²',
            'vc_densidade_populacional' => '8 816 297',
            'vc_governador' => ['vc_nome' => 'Governador B', 'vc_data_nomeacao' => '17/12/2024', 'vc_imagem' => ''],
            'municipalities' => [[
                'vc_nome' => 'BELAS', 'vc_comunas' => ['Benfica', 'Ramiros'], 'vc_distritos' => [],
                'vc_data_fundacao' => '', 'vc_administrador' => '',
            ]],
        ]);
        file_put_contents(config('scraper.data_file'), json_encode(['provinces' => [$nova]]));
        $this->seed(AngolaGeoDataSeeder::class);

        $this->assertSame('18.826 km²', Provincia::find(11)->vc_extensao);
        $this->assertSame(8816297, Provincia::find(11)->it_populacao);
        $this->assertSame('Administrador A', Municipio::where('vc_nome', 'BELAS')->first()->vc_administrador);

        $governadores = Governador::where('it_id_provincia', 11)->get();
        $this->assertCount(1, $governadores);
        $this->assertSame('Governador B', $governadores->first()->vc_nome);
        $this->assertNull($governadores->first()->vc_imagem, 'a imagem do governador anterior não pode ficar');
        $this->assertSame(1, Governador::withTrashed()->where('it_id_provincia', 11)->count());
    }

    // ── API de gestão: reciclagem ───────────────────────────────────────

    public function test_api_de_gestao_elimina_lista_eliminados_e_restaura(): void
    {
        $admin = $this->utilizador('admin');
        $provincia = Provincia::create(['id' => 11, 'it_codigo' => 11, 'vc_nome' => 'LUANDA']);
        $municipio = Municipio::create(['it_id_provincia' => 11, 'vc_nome' => 'BELAS']);

        $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/v1/geografia/municipio/destroy/{$municipio->id}")->assertOk();
        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/geografia/municipio/trashed')
            ->assertOk()
            ->assertJsonPath('data.data.0.vc_nome', 'BELAS');
        $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/geografia/municipio/restore/{$municipio->id}")->assertOk();
        $this->assertNull($municipio->fresh()->deleted_at);

        // O admin não tem force_delete: eliminar permanentemente é recusado.
        $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/v1/geografia/municipio/purge/{$municipio->id}")->assertForbidden();
    }

    public function test_api_de_gestao_nao_expoe_a_mensagem_interna_do_erro_em_producao(): void
    {
        config(['app.debug' => false]);
        $sa = $this->utilizador('super-admin');

        $this->actingAs($sa, 'sanctum')
            ->postJson('/api/v1/geografia/municipio/restore/999')
            ->assertJsonPath('error', null);
    }
}
