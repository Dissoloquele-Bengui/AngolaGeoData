<?php

namespace Tests\Feature;

use App\Support\DocumentacaoApi;
use Database\Seeders\AngolaGeoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(AngolaGeoDataSeeder::class);
    }

    public function test_pagina_inicial_mostra_o_projecto_e_os_numeros_reais(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('A API aberta dos dados de Angola')
            ->assertSeeInOrder(['21', 'províncias', '326', 'municípios', '378', 'comunas'])
            ->assertSee('Luís Manuel da Fonseca Nunes')   // governador de Luanda, da BD
            ->assertSee('"populacao": 8816297');          // exemplo real da API
    }

    public function test_documentacao_mostra_os_endpoints_com_exemplos_reais(): void
    {
        $resposta = $this->get('/docs')->assertOk();

        foreach (DocumentacaoApi::grupos() as $grupo) {
            foreach ($grupo['endpoints'] as [, $caminho]) {
                $ancora = 'ep-' . trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($caminho)), '-');
                $resposta->assertSee('id="' . $ancora . '"', false);
            }
        }
        $resposta->assertSee('"nome": "LUANDA"')
                 ->assertSee('"total": 12');              // municípios do Bengo, paginados
    }

    public function test_cada_endpoint_publico_da_api_esta_documentado(): void
    {
        $documentados = collect(DocumentacaoApi::grupos())
            ->flatMap(fn ($g) => array_column($g['endpoints'], 1))
            ->map(fn ($c) => 'api/v1' . $c);

        $rotas = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($r) => str_starts_with((string) $r->getName(), 'api.publico.'))
            ->map(fn ($r) => $r->uri());

        $this->assertEqualsCanonicalizing($rotas->values()->all(), $documentados->values()->all());
    }

    public function test_os_links_do_site_continuam_a_funcionar_depois_dos_pedidos_internos(): void
    {
        // A documentação faz pedidos internos à API; o pedido original tem de
        // ser reposto (senão os route() da página apontariam para a API).
        $this->get('/docs')
            ->assertOk()
            ->assertSee('aria-current="page"', false)
            ->assertSee(route('site.home'), false);
    }
}
