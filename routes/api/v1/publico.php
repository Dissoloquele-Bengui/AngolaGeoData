<?php

use App\Http\Controllers\Api\Publico\ComunaController;
use App\Http\Controllers\Api\Publico\DistritoController;
use App\Http\Controllers\Api\Publico\GovernoController;
use App\Http\Controllers\Api\Publico\MunicipioController;
use App\Http\Controllers\Api\Publico\ProvinciaController;
use App\Http\Controllers\Api\Publico\ResumoController;
use Illuminate\Support\Facades\Route;

/*
| API pública AngolaGeoData — só leitura, sem autenticação.
| Prefixo final: /api/v1/...
| A gestão (criar/editar/eliminar) fica nas rotas autenticadas /api/v1/geografia/*
| geradas pelo Express Code e no painel web.
*/
Route::middleware(['api', 'throttle:120,1'])
    ->name('api.publico.')
    ->group(function () {
        Route::get('estatisticas', [ResumoController::class, 'estatisticas'])->name('estatisticas');
        Route::get('pesquisa', [ResumoController::class, 'pesquisa'])->name('pesquisa');

        Route::get('provincias', [ProvinciaController::class, 'index'])->name('provincias.index');
        Route::get('provincias/{id}', [ProvinciaController::class, 'show'])->whereNumber('id')->name('provincias.show');
        Route::get('provincias/{id}/municipios', [ProvinciaController::class, 'municipios'])->whereNumber('id')->name('provincias.municipios');
        Route::get('provincias/{id}/governo', [ProvinciaController::class, 'governo'])->whereNumber('id')->name('provincias.governo');

        Route::get('municipios', [MunicipioController::class, 'index'])->name('municipios.index');
        Route::get('municipios/{id}', [MunicipioController::class, 'show'])->whereNumber('id')->name('municipios.show');
        Route::get('municipios/{id}/comunas', [MunicipioController::class, 'comunas'])->whereNumber('id')->name('municipios.comunas');
        Route::get('municipios/{id}/distritos', [MunicipioController::class, 'distritos'])->whereNumber('id')->name('municipios.distritos');

        Route::get('comunas', [ComunaController::class, 'index'])->name('comunas.index');
        Route::get('comunas/{id}', [ComunaController::class, 'show'])->whereNumber('id')->name('comunas.show');

        Route::get('distritos', [DistritoController::class, 'index'])->name('distritos.index');
        Route::get('distritos/{id}', [DistritoController::class, 'show'])->whereNumber('id')->name('distritos.show');

        Route::get('governadores', [GovernoController::class, 'governadores'])->name('governadores.index');
        Route::get('vice-governadores', [GovernoController::class, 'viceGovernadores'])->name('vice-governadores.index');
    });
