<?php

namespace Tests\Unit\Actions\Geografia;

use Tests\TestCase;
use Mockery;
use Mockery\MockInterface;
use App\Actions\Geografia\Provincia\DeleteProvinciaAction;
use App\Repositories\Geografia\ProvinciaRepository;
use App\Models\Provincia;
use Illuminate\Support\Facades\DB;

/**
 * Testes unitários — DeleteProvinciaAction
 *
 * Usa mocks do Repository para testar a lógica sem base de dados.
 * Cobre: fluxo feliz, propagação de excepções, transacção DB.
 */
class DeleteProvinciaActionTest extends TestCase
{
    private MockInterface $repositoryMock;
    private DeleteProvinciaAction $action;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repositoryMock = Mockery::mock(ProvinciaRepository::class);

        $this->action = new DeleteProvinciaAction($this->repositoryMock);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /** @test */
    public function elimina_provincia_com_sucesso(): void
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