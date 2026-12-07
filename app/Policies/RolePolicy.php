<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Role;
use App\Services\Auth\PermissionResolver;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy para Papel.
 *
 * Autorização resolvida dinamicamente via role_menu_permissions
 * (PermissionResolver). "owner" = registo pertence ao utilizador autenticado.
 *
 * Registado automaticamente no AuthServiceProvider.
 */
class RolePolicy
{
    use HandlesAuthorization;

    private function isOwner(User $user, Role $model): bool
    {
        return false;
    }

    public function viewAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.role.read');
    }

    public function view(User $user, Role $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'sistema.role.read');
        return $allowed;
    }

    public function create(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.role.create');
    }

    public function update(User $user, Role $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'sistema.role.update');
        return $allowed;
    }

    public function delete(User $user, Role $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'sistema.role.delete');
        return $allowed;
    }

    /**
     * Apagar múltiplos registos (bulk delete via DataTable).
     * Sem modelo associado — checa ability ao nível da classe.
     */
    public function deleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.role.delete');
    }

    public function restore(User $user, Role $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.role.restore');
    }

    public function forceDelete(User $user, Role $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.role.force_delete');
    }

    public function restoreAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.role.restore');
    }
    
    public function forceDeleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.role.force_delete');
    }
}