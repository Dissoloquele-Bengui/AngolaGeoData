<?php

namespace App\Actions\Geografia\Distrito;

use App\DTO\Geografia\Distrito\CreateDistritoDTO;
use App\Models\Distrito;
use App\Contracts\Geografia\DistritoRepositoryInterface;
use Illuminate\Support\Facades\DB;

class CreateDistritoAction
{
    public function __construct(
        private DistritoRepositoryInterface $repository,
    ) {}

    /**
     * Executa a criação de Distrito.
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(CreateDistritoDTO $dto): Distrito
    {


        return DB::transaction(function () use ($dto) {







            // ── Criar o pai ───────────────────────────────────────────────
            $model = $this->repository->create($dto);








            return $model->fresh();
        });
    }

}