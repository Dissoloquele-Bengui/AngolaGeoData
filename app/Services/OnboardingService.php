<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

/**
 * OnboardingService — filtra e serve os steps do tour por role.
 * Gerado automaticamente quando entidades têm onboarding[] definido.
 *
 * Uso no layout:
 *   @json(app(OnboardingService::class)->getStepsForCurrentUser())
 */
class OnboardingService
{
    private const COOKIE_PREFIX = 'onboarding_done_';
    private const COOKIE_DAYS   = 365;

    /**
     * Devolve os steps do tour para o utilizador autenticado actual.
     * Filtra pelo role e pela página actual.
     *
     * @return array Steps formatados para o Driver.js
     */
    public function getStepsForCurrentUser(?string $currentPage = null): array
    {
        $user = Auth::user();
        if (!$user) {
            return [];
        }

        $role  = $user->role?->vc_name ?? 'member';
        $steps = config("onboarding.steps.{$role}", []);

        // Filtrar por página actual se especificado
        if ($currentPage) {
            $steps = array_filter(
                $steps,
                fn($step) => ($step['page'] ?? null) === $currentPage
                          || ($step['page'] ?? null) === null
            );
        }

        return array_values($steps);
    }

    /**
     * Verifica se o utilizador já completou o tour.
     */
    public function hasCompletedTour(?string $tourId = 'main'): bool
    {
        $user = Auth::user();
        if (!$user) {
            return true;
        }

        $cookieKey = self::COOKIE_PREFIX . $user->id . '_' . $tourId;
        return request()->cookie($cookieKey) === '1';
    }

    /**
     * Marca o tour como completo para o utilizador actual.
     */
    public function markAsCompleted(?string $tourId = 'main'): void
    {
        $user = Auth::user();
        if (!$user) {
            return;
        }

        $cookieKey = self::COOKIE_PREFIX . $user->id . '_' . $tourId;
        Cookie::queue($cookieKey, '1', self::COOKIE_DAYS * 24 * 60);
    }

    /**
     * Reseta o tour para o utilizador actual.
     * Chamado pelo endpoint POST /onboarding/reset.
     */
    public function reset(?string $tourId = 'main'): void
    {
        $user = Auth::user();
        if (!$user) {
            return;
        }

        $cookieKey = self::COOKIE_PREFIX . $user->id . '_' . $tourId;
        Cookie::queue(Cookie::forget($cookieKey));
    }

    /**
     * Devolve a configuração completa para injectar no layout via @json.
     * Inclui steps, labels e estado de conclusão.
     */
    public function getConfig(?string $currentPage = null): array
    {
        return [
            'steps'        => $this->getStepsForCurrentUser($currentPage),
            'completed'    => $this->hasCompletedTour(),
            'showProgress' => config('onboarding.show_progress', true),
            'allowSkip'    => config('onboarding.allow_skip', true),
            'labels'       => config('onboarding.button_labels', []),
        ];
    }
}