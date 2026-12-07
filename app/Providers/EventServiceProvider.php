<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

/**
 * EventServiceProvider — regista Observers de entidades auditable e computed.
 * Gerado automaticamente pelo Express Code.
 *
 * Todos os observers escrevem na tabela `audits` polimórfica global.
 *
 * Observers registados:
 */
class EventServiceProvider extends ServiceProvider
{
    protected $listen = [];

    public function boot(): void
    {
        // ── Observers Auditable ───────────────────────────────────────────────
        // Todos escrevem em `audits` (polimórfico) — separação por
        // auditable_type + auditable_id, não por tabela.

    }

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}