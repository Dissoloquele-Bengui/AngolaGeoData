<?php

namespace App\Actions\Geografia\Provincia;

use App\DTO\Geografia\Provincia\CreateProvinciaDTO;
use App\Models\Provincia;
use App\Contracts\Geografia\ProvinciaRepositoryInterface;
use Illuminate\Support\Facades\DB;

class CreateProvinciaAction
{
    public function __construct(
        private ProvinciaRepositoryInterface $repository,
    ) {}

    /**
     * Executa a criação de Província.
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(CreateProvinciaDTO $dto): Provincia
    {


        return DB::transaction(function () use ($dto) {







            // ── Criar o pai ───────────────────────────────────────────────
            $model = $this->repository->create($dto);








            return $model->fresh();
        });
    }

}