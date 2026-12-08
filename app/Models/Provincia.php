<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Municipio;
use App\Models\Governador;
use App\Models\ViceGovernador;

/**
 * Província Model
 *
 * @property int $id
 * @property int $it_codigo
 * @property string $vc_nome
 * @property string|null $vc_capital
 * @property string|null $vc_linguas
 * @property string|null $vc_etnias
 * @property string|null $vc_extensao
 * @property int|null $it_populacao
 * @property string|null $dt_data_fundacao
 * @property int|null $it_numero_municipios
 */
class Provincia extends Model{

    use HasFactory, SoftDeletes;
    protected $table = 'provincias';

    protected $guarded = [];

    protected $casts = [
        'it_codigo' => 'integer',
        'it_populacao' => 'integer',
        'dt_data_fundacao' => 'date',
        'it_numero_municipios' => 'integer',
    ];

    // ────────────────────────────────────────────────────────────
    // RELACIONAMENTOS
    // ────────────────────────────────────────────────────────────

    public function municipios(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Municipio::class, 'it_id_provincia');
    }

    public function governadors(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Governador::class, 'it_id_provincia');
    }

    public function vice_governadors(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ViceGovernador::class, 'it_id_provincia');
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