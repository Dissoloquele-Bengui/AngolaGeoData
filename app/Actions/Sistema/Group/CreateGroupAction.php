<?php

namespace App\Actions\Sistema\Group;

use App\DTO\Sistema\Group\CreateGroupDTO;
use App\Models\MenuGroup;
use App\Repositories\Sistema\GroupRepository;
use Illuminate\Support\Facades\DB;

class CreateGroupAction
{
    public function __construct(
        private GroupRepository $repository,
    ) {}

    /**
     * Executa a criação de Grupo de Menu.
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(CreateGroupDTO $dto): MenuGroup
    {


        return DB::transaction(function () use ($dto) {

            // ── Criar o pai ───────────────────────────────────────────────
            $model = $this->repository->create($dto);

            return $model->fresh();
        });
    }

}
