<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ViceGovernador;
use App\Services\Auth\PermissionResolver;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy para Vice-Governador.
 *
 * Autorização resolvida dinamicamente via role_menu_permissions
 * (PermissionResolver). "owner" = registo pertence ao utilizador autenticado.
 *
 * Registado automaticamente no AuthServiceProvider.
 */
class ViceGovernadorPolicy
{
    use HandlesAuthorization;

    private function isOwner(User $user, ViceGovernador $model): bool
    {
        return false;
    }

    public function viewAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.vice_governador.read');
    }

    public function view(User $user, ViceGovernador $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'geografia.vice_governador.read');
        return $allowed;
    }

    public function create(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.vice_governador.create');
    }

    public function update(User $user, ViceGovernador $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'geografia.vice_governador.update');
        return $allowed;
    }

    public function delete(User $user, ViceGovernador $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'geografia.vice_governador.delete');
        return $allowed;
    }

    /**
     * Apagar múltiplos registos (bulk delete via DataTable).
     * Sem modelo associado — checa ability ao nível da classe.
     */
    public function deleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.vice_governador.delete');
    }

    public function restore(User $user, ViceGovernador $model): bool
    {
        return PermissionResolver::allows($user, 'geografia.vice_governador.restore');
    }

    public function forceDelete(User $user, ViceGovernador $model): bool
    {
        return PermissionResolver::allows($user, 'geografia.vice_governador.force_delete');
    }

    public function restoreAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.vice_governador.restore');
    }
    
    public function forceDeleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.vice_governador.force_delete');
    }
}