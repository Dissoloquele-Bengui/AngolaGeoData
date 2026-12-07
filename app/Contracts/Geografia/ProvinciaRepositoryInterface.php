<?php

namespace App\Contracts\Geografia;

use App\DTO\Geografia\Provincia\CreateProvinciaDTO;
use App\DTO\Geografia\Provincia\UpdateProvinciaDTO;
use App\Models\Provincia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProvinciaRepositoryInterface
{
    public function all(): Collection;

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;

    public function findById(int $id): ?Provincia;

    public function findOrFail(int $id): Provincia;

    public function findTrashedOrFail(int $id): Provincia;

    public function create(CreateProvinciaDTO $dto): Provincia;

    public function update(UpdateProvinciaDTO $dto): Provincia;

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