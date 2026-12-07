<?php

namespace App\Actions\Sistema\Module;

use App\DTO\Sistema\Module\UpdateModuleDTO;
use App\Models\Module;
use App\Repositories\Sistema\ModuleRepository;
use Illuminate\Support\Facades\DB;

class UpdateModuleAction
{
    public function __construct(
        private ModuleRepository $repository,
    ) {}

    /**
     * Executa a actualização de Módulo do Sistema.
     *
     * Regras de payload:
     *   null = campo/array não enviado → não toca
     *   []   = array enviado vazio     → elimina todos os filhos / desassocia todos
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(UpdateModuleDTO $dto): Module
    {


        return DB::transaction(function () use ($dto) {

            // ── Auditoria — utilizador autenticado ───────────────────────
            



// ── Actualizar o pai ─────────────────────────────────────────
            $model = $this->repository->update($dto);




            return $model->fresh();
        });
    }

}