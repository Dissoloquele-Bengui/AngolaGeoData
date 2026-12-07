<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;

/*
|--------------------------------------------------------------------------
| API Auth Routes — Sanctum
|--------------------------------------------------------------------------
| Rotas de autenticação para a API.
| Geradas com base em api_auth.endpoints do JSON.
*/

// ── Rotas públicas — sem autenticação ────────────────────────────────────
Route::prefix('auth')->group(function () {

    // Login
    Route::post('login', [AuthController::class, 'login'])
        ->name('api.auth.login');


    // Esqueci a palavra-passe
    Route::post('forgot-password', [AuthController::class, 'forgotPassword'])
        ->name('api.auth.forgot-password');

    // Reset da palavra-passe
    Route::post('reset-password', [AuthController::class, 'resetPassword'])
        ->name('api.auth.reset-password');

});

// ── Rotas protegidas — requerem autenticação Sanctum ─────────────────────
Route::prefix('auth')
    ->middleware('auth:sanctum')
    ->group(function () {

    // Dados do utilizador autenticado
    Route::get('me', [AuthController::class, 'me'])
        ->name('api.auth.me');

    // Logout
    Route::post('logout', [AuthController::class, 'logout'])
        ->name('api.auth.logout');

    // Refresh do token
    Route::post('refresh', [AuthController::class, 'refresh'])
        ->name('api.auth.refresh');

});