<?php

namespace Tests\Unit\Repositories\Geografia;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Repositories\Geografia\ComunaRepository;
use App\Models\Comuna;
use App\DTO\Geografia\Comuna\CreateComunaDTO;
use App\DTO\Geografia\Comuna\UpdateComunaDTO;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Testes unitários — ComunaRepository
 *
 * Usa SQLite in-memory (phpunit.xml: DB_CONNECTION=sqlite, DB_DATABASE=:memory:).
 * Cobre: findById, findOrFail, create, update, delete, restore, purge.
 */
class ComunaRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private ComunaRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new ComunaRepository();
    }

    // ── findById ──────────────────────────────────────────────────────────────

    /** @test */
    public function find_by_id_devolve_null_se_nao_existir(): void
    {
        $result = $this->repository->findById(9999);
        $this->assertNull($result);
    }

    /** @test */
    public function find_by_id_devolve_modelo_se_existir(): void
    {
        $model = Comuna::factory()->create();
        $result = $this->repository->findById($model->id);
        $this->assertNotNull($result);
        $this->assertEquals($model->id, $result->id);
    }

    // ── findOrFail ────────────────────────────────────────────────────────────

    /** @test */
    public function find_or_fail_lanca_excecao_se_nao_existir(): void
    {
        $this->expectException(ModelNotFoundException::class);
        $this->repository->findOrFail(9999);
    }

    /** @test */
    public function find_or_fail_devolve_modelo_se_existir(): void
    {
        $model  = Comuna::factory()->create();
        $result = $this->repository->findOrFail($model->id);
        $this->assertEquals($model->id, $result->id);
    }

    // ── create ────────────────────────────────────────────────────────────────

    /** @test */
    public function create_persiste_registo_na_bd(): void
    {
        $dto = $this->_makeDtoCreate();
        $model = $this->repository->create($dto);

        $this->assertInstanceOf(Comuna::class, $model);
        $this->assertDatabaseHas('comunas', ['id' => $model->id]);
    }

    // ── update ────────────────────────────────────────────────────────────────

    /** @test */
    public function update_altera_campos_do_registo(): void
    {
        $model = Comuna::factory()->create();
        $dto   = $this->_makeDtoUpdate($model->id);
        $updated = $this->repository->update($dto);

        $this->assertEquals($model->id, $updated->id);
    }

    // ── delete (soft delete) ──────────────────────────────────────────────────

    /** @test */
    public function delete_faz_soft_delete(): void
    {
        $model = Comuna::factory()->create();
        $this->repository->delete($model->id);

        $this->assertSoftDeleted('comunas', ['id' => $model->id]);
    }

    // ── restore ───────────────────────────────────────────────────────────────

    /** @test */
    public function restore_recupera_registo_soft_deleted(): void
    {
        $model = Comuna::factory()->create();
        $model->delete();

        $this->repository->restore($model->id);

        $this->assertDatabaseHas('comunas', ['id' => $model->id, 'deleted_at' => null]);
    }

    // ── purge (force delete) ──────────────────────────────────────────────────

    /** @test */
    public function purge_elimina_registo_permanentemente(): void
    {
        $model = Comuna::factory()->create();
        $model->delete(); // soft first
        $this->repository->purge($model->id);

        $this->assertDatabaseMissing('comunas', ['id' => $model->id]);
    }

    // ── all / paginate ────────────────────────────────────────────────────────

    /** @test */
    public function all_devolve_collection(): void
    {
        Comuna::factory()->count(3)->create();
        $result = $this->repository->all();
        $this->assertGreaterThanOrEqual(3, $result->count());
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function _makeDtoCreate(): CreateComunaDTO
    {
        return CreateComunaDTO::fromValidated([
            'it_id_municipio' => \App\Models\Municipio::factory()->create()->id,
            'vc_nome' => 'teste',
        ]);
    }

    private function _makeDtoUpdate(int $id): UpdateComunaDTO
    {
        return UpdateComunaDTO::fromValidated($id, [
            'it_id_municipio' => \App\Models\Municipio::factory()->create()->id,
            'vc_nome' => 'actualizado',
        ]);
    }
}