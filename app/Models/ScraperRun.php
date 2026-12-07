<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Uma execução do scraper Python (scraper/app.py).
 *
 * @property int $id
 * @property string $en_status pending|running|success|failed
 * @property bool $bl_importar
 * @property int|null $it_id_user
 * @property \Illuminate\Support\Carbon|null $ts_started_at
 * @property \Illuminate\Support\Carbon|null $ts_finished_at
 * @property int|null $it_exit_code
 * @property string|null $lt_output
 * @property array|null $js_resumo
 * @property \Illuminate\Support\Carbon|null $ts_imported_at
 */
class ScraperRun extends Model
{
    public const PENDENTE = 'pending';
    public const EM_CURSO = 'running';
    public const SUCESSO  = 'success';
    public const FALHOU   = 'failed';

    public const ESTADOS = [
        self::PENDENTE => ['Pendente', 'secondary'],
        self::EM_CURSO => ['Em curso', 'info'],
        self::SUCESSO  => ['Concluída', 'success'],
        self::FALHOU   => ['Falhou', 'danger'],
    ];

    protected $table = 'scraper_runs';

    protected $guarded = [];

    protected $casts = [
        'bl_importar'    => 'boolean',
        'ts_started_at'  => 'datetime',
        'ts_finished_at' => 'datetime',
        'ts_imported_at' => 'datetime',
        'it_exit_code'   => 'integer',
        'js_resumo'      => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'it_id_user');
    }

    /** Execuções pendentes ou em curso que ainda não passaram do tempo limite. */
    public function scopeActivas(Builder $query): Builder
    {
        return $query->whereIn('en_status', [self::PENDENTE, self::EM_CURSO])
            ->where('created_at', '>=', now()->subSeconds(config('scraper.timeout') + 300));
    }

    public function terminou(): bool
    {
        return in_array($this->en_status, [self::SUCESSO, self::FALHOU], true);
    }

    public function estadoLabel(): string
    {
        return self::ESTADOS[$this->en_status][0] ?? $this->en_status;
    }

    public function estadoCor(): string
    {
        return self::ESTADOS[$this->en_status][1] ?? 'secondary';
    }

    public function duracao(): ?string
    {
        if (!$this->ts_started_at) {
            return null;
        }
        $segundos = (int) $this->ts_started_at->diffInSeconds($this->ts_finished_at ?? now());
        return sprintf('%dm %02ds', intdiv($segundos, 60), $segundos % 60);
    }
}
