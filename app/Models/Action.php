<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Action Model — acção possível do RBAC (create, read, update, ...).
 *
 * Gerado automaticamente — não editar manualmente.
 *
 * @property int $id
 * @property string $vc_name
 * @property string|null $tx_description
 */
class Action extends Model
{
    protected $table = 'actions';

    protected $guarded = [];

    public function roleMenuPermissions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(RoleMenuPermission::class, 'it_id_action');
    }
}