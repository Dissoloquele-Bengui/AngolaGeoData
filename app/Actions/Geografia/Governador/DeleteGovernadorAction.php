<?php

namespace App\Actions\Geografia\Governador;

use App\Contracts\Geografia\GovernadorRepositoryInterface;

class DeleteGovernadorAction
{
    public function __construct(
        private GovernadorRepositoryInterface $repository
    ) {}

    /**
     * Soft delete de um Governador pelo ID.
     */
    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}