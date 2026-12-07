<?php

namespace App\Actions\Geografia\Distrito;

use App\DTO\Geografia\Distrito\UpdateDistritoDTO;
use App\Models\Distrito;
use App\Contracts\Geografia\DistritoRepositoryInterface;
use Illuminate\Support\Facades\DB;

class UpdateDistritoAction
{
    public function __construct(
        private DistritoRepositoryInterface $repository,
    ) {}

    /**
     * Executa a actualização de Distrito.
     *
     * Regras de payload:
     *   null = campo/array não enviado → não toca
     *   []   = array enviado vazio     → elimina todos os filhos / desassocia todos
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(UpdateDistritoDTO $dto): Distrito
    {


        return DB::transaction(function () use ($dto) {

            // ── Auditoria — utilizador autenticado ───────────────────────
            



// ── Actualizar o pai ─────────────────────────────────────────
            $model = $this->repository->update($dto);








            return $model->fresh();
        });
    }

}