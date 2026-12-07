<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Menu;
use App\Services\Auth\PermissionResolver;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy para Menu — itens de navegação do painel.
 * Autorização resolvida dinamicamente via role_menu_permissions (PermissionResolver).
 */
class MenuPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.menu.read');
    }

    public function view(User $user, Menu $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.menu.read');
    }

    public function create(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.menu.create');
    }

    public function update(User $user, Menu $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.menu.update');
    }

    public function delete(User $user, Menu $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.menu.delete');
    }

    public function deleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.menu.delete');
    }

    public function restore(User $user, Menu $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.menu.restore');
    }

    public function restoreAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.menu.restore');
    }

    public function forceDelete(User $user, Menu $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.menu.force_delete');
    }

    public function forceDeleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.menu.force_delete');
    }
}
