<?php

namespace App\Actions\Sistema\Module;

use App\Repositories\Sistema\ModuleRepository;

class DeleteModuleAction
{
    public function __construct(
        private ModuleRepository $repository
    ) {}

    /**
     * Soft delete de um Módulo do Sistema pelo ID.
     */
    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}