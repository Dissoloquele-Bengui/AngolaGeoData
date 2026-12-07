<?php

namespace App\Actions\Geografia\Provincia;

use App\Contracts\Geografia\ProvinciaRepositoryInterface;

class DeleteProvinciaAction
{
    public function __construct(
        private ProvinciaRepositoryInterface $repository
    ) {}

    /**
     * Soft delete de um Província pelo ID.
     */
    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}