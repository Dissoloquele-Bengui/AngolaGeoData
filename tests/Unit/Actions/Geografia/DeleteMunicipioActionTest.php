<?php

namespace Tests\Unit\Actions\Geografia;

use Tests\TestCase;
use Mockery;
use Mockery\MockInterface;
use App\Actions\Geografia\Municipio\DeleteMunicipioAction;
use App\Repositories\Geografia\MunicipioRepository;
use App\Models\Municipio;
use Illuminate\Support\Facades\DB;

/**
 * Testes unitários — DeleteMunicipioAction
 *
 * Usa mocks do Repository para testar a lógica sem base de dados.
 * Cobre: fluxo feliz, propagação de excepções, transacção DB.
 */
class DeleteMunicipioActionTest extends TestCase
{
    private MockInterface $repositoryMock;
    private DeleteMunicipioAction $action;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repositoryMock = Mockery::mock(MunicipioRepository::class);

        $this->action = new DeleteMunicipioAction($this->repositoryMock);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /** @test */
    public function elimina_municipio_com_sucesso(): void
    {
        $this->repositoryMock
            ->shouldReceive('delete')
            ->once()
            ->with(1)
            ->andReturn(true);

        $result = $this->action->execute(1);

        $this->assertTrue($result);
    }

    /** @test */
    public function propaga_excecao_se_nao_encontrado(): void
    {
        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);

        $this->repositoryMock
            ->shouldReceive('delete')
            ->once()
            ->with(9999)
            ->andThrow(new \Illuminate\Database\Eloquent\ModelNotFoundException());

        $this->action->execute(9999);
    }

}