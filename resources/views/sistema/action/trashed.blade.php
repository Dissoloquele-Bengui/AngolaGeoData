@extends('layouts.app')

@section('title', 'Acções eliminados')

@section('content')

<!-- ── Barra de acções topo ────────────────────────────────────────────────── -->
<x-actions.page-actions
    title="Acções eliminados"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Acções', 'url' => route('sistema.action.index')],
        ['label' => 'Eliminados'],
    ]"
/>

<!-- ── Tabela de eliminados (Yajra DataTables Ajax) ───────────────────────── -->
<x-table.index
    ajaxUrl="{{ route('sistema.action.trashed') }}"    :columns="[
        ['data' => 'vc_name', 'title' => 'Registo'],
        ['data' => 'deleted_at',          'title' => 'Eliminado em', 'width' => '160px'],
        ['data' => 'actions',             'title' => 'Ações', 'orderable' => false, 'searchable' => false, 'width' => '120px'],
    ]"
    tableId="action-trashed-table"
    :exportable="false"
    :bulkActions="false"
    :pageLength="25"
/>

@endsection