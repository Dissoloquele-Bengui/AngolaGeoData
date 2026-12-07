<?php

namespace App\Actions\Sistema\Group;

use App\DTO\Sistema\Group\UpdateGroupDTO;
use App\Models\MenuGroup;
use App\Repositories\Sistema\GroupRepository;
use Illuminate\Support\Facades\DB;

class UpdateGroupAction
{
    public function __construct(
        private GroupRepository $repository,
    ) {}

    /**
     * Executa a actualização de Grupo de Menu.
     *
     * Regras de payload:
     *   null = campo/array não enviado → não toca
     *   []   = array enviado vazio     → elimina todos os filhos / desassocia todos
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(UpdateGroupDTO $dto): MenuGroup
    {


        return DB::transaction(function () use ($dto) {

            // ── Auditoria — utilizador autenticado ───────────────────────




// ── Actualizar o pai ─────────────────────────────────────────
            $model = $this->repository->update($dto);




            return $model->fresh();
        });
    }

}
