<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Provincia;
use App\Services\Auth\PermissionResolver;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy para Província.
 *
 * Autorização resolvida dinamicamente via role_menu_permissions
 * (PermissionResolver). "owner" = registo pertence ao utilizador autenticado.
 *
 * Registado automaticamente no AuthServiceProvider.
 */
class ProvinciaPolicy
{
    use HandlesAuthorization;

    private function isOwner(User $user, Provincia $model): bool
    {
        return false;
    }

    public function viewAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.provincia.read');
    }

    public function view(User $user, Provincia $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'geografia.provincia.read');
        return $allowed;
    }

    public function create(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.provincia.create');
    }

    public function update(User $user, Provincia $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'geografia.provincia.update');
        return $allowed;
    }

    public function delete(User $user, Provincia $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'geografia.provincia.delete');
        return $allowed;
    }

    /**
     * Apagar múltiplos registos (bulk delete via DataTable).
     * Sem modelo associado — checa ability ao nível da classe.
     */
    public function deleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.provincia.delete');
    }

    public function restore(User $user, Provincia $model): bool
    {
        return PermissionResolver::allows($user, 'geografia.provincia.restore');
    }

    public function forceDelete(User $user, Provincia $model): bool
    {
        return PermissionResolver::allows($user, 'geografia.provincia.force_delete');
    }

    public function restoreAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.provincia.restore');
    }
    
    public function forceDeleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.provincia.force_delete');
    }
}