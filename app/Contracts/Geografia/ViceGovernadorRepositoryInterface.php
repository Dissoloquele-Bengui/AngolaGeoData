<?php

namespace App\Contracts\Geografia;

use App\DTO\Geografia\ViceGovernador\CreateViceGovernadorDTO;
use App\DTO\Geografia\ViceGovernador\UpdateViceGovernadorDTO;
use App\Models\ViceGovernador;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ViceGovernadorRepositoryInterface
{
    public function all(): Collection;

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;

    public function findById(int $id): ?ViceGovernador;

    public function findOrFail(int $id): ViceGovernador;

    public function findTrashedOrFail(int $id): ViceGovernador;

    public function create(CreateViceGovernadorDTO $dto): ViceGovernador;

    public function update(UpdateViceGovernadorDTO $dto): ViceGovernador;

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