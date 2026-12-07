<?php

namespace App\Actions\Geografia\Distrito;

use App\Contracts\Geografia\DistritoRepositoryInterface;

class DeleteDistritoAction
{
    public function __construct(
        private DistritoRepositoryInterface $repository
    ) {}

    /**
     * Soft delete de um Distrito pelo ID.
     */
    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}