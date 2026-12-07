<?php

namespace App\Actions\Sistema\Role;

use App\Contracts\Sistema\RoleRepositoryInterface;

class DeleteRoleAction
{
    public function __construct(
        private RoleRepositoryInterface $repository
    ) {}

    /**
     * Soft delete de um Papel pelo ID.
     */
    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}