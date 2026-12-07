<?php

namespace App\Contracts\Geografia;

use App\DTO\Geografia\Governador\CreateGovernadorDTO;
use App\DTO\Geografia\Governador\UpdateGovernadorDTO;
use App\Models\Governador;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface GovernadorRepositoryInterface
{
    public function all(): Collection;

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;

    public function findById(int $id): ?Governador;

    public function findOrFail(int $id): Governador;

    public function findTrashedOrFail(int $id): Governador;

    public function create(CreateGovernadorDTO $dto): Governador;

    public function update(UpdateGovernadorDTO $dto): Governador;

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