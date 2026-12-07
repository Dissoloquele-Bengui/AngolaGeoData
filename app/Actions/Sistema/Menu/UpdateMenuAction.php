<?php

namespace App\Actions\Sistema\Menu;

use App\DTO\Sistema\Menu\UpdateMenuDTO;
use App\Models\Menu;
use App\Repositories\Sistema\MenuRepository;
use Illuminate\Support\Facades\DB;

class UpdateMenuAction
{
    public function __construct(
        private MenuRepository $repository,
    ) {}

    /**
     * Executa a actualização de Menu.
     *
     * Regras de payload:
     *   null = campo/array não enviado → não toca
     *   []   = array enviado vazio     → elimina todos os filhos / desassocia todos
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(UpdateMenuDTO $dto): Menu
    {


        return DB::transaction(function () use ($dto) {

            // ── Auditoria — utilizador autenticado ───────────────────────
            



// ── Actualizar o pai ─────────────────────────────────────────
            $model = $this->repository->update($dto);




            return $model->fresh();
        });
    }

}