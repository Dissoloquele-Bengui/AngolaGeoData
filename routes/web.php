<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('system.dashboard.index');
    }
    return redirect()->route('login');
})->name('site.home');

require __DIR__ . '/painel/geografia.php';
require __DIR__ . '/painel/sistema.php';

require __DIR__ . '/painel/system.php';
