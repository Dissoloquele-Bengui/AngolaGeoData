@extends('layouts.app')

@section('title', 'Vice-Governadores eliminados')

@section('content')

<!-- ── Barra de acções topo ────────────────────────────────────────────────── -->
<x-actions.page-actions
    title="Vice-Governadores eliminados"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Vice-Governadores', 'url' => route('geografia.vice_governador.index')],
        ['label' => 'Eliminados'],
    ]"
/>

<!-- ── Tabela de eliminados (Yajra DataTables Ajax) ───────────────────────── -->
<x-table.index
    ajaxUrl="{{ route('geografia.vice_governador.trashed') }}"    :columns="[
        ['data' => 'vc_nome', 'title' => 'Registo'],
        ['data' => 'deleted_at',          'title' => 'Eliminado em', 'width' => '160px'],
        ['data' => 'actions',             'title' => 'Ações', 'orderable' => false, 'searchable' => false, 'width' => '120px'],
    ]"
    tableId="vice_governador-trashed-table"
    :exportable="false"
    :bulkActions="false"
    :pageLength="25"
/>

@endsection