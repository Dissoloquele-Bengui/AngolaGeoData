<?php

namespace App\Actions\Sistema\Role;

use App\DTO\Sistema\Role\CreateRoleDTO;
use App\Models\Role;
use App\Contracts\Sistema\RoleRepositoryInterface;
use Illuminate\Support\Facades\DB;

class CreateRoleAction
{
    public function __construct(
        private RoleRepositoryInterface $repository,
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








            return $model->fresh();
        });
    }

}