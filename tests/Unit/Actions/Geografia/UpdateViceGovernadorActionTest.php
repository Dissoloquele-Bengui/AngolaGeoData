<?php

namespace Tests\Unit\Actions\Geografia;

use Tests\TestCase;
use Mockery;
use Mockery\MockInterface;
use App\Actions\Geografia\ViceGovernador\UpdateViceGovernadorAction;
use App\Repositories\Geografia\ViceGovernadorRepository;
use App\DTO\Geografia\ViceGovernador\UpdateViceGovernadorDTO;
use App\Models\ViceGovernador;
use Illuminate\Support\Facades\DB;

/**
 * Testes unitários — UpdateViceGovernadorAction
 *
 * Usa mocks do Repository para testar a lógica sem base de dados.
 * Cobre: fluxo feliz, propagação de excepções, transacção DB.
 */
class UpdateViceGovernadorActionTest extends TestCase
{
    private MockInterface $repositoryMock;
    private UpdateViceGovernadorAction $action;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repositoryMock = Mockery::mock(ViceGovernadorRepository::class);

        $this->action = new UpdateViceGovernadorAction(
            $this->repositoryMock,
        );
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * Os DTOs são `readonly class`: o Mockery não os consegue estender, por
     * isso constrói-se um DTO real com valores por omissão por tipo.
     */
    private function makeDto(string $class, array $overrides = []): object
    {
        $ref  = new \ReflectionClass($class);
        $args = [];

        foreach ($ref->getConstructor()->getParameters() as $param) {
            $name = $param->getName();

            if (array_key_exists($name, $overrides)) {
                $args[$name] = $overrides[$name];
            } elseif ($param->isDefaultValueAvailable()) {
                $args[$name] = $param->getDefaultValue();
            } elseif ($param->allowsNull()) {
                $args[$name] = null;
            } else {
                $args[$name] = match ($param->getType()?->getName()) {
                    'int'   => 1,
                    'float' => 1.0,
                    'bool'  => true,
                    'array' => [],
                    default => 'x',
                };
            }
        }

        return $ref->newInstanceArgs($args);
    }

    /** @test */
    public function actualiza_vice_governador_com_sucesso(): void
    {
        $model = Mockery::mock(ViceGovernador::class)->makePartial();
        $model->id = 1;

        $dto = $this->makeDto(UpdateViceGovernadorDTO::class, ['id' => 1]);

        $this->repositoryMock
            ->shouldReceive('update')
            ->once()
            ->with($dto)
            ->andReturn($model);

        $model->shouldReceive('fresh')->andReturn($model);

        DB::beginTransaction();
        $result = $this->action->execute($dto);
        DB::rollBack();

        $this->assertInstanceOf(ViceGovernador::class, $result);
        $this->assertEquals(1, $result->id);
    }

    /** @test */
    public function propaga_excecao_se_repository_falha(): void
    {
        $this->expectException(\RuntimeException::class);

        $dto = $this->makeDto(UpdateViceGovernadorDTO::class, ['id' => 999]);

        $this->repositoryMock
            ->shouldReceive('update')
            ->once()
            ->andThrow(new \RuntimeException('Registo não encontrado'));

        DB::beginTransaction();
        try {
            $this->action->execute($dto);
        } catch (\RuntimeException $e) {
            DB::rollBack();
            throw $e;
        }
    }

}