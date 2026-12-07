<?php

namespace App\Http\Controllers\Painel\System;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Controllers\Controller;
use App\Queries\Dashboards\DashboardGeralQuery;
use Illuminate\Support\Str;

/**
 * Dashboard principal — resolve o dashboard correcto pelo role do utilizador.
 * Gerado automaticamente — não editar manualmente.
 */
class DashboardController extends Controller
{
    /**
     * Resolve e executa o dashboard do role autenticado.
     */
    public function index(Request $request): mixed
    {
        

        $userRole = auth()->user()->role?->vc_name ?? 'member';

        $queryClass = match ($userRole) {
            'super-admin' => DashboardGeralQuery::class,
            'admin' => DashboardGeralQuery::class,
            default      => DashboardGeralQuery::class,
        };

        $roleSlug = match ($userRole) {
            'super-admin' => 'geral',
            'admin' => 'geral',
            default      => 'geral',
        };
        $data = (new $queryClass())->run();

        $kpis       = $data['kpis'] ?? [];
        $trends     = $data['trends'] ?? [];
        $charts     = $data['charts'] ?? [];
        $quickLists = $data['quick_lists'] ?? [];

        return view('system.dashboard.index', compact('data', 'kpis', 'trends', 'charts', 'quickLists', 'userRole', 'roleSlug'));
    }
}