<?php

namespace App\Actions\Sistema\Menu;

use App\Repositories\Sistema\MenuRepository;

class DeleteMenuAction
{
    public function __construct(
        private MenuRepository $repository
    ) {}

    /**
     * Soft delete de um Menu pelo ID.
     */
    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}