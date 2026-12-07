<?php

namespace App\Actions\Geografia\Governador;

use App\DTO\Geografia\Governador\UpdateGovernadorDTO;
use App\Models\Governador;
use App\Contracts\Geografia\GovernadorRepositoryInterface;
use Illuminate\Support\Facades\DB;

class UpdateGovernadorAction
{
    public function __construct(
        private GovernadorRepositoryInterface $repository,
    ) {}

    /**
     * Executa a actualização de Governador.
     *
     * Regras de payload:
     *   null = campo/array não enviado → não toca
     *   []   = array enviado vazio     → elimina todos os filhos / desassocia todos
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(UpdateGovernadorDTO $dto): Governador
    {


        return DB::transaction(function () use ($dto) {

            // ── Auditoria — utilizador autenticado ───────────────────────
            



// ── Actualizar o pai ─────────────────────────────────────────
            $model = $this->repository->update($dto);








            return $model->fresh();
        });
    }

}