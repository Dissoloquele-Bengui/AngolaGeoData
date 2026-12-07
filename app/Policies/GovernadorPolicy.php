<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Governador;
use App\Services\Auth\PermissionResolver;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy para Governador.
 *
 * Autorização resolvida dinamicamente via role_menu_permissions
 * (PermissionResolver). "owner" = registo pertence ao utilizador autenticado.
 *
 * Registado automaticamente no AuthServiceProvider.
 */
class GovernadorPolicy
{
    use HandlesAuthorization;

    private function isOwner(User $user, Governador $model): bool
    {
        return false;
    }

    public function viewAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.governador.read');
    }

    public function view(User $user, Governador $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'geografia.governador.read');
        return $allowed;
    }

    public function create(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.governador.create');
    }

    public function update(User $user, Governador $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'geografia.governador.update');
        return $allowed;
    }

    public function delete(User $user, Governador $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'geografia.governador.delete');
        return $allowed;
    }

    /**
     * Apagar múltiplos registos (bulk delete via DataTable).
     * Sem modelo associado — checa ability ao nível da classe.
     */
    public function deleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.governador.delete');
    }

    public function restore(User $user, Governador $model): bool
    {
        return PermissionResolver::allows($user, 'geografia.governador.restore');
    }

    public function forceDelete(User $user, Governador $model): bool
    {
        return PermissionResolver::allows($user, 'geografia.governador.force_delete');
    }

    public function restoreAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.governador.restore');
    }
    
    public function forceDeleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.governador.force_delete');
    }
}