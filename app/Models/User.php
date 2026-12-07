<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Role;
use App\Models\UserHistory;
use App\Models\UserMedia;

/**
 * Utilizador Model
 *
 * @property int $id
 * @property string $vc_name
 * @property string $vc_email
 * @property string $vc_password
 * @property string|null $fp_profile_photo_path
 * @property string $en_status
 * @property int|null $it_id_role
 */
class User extends Authenticatable{

    use HasFactory, SoftDeletes, Notifiable, HasApiTokens;
    protected $table = 'users';

    protected $guarded = [];

    protected $hidden = [
        'vc_password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'vc_password'       => 'hashed',
    ];

    // ────────────────────────────────────────────────────────────
    // RELACIONAMENTOS
    // ────────────────────────────────────────────────────────────

    public function role(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Role::class, 'it_id_role');
    }

    // ────────────────────────────────────────────────────────────
    // AUDITORIA
    // ────────────────────────────────────────────────────────────

    /**
     * Histórico de alterações — registado automaticamente pelo Observer.
     */
    public function histories(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(UserHistory::class, 'it_id_user')
                    ->latest('ts_occurred_at');
    }



    // ────────────────────────────────────────────────────────────
    // MEDIA
    // ────────────────────────────────────────────────────────────

    /**
     * Ficheiros de média associados a este registo.
     */
    public function mediaFiles(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(UserMedia::class, 'it_id_user')
                    ->orderBy('it_order');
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