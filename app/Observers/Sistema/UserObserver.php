<?php

namespace App\Observers\Sistema;

use App\Models\User;
use App\Models\UserHistory;

/**
 * Observer de auditoria para Utilizador.
 * Gerado automaticamente pela capability "auditable".
 *
 * Regista apenas os campos que mudaram (getDirty/getOriginal),
 * nunca o registo completo — excepto em criações e eliminações.
 *
 * Campos ignorados no diff (técnicos/automáticos):
 */
class UserObserver
{
    /**
     * Campos que nunca devem aparecer no histórico.
     * Alterações nestes campos são silenciosas.
     */
    private array $ignoredFields = [
        'updated_at',
        'created_at',
        'deleted_at',
        'it_id_created_by',
        'it_id_updated_by',
        'ts_submitted_at',
        'ts_approved_at',
        'it_id_approved_by',
        'ts_rejected_at',
        'it_id_rejected_by',
    ];

    // ── Eventos ──────────────────────────────────────────────────────────────

    public function created(User $model): void
    {
        UserHistory::create([
            'it_id_user' => $model->id,
            'it_id_changed_by'       => auth()->id(),
            'en_action'              => 'created',
            'js_changed_fields'      => null, // registo novo — sem diff
            'ts_occurred_at'         => now(),
        ]);
    }

    public function updated(User $model): void
    {
        $dirty = collect($model->getDirty())
            ->except($this->ignoredFields)
            ->mapWithKeys(fn ($newVal, $field) => [
                $field => [
                    'old' => $model->getOriginal($field),
                    'new' => $newVal,
                ]
            ])
            ->toArray();

        // Sem campos relevantes alterados — não regista
        if (empty($dirty)) {
            return;
        }

        UserHistory::create([
            'it_id_user' => $model->id,
            'it_id_changed_by'       => auth()->id(),
            'en_action'              => 'updated',
            'js_changed_fields'      => $dirty,
            'ts_occurred_at'         => now(),
        ]);
    }

    public function deleted(User $model): void
    {
        // Eliminação permanente: o registo (e o histórico, em cascata) já não
        // existe, e gravar o histórico violava a chave estrangeira — a purga
        // de utilizadores no painel falhava.
        if ($model->isForceDeleting()) {
            return;
        }

        UserHistory::create([
            'it_id_user' => $model->id,
            'it_id_changed_by'       => auth()->id(),
            'en_action'              => 'deleted',
            'js_changed_fields'      => null,
            'ts_occurred_at'         => now(),
        ]);
    }
}