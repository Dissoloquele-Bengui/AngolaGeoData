<?php

namespace App\Repositories\Sistema;

use App\Models\MenuGroup;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repositório mínimo — MenuGroup não tem CRUD próprio no painel
 * (grupos são seedados), só é preciso listar para o select do Menu.
 */
class MenuGroupRepository
{
    public function all(): Collection
    {
        return MenuGroup::query()->orderBy('it_order')->get();
    }
}
