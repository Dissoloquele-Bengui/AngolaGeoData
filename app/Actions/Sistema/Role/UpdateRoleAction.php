<?php

namespace App\Actions\Sistema\Role;

use App\DTO\Sistema\Role\UpdateRoleDTO;
use App\Models\Role;
use App\Contracts\Sistema\RoleRepositoryInterface;
use App\Actions\Sistema\RoleMenuPermission\SyncRoleMenuPermissionAction;
use Illuminate\Support\Facades\DB;

class UpdateRoleAction
{
    public function __construct(
        private RoleRepositoryInterface $repository,
        private SyncRoleMenuPermissionAction $syncRoleMenuPermissionAction,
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








            // ── Sync da matriz de permissões (pivot_rico) ─────────────────
            if ($dto->role_menu_permissions !== null) {
                $this->syncRoleMenuPermissionAction->execute($model->id, $dto->role_menu_permissions);
            }

            return $model->fresh();
        });
    }

}