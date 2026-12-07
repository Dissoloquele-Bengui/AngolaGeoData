<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Provincia;
use App\Models\Comuna;
use App\Models\Distrito;

/**
 * Município Model
 *
 * @property int $id
 * @property int $it_id_provincia
 * @property string $vc_nome
 * @property string|null $vc_administrador
 * @property string|null $dt_data_fundacao
 * @property int|null $it_numero_comunas
 * @property int|null $it_numero_distritos
 */
class Municipio extends Model{

    use HasFactory, SoftDeletes;
    protected $table = 'municipios';

    protected $guarded = [];

    protected $casts = [
        'dt_data_fundacao' => 'date',
        'it_numero_comunas' => 'integer',
        'it_numero_distritos' => 'integer',
    ];

    // ────────────────────────────────────────────────────────────
    // RELACIONAMENTOS
    // ────────────────────────────────────────────────────────────

    public function provincia(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Provincia::class, 'it_id_provincia');
    }

    public function comunas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Comuna::class, 'it_id_municipio');
    }

    public function distritos(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Distrito::class, 'it_id_municipio');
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