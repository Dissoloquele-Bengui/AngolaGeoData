<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Services\Auth\PermissionResolver;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Mapeamento de Models para Policies.
     * Gerado automaticamente — não editar manualmente.
     */
    protected $policies = [
        \App\Models\Role::class => \App\Policies\RolePolicy::class,
        \App\Models\User::class => \App\Policies\UserPolicy::class,
        \App\Models\Action::class => \App\Policies\ActionPolicy::class,
        \App\Models\Module::class => \App\Policies\ModulePolicy::class,
        \App\Models\MenuGroup::class => \App\Policies\GroupPolicy::class,
        \App\Models\Menu::class => \App\Policies\MenuPolicy::class,
        \App\Models\RoleMenuPermission::class => \App\Policies\RoleMenuPermissionPolicy::class,
        \App\Models\Provincia::class => \App\Policies\ProvinciaPolicy::class,
        \App\Models\Municipio::class => \App\Policies\MunicipioPolicy::class,
        \App\Models\Comuna::class => \App\Policies\ComunaPolicy::class,
        \App\Models\Distrito::class => \App\Policies\DistritoPolicy::class,
        \App\Models\Governador::class => \App\Policies\GovernadorPolicy::class,
        \App\Models\ViceGovernador::class => \App\Policies\ViceGovernadorPolicy::class,
        \App\Models\ScraperRun::class => \App\Policies\ScraperRunPolicy::class,
    ];

    /**
     * Toda a autorização CRUD passa pelas Policies (que delegam no
     * PermissionResolver). Os Gates abaixo cobrem apenas abilities
     * utilitárias sem modelo Eloquent associado.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // super-admin tem acesso irrestrito a tudo
        Gate::before(function (\App\Models\User $user, string $ability) {
            if ($user->role?->vc_name === 'super-admin') {
                return true;
            }
        });

        // ── Gates de dados — exigem permissão explícita em role_menu_permissions ──
        foreach ([
            'system.dashboard.index',
            'system.charts.show',
            'system.reports.index',
            'system.reports.filters',
            'system.reports.show',
            'system.reports.export',
        ] as $ability) {
            Gate::define($ability, fn (\App\Models\User $user) => PermissionResolver::allows($user, $ability));
        }

        // ── Gates self-service — sempre acessíveis ao próprio utilizador autenticado ──
        foreach ([
            'onboarding.complete',
            'onboarding.reset',
            'notifications.index',
            'notifications.read',
            'notifications.read-all',
            'notifications.destroy',
            'profile.show',
            'profile.update',
            'profile.password',
            'profile.photo',
            'profile.photo.delete',
        ] as $ability) {
            Gate::define($ability, fn (\App\Models\User $user) => true);
        }
    }
}