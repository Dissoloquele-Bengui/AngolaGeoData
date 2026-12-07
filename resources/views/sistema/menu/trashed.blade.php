@extends('layouts.app')

@section('title', 'Menus eliminados')

@section('content')

<!-- ── Barra de acções topo ────────────────────────────────────────────────── -->
<x-actions.page-actions
    title="Menus eliminados"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Menus', 'url' => route('sistema.menu.index')],
        ['label' => 'Eliminados'],
    ]"
/>

<!-- ── Tabela de eliminados (Yajra DataTables Ajax) ───────────────────────── -->
<x-table.index
    ajaxUrl="{{ route('sistema.menu.trashed') }}"    :columns="[
        ['data' => 'group_vc_name', 'title' => 'Nome do Grupo'],
        ['data' => 'vc_name', 'title' => 'Nome do Menu'],
        ['data' => 'vc_slug', 'title' => 'Slug'],
        ['data' => 'vc_route_name', 'title' => 'Nome da Rota'],
        ['data' => 'vc_icon', 'title' => 'Ícone'],
        ['data' => 'bl_is_active', 'title' => 'Activo'],
        ['data' => 'deleted_at',          'title' => 'Eliminado em', 'width' => '160px'],
        ['data' => 'actions',             'title' => 'Ações', 'orderable' => false, 'searchable' => false, 'width' => '120px'],
    ]"
    tableId="menu-trashed-table"
    :exportable="false"
    :bulkActions="false"
    :pageLength="25"
/>

@endsection