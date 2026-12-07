<?php

namespace App\Actions\Geografia\Comuna;

use App\Contracts\Geografia\ComunaRepositoryInterface;

class DeleteComunaAction
{
    public function __construct(
        private ComunaRepositoryInterface $repository
    ) {}

    /**
     * Soft delete de um Comuna pelo ID.
     */
    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}