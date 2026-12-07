<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Module Model — módulo de topo do menu de navegação.
 *
 * Gerado automaticamente — não editar manualmente.
 *
 * @property int $id
 * @property string $vc_name
 * @property string $vc_slug
 * @property string|null $tx_description
 * @property string|null $vc_icon
 * @property int $it_order
 * @property bool $bl_is_active
 */
class Module extends Model
{
    use SoftDeletes;

    protected $table = 'modules';

    protected $guarded = [];

    protected $casts = [
        'bl_is_active' => 'boolean',
    ];

    public function menuGroups(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(MenuGroup::class, 'it_id_module');
    }
}