<?php

namespace App\Actions\Sistema\Module;

use App\DTO\Sistema\Module\CreateModuleDTO;
use App\Models\Module;
use App\Repositories\Sistema\ModuleRepository;
use Illuminate\Support\Facades\DB;

class CreateModuleAction
{
    public function __construct(
        private ModuleRepository $repository,
    ) {}

    /**
     * Executa a criação de Módulo do Sistema.
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(CreateModuleDTO $dto): Module
    {


        return DB::transaction(function () use ($dto) {







            // ── Criar o pai ───────────────────────────────────────────────
            $model = $this->repository->create($dto);







            return $model->fresh();
        });
    }

}