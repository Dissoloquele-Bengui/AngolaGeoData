<?php

namespace App\Actions\Geografia\ViceGovernador;

use App\DTO\Geografia\ViceGovernador\CreateViceGovernadorDTO;
use App\Models\ViceGovernador;
use App\Contracts\Geografia\ViceGovernadorRepositoryInterface;
use Illuminate\Support\Facades\DB;

class CreateViceGovernadorAction
{
    public function __construct(
        private ViceGovernadorRepositoryInterface $repository,
    ) {}

    /**
     * Executa a criação de Vice-Governador.
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(CreateViceGovernadorDTO $dto): ViceGovernador
    {


        return DB::transaction(function () use ($dto) {







            // ── Criar o pai ───────────────────────────────────────────────
            $model = $this->repository->create($dto);








            return $model->fresh();
        });
    }

}