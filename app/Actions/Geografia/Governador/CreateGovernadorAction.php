<?php

namespace App\Actions\Geografia\Governador;

use App\DTO\Geografia\Governador\CreateGovernadorDTO;
use App\Models\Governador;
use App\Contracts\Geografia\GovernadorRepositoryInterface;
use Illuminate\Support\Facades\DB;

class CreateGovernadorAction
{
    public function __construct(
        private GovernadorRepositoryInterface $repository,
    ) {}

    /**
     * Executa a criação de Governador.
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(CreateGovernadorDTO $dto): Governador
    {


        return DB::transaction(function () use ($dto) {







            // ── Criar o pai ───────────────────────────────────────────────
            $model = $this->repository->create($dto);








            return $model->fresh();
        });
    }

}