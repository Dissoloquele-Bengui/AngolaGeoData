<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Municipio;

/**
 * Distrito Model
 *
 * @property int $id
 * @property int $it_id_municipio
 * @property string $vc_nome
 */
class Distrito extends Model{

    use HasFactory, SoftDeletes;
    protected $table = 'distritos';

    protected $guarded = [];

    protected $casts = [
    ];

    // ────────────────────────────────────────────────────────────
    // RELACIONAMENTOS
    // ────────────────────────────────────────────────────────────

    public function municipio(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Municipio::class, 'it_id_municipio');
    }





    // ────────────────────────────────────────────────────────────
    // ACCESSORS
    // ────────────────────────────────────────────────────────────

    /**
     * Nome de registo legível — usado em selects, mensagens e breadcrumbs.
     */
    public function getNomeRegistroAttribute(): string
    {
        $nomeRegistro = 'vc_nome';

        if (str_contains($nomeRegistro, '-')) {
            $fields = explode('-', $nomeRegistro);
            $values = array_filter(array_map(fn($f) => $this->$f ?? '', $fields));
            return implode(' — ', $values);
        }

        return (string) ($this->$nomeRegistro ?? '');
    }
}