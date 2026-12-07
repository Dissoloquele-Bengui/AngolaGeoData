@extends('layouts.app')

@section('title', 'Comunas eliminados')

@section('content')

<!-- ── Barra de acções topo ────────────────────────────────────────────────── -->
<x-actions.page-actions
    title="Comunas eliminados"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Comunas', 'url' => route('geografia.comuna.index')],
        ['label' => 'Eliminados'],
    ]"
/>

<!-- ── Tabela de eliminados (Yajra DataTables Ajax) ───────────────────────── -->
<x-table.index
    ajaxUrl="{{ route('geografia.comuna.trashed') }}"    :columns="[
        ['data' => 'vc_nome', 'title' => 'Registo'],
        ['data' => 'deleted_at',          'title' => 'Eliminado em', 'width' => '160px'],
        ['data' => 'actions',             'title' => 'Ações', 'orderable' => false, 'searchable' => false, 'width' => '120px'],
    ]"
    tableId="comuna-trashed-table"
    :exportable="false"
    :bulkActions="false"
    :pageLength="25"
/>

@endsection