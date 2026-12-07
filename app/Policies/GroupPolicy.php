<?php

namespace App\Policies;

use App\Models\User;
use App\Models\MenuGroup;
use App\Services\Auth\PermissionResolver;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy para Grupo de Menu.
 *
 * Autorização resolvida dinamicamente via role_menu_permissions
 * (PermissionResolver). "owner" = registo pertence ao utilizador autenticado.
 *
 * Registado automaticamente no AuthServiceProvider.
 */
class GroupPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.group.read');
    }

    public function view(User $user, MenuGroup $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.group.read');
    }

    public function create(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.group.create');
    }

    public function update(User $user, MenuGroup $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.group.update');
    }

    public function delete(User $user, MenuGroup $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.group.delete');
    }

    public function deleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.group.delete');
    }

    public function restore(User $user, MenuGroup $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.group.restore');
    }

    public function restoreAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.group.restore');
    }

    public function forceDelete(User $user, MenuGroup $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.group.force_delete');
    }

    public function forceDeleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.group.force_delete');
    }
}
