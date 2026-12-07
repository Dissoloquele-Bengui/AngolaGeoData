@extends('layouts.app')

@section('title', 'Comunas')

@section('content')


<x-actions.page-actions
    title="Comunas"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Comunas'],
    ]"
    onCreateClick="openModalComunaCreate()"
    createModel="Comuna"
    trashedUrl="{{ route('geografia.comuna.trashed') }}"
    tableId="comuna-table"
>
</x-actions.page-actions>

@if(session('business_rule_warn'))
    <x-ui.business-rule-warn
        :message="session('business_rule_warn.message')"
        :suggestions="session('business_rule_warn.suggestions', [])"
    />
@endif

<x-table.index
    ajaxUrl="{{ route('geografia.comuna.index') }}"
    data-tour="datatable"
    :columns="[
        ['data' => 'municipio_vc_nome', 'title' => 'Município'],

        ['data' => 'vc_nome', 'title' => 'Nome'],


        ['data' => 'actions', 'title' => 'Ações', 'orderable' => false, 'searchable' => false, 'width' => '120px'],
    ]"
    tableId="comuna-table"
    :bulkActions="true"
    model="geografia.comuna"
/>



@include('geografia.comuna._modal_form')

@endsection