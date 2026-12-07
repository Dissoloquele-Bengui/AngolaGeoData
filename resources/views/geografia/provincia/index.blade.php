@extends('layouts.app')

@section('title', 'Províncias')

@section('content')


<x-actions.page-actions
    title="Províncias"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Províncias'],
    ]"
    onCreateClick="openModalProvinciaCreate()"
    createModel="Provincia"
    trashedUrl="{{ route('geografia.provincia.trashed') }}"
    exportUrl="{{ route('geografia.provincia.export') }}"
    tableId="provincia-table"
>
</x-actions.page-actions>

@if(session('business_rule_warn'))
    <x-ui.business-rule-warn
        :message="session('business_rule_warn.message')"
        :suggestions="session('business_rule_warn.suggestions', [])"
    />
@endif

<x-table.index
    ajaxUrl="{{ route('geografia.provincia.index') }}"
    data-tour="datatable"
    :columns="[

        ['data' => 'it_codigo', 'title' => 'Código'],
        ['data' => 'vc_nome', 'title' => 'Nome'],
        ['data' => 'vc_capital', 'title' => 'Capital'],
        ['data' => 'vc_linguas', 'title' => 'Línguas'],
        ['data' => 'vc_etnias', 'title' => 'Etnias'],
        ['data' => 'vc_extensao', 'title' => 'Extensão territorial'],
        ['data' => 'vc_densidade_populacional', 'title' => 'Densidade populacional'],
        ['data' => 'dt_data_fundacao', 'title' => 'Data de fundação'],
        ['data' => 'it_numero_municipios', 'title' => 'Número de municípios'],


        ['data' => 'actions', 'title' => 'Ações', 'orderable' => false, 'searchable' => false, 'width' => '120px'],
    ]"
    tableId="provincia-table"
    :exportable="true"
    :bulkActions="true"
    model="geografia.provincia"
/>



@include('geografia.provincia._modal_form')

@endsection