@extends('layouts.app')

@section('title', 'Vice-Governadores')

@section('content')


<x-actions.page-actions
    title="Vice-Governadores"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Vice-Governadores'],
    ]"
    onCreateClick="openModalViceGovernadorCreate()"
    createModel="ViceGovernador"
    trashedUrl="{{ route('geografia.vice_governador.trashed') }}"
    tableId="vice_governador-table"
>
</x-actions.page-actions>

@if(session('business_rule_warn'))
    <x-ui.business-rule-warn
        :message="session('business_rule_warn.message')"
        :suggestions="session('business_rule_warn.suggestions', [])"
    />
@endif

<x-table.index
    ajaxUrl="{{ route('geografia.vice_governador.index') }}"
    data-tour="datatable"
    :columns="[
        ['data' => 'provincia_vc_nome', 'title' => 'Província'],

        ['data' => 'vc_nome', 'title' => 'Nome'],
        ['data' => 'vc_setor', 'title' => 'Sector'],
        ['data' => 'dt_data_nomeacao', 'title' => 'Data de nomeação'],
        ['data' => 'vc_imagem', 'title' => 'Imagem (URL)'],


        ['data' => 'actions', 'title' => 'Ações', 'orderable' => false, 'searchable' => false, 'width' => '120px'],
    ]"
    tableId="vice_governador-table"
    :bulkActions="true"
    model="geografia.vice_governador"
/>



@include('geografia.vice_governador._modal_form')

@endsection