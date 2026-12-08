<?php

namespace Tests\Unit\Repositories\Geografia;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Repositories\Geografia\GovernadorRepository;
use App\Models\Governador;
use App\DTO\Geografia\Governador\CreateGovernadorDTO;
use App\DTO\Geografia\Governador\UpdateGovernadorDTO;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Testes unitários — GovernadorRepository
 *
 * Usa SQLite in-memory (phpunit.xml: DB_CONNECTION=sqlite, DB_DATABASE=:memory:).
 * Cobre: findById, findOrFail, create, update, delete, restore, purge.
 */
class GovernadorRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private GovernadorRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new GovernadorRepository();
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
        $model = Governador::factory()->create();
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
        $model  = Governador::factory()->create();
        $result = $this->repository->findOrFail($model->id);
        $this->assertEquals($model->id, $result->id);
    }

    // ── create ────────────────────────────────────────────────────────────────

    /** @test */
    public function create_persiste_registo_na_bd(): void
    {
        $dto = $this->_makeDtoCreate();
        $model = $this->repository->create($dto);

        $this->assertInstanceOf(Governador::class, $model);
        $this->assertDatabaseHas('governadores', ['id' => $model->id]);
    }

    // ── update ────────────────────────────────────────────────────────────────

    /** @test */
    public function update_altera_campos_do_registo(): void
    {
        $model = Governador::factory()->create();
        $dto   = $this->_makeDtoUpdate($model->id);
        $updated = $this->repository->update($dto);

        $this->assertEquals($model->id, $updated->id);
    }

    // ── delete (soft delete) ──────────────────────────────────────────────────

    /** @test */
    public function delete_faz_soft_delete(): void
    {
        $model = Governador::factory()->create();
        $this->repository->delete($model->id);

        $this->assertSoftDeleted('governadores', ['id' => $model->id]);
    }

    // ── restore ───────────────────────────────────────────────────────────────

    /** @test */
    public function restore_recupera_registo_soft_deleted(): void
    {
        $model = Governador::factory()->create();
        $model->delete();

        $this->repository->restore($model->id);

        $this->assertDatabaseHas('governadores', ['id' => $model->id, 'deleted_at' => null]);
    }

    // ── purge (force delete) ──────────────────────────────────────────────────

    /** @test */
    public function purge_elimina_registo_permanentemente(): void
    {
        $model = Governador::factory()->create();
        $model->delete(); // soft first
        $this->repository->purge($model->id);

        $this->assertDatabaseMissing('governadores', ['id' => $model->id]);
    }

    // ── all / paginate ────────────────────────────────────────────────────────

    /** @test */
    public function all_devolve_collection(): void
    {
        Governador::factory()->count(3)->create();
        $result = $this->repository->all();
        $this->assertGreaterThanOrEqual(3, $result->count());
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function _makeDtoCreate(): CreateGovernadorDTO
    {
        return CreateGovernadorDTO::fromValidated([
            'it_id_provincia' => \App\Models\Provincia::factory()->create()->id,
            'vc_nome' => 'teste',
            'dt_data_nomeacao' => '2024-01-01',
            'vc_imagem' => 'teste',
        ]);
    }

    private function _makeDtoUpdate(int $id): UpdateGovernadorDTO
    {
        return UpdateGovernadorDTO::fromValidated($id, [
            'it_id_provincia' => \App\Models\Provincia::factory()->create()->id,
            'vc_nome' => 'actualizado',
            'dt_data_nomeacao' => '2024-06-01',
            'vc_imagem' => 'actualizado',
        ]);
    }
}