<?php

use Illuminate\Support\Facades\Route;

// Site público: apresentação do projecto e documentação da API.
Route::get('/', [\App\Http\Controllers\Site\SiteController::class, 'home'])->name('site.home');
Route::get('/docs', [\App\Http\Controllers\Site\SiteController::class, 'docs'])->name('site.docs');

require __DIR__ . '/painel/geografia.php';
require __DIR__ . '/painel/sistema.php';

require __DIR__ . '/painel/system.php';
