<?php

namespace App\Actions\Sistema\Role;

use App\DTO\Sistema\Role\CreateRoleDTO;
use App\Models\Role;
use App\Contracts\Sistema\RoleRepositoryInterface;
use App\Actions\Sistema\RoleMenuPermission\SyncRoleMenuPermissionAction;
use Illuminate\Support\Facades\DB;

class CreateRoleAction
{
    public function __construct(
        private RoleRepositoryInterface $repository,
        private SyncRoleMenuPermissionAction $syncRoleMenuPermissionAction,
    ) {}

    /**
     * Executa a criação de Papel.
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(CreateRoleDTO $dto): Role
    {


        return DB::transaction(function () use ($dto) {







            // ── Criar o pai ───────────────────────────────────────────────
            $model = $this->repository->create($dto);








            // ── Sync da matriz de permissões (pivot_rico) ─────────────────
            if ($dto->role_menu_permissions !== null) {
                $this->syncRoleMenuPermissionAction->execute($model->id, $dto->role_menu_permissions);
            }

            return $model->fresh();
        });
    }

}