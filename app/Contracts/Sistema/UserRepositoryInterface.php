<?php

namespace App\Contracts\Sistema;

use App\DTO\Sistema\User\CreateUserDTO;
use App\DTO\Sistema\User\UpdateUserDTO;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    public function all(): Collection;

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;

    public function findById(int $id): ?User;

    public function findOrFail(int $id): User;

    public function findTrashedOrFail(int $id): User;

    public function create(CreateUserDTO $dto): User;

    public function update(UpdateUserDTO $dto): User;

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