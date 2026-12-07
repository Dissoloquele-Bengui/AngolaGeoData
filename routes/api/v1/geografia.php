<?php

use Illuminate\Support\Facades\Route;

// Rotas API v1 - geografia
Route::prefix('geografia')
    ->middleware(['api', 'auth:sanctum'])
    ->namespace('App\Http\Controllers\Api\Geografia')
    ->group(function () {
    // ── Províncias ──────────────────────────────────
    Route::prefix('provincia')->group(function () {
        // Listagem paginada
        Route::get('index',            ['as' => 'api.geografia.provincia.index',       'uses' => 'ProvinciaController@index']);
        // Dependências para formulários
        // Detalhe
        Route::get('show/{id}',        ['as' => 'api.geografia.provincia.show',        'uses' => 'ProvinciaController@show']);
        // Criar
        Route::post('store',           ['as' => 'api.geografia.provincia.store',       'uses' => 'ProvinciaController@store']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'api.geografia.provincia.update',      'uses' => 'ProvinciaController@update']);
        // Soft delete
        Route::delete('destroy/{id}',     ['as' => 'api.geografia.provincia.destroy',     'uses' => 'ProvinciaController@destroy']);
        // Force delete
        Route::delete('purge/{id}',       ['as' => 'api.geografia.provincia.purge',       'uses' => 'ProvinciaController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'api.geografia.provincia.restore',     'uses' => 'ProvinciaController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'api.geografia.provincia.trashed',     'uses' => 'ProvinciaController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'api.geografia.provincia.restoreAll',  'uses' => 'ProvinciaController@restoreAll']);
        // Eliminar todos permanentemente
        Route::delete('deleteAll',        ['as' => 'api.geografia.provincia.deleteAll',   'uses' => 'ProvinciaController@deleteAll']);
        // Autocomplete Select2 / FK


    });
    // ── Municípios ──────────────────────────────────
    Route::prefix('municipio')->group(function () {
        // Listagem paginada
        Route::get('index',            ['as' => 'api.geografia.municipio.index',       'uses' => 'MunicipioController@index']);
        // Dependências para formulários
        // Detalhe
        Route::get('show/{id}',        ['as' => 'api.geografia.municipio.show',        'uses' => 'MunicipioController@show']);
        // Criar
        Route::post('store',           ['as' => 'api.geografia.municipio.store',       'uses' => 'MunicipioController@store']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'api.geografia.municipio.update',      'uses' => 'MunicipioController@update']);
        // Soft delete
        Route::delete('destroy/{id}',     ['as' => 'api.geografia.municipio.destroy',     'uses' => 'MunicipioController@destroy']);
        // Force delete
        Route::delete('purge/{id}',       ['as' => 'api.geografia.municipio.purge',       'uses' => 'MunicipioController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'api.geografia.municipio.restore',     'uses' => 'MunicipioController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'api.geografia.municipio.trashed',     'uses' => 'MunicipioController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'api.geografia.municipio.restoreAll',  'uses' => 'MunicipioController@restoreAll']);
        // Eliminar todos permanentemente
        Route::delete('deleteAll',        ['as' => 'api.geografia.municipio.deleteAll',   'uses' => 'MunicipioController@deleteAll']);
        // Autocomplete Select2 / FK


    });
    // ── Governadores ──────────────────────────────────
    Route::prefix('governador')->group(function () {
        // Listagem paginada
        Route::get('index',            ['as' => 'api.geografia.governador.index',       'uses' => 'GovernadorController@index']);
        // Dependências para formulários
        // Detalhe
        Route::get('show/{id}',        ['as' => 'api.geografia.governador.show',        'uses' => 'GovernadorController@show']);
        // Criar
        Route::post('store',           ['as' => 'api.geografia.governador.store',       'uses' => 'GovernadorController@store']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'api.geografia.governador.update',      'uses' => 'GovernadorController@update']);
        // Soft delete
        Route::delete('destroy/{id}',     ['as' => 'api.geografia.governador.destroy',     'uses' => 'GovernadorController@destroy']);
        // Force delete
        Route::delete('purge/{id}',       ['as' => 'api.geografia.governador.purge',       'uses' => 'GovernadorController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'api.geografia.governador.restore',     'uses' => 'GovernadorController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'api.geografia.governador.trashed',     'uses' => 'GovernadorController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'api.geografia.governador.restoreAll',  'uses' => 'GovernadorController@restoreAll']);
        // Eliminar todos permanentemente
        Route::delete('deleteAll',        ['as' => 'api.geografia.governador.deleteAll',   'uses' => 'GovernadorController@deleteAll']);
        // Autocomplete Select2 / FK


    });
    // ── Vice-Governadores ──────────────────────────────────
    Route::prefix('vice_governador')->group(function () {
        // Listagem paginada
        Route::get('index',            ['as' => 'api.geografia.vice_governador.index',       'uses' => 'ViceGovernadorController@index']);
        // Dependências para formulários
        // Detalhe
        Route::get('show/{id}',        ['as' => 'api.geografia.vice_governador.show',        'uses' => 'ViceGovernadorController@show']);
        // Criar
        Route::post('store',           ['as' => 'api.geografia.vice_governador.store',       'uses' => 'ViceGovernadorController@store']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'api.geografia.vice_governador.update',      'uses' => 'ViceGovernadorController@update']);
        // Soft delete
        Route::delete('destroy/{id}',     ['as' => 'api.geografia.vice_governador.destroy',     'uses' => 'ViceGovernadorController@destroy']);
        // Force delete
        Route::delete('purge/{id}',       ['as' => 'api.geografia.vice_governador.purge',       'uses' => 'ViceGovernadorController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'api.geografia.vice_governador.restore',     'uses' => 'ViceGovernadorController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'api.geografia.vice_governador.trashed',     'uses' => 'ViceGovernadorController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'api.geografia.vice_governador.restoreAll',  'uses' => 'ViceGovernadorController@restoreAll']);
        // Eliminar todos permanentemente
        Route::delete('deleteAll',        ['as' => 'api.geografia.vice_governador.deleteAll',   'uses' => 'ViceGovernadorController@deleteAll']);
        // Autocomplete Select2 / FK


    });
    // ── Comunas ──────────────────────────────────
    Route::prefix('comuna')->group(function () {
        // Listagem paginada
        Route::get('index',            ['as' => 'api.geografia.comuna.index',       'uses' => 'ComunaController@index']);
        // Dependências para formulários
        // Detalhe
        Route::get('show/{id}',        ['as' => 'api.geografia.comuna.show',        'uses' => 'ComunaController@show']);
        // Criar
        Route::post('store',           ['as' => 'api.geografia.comuna.store',       'uses' => 'ComunaController@store']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'api.geografia.comuna.update',      'uses' => 'ComunaController@update']);
        // Soft delete
        Route::delete('destroy/{id}',     ['as' => 'api.geografia.comuna.destroy',     'uses' => 'ComunaController@destroy']);
        // Force delete
        Route::delete('purge/{id}',       ['as' => 'api.geografia.comuna.purge',       'uses' => 'ComunaController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'api.geografia.comuna.restore',     'uses' => 'ComunaController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'api.geografia.comuna.trashed',     'uses' => 'ComunaController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'api.geografia.comuna.restoreAll',  'uses' => 'ComunaController@restoreAll']);
        // Eliminar todos permanentemente
        Route::delete('deleteAll',        ['as' => 'api.geografia.comuna.deleteAll',   'uses' => 'ComunaController@deleteAll']);
        // Autocomplete Select2 / FK


    });
    // ── Distritos ──────────────────────────────────
    Route::prefix('distrito')->group(function () {
        // Listagem paginada
        Route::get('index',            ['as' => 'api.geografia.distrito.index',       'uses' => 'DistritoController@index']);
        // Dependências para formulários
        // Detalhe
        Route::get('show/{id}',        ['as' => 'api.geografia.distrito.show',        'uses' => 'DistritoController@show']);
        // Criar
        Route::post('store',           ['as' => 'api.geografia.distrito.store',       'uses' => 'DistritoController@store']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'api.geografia.distrito.update',      'uses' => 'DistritoController@update']);
        // Soft delete
        Route::delete('destroy/{id}',     ['as' => 'api.geografia.distrito.destroy',     'uses' => 'DistritoController@destroy']);
        // Force delete
        Route::delete('purge/{id}',       ['as' => 'api.geografia.distrito.purge',       'uses' => 'DistritoController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'api.geografia.distrito.restore',     'uses' => 'DistritoController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'api.geografia.distrito.trashed',     'uses' => 'DistritoController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'api.geografia.distrito.restoreAll',  'uses' => 'DistritoController@restoreAll']);
        // Eliminar todos permanentemente
        Route::delete('deleteAll',        ['as' => 'api.geografia.distrito.deleteAll',   'uses' => 'DistritoController@deleteAll']);
        // Autocomplete Select2 / FK


    });
});
