<?php

namespace App\Actions\Sistema\Menu;

use App\DTO\Sistema\Menu\CreateMenuDTO;
use App\Models\Menu;
use App\Repositories\Sistema\MenuRepository;
use Illuminate\Support\Facades\DB;

class CreateMenuAction
{
    public function __construct(
        private MenuRepository $repository,
    ) {}

    /**
     * Executa a criação de Menu.
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Actualizar campos da entidade

     */
    public function execute(CreateMenuDTO $dto): Menu
    {


        return DB::transaction(function () use ($dto) {







            // ── Criar o pai ───────────────────────────────────────────────
            $model = $this->repository->create($dto);







            return $model->fresh();
        });
    }

}