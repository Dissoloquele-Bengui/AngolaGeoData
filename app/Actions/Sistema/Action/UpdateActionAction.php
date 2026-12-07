<?php

namespace App\Actions\Sistema\Action;

use App\DTO\Sistema\Action\UpdateActionDTO;
use App\Models\Action;
use App\Repositories\Sistema\ActionRepository;
use Illuminate\Support\Facades\DB;

class UpdateActionAction
{
    public function __construct(
        private ActionRepository $repository,
    ) {}

    /**
     * Executa a actualização de Acção.
     *
     * Regras de payload:
     *   null = campo/array não enviado → não toca
     *   []   = array enviado vazio     → elimina todos os filhos / desassocia todos
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(UpdateActionDTO $dto): Action
    {


        return DB::transaction(function () use ($dto) {

            // ── Auditoria — utilizador autenticado ───────────────────────
            



// ── Actualizar o pai ─────────────────────────────────────────
            $model = $this->repository->update($dto);




            return $model->fresh();
        });
    }

}