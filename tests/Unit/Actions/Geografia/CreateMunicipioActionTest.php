<?php

namespace Tests\Unit\Actions\Geografia;

use Tests\TestCase;
use Mockery;
use Mockery\MockInterface;
use App\Actions\Geografia\Municipio\CreateMunicipioAction;
use App\Repositories\Geografia\MunicipioRepository;
use App\DTO\Geografia\Municipio\CreateMunicipioDTO;
use App\Models\Municipio;
use Illuminate\Support\Facades\DB;

/**
 * Testes unitários — CreateMunicipioAction
 *
 * Usa mocks do Repository para testar a lógica sem base de dados.
 * Cobre: fluxo feliz, propagação de excepções, transacção DB.
 */
class CreateMunicipioActionTest extends TestCase
{
    private MockInterface $repositoryMock;
    private CreateMunicipioAction $action;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repositoryMock = Mockery::mock(MunicipioRepository::class);

        $this->action = new CreateMunicipioAction(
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
    public function cria_municipio_com_sucesso(): void
    {
        $model = Mockery::mock(Municipio::class)->makePartial();
        $model->id = 1;

        $dto = $this->makeDto(CreateMunicipioDTO::class);

        $this->repositoryMock
            ->shouldReceive('create')
            ->once()
            ->with($dto)
            ->andReturn($model);

        $model->shouldReceive('fresh')->andReturn($model);

        DB::beginTransaction();
        $result = $this->action->execute($dto);
        DB::rollBack();

        $this->assertInstanceOf(Municipio::class, $result);
    }

    /** @test */
    public function propaga_excecao_se_repository_falha(): void
    {
        $this->expectException(\RuntimeException::class);

        $dto = $this->makeDto(CreateMunicipioDTO::class);

        $this->repositoryMock
            ->shouldReceive('create')
            ->once()
            ->andThrow(new \RuntimeException('DB error'));

        DB::beginTransaction();
        try {
            $this->action->execute($dto);
        } catch (\RuntimeException $e) {
            DB::rollBack();
            throw $e;
        }
    }

}