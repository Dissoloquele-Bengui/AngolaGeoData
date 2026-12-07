<?php

namespace App\Policies;

use App\Models\User;
use App\Models\RoleMenuPermission;
use App\Services\Auth\PermissionResolver;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy para Permissão de Menu.
 *
 * Autorização resolvida dinamicamente via role_menu_permissions
 * (PermissionResolver). "owner" = registo pertence ao utilizador autenticado.
 *
 * Registado automaticamente no AuthServiceProvider.
 */
class RoleMenuPermissionPolicy
{
    use HandlesAuthorization;

    private function isOwner(User $user, RoleMenuPermission $model): bool
    {
        return false;
    }

    public function viewAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.role_menu_permission.read');
    }

    public function view(User $user, RoleMenuPermission $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'sistema.role_menu_permission.read');
        return $allowed;
    }

    public function create(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.role_menu_permission.create');
    }

    public function update(User $user, RoleMenuPermission $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'sistema.role_menu_permission.update');
        return $allowed;
    }

    public function delete(User $user, RoleMenuPermission $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'sistema.role_menu_permission.delete');
        return $allowed;
    }

    /**
     * Apagar múltiplos registos (bulk delete via DataTable).
     * Sem modelo associado — checa ability ao nível da classe.
     */
    public function deleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.role_menu_permission.delete');
    }

    public function restore(User $user, RoleMenuPermission $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.role_menu_permission.restore');
    }

    public function forceDelete(User $user, RoleMenuPermission $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.role_menu_permission.force_delete');
    }
}