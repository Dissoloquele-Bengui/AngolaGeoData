<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

/**
 * Papel Model
 *
 * @property int $id
 * @property string $vc_name
 * @property string|null $tx_description
 */
class Role extends Model{

    use HasFactory, SoftDeletes;
    protected $table = 'roles';

    protected $guarded = [];

    protected $casts = [
    ];

    // ────────────────────────────────────────────────────────────
    // RELACIONAMENTOS
    // ────────────────────────────────────────────────────────────

    public function users(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(User::class, 'it_id_role');
    }





    // ────────────────────────────────────────────────────────────
    // ACCESSORS
    // ────────────────────────────────────────────────────────────

    /**
     * Nome de registo legível — usado em selects, mensagens e breadcrumbs.
     */
    public function getNomeRegistroAttribute(): string
    {
        $nomeRegistro = 'vc_name';

        if (str_contains($nomeRegistro, '-')) {
            $fields = explode('-', $nomeRegistro);
            $values = array_filter(array_map(fn($f) => $this->$f ?? '', $fields));
            return implode(' — ', $values);
        }

        return (string) ($this->$nomeRegistro ?? '');
    }
}