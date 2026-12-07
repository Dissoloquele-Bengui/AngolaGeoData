<?php

namespace App\Actions\Sistema\Group;

use App\Repositories\Sistema\GroupRepository;

class DeleteGroupAction
{
    public function __construct(
        private GroupRepository $repository
    ) {}

    /**
     * Soft delete de um Grupo de Menu pelo ID.
     */
    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}