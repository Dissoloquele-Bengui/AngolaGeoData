<?php

namespace App\Observers;

use App\Models\RoleMenuPermission;
use App\Services\Auth\PermissionResolver;

class RoleMenuPermissionObserver
{
    public function saved(RoleMenuPermission $permission): void
    {
        PermissionResolver::forgetCache($permission->it_id_role);
    }

    public function deleted(RoleMenuPermission $permission): void
    {
        PermissionResolver::forgetCache($permission->it_id_role);
    }
}