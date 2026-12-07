<?php

namespace App\Actions\Sistema\Role;

use App\DTO\Sistema\Role\UpdateRoleDTO;
use App\Models\Role;
use App\Contracts\Sistema\RoleRepositoryInterface;
use Illuminate\Support\Facades\DB;

class UpdateRoleAction
{
    public function __construct(
        private RoleRepositoryInterface $repository,
    ) {}

    /**
     * Executa a actualização de Papel.
     *
     * Regras de payload:
     *   null = campo/array não enviado → não toca
     *   []   = array enviado vazio     → elimina todos os filhos / desassocia todos
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(UpdateRoleDTO $dto): Role
    {


        return DB::transaction(function () use ($dto) {

            // ── Auditoria — utilizador autenticado ───────────────────────
            



// ── Actualizar o pai ─────────────────────────────────────────
            $model = $this->repository->update($dto);








            return $model->fresh();
        });
    }

}