<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Action;
use App\Services\Auth\PermissionResolver;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy para Acção.
 *
 * Autorização resolvida dinamicamente via role_menu_permissions
 * (PermissionResolver). "owner" = registo pertence ao utilizador autenticado.
 *
 * Registado automaticamente no AuthServiceProvider.
 */
class ActionPolicy
{
    use HandlesAuthorization;

    private function isOwner(User $user, Action $model): bool
    {
        return false;
    }

    public function viewAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.action.read');
    }

    public function view(User $user, Action $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'sistema.action.read');
        return $allowed;
    }

    public function create(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.action.create');
    }

    public function update(User $user, Action $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'sistema.action.update');
        return $allowed;
    }

    public function delete(User $user, Action $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'sistema.action.delete');
        return $allowed;
    }

    /**
     * Apagar múltiplos registos (bulk delete via DataTable).
     * Sem modelo associado — checa ability ao nível da classe.
     */
    public function deleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.action.delete');
    }

    public function restore(User $user, Action $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.action.restore');
    }

    public function forceDelete(User $user, Action $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.action.force_delete');
    }

    public function restoreAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.action.restore');
    }

    public function forceDeleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.action.force_delete');
    }
}