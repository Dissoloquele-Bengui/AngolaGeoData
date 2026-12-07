<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Comuna;
use App\Services\Auth\PermissionResolver;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy para Comuna.
 *
 * Autorização resolvida dinamicamente via role_menu_permissions
 * (PermissionResolver). "owner" = registo pertence ao utilizador autenticado.
 *
 * Registado automaticamente no AuthServiceProvider.
 */
class ComunaPolicy
{
    use HandlesAuthorization;

    private function isOwner(User $user, Comuna $model): bool
    {
        return false;
    }

    public function viewAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.comuna.read');
    }

    public function view(User $user, Comuna $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'geografia.comuna.read');
        return $allowed;
    }

    public function create(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.comuna.create');
    }

    public function update(User $user, Comuna $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'geografia.comuna.update');
        return $allowed;
    }

    public function delete(User $user, Comuna $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'geografia.comuna.delete');
        return $allowed;
    }

    /**
     * Apagar múltiplos registos (bulk delete via DataTable).
     * Sem modelo associado — checa ability ao nível da classe.
     */
    public function deleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.comuna.delete');
    }

    public function restore(User $user, Comuna $model): bool
    {
        return PermissionResolver::allows($user, 'geografia.comuna.restore');
    }

    public function forceDelete(User $user, Comuna $model): bool
    {
        return PermissionResolver::allows($user, 'geografia.comuna.force_delete');
    }

    public function restoreAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.comuna.restore');
    }
    
    public function forceDeleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.comuna.force_delete');
    }
}