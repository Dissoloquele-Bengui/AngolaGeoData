<?php

namespace App\Contracts\Geografia;

use App\DTO\Geografia\Municipio\CreateMunicipioDTO;
use App\DTO\Geografia\Municipio\UpdateMunicipioDTO;
use App\Models\Municipio;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface MunicipioRepositoryInterface
{
    public function all(): Collection;

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;

    public function findById(int $id): ?Municipio;

    public function findOrFail(int $id): Municipio;

    public function findTrashedOrFail(int $id): Municipio;

    public function create(CreateMunicipioDTO $dto): Municipio;

    public function update(UpdateMunicipioDTO $dto): Municipio;

    public function delete(int $id): bool;

    public function purge(int $id): bool;

    public function restore(int $id): bool;

    public function trashed(): Collection;

    public function trashedPaginated(int $perPage = 15): LengthAwarePaginator;

    public function restoreAll(): void;

    public function purgeAll(): void;

    public function select2Options(string $search, int $page, int $perPage, ?array $ids = null): array;

    public function queryBuilder(): Builder;
}