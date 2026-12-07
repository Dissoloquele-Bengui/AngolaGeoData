<?php

namespace App\Actions\Sistema\Action;

use App\Repositories\Sistema\ActionRepository;

class DeleteActionAction
{
    public function __construct(
        private ActionRepository $repository
    ) {}

    /**
     * Soft delete de um Acção pelo ID.
     */
    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}