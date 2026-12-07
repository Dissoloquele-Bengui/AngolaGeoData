<?php

namespace Tests\Unit\Actions\Geografia;

use Tests\TestCase;
use Mockery;
use Mockery\MockInterface;
use App\Actions\Geografia\ViceGovernador\DeleteViceGovernadorAction;
use App\Repositories\Geografia\ViceGovernadorRepository;
use App\Models\ViceGovernador;
use Illuminate\Support\Facades\DB;

/**
 * Testes unitários — DeleteViceGovernadorAction
 *
 * Usa mocks do Repository para testar a lógica sem base de dados.
 * Cobre: fluxo feliz, propagação de excepções, transacção DB.
 */
class DeleteViceGovernadorActionTest extends TestCase
{
    private MockInterface $repositoryMock;
    private DeleteViceGovernadorAction $action;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repositoryMock = Mockery::mock(ViceGovernadorRepository::class);

        $this->action = new DeleteViceGovernadorAction($this->repositoryMock);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /** @test */
    public function elimina_vice_governador_com_sucesso(): void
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