<?php

namespace App\Contracts\Sistema;

use App\DTO\Sistema\Role\CreateRoleDTO;
use App\DTO\Sistema\Role\UpdateRoleDTO;
use App\Models\Role;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface RoleRepositoryInterface
{
    public function all(): Collection;

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;

    public function findById(int $id): ?Role;

    public function findOrFail(int $id): Role;

    public function findTrashedOrFail(int $id): Role;

    public function create(CreateRoleDTO $dto): Role;

    public function update(UpdateRoleDTO $dto): Role;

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