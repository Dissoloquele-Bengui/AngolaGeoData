<?php

use Illuminate\Support\Facades\Route;

// Rotas Painel - geografia
Route::prefix('geografia')
    ->middleware(['web', 'auth'])
    ->namespace('App\Http\Controllers\Painel\Geografia')
    ->group(function () {
    // ── Províncias ──────────────────────────────────
    Route::prefix('provincia')->group(function () {
        // Listagem
        Route::get('index',            ['as' => 'geografia.provincia.index',      'uses' => 'ProvinciaController@index']);
        // Criação
        Route::get('create',           ['as' => 'geografia.provincia.create',     'uses' => 'ProvinciaController@create']);
        // Guardar
        Route::post('store',           ['as' => 'geografia.provincia.store',      'uses' => 'ProvinciaController@store']);
        // Detalhe
        Route::get('show/{id}',        ['as' => 'geografia.provincia.show',       'uses' => 'ProvinciaController@show']);
        // Edição
        Route::get('edit/{id}',        ['as' => 'geografia.provincia.edit',       'uses' => 'ProvinciaController@edit']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'geografia.provincia.update',     'uses' => 'ProvinciaController@update']);
        // Soft delete
        Route::post('destroy/{id}',     ['as' => 'geografia.provincia.destroy',    'uses' => 'ProvinciaController@destroy']);
        // Force delete
        Route::post('purge/{id}',       ['as' => 'geografia.provincia.purge',      'uses' => 'ProvinciaController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'geografia.provincia.restore',    'uses' => 'ProvinciaController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'geografia.provincia.trashed',    'uses' => 'ProvinciaController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'geografia.provincia.restoreAll', 'uses' => 'ProvinciaController@restoreAll']);
        // Eliminar todos permanentemente
        Route::post('deleteAll',        ['as' => 'geografia.provincia.deleteAll',  'uses' => 'ProvinciaController@deleteAll']);
        // Select2 — opções para campos FK que referenciam esta entidade
        Route::get('select2',          ['as' => 'geografia.provincia.select2',    'uses' => 'ProvinciaController@select2']);


        // ── exportable ───────────────────────────────────────────
        Route::get('export',           ['as' => 'geografia.provincia.export',     'uses' => 'ProvinciaController@export']);
    });
    // ── Municípios ──────────────────────────────────
    Route::prefix('municipio')->group(function () {
        // Listagem
        Route::get('index',            ['as' => 'geografia.municipio.index',      'uses' => 'MunicipioController@index']);
        // Criação
        Route::get('create',           ['as' => 'geografia.municipio.create',     'uses' => 'MunicipioController@create']);
        // Guardar
        Route::post('store',           ['as' => 'geografia.municipio.store',      'uses' => 'MunicipioController@store']);
        // Detalhe
        Route::get('show/{id}',        ['as' => 'geografia.municipio.show',       'uses' => 'MunicipioController@show']);
        // Edição
        Route::get('edit/{id}',        ['as' => 'geografia.municipio.edit',       'uses' => 'MunicipioController@edit']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'geografia.municipio.update',     'uses' => 'MunicipioController@update']);
        // Soft delete
        Route::post('destroy/{id}',     ['as' => 'geografia.municipio.destroy',    'uses' => 'MunicipioController@destroy']);
        // Force delete
        Route::post('purge/{id}',       ['as' => 'geografia.municipio.purge',      'uses' => 'MunicipioController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'geografia.municipio.restore',    'uses' => 'MunicipioController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'geografia.municipio.trashed',    'uses' => 'MunicipioController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'geografia.municipio.restoreAll', 'uses' => 'MunicipioController@restoreAll']);
        // Eliminar todos permanentemente
        Route::post('deleteAll',        ['as' => 'geografia.municipio.deleteAll',  'uses' => 'MunicipioController@deleteAll']);
        // Select2 — opções para campos FK que referenciam esta entidade
        Route::get('select2',          ['as' => 'geografia.municipio.select2',    'uses' => 'MunicipioController@select2']);


        // ── exportable ───────────────────────────────────────────
        Route::get('export',           ['as' => 'geografia.municipio.export',     'uses' => 'MunicipioController@export']);
    });
    // ── Governadores ──────────────────────────────────
    Route::prefix('governador')->group(function () {
        // Listagem
        Route::get('index',            ['as' => 'geografia.governador.index',      'uses' => 'GovernadorController@index']);
        // Criação
        Route::get('create',           ['as' => 'geografia.governador.create',     'uses' => 'GovernadorController@create']);
        // Guardar
        Route::post('store',           ['as' => 'geografia.governador.store',      'uses' => 'GovernadorController@store']);
        // Detalhe
        Route::get('show/{id}',        ['as' => 'geografia.governador.show',       'uses' => 'GovernadorController@show']);
        // Edição
        Route::get('edit/{id}',        ['as' => 'geografia.governador.edit',       'uses' => 'GovernadorController@edit']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'geografia.governador.update',     'uses' => 'GovernadorController@update']);
        // Soft delete
        Route::post('destroy/{id}',     ['as' => 'geografia.governador.destroy',    'uses' => 'GovernadorController@destroy']);
        // Force delete
        Route::post('purge/{id}',       ['as' => 'geografia.governador.purge',      'uses' => 'GovernadorController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'geografia.governador.restore',    'uses' => 'GovernadorController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'geografia.governador.trashed',    'uses' => 'GovernadorController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'geografia.governador.restoreAll', 'uses' => 'GovernadorController@restoreAll']);
        // Eliminar todos permanentemente
        Route::post('deleteAll',        ['as' => 'geografia.governador.deleteAll',  'uses' => 'GovernadorController@deleteAll']);
        // Select2 — opções para campos FK que referenciam esta entidade
        Route::get('select2',          ['as' => 'geografia.governador.select2',    'uses' => 'GovernadorController@select2']);


    });
    // ── Vice-Governadores ──────────────────────────────────
    Route::prefix('vice_governador')->group(function () {
        // Listagem
        Route::get('index',            ['as' => 'geografia.vice_governador.index',      'uses' => 'ViceGovernadorController@index']);
        // Criação
        Route::get('create',           ['as' => 'geografia.vice_governador.create',     'uses' => 'ViceGovernadorController@create']);
        // Guardar
        Route::post('store',           ['as' => 'geografia.vice_governador.store',      'uses' => 'ViceGovernadorController@store']);
        // Detalhe
        Route::get('show/{id}',        ['as' => 'geografia.vice_governador.show',       'uses' => 'ViceGovernadorController@show']);
        // Edição
        Route::get('edit/{id}',        ['as' => 'geografia.vice_governador.edit',       'uses' => 'ViceGovernadorController@edit']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'geografia.vice_governador.update',     'uses' => 'ViceGovernadorController@update']);
        // Soft delete
        Route::post('destroy/{id}',     ['as' => 'geografia.vice_governador.destroy',    'uses' => 'ViceGovernadorController@destroy']);
        // Force delete
        Route::post('purge/{id}',       ['as' => 'geografia.vice_governador.purge',      'uses' => 'ViceGovernadorController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'geografia.vice_governador.restore',    'uses' => 'ViceGovernadorController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'geografia.vice_governador.trashed',    'uses' => 'ViceGovernadorController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'geografia.vice_governador.restoreAll', 'uses' => 'ViceGovernadorController@restoreAll']);
        // Eliminar todos permanentemente
        Route::post('deleteAll',        ['as' => 'geografia.vice_governador.deleteAll',  'uses' => 'ViceGovernadorController@deleteAll']);
        // Select2 — opções para campos FK que referenciam esta entidade
        Route::get('select2',          ['as' => 'geografia.vice_governador.select2',    'uses' => 'ViceGovernadorController@select2']);


    });
    // ── Comunas ──────────────────────────────────
    Route::prefix('comuna')->group(function () {
        // Listagem
        Route::get('index',            ['as' => 'geografia.comuna.index',      'uses' => 'ComunaController@index']);
        // Criação
        Route::get('create',           ['as' => 'geografia.comuna.create',     'uses' => 'ComunaController@create']);
        // Guardar
        Route::post('store',           ['as' => 'geografia.comuna.store',      'uses' => 'ComunaController@store']);
        // Detalhe
        Route::get('show/{id}',        ['as' => 'geografia.comuna.show',       'uses' => 'ComunaController@show']);
        // Edição
        Route::get('edit/{id}',        ['as' => 'geografia.comuna.edit',       'uses' => 'ComunaController@edit']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'geografia.comuna.update',     'uses' => 'ComunaController@update']);
        // Soft delete
        Route::post('destroy/{id}',     ['as' => 'geografia.comuna.destroy',    'uses' => 'ComunaController@destroy']);
        // Force delete
        Route::post('purge/{id}',       ['as' => 'geografia.comuna.purge',      'uses' => 'ComunaController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'geografia.comuna.restore',    'uses' => 'ComunaController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'geografia.comuna.trashed',    'uses' => 'ComunaController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'geografia.comuna.restoreAll', 'uses' => 'ComunaController@restoreAll']);
        // Eliminar todos permanentemente
        Route::post('deleteAll',        ['as' => 'geografia.comuna.deleteAll',  'uses' => 'ComunaController@deleteAll']);
        // Select2 — opções para campos FK que referenciam esta entidade
        Route::get('select2',          ['as' => 'geografia.comuna.select2',    'uses' => 'ComunaController@select2']);


    });
    // ── Distritos ──────────────────────────────────
    Route::prefix('distrito')->group(function () {
        // Listagem
        Route::get('index',            ['as' => 'geografia.distrito.index',      'uses' => 'DistritoController@index']);
        // Criação
        Route::get('create',           ['as' => 'geografia.distrito.create',     'uses' => 'DistritoController@create']);
        // Guardar
        Route::post('store',           ['as' => 'geografia.distrito.store',      'uses' => 'DistritoController@store']);
        // Detalhe
        Route::get('show/{id}',        ['as' => 'geografia.distrito.show',       'uses' => 'DistritoController@show']);
        // Edição
        Route::get('edit/{id}',        ['as' => 'geografia.distrito.edit',       'uses' => 'DistritoController@edit']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'geografia.distrito.update',     'uses' => 'DistritoController@update']);
        // Soft delete
        Route::post('destroy/{id}',     ['as' => 'geografia.distrito.destroy',    'uses' => 'DistritoController@destroy']);
        // Force delete
        Route::post('purge/{id}',       ['as' => 'geografia.distrito.purge',      'uses' => 'DistritoController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'geografia.distrito.restore',    'uses' => 'DistritoController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'geografia.distrito.trashed',    'uses' => 'DistritoController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'geografia.distrito.restoreAll', 'uses' => 'DistritoController@restoreAll']);
        // Eliminar todos permanentemente
        Route::post('deleteAll',        ['as' => 'geografia.distrito.deleteAll',  'uses' => 'DistritoController@deleteAll']);
        // Select2 — opções para campos FK que referenciam esta entidade
        Route::get('select2',          ['as' => 'geografia.distrito.select2',    'uses' => 'DistritoController@select2']);


    });
    // ── Recolha de dados (scraper Python) ──────────────────────────────────
    Route::prefix('scraper')->group(function () {
        Route::get('index',        ['as' => 'geografia.scraper.index',    'uses' => 'ScraperController@index']);
        Route::post('store',       ['as' => 'geografia.scraper.store',    'uses' => 'ScraperController@store']);
        Route::post('importar',    ['as' => 'geografia.scraper.importar', 'uses' => 'ScraperController@importar']);
        Route::get('show/{id}',    ['as' => 'geografia.scraper.show',     'uses' => 'ScraperController@show'])->whereNumber('id');
        Route::get('status/{id}',  ['as' => 'geografia.scraper.status',   'uses' => 'ScraperController@status'])->whereNumber('id');
    });
});
