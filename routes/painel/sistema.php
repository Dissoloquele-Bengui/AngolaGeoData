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
    // ── Acções ──────────────────────────────────
    Route::prefix('action')->group(function () {
        // Listagem
        Route::get('index',            ['as' => 'sistema.action.index',      'uses' => 'ActionController@index']);
        // Criação
        Route::get('create',           ['as' => 'sistema.action.create',     'uses' => 'ActionController@create']);
        // Guardar
        Route::post('store',           ['as' => 'sistema.action.store',      'uses' => 'ActionController@store']);
        // Detalhe
        Route::get('show/{id}',        ['as' => 'sistema.action.show',       'uses' => 'ActionController@show']);
        // Edição
        Route::get('edit/{id}',        ['as' => 'sistema.action.edit',       'uses' => 'ActionController@edit']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'sistema.action.update',     'uses' => 'ActionController@update']);
        // Soft delete
        Route::post('destroy/{id}',     ['as' => 'sistema.action.destroy',    'uses' => 'ActionController@destroy']);
        // Force delete
        Route::post('purge/{id}',       ['as' => 'sistema.action.purge',      'uses' => 'ActionController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'sistema.action.restore',    'uses' => 'ActionController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'sistema.action.trashed',    'uses' => 'ActionController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'sistema.action.restoreAll', 'uses' => 'ActionController@restoreAll']);
        // Eliminar todos permanentemente
        Route::delete('deleteAll',        ['as' => 'sistema.action.deleteAll',  'uses' => 'ActionController@deleteAll']);
        // Select2 — opções para campos FK que referenciam esta entidade
        Route::get('select2',          ['as' => 'sistema.action.select2',    'uses' => 'ActionController@select2']);

        // Listar role_menu_permissions do Acção
        Route::get('{id}/role_menu_permissions', ['as' => 'sistema.action.role_menu_permissions', 'uses' => 'ActionController@role_menu_permissions']);

    });
    // ── Módulos do Sistema ──────────────────────────────────
    Route::prefix('module')->group(function () {
        // Listagem
        Route::get('index',            ['as' => 'sistema.module.index',      'uses' => 'ModuleController@index']);
        // Criação
        Route::get('create',           ['as' => 'sistema.module.create',     'uses' => 'ModuleController@create']);
        // Guardar
        Route::post('store',           ['as' => 'sistema.module.store',      'uses' => 'ModuleController@store']);
        // Detalhe
        Route::get('show/{id}',        ['as' => 'sistema.module.show',       'uses' => 'ModuleController@show']);
        // Edição
        Route::get('edit/{id}',        ['as' => 'sistema.module.edit',       'uses' => 'ModuleController@edit']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'sistema.module.update',     'uses' => 'ModuleController@update']);
        // Soft delete
        Route::post('destroy/{id}',     ['as' => 'sistema.module.destroy',    'uses' => 'ModuleController@destroy']);
        // Force delete
        Route::post('purge/{id}',       ['as' => 'sistema.module.purge',      'uses' => 'ModuleController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'sistema.module.restore',    'uses' => 'ModuleController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'sistema.module.trashed',    'uses' => 'ModuleController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'sistema.module.restoreAll', 'uses' => 'ModuleController@restoreAll']);
        // Eliminar todos permanentemente
        Route::delete('deleteAll',        ['as' => 'sistema.module.deleteAll',  'uses' => 'ModuleController@deleteAll']);
        // Select2 — opções para campos FK que referenciam esta entidade
        Route::get('select2',          ['as' => 'sistema.module.select2',    'uses' => 'ModuleController@select2']);

        // Listar groups do Módulo do Sistema
        Route::get('{id}/groups', ['as' => 'sistema.module.groups', 'uses' => 'ModuleController@groups']);

        // ── sortable ─────────────────────────────────────────────
        Route::patch('reorder',        ['as' => 'sistema.module.reorder',    'uses' => 'ModuleController@reorder']);
    });
    // ── Grupos de Menu ──────────────────────────────────
    Route::prefix('group')->group(function () {
        // Listagem
        Route::get('index',            ['as' => 'sistema.group.index',      'uses' => 'GroupController@index']);
        // Criação
        Route::get('create',           ['as' => 'sistema.group.create',     'uses' => 'GroupController@create']);
        // Guardar
        Route::post('store',           ['as' => 'sistema.group.store',      'uses' => 'GroupController@store']);
        // Detalhe
        Route::get('show/{id}',        ['as' => 'sistema.group.show',       'uses' => 'GroupController@show']);
        // Edição
        Route::get('edit/{id}',        ['as' => 'sistema.group.edit',       'uses' => 'GroupController@edit']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'sistema.group.update',     'uses' => 'GroupController@update']);
        // Soft delete
        Route::post('destroy/{id}',     ['as' => 'sistema.group.destroy',    'uses' => 'GroupController@destroy']);
        // Force delete
        Route::post('purge/{id}',       ['as' => 'sistema.group.purge',      'uses' => 'GroupController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'sistema.group.restore',    'uses' => 'GroupController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'sistema.group.trashed',    'uses' => 'GroupController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'sistema.group.restoreAll', 'uses' => 'GroupController@restoreAll']);
        // Eliminar todos permanentemente
        Route::delete('deleteAll',        ['as' => 'sistema.group.deleteAll',  'uses' => 'GroupController@deleteAll']);
        // Select2 — opções para campos FK que referenciam esta entidade
        Route::get('select2',          ['as' => 'sistema.group.select2',    'uses' => 'GroupController@select2']);

        // Listar menus do Grupo de Menu
        Route::get('{id}/menus', ['as' => 'sistema.group.menus', 'uses' => 'GroupController@menus']);

        // ── sortable ─────────────────────────────────────────────
        Route::patch('reorder',        ['as' => 'sistema.group.reorder',    'uses' => 'GroupController@reorder']);
    });
    // ── Menus ──────────────────────────────────
    Route::prefix('menu')->group(function () {
        // Listagem
        Route::get('index',            ['as' => 'sistema.menu.index',      'uses' => 'MenuController@index']);
        // Criação
        Route::get('create',           ['as' => 'sistema.menu.create',     'uses' => 'MenuController@create']);
        // Guardar
        Route::post('store',           ['as' => 'sistema.menu.store',      'uses' => 'MenuController@store']);
        // Detalhe
        Route::get('show/{id}',        ['as' => 'sistema.menu.show',       'uses' => 'MenuController@show']);
        // Edição
        Route::get('edit/{id}',        ['as' => 'sistema.menu.edit',       'uses' => 'MenuController@edit']);
        // Actualizar
        Route::post('update/{id}',     ['as' => 'sistema.menu.update',     'uses' => 'MenuController@update']);
        // Soft delete
        Route::post('destroy/{id}',     ['as' => 'sistema.menu.destroy',    'uses' => 'MenuController@destroy']);
        // Force delete
        Route::post('purge/{id}',       ['as' => 'sistema.menu.purge',      'uses' => 'MenuController@purge']);
        // Restaurar
        Route::post('restore/{id}',     ['as' => 'sistema.menu.restore',    'uses' => 'MenuController@restore']);
        // Eliminados
        Route::get('trashed',          ['as' => 'sistema.menu.trashed',    'uses' => 'MenuController@trashed']);
        // Restaurar todos
        Route::post('restoreAll',       ['as' => 'sistema.menu.restoreAll', 'uses' => 'MenuController@restoreAll']);
        // Eliminar todos permanentemente
        Route::delete('deleteAll',        ['as' => 'sistema.menu.deleteAll',  'uses' => 'MenuController@deleteAll']);
        // Select2 — opções para campos FK que referenciam esta entidade
        Route::get('select2',          ['as' => 'sistema.menu.select2',    'uses' => 'MenuController@select2']);

        // Listar role_menu_permissions do Menu
        Route::get('{id}/role_menu_permissions', ['as' => 'sistema.menu.role_menu_permissions', 'uses' => 'MenuController@role_menu_permissions']);

        // ── sortable ─────────────────────────────────────────────
        Route::patch('reorder',        ['as' => 'sistema.menu.reorder',    'uses' => 'MenuController@reorder']);
    });
});
