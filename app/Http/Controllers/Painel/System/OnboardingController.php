<?php

namespace App\Http\Controllers\Painel\System;

use App\Http\Controllers\Controller;
use App\Services\OnboardingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class OnboardingController extends Controller
{
    public function __construct(
        private OnboardingService $onboardingService
    ) {}

    /**
     * Marca o tour como completo para o utilizador actual.
     * Chamado via AJAX pelo Driver.js após o utilizador concluir o tour.
     */
    public function complete(): JsonResponse
    {
        $this->onboardingService->markAsCompleted();

        return response()->json(['ok' => true]);
    }

    /**
     * Reseta o tour para o utilizador actual.
     * Permite repetir o tour desde o início.
     */
    public function reset(): RedirectResponse
    {
        $this->onboardingService->reset();

        return back()->with('success', 'Tutorial reiniciado com sucesso.');
    }
}