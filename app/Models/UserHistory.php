<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

/**
 * Registo de auditoria de Utilizador.
 * Gerado automaticamente pela capability "auditable".
 *
 * @property int         $id
 * @property int         $it_id_user
 * @property int|null    $it_id_changed_by
 * @property string      $en_action        created | updated | deleted
 * @property array|null  $js_changed_fields
 * @property \Carbon\Carbon $ts_occurred_at
 */
class UserHistory extends Model
{
    public $timestamps = false;

    protected $table = 'users_histories';

    protected $fillable = [
        'it_id_user',
        'it_id_changed_by',
        'en_action',
        'js_changed_fields',
        'ts_occurred_at',
    ];

    protected $casts = [
        'js_changed_fields' => 'array',
        'ts_occurred_at'    => 'datetime',
    ];

    // ── Relações ─────────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'it_id_user');
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'it_id_changed_by');
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Etiqueta legível da acção para uso nas views.
     */
    public function actionLabel(): string
    {
        return match($this->en_action) {
            'created' => 'Criado',
            'updated' => 'Actualizado',
            'deleted' => 'Eliminado',
            default   => $this->en_action,
        };
    }

    /**
     * Cor Bootstrap associada à acção para badges e ícones.
     */
    public function actionColor(): string
    {
        return match($this->en_action) {
            'created' => 'success',
            'updated' => 'info',
            'deleted' => 'danger',
            default   => 'secondary',
        };
    }

    /**
     * Ícone Remix Icon associado à acção.
     */
    public function actionIcon(): string
    {
        return match($this->en_action) {
            'created' => 'add-circle-line',
            'updated' => 'edit-line',
            'deleted' => 'delete-bin-line',
            default   => 'information-line',
        };
    }
}