<?php

namespace Tests\Feature;

use Database\Seeders\AngolaGeoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiPublicaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AngolaGeoDataSeeder::class);
    }

    public function test_estatisticas_reflectem_os_dados_oficiais(): void
    {
        $this->getJson('/api/v1/estatisticas')
            ->assertOk()
            ->assertJsonPath('data.provincias', 21)
            ->assertJsonPath('data.municipios', 326)
            ->assertJsonPath('data.comunas', 378);
    }

    public function test_seeder_e_idempotente(): void
    {
        $this->seed(AngolaGeoDataSeeder::class);

        $this->getJson('/api/v1/estatisticas')
            ->assertJsonPath('data.provincias', 21)
            ->assertJsonPath('data.municipios', 326);
    }

    public function test_lista_provincias_com_pesquisa(): void
    {
        $this->getJson('/api/v1/provincias?q=lunda')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.nome', 'LUNDA-NORTE');
    }

    public function test_detalhe_da_provincia_usa_o_codigo_oficial_e_inclui_governo(): void
    {
        $this->getJson('/api/v1/provincias/11')
            ->assertOk()
            ->assertJsonPath('data.nome', 'LUANDA')
            ->assertJsonPath('data.numero_municipios', 16)
            ->assertJsonPath('data.populacao', 8816297)
            ->assertJsonMissingPath('data.densidade_populacional')
            ->assertJsonPath('data.governador.nome', 'Luís Manuel da Fonseca Nunes')
            ->assertJsonStructure(['data' => ['vice_governadores', 'municipios' => [['id', 'nome']]]]);
    }

    public function test_municipios_de_uma_provincia_e_comunas_de_um_municipio(): void
    {
        $municipios = $this->getJson('/api/v1/provincias/1/municipios')->assertOk()->json('data');
        $this->assertCount(12, $municipios);

        $dande = collect($municipios)->firstWhere('nome', 'DANDE');
        $this->getJson("/api/v1/municipios/{$dande['id']}/comunas")
            ->assertOk()
            ->assertJsonPath('data.*.nome', ['Caxito', 'Mabubas', 'Quicabo']);
    }

    public function test_municipios_paginados_e_filtrados(): void
    {
        $this->getJson('/api/v1/municipios?provincia_id=11&per_page=5')
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('meta.total', 16);
    }

    public function test_pesquisa_global(): void
    {
        $this->getJson('/api/v1/pesquisa?q=kilamba')
            ->assertOk()
            ->assertJsonCount(2, 'data.municipios')
            ->assertJsonPath('data.comunas.0.municipio.provincia.nome', 'LUANDA');

        $this->getJson('/api/v1/pesquisa')->assertStatus(422);
    }

    public function test_recurso_inexistente_devolve_404_em_json(): void
    {
        $this->getJson('/api/v1/provincias/99')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Recurso não encontrado.']);
    }

    public function test_api_de_gestao_exige_autenticacao(): void
    {
        $this->getJson('/api/v1/geografia/provincia/index')->assertUnauthorized();
    }
}
