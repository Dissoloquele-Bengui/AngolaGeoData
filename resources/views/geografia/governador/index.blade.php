@extends('layouts.app')

@section('title', 'Governadores')

@section('content')


<x-actions.page-actions
    title="Governadores"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Governadores'],
    ]"
    onCreateClick="openModalGovernadorCreate()"
    createModel="Governador"
    trashedUrl="{{ route('geografia.governador.trashed') }}"
    tableId="governador-table"
>
</x-actions.page-actions>

@if(session('business_rule_warn'))
    <x-ui.business-rule-warn
        :message="session('business_rule_warn.message')"
        :suggestions="session('business_rule_warn.suggestions', [])"
    />
@endif

<x-table.index
    ajaxUrl="{{ route('geografia.governador.index') }}"
    data-tour="datatable"
    :columns="[
        ['data' => 'provincia_vc_nome', 'title' => 'Província'],

        ['data' => 'vc_nome', 'title' => 'Nome'],
        ['data' => 'dt_data_nomeacao', 'title' => 'Data de nomeação'],
        ['data' => 'vc_imagem', 'title' => 'Imagem (URL)'],


        ['data' => 'actions', 'title' => 'Ações', 'orderable' => false, 'searchable' => false, 'width' => '120px'],
    ]"
    tableId="governador-table"
    :bulkActions="true"
    model="geografia.governador"
/>



@include('geografia.governador._modal_form')

@endsection