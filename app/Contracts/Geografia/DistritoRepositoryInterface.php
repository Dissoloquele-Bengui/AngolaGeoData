<?php

namespace App\Contracts\Geografia;

use App\DTO\Geografia\Distrito\CreateDistritoDTO;
use App\DTO\Geografia\Distrito\UpdateDistritoDTO;
use App\Models\Distrito;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface DistritoRepositoryInterface
{
    public function all(): Collection;

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;

    public function findById(int $id): ?Distrito;

    public function findOrFail(int $id): Distrito;

    public function findTrashedOrFail(int $id): Distrito;

    public function create(CreateDistritoDTO $dto): Distrito;

    public function update(UpdateDistritoDTO $dto): Distrito;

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