@extends('layouts.app')

@section('title', 'Módulos do Sistema eliminados')

@section('content')

<!-- ── Barra de acções topo ────────────────────────────────────────────────── -->
<x-actions.page-actions
    title="Módulos do Sistema eliminados"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Módulos do Sistema', 'url' => route('sistema.module.index')],
        ['label' => 'Eliminados'],
    ]"
/>

<!-- ── Tabela de eliminados (Yajra DataTables Ajax) ───────────────────────── -->
<x-table.index
    ajaxUrl="{{ route('sistema.module.trashed') }}"    :columns="[
        ['data' => 'vc_name', 'title' => 'Nome do Módulo'],
        ['data' => 'vc_slug', 'title' => 'Slug'],
        ['data' => 'tx_description', 'title' => 'Descrição'],
        ['data' => 'vc_icon', 'title' => 'Ícone'],
        ['data' => 'bl_is_active', 'title' => 'Activo'],
        ['data' => 'deleted_at',          'title' => 'Eliminado em', 'width' => '160px'],
        ['data' => 'actions',             'title' => 'Ações', 'orderable' => false, 'searchable' => false, 'width' => '120px'],
    ]"
    tableId="module-trashed-table"
    :exportable="false"
    :bulkActions="false"
    :pageLength="25"
/>

@endsection