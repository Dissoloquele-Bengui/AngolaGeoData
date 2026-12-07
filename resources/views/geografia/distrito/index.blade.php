@extends('layouts.app')

@section('title', 'Distritos')

@section('content')


<x-actions.page-actions
    title="Distritos"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Distritos'],
    ]"
    onCreateClick="openModalDistritoCreate()"
    createModel="Distrito"
    trashedUrl="{{ route('geografia.distrito.trashed') }}"
    tableId="distrito-table"
>
</x-actions.page-actions>

@if(session('business_rule_warn'))
    <x-ui.business-rule-warn
        :message="session('business_rule_warn.message')"
        :suggestions="session('business_rule_warn.suggestions', [])"
    />
@endif

<x-table.index
    ajaxUrl="{{ route('geografia.distrito.index') }}"
    data-tour="datatable"
    :columns="[
        ['data' => 'municipio_vc_nome', 'title' => 'Município'],

        ['data' => 'vc_nome', 'title' => 'Nome'],


        ['data' => 'actions', 'title' => 'Ações', 'orderable' => false, 'searchable' => false, 'width' => '120px'],
    ]"
    tableId="distrito-table"
    :bulkActions="true"
    model="geografia.distrito"
/>



@include('geografia.distrito._modal_form')

@endsection