<?php

namespace App\Policies;

use App\Models\User;
use App\Services\Auth\PermissionResolver;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy para Utilizador.
 *
 * Autorização resolvida dinamicamente via role_menu_permissions
 * (PermissionResolver). "owner" = registo pertence ao utilizador autenticado.
 *
 * Registado automaticamente no AuthServiceProvider.
 */
class UserPolicy
{
    use HandlesAuthorization;

    private function isOwner(User $user, User $model): bool
    {
        return false;
    }

    public function viewAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.user.read');
    }

    public function view(User $user, User $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'sistema.user.read');
        return $allowed || $this->isOwner($user, $model);
    }

    public function create(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.user.create');
    }

    public function update(User $user, User $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'sistema.user.update');
        return $allowed || $this->isOwner($user, $model);
    }

    public function delete(User $user, User $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'sistema.user.delete');
        return $allowed;
    }

    /**
     * Apagar múltiplos registos (bulk delete via DataTable).
     * Sem modelo associado — checa ability ao nível da classe.
     */
    public function deleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.user.delete');
    }

    public function restore(User $user, User $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.user.restore');
    }

    public function forceDelete(User $user, User $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.user.force_delete');
    }

    public function restoreAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.user.restore');
    }
    
    public function forceDeleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.user.force_delete');
    }
}