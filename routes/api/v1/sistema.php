<?php

use Illuminate\Support\Facades\Route;

// Rotas API v1 - sistema
Route::prefix('sistema')
    ->middleware(['api', 'auth:sanctum'])
    ->namespace('App\Http\Controllers\Api\Sistema')
    ->group(function () {
    // ── Utilizadores ──────────────────────────────────
    Route::prefix('user')->group(function () {
        // Listagem paginada
        Route::get('index',            ['as' => 'api.sistema.user.index',       'uses' => 'UserController@index']);
        // Dependências para formulários
        // Detalhe
        Route::get('show/{id}',        ['as' => 'api.sistema.user.show',        'uses' => 'UserController@show']);
        // Criar
        Route::post('store',           ['as' => 'api.sistema.user.store',       'uses' => 'UserController@store']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'api.sistema.user.update',      'uses' => 'UserController@update']);
        // Soft delete
        Route::delete('destroy/{id}',     ['as' => 'api.sistema.user.destroy',     'uses' => 'UserController@destroy']);
        // Force delete
        Route::delete('purge/{id}',       ['as' => 'api.sistema.user.purge',       'uses' => 'UserController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'api.sistema.user.restore',     'uses' => 'UserController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'api.sistema.user.trashed',     'uses' => 'UserController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'api.sistema.user.restoreAll',  'uses' => 'UserController@restoreAll']);
        // Eliminar todos permanentemente
        Route::delete('deleteAll',        ['as' => 'api.sistema.user.deleteAll',   'uses' => 'UserController@deleteAll']);
        // Autocomplete Select2 / FK


    });
});
