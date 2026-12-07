<?php

namespace App\Actions\Geografia\Provincia;

use App\DTO\Geografia\Provincia\UpdateProvinciaDTO;
use App\Models\Provincia;
use App\Contracts\Geografia\ProvinciaRepositoryInterface;
use Illuminate\Support\Facades\DB;

class UpdateProvinciaAction
{
    public function __construct(
        private ProvinciaRepositoryInterface $repository,
    ) {}

    /**
     * Executa a actualização de Província.
     *
     * Regras de payload:
     *   null = campo/array não enviado → não toca
     *   []   = array enviado vazio     → elimina todos os filhos / desassocia todos
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(UpdateProvinciaDTO $dto): Provincia
    {


        return DB::transaction(function () use ($dto) {

            // ── Auditoria — utilizador autenticado ───────────────────────
            



// ── Actualizar o pai ─────────────────────────────────────────
            $model = $this->repository->update($dto);








            return $model->fresh();
        });
    }

}