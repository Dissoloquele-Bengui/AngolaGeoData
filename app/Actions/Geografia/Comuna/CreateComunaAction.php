<?php

namespace App\Actions\Geografia\Comuna;

use App\DTO\Geografia\Comuna\CreateComunaDTO;
use App\Models\Comuna;
use App\Contracts\Geografia\ComunaRepositoryInterface;
use Illuminate\Support\Facades\DB;

class CreateComunaAction
{
    public function __construct(
        private ComunaRepositoryInterface $repository,
    ) {}

    /**
     * Executa a criação de Comuna.
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(CreateComunaDTO $dto): Comuna
    {


        return DB::transaction(function () use ($dto) {







            // ── Criar o pai ───────────────────────────────────────────────
            $model = $this->repository->create($dto);








            return $model->fresh();
        });
    }

}