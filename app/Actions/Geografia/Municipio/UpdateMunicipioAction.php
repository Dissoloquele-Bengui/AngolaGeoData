<?php

namespace App\Actions\Geografia\Municipio;

use App\DTO\Geografia\Municipio\UpdateMunicipioDTO;
use App\Models\Municipio;
use App\Contracts\Geografia\MunicipioRepositoryInterface;
use Illuminate\Support\Facades\DB;

class UpdateMunicipioAction
{
    public function __construct(
        private MunicipioRepositoryInterface $repository,
    ) {}

    /**
     * Executa a actualização de Município.
     *
     * Regras de payload:
     *   null = campo/array não enviado → não toca
     *   []   = array enviado vazio     → elimina todos os filhos / desassocia todos
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(UpdateMunicipioDTO $dto): Municipio
    {


        return DB::transaction(function () use ($dto) {

            // ── Auditoria — utilizador autenticado ───────────────────────
            



// ── Actualizar o pai ─────────────────────────────────────────
            $model = $this->repository->update($dto);








            return $model->fresh();
        });
    }

}