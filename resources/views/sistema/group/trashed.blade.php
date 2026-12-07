@extends('layouts.app')

@section('title', 'Grupos de Menu eliminados')

@section('content')

<!-- ── Barra de acções topo ────────────────────────────────────────────────── -->
<x-actions.page-actions
    title="Grupos de Menu eliminados"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Grupos de Menu', 'url' => route('sistema.group.index')],
        ['label' => 'Eliminados'],
    ]"
/>

<!-- ── Tabela de eliminados (Yajra DataTables Ajax) ───────────────────────── -->
<x-table.index
    ajaxUrl="{{ route('sistema.group.trashed') }}"    :columns="[
        ['data' => 'module_vc_name', 'title' => 'Module'],
        
        ['data' => 'vc_name', 'title' => 'Nome do Grupo'],
        ['data' => 'vc_slug', 'title' => 'Slug'],
        ['data' => 'tx_description', 'title' => 'Descrição'],
        ['data' => 'vc_icon', 'title' => 'Ícone'],
        ['data' => 'bl_is_active', 'title' => 'Activo'],
        ['data' => 'deleted_at',          'title' => 'Eliminado em', 'width' => '160px'],
        ['data' => 'actions',             'title' => 'Ações', 'orderable' => false, 'searchable' => false, 'width' => '120px'],
    ]"
    tableId="group-trashed-table"
    :exportable="false"
    :bulkActions="false"
    :pageLength="25"
/>

@endsection