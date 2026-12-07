<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    require __DIR__ . '/api/v1/auth.php';
    require __DIR__ . '/api/v1/publico.php';
    require __DIR__ . '/api/v1/geografia.php';
    require __DIR__ . '/api/v1/sistema.php';
});
