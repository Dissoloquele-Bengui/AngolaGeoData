<?php

namespace App\Actions\Geografia\ViceGovernador;

use App\DTO\Geografia\ViceGovernador\UpdateViceGovernadorDTO;
use App\Models\ViceGovernador;
use App\Contracts\Geografia\ViceGovernadorRepositoryInterface;
use Illuminate\Support\Facades\DB;

class UpdateViceGovernadorAction
{
    public function __construct(
        private ViceGovernadorRepositoryInterface $repository,
    ) {}

    /**
     * Executa a actualização de Vice-Governador.
     *
     * Regras de payload:
     *   null = campo/array não enviado → não toca
     *   []   = array enviado vazio     → elimina todos os filhos / desassocia todos
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(UpdateViceGovernadorDTO $dto): ViceGovernador
    {


        return DB::transaction(function () use ($dto) {

            // ── Auditoria — utilizador autenticado ───────────────────────
            



// ── Actualizar o pai ─────────────────────────────────────────
            $model = $this->repository->update($dto);








            return $model->fresh();
        });
    }

}