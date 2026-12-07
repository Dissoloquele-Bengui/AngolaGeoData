<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * RoleMenuPermission Model — permissão concedida a uma role, para um item de
 * menu, numa acção específica. Fonte de dados do PermissionResolver.
 *
 * Gerado automaticamente — não editar manualmente.
 *
 * @property int $id
 * @property int $it_id_role
 * @property int $it_id_menu
 * @property int $it_id_action
 * @property bool $bl_granted
 */
class RoleMenuPermission extends Model
{
    protected $table = 'role_menu_permissions';

    protected $guarded = [];

    protected $casts = [
        'bl_granted' => 'boolean',
    ];

    public function role(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Role::class, 'it_id_role');
    }

    public function menu(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Menu::class, 'it_id_menu');
    }

    public function action(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Action::class, 'it_id_action');
    }
}