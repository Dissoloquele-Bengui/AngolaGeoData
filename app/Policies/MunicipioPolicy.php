<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Municipio;
use App\Services\Auth\PermissionResolver;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy para Município.
 *
 * Autorização resolvida dinamicamente via role_menu_permissions
 * (PermissionResolver). "owner" = registo pertence ao utilizador autenticado.
 *
 * Registado automaticamente no AuthServiceProvider.
 */
class MunicipioPolicy
{
    use HandlesAuthorization;

    private function isOwner(User $user, Municipio $model): bool
    {
        return false;
    }

    public function viewAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.municipio.read');
    }

    public function view(User $user, Municipio $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'geografia.municipio.read');
        return $allowed;
    }

    public function create(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.municipio.create');
    }

    public function update(User $user, Municipio $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'geografia.municipio.update');
        return $allowed;
    }

    public function delete(User $user, Municipio $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'geografia.municipio.delete');
        return $allowed;
    }

    /**
     * Apagar múltiplos registos (bulk delete via DataTable).
     * Sem modelo associado — checa ability ao nível da classe.
     */
    public function deleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.municipio.delete');
    }

    public function restore(User $user, Municipio $model): bool
    {
        return PermissionResolver::allows($user, 'geografia.municipio.restore');
    }

    public function forceDelete(User $user, Municipio $model): bool
    {
        return PermissionResolver::allows($user, 'geografia.municipio.force_delete');
    }

    public function restoreAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.municipio.restore');
    }
    
    public function forceDeleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.municipio.force_delete');
    }
}