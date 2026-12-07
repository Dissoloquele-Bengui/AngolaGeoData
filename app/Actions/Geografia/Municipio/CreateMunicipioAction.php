<?php

namespace App\Actions\Geografia\Municipio;

use App\DTO\Geografia\Municipio\CreateMunicipioDTO;
use App\Models\Municipio;
use App\Contracts\Geografia\MunicipioRepositoryInterface;
use Illuminate\Support\Facades\DB;

class CreateMunicipioAction
{
    public function __construct(
        private MunicipioRepositoryInterface $repository,
    ) {}

    /**
     * Executa a criação de Município.
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(CreateMunicipioDTO $dto): Municipio
    {


        return DB::transaction(function () use ($dto) {







            // ── Criar o pai ───────────────────────────────────────────────
            $model = $this->repository->create($dto);








            return $model->fresh();
        });
    }

}