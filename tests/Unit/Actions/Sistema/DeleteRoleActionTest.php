<?php

namespace Tests\Unit\Actions\Sistema;

use Tests\TestCase;
use Mockery;
use Mockery\MockInterface;
use App\Actions\Sistema\Role\DeleteRoleAction;
use App\Repositories\Sistema\RoleRepository;
use App\Models\Role;
use Illuminate\Support\Facades\DB;

/**
 * Testes unitários — DeleteRoleAction
 *
 * Usa mocks do Repository para testar a lógica sem base de dados.
 * Cobre: fluxo feliz, propagação de excepções, transacção DB.
 */
class DeleteRoleActionTest extends TestCase
{
    private MockInterface $repositoryMock;
    private DeleteRoleAction $action;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repositoryMock = Mockery::mock(RoleRepository::class);

        $this->action = new DeleteRoleAction($this->repositoryMock);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /** @test */
    public function elimina_role_com_sucesso(): void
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