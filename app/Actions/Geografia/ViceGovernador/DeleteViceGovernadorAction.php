<?php

namespace App\Actions\Geografia\ViceGovernador;

use App\Contracts\Geografia\ViceGovernadorRepositoryInterface;

class DeleteViceGovernadorAction
{
    public function __construct(
        private ViceGovernadorRepositoryInterface $repository
    ) {}

    /**
     * Soft delete de um Vice-Governador pelo ID.
     */
    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}