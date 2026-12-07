<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Menu Model — item de menu (rota index de uma entidade ou página utilitária).
 *
 * Gerado automaticamente — não editar manualmente.
 *
 * @property int $id
 * @property int $it_id_group
 * @property string $vc_name
 * @property string $vc_slug
 * @property string $vc_route_name
 * @property string|null $vc_icon
 * @property int $it_order
 * @property bool $bl_is_active
 */
class Menu extends Model
{
    use SoftDeletes;

    protected $table = 'menus';

    protected $guarded = [];

    protected $casts = [
        'bl_is_active' => 'boolean',
    ];

    public function group(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(MenuGroup::class, 'it_id_group');
    }

    public function roleMenuPermissions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(RoleMenuPermission::class, 'it_id_menu');
    }
}