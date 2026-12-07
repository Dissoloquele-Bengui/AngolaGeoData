<?php

use Illuminate\Support\Facades\Route;

// Rotas Painel - sistema
Route::prefix('sistema')
    ->middleware(['web', 'auth'])
    ->namespace('App\Http\Controllers\Painel\Sistema')
    ->group(function () {
    // ── Papéis ──────────────────────────────────
    Route::prefix('role')->group(function () {
        // Listagem
        Route::get('index',            ['as' => 'sistema.role.index',      'uses' => 'RoleController@index']);
        // Criação
        Route::get('create',           ['as' => 'sistema.role.create',     'uses' => 'RoleController@create']);
        // Guardar
        Route::post('store',           ['as' => 'sistema.role.store',      'uses' => 'RoleController@store']);
        // Detalhe
        Route::get('show/{id}',        ['as' => 'sistema.role.show',       'uses' => 'RoleController@show']);
        // Edição
        Route::get('edit/{id}',        ['as' => 'sistema.role.edit',       'uses' => 'RoleController@edit']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'sistema.role.update',     'uses' => 'RoleController@update']);
        // Soft delete
        Route::post('destroy/{id}',     ['as' => 'sistema.role.destroy',    'uses' => 'RoleController@destroy']);
        // Force delete
        Route::post('purge/{id}',       ['as' => 'sistema.role.purge',      'uses' => 'RoleController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'sistema.role.restore',    'uses' => 'RoleController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'sistema.role.trashed',    'uses' => 'RoleController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'sistema.role.restoreAll', 'uses' => 'RoleController@restoreAll']);
        // Eliminar todos permanentemente
        Route::post('deleteAll',        ['as' => 'sistema.role.deleteAll',  'uses' => 'RoleController@deleteAll']);
        // Select2 — opções para campos FK que referenciam esta entidade
        Route::get('select2',          ['as' => 'sistema.role.select2',    'uses' => 'RoleController@select2']);


        // ── sortable ─────────────────────────────────────────────
        Route::patch('reorder',        ['as' => 'sistema.role.reorder',    'uses' => 'RoleController@reorder']);
    });
    // ── Utilizadores ──────────────────────────────────
    Route::prefix('user')->group(function () {
        // Listagem
        Route::get('index',            ['as' => 'sistema.user.index',      'uses' => 'UserController@index']);
        // Criação
        Route::get('create',           ['as' => 'sistema.user.create',     'uses' => 'UserController@create']);
        // Guardar
        Route::post('store',           ['as' => 'sistema.user.store',      'uses' => 'UserController@store']);
        // Detalhe
        Route::get('show/{id}',        ['as' => 'sistema.user.show',       'uses' => 'UserController@show']);
        // Edição
        Route::get('edit/{id}',        ['as' => 'sistema.user.edit',       'uses' => 'UserController@edit']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'sistema.user.update',     'uses' => 'UserController@update']);
        // Soft delete
        Route::post('destroy/{id}',     ['as' => 'sistema.user.destroy',    'uses' => 'UserController@destroy']);
        // Force delete
        Route::post('purge/{id}',       ['as' => 'sistema.user.purge',      'uses' => 'UserController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'sistema.user.restore',    'uses' => 'UserController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'sistema.user.trashed',    'uses' => 'UserController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'sistema.user.restoreAll', 'uses' => 'UserController@restoreAll']);
        // Eliminar todos permanentemente
        Route::post('deleteAll',        ['as' => 'sistema.user.deleteAll',  'uses' => 'UserController@deleteAll']);
        // Select2 — opções para campos FK que referenciam esta entidade
        Route::get('select2',          ['as' => 'sistema.user.select2',    'uses' => 'UserController@select2']);


        // ── exportable ───────────────────────────────────────────
        Route::get('export',           ['as' => 'sistema.user.export',     'uses' => 'UserController@export']);
        // ── media ────────────────────────────────────────────────
        Route::post('{id}/media',             ['as' => 'sistema.user.media.store',   'uses' => 'UserController@uploadMedia']);
        Route::patch('{id}/media/reorder',    ['as' => 'sistema.user.media.reorder', 'uses' => 'UserController@reorderMedia']);
        Route::match(['post', 'delete'], '{id}/media/{mediaId}', ['as' => 'sistema.user.media.destroy', 'uses' => 'UserController@deleteMedia']);
    });
});
