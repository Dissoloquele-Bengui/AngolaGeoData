<?php

namespace Tests\Unit\Repositories\Geografia;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Repositories\Geografia\ProvinciaRepository;
use App\Models\Provincia;
use App\DTO\Geografia\Provincia\CreateProvinciaDTO;
use App\DTO\Geografia\Provincia\UpdateProvinciaDTO;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Testes unitários — ProvinciaRepository
 *
 * Usa SQLite in-memory (phpunit.xml: DB_CONNECTION=sqlite, DB_DATABASE=:memory:).
 * Cobre: findById, findOrFail, create, update, delete, restore, purge.
 */
class ProvinciaRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private ProvinciaRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new ProvinciaRepository();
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
        $model = Provincia::factory()->create();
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
        $model  = Provincia::factory()->create();
        $result = $this->repository->findOrFail($model->id);
        $this->assertEquals($model->id, $result->id);
    }

    // ── create ────────────────────────────────────────────────────────────────

    /** @test */
    public function create_persiste_registo_na_bd(): void
    {
        $dto = $this->_makeDtoCreate();
        $model = $this->repository->create($dto);

        $this->assertInstanceOf(Provincia::class, $model);
        $this->assertDatabaseHas('provincias', ['id' => $model->id]);
    }

    // ── update ────────────────────────────────────────────────────────────────

    /** @test */
    public function update_altera_campos_do_registo(): void
    {
        $model = Provincia::factory()->create();
        $dto   = $this->_makeDtoUpdate($model->id);
        $updated = $this->repository->update($dto);

        $this->assertEquals($model->id, $updated->id);
    }

    // ── delete (soft delete) ──────────────────────────────────────────────────

    /** @test */
    public function delete_faz_soft_delete(): void
    {
        $model = Provincia::factory()->create();
        $this->repository->delete($model->id);

        $this->assertSoftDeleted('provincias', ['id' => $model->id]);
    }

    // ── restore ───────────────────────────────────────────────────────────────

    /** @test */
    public function restore_recupera_registo_soft_deleted(): void
    {
        $model = Provincia::factory()->create();
        $model->delete();

        $this->repository->restore($model->id);

        $this->assertDatabaseHas('provincias', ['id' => $model->id, 'deleted_at' => null]);
    }

    // ── purge (force delete) ──────────────────────────────────────────────────

    /** @test */
    public function purge_elimina_registo_permanentemente(): void
    {
        $model = Provincia::factory()->create();
        $model->delete(); // soft first
        $this->repository->purge($model->id);

        $this->assertDatabaseMissing('provincias', ['id' => $model->id]);
    }

    // ── all / paginate ────────────────────────────────────────────────────────

    /** @test */
    public function all_devolve_collection(): void
    {
        Provincia::factory()->count(3)->create();
        $result = $this->repository->all();
        $this->assertGreaterThanOrEqual(3, $result->count());
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function _makeDtoCreate(): CreateProvinciaDTO
    {
        return CreateProvinciaDTO::fromValidated([
            'it_codigo' => 1,
            'vc_nome' => 'teste',
            'vc_capital' => 'teste',
            'vc_linguas' => 'teste',
            'vc_etnias' => 'teste',
            'vc_extensao' => 'teste',
            'vc_densidade_populacional' => 'teste',
            'dt_data_fundacao' => '2024-01-01',
            'it_numero_municipios' => 1,
        ]);
    }

    private function _makeDtoUpdate(int $id): UpdateProvinciaDTO
    {
        return UpdateProvinciaDTO::fromValidated($id, [
            'it_codigo' => 1,
            'vc_nome' => 'actualizado',
            'vc_capital' => 'actualizado',
            'vc_linguas' => 'actualizado',
            'vc_etnias' => 'actualizado',
            'vc_extensao' => 'actualizado',
            'vc_densidade_populacional' => 'actualizado',
            'dt_data_fundacao' => '2024-06-01',
            'it_numero_municipios' => 1,
        ]);
    }
}