<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Provincia;

/**
 * Vice-Governador Model
 *
 * @property int $id
 * @property int $it_id_provincia
 * @property string $vc_nome
 * @property string|null $vc_setor
 * @property string|null $dt_data_nomeacao
 * @property string|null $vc_imagem
 */
class ViceGovernador extends Model{

    use HasFactory, SoftDeletes;
    protected $table = 'vice_governadores';

    protected $guarded = [];

    protected $casts = [
        'dt_data_nomeacao' => 'date',
    ];

    // ────────────────────────────────────────────────────────────
    // RELACIONAMENTOS
    // ────────────────────────────────────────────────────────────

    public function provincia(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Provincia::class, 'it_id_provincia');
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