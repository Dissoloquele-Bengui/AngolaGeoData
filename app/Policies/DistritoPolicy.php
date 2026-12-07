<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Distrito;
use App\Services\Auth\PermissionResolver;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy para Distrito.
 *
 * Autorização resolvida dinamicamente via role_menu_permissions
 * (PermissionResolver). "owner" = registo pertence ao utilizador autenticado.
 *
 * Registado automaticamente no AuthServiceProvider.
 */
class DistritoPolicy
{
    use HandlesAuthorization;

    private function isOwner(User $user, Distrito $model): bool
    {
        return false;
    }

    public function viewAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.distrito.read');
    }

    public function view(User $user, Distrito $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'geografia.distrito.read');
        return $allowed;
    }

    public function create(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.distrito.create');
    }

    public function update(User $user, Distrito $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'geografia.distrito.update');
        return $allowed;
    }

    public function delete(User $user, Distrito $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'geografia.distrito.delete');
        return $allowed;
    }

    /**
     * Apagar múltiplos registos (bulk delete via DataTable).
     * Sem modelo associado — checa ability ao nível da classe.
     */
    public function deleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.distrito.delete');
    }

    public function restore(User $user, Distrito $model): bool
    {
        return PermissionResolver::allows($user, 'geografia.distrito.restore');
    }

    public function forceDelete(User $user, Distrito $model): bool
    {
        return PermissionResolver::allows($user, 'geografia.distrito.force_delete');
    }

    public function restoreAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.distrito.restore');
    }
    
    public function forceDeleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.distrito.force_delete');
    }
}