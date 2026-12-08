<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * AppServiceProvider — regista Observers e bindings globais.
 * Gerado automaticamente pelo Express Code.
 *
 * Observers registados:
 *   UserObserver      ← auditable (User)
 */
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // ── Repository Bindings (DIP) ─────────────────────────────────────────
        // Cada entidade tem a sua Interface no namespace App\Contracts.
        // Permite substituição de implementação (ex: cache, read-replica) sem
        // alterar as Actions que dependem da Interface.
        $this->app->bind(
            \App\Contracts\Sistema\RoleRepositoryInterface::class,
            \App\Repositories\Sistema\RoleRepository::class,
        );
        $this->app->bind(
            \App\Contracts\Geografia\ProvinciaRepositoryInterface::class,
            \App\Repositories\Geografia\ProvinciaRepository::class,
        );
        $this->app->bind(
            \App\Contracts\Sistema\UserRepositoryInterface::class,
            \App\Repositories\Sistema\UserRepository::class,
        );
        $this->app->bind(
            \App\Contracts\Geografia\MunicipioRepositoryInterface::class,
            \App\Repositories\Geografia\MunicipioRepository::class,
        );
        $this->app->bind(
            \App\Contracts\Geografia\GovernadorRepositoryInterface::class,
            \App\Repositories\Geografia\GovernadorRepository::class,
        );
        $this->app->bind(
            \App\Contracts\Geografia\ViceGovernadorRepositoryInterface::class,
            \App\Repositories\Geografia\ViceGovernadorRepository::class,
        );
        $this->app->bind(
            \App\Contracts\Geografia\ComunaRepositoryInterface::class,
            \App\Repositories\Geografia\ComunaRepository::class,
        );
        $this->app->bind(
            \App\Contracts\Geografia\DistritoRepositoryInterface::class,
            \App\Repositories\Geografia\DistritoRepository::class,
        );
    }

    public function boot(): void
    {
        // Com APP_URL em https, todos os URLs gerados são https — mesmo que um
        // proxy não envie X-Forwarded-Proto.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Limpa a cache de permissões do papel sempre que uma permissão muda.
        \App\Models\RoleMenuPermission::observe(\App\Observers\RoleMenuPermissionObserver::class);

        // ── Observers Auditable ───────────────────────────────────────────────
        // Cada entidade auditable tem a sua tabela {table}_histories dedicada.
        \App\Models\User::observe(
            \App\Observers\Sistema\UserObserver::class
        );

    }
}