<?php

namespace App\Actions\Geografia\Municipio;

use App\Contracts\Geografia\MunicipioRepositoryInterface;

class DeleteMunicipioAction
{
    public function __construct(
        private MunicipioRepositoryInterface $repository
    ) {}

    /**
     * Soft delete de um Município pelo ID.
     */
    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}