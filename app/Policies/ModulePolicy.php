<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Module;
use App\Services\Auth\PermissionResolver;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy para Módulo do Sistema.
 *
 * Autorização resolvida dinamicamente via role_menu_permissions
 * (PermissionResolver). "owner" = registo pertence ao utilizador autenticado.
 *
 * Registado automaticamente no AuthServiceProvider.
 */
class ModulePolicy
{
    use HandlesAuthorization;

    private function isOwner(User $user, Module $model): bool
    {
        return false;
    }

    public function viewAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.module.read');
    }

    public function view(User $user, Module $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'sistema.module.read');
        return $allowed;
    }

    public function create(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.module.create');
    }

    public function update(User $user, Module $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'sistema.module.update');
        return $allowed;
    }

    public function delete(User $user, Module $model): bool
    {
        $allowed = PermissionResolver::allows($user, 'sistema.module.delete');
        return $allowed;
    }

    /**
     * Apagar múltiplos registos (bulk delete via DataTable).
     * Sem modelo associado — checa ability ao nível da classe.
     */
    public function deleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.module.delete');
    }

    public function restore(User $user, Module $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.module.restore');
    }

    public function forceDelete(User $user, Module $model): bool
    {
        return PermissionResolver::allows($user, 'sistema.module.force_delete');
    }

    public function restoreAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.module.restore');
    }

    public function forceDeleteAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'sistema.module.force_delete');
    }
}