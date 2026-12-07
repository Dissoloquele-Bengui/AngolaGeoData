<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rotas do Sistema — geradas automaticamente pelo Express Code
| Não editar manualmente
|--------------------------------------------------------------------------
*/

Route::prefix('system')
    ->middleware(['web', 'auth'])
    ->namespace('App\Http\Controllers\Painel\System')
    ->group(function () {

    // ── Dashboard ─────────────────────────────────────────────────────────
    Route::prefix('dashboard')->group(function () {
        Route::get('/', [
            'as'   => 'system.dashboard.index',
            'uses' => 'DashboardController@index',
        ]);
    });

    // ── Onboarding ────────────────────────────────────────────────────────
    Route::prefix('onboarding')->group(function () {
        Route::post('complete', ['as' => 'onboarding.complete', 'uses' => 'OnboardingController@complete']);
        Route::post('reset',    ['as' => 'onboarding.reset',    'uses' => 'OnboardingController@reset']);
    });

    // ── Notificações ──────────────────────────────────────────────────────
    Route::prefix('notifications')->group(function () {
        Route::get('/',          ['as' => 'notifications.index',    'uses' => 'NotificationController@index']);
        Route::post('{id}/read', ['as' => 'notifications.read',     'uses' => 'NotificationController@markAsRead']);
        Route::post('read-all',  ['as' => 'notifications.read-all', 'uses' => 'NotificationController@markAllAsRead']);
        Route::delete('{id}',    ['as' => 'notifications.destroy',  'uses' => 'NotificationController@destroy']);
    });

    // ── Unidade activa (scope de visibilidade) ──────────────────────────────
    Route::post('unit/switch', ['as' => 'system.unit.switch', 'uses' => 'UnitSwitchController@switch']);

    // ── Perfil ────────────────────────────────────────────────────────────
    Route::prefix('profile')->group(function () {
        Route::get('/',          ['as' => 'system.profile.show',         'uses' => 'ProfileController@show']);
        Route::put('/',          ['as' => 'system.profile.update',       'uses' => 'ProfileController@update']);
        Route::put('password',   ['as' => 'system.profile.password',     'uses' => 'ProfileController@updatePassword']);
        Route::post('photo',     ['as' => 'system.profile.photo',        'uses' => 'ProfileController@updatePhoto']);
        Route::delete('photo',   ['as' => 'system.profile.photo.delete', 'uses' => 'ProfileController@deletePhoto']);
    });

});