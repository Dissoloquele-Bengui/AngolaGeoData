<?php

namespace App\Actions\Sistema\Action;

use App\DTO\Sistema\Action\CreateActionDTO;
use App\Models\Action;
use App\Repositories\Sistema\ActionRepository;
use Illuminate\Support\Facades\DB;

class CreateActionAction
{
    public function __construct(
        private ActionRepository $repository,
    ) {}

    /**
     * Executa a criação de Acção.
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(CreateActionDTO $dto): Action
    {


        return DB::transaction(function () use ($dto) {

            // ── Criar o pai ───────────────────────────────────────────────
            $model = $this->repository->create($dto);


            return $model->fresh();
        });
    }

}
