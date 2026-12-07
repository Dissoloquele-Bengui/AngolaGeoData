<?php

namespace App\Actions\Geografia\Comuna;

use App\DTO\Geografia\Comuna\UpdateComunaDTO;
use App\Models\Comuna;
use App\Contracts\Geografia\ComunaRepositoryInterface;
use Illuminate\Support\Facades\DB;

class UpdateComunaAction
{
    public function __construct(
        private ComunaRepositoryInterface $repository,
    ) {}

    /**
     * Executa a actualização de Comuna.
     *
     * Regras de payload:
     *   null = campo/array não enviado → não toca
     *   []   = array enviado vazio     → elimina todos os filhos / desassocia todos
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(UpdateComunaDTO $dto): Comuna
    {


        return DB::transaction(function () use ($dto) {

            // ── Auditoria — utilizador autenticado ───────────────────────
            



// ── Actualizar o pai ─────────────────────────────────────────
            $model = $this->repository->update($dto);








            return $model->fresh();
        });
    }

}