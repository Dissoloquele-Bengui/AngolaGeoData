@extends('layouts.app')

@section('title', 'Municípios')

@section('content')


<x-actions.page-actions
    title="Municípios"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Municípios'],
    ]"
    onCreateClick="openModalMunicipioCreate()"
    createModel="Municipio"
    trashedUrl="{{ route('geografia.municipio.trashed') }}"
    exportUrl="{{ route('geografia.municipio.export') }}"
    tableId="municipio-table"
>
</x-actions.page-actions>

@if(session('business_rule_warn'))
    <x-ui.business-rule-warn
        :message="session('business_rule_warn.message')"
        :suggestions="session('business_rule_warn.suggestions', [])"
    />
@endif

<x-table.index
    ajaxUrl="{{ route('geografia.municipio.index') }}"
    data-tour="datatable"
    :columns="[
        ['data' => 'provincia_vc_nome', 'title' => 'Província'],

        ['data' => 'vc_nome', 'title' => 'Nome'],
        ['data' => 'vc_administrador', 'title' => 'Administrador'],
        ['data' => 'dt_data_fundacao', 'title' => 'Data de fundação'],
        ['data' => 'it_numero_comunas', 'title' => 'Número de comunas'],
        ['data' => 'it_numero_distritos', 'title' => 'Número de distritos'],


        ['data' => 'actions', 'title' => 'Ações', 'orderable' => false, 'searchable' => false, 'width' => '120px'],
    ]"
    tableId="municipio-table"
    :exportable="true"
    :bulkActions="true"
    model="geografia.municipio"
/>



@include('geografia.municipio._modal_form')

@endsection