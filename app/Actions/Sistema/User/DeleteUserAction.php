<?php

namespace App\Actions\Sistema\User;

use App\Contracts\Sistema\UserRepositoryInterface;

class DeleteUserAction
{
    public function __construct(
        private UserRepositoryInterface $repository
    ) {}

    /**
     * Soft delete de um Utilizador pelo ID.
     */
    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}