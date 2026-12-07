<?php

namespace App\Repositories\Sistema;

use App\Models\Menu;
use App\DTO\Sistema\Menu\CreateMenuDTO;
use App\DTO\Sistema\Menu\UpdateMenuDTO;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class MenuRepository
{
    public function all(): Collection
    {
        return Menu::query()->orderBy('it_order')->orderBy('vc_name')->get();
    }

    public function findOrFail(int $id): Menu
    {
        return Menu::query()->findOrFail($id);
    }

    public function create(CreateMenuDTO $dto): Menu
    {
        return Menu::create($dto->toArray());
    }

    public function update(UpdateMenuDTO $dto): Menu
    {
        $model = $this->findOrFail($dto->id);
        $model->update($dto->toArray());
        return $model->fresh();
    }

    public function delete(int $id): bool
    {
        return (bool) $this->findOrFail($id)->delete();
    }

    // ────────────────────────────────────────────────────────────
    // SELECT2 / AUTOCOMPLETE
    // ────────────────────────────────────────────────────────────

    public function select2Options(string $search, int $page, int $perPage, ?array $ids = null): array
    {
        $query = Menu::query();

        if ($ids !== null) {
            $items = $query->whereIn('id', array_filter($ids))->get();
            return [
                'results' => $items->map(fn ($item) => ['id' => $item->id, 'text' => $item->vc_name])->values()->toArray(),
            ];
        }

        if (!empty($search)) {
            $query->where('vc_name', 'like', '%' . $search . '%');
        }

        $total = $query->count();
        $items = $query->orderBy('it_order')->skip(($page - 1) * $perPage)->take($perPage)->get();

        return [
            'results'    => $items->map(fn ($item) => ['id' => $item->id, 'text' => $item->vc_name])->values()->toArray(),
            'pagination' => ['more' => ($page * $perPage) < $total],
        ];
    }

    public function queryBuilder(): Builder
    {
        return Menu::query()->orderBy('it_order');
    }
}
