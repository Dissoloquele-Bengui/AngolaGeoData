<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * MenuGroup Model — grupo de menu dentro de um módulo.
 *
 * Gerado automaticamente — não editar manualmente.
 *
 * @property int $id
 * @property int $it_id_module
 * @property string $vc_name
 * @property string $vc_slug
 * @property string|null $tx_description
 * @property string|null $vc_icon
 * @property int $it_order
 * @property bool $bl_is_active
 */
class MenuGroup extends Model
{
    use SoftDeletes;

    protected $table = 'menu_groups';

    protected $guarded = [];

    protected $casts = [
        'bl_is_active' => 'boolean',
    ];

    public function module(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Module::class, 'it_id_module');
    }

    public function menus(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Menu::class, 'it_id_group');
    }
}