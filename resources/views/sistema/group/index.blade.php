@extends('layouts.app')

@section('title', 'Grupos de Menu')

@section('content')


<x-actions.page-actions
    title="Grupos de Menu"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Grupos de Menu'],
    ]"
    onCreateClick="openModalGroupCreate()"
    reorderUrl="{{ route('sistema.group.reorder') }}"
    trashedUrl="{{ route('sistema.group.trashed') }}"
    tableId="group-table"
/>

@if(session('business_rule_warn'))
    <x-ui.business-rule-warn
        :message="session('business_rule_warn.message')"
        :suggestions="session('business_rule_warn.suggestions', [])"
    />
@endif

<x-table.index
    ajaxUrl="{{ route('sistema.group.index') }}"
    :columns="[
        ['data' => 'module_vc_name', 'title' => 'Módulo'],

        ['data' => 'vc_name', 'title' => 'Nome do Grupo'],
        ['data' => 'vc_slug', 'title' => 'Slug'],
        ['data' => 'tx_description', 'title' => 'Descrição'],
        ['data' => 'vc_icon', 'title' => 'Ícone'],
        ['data' => 'bl_is_active', 'title' => 'Activo'],


        ['data' => 'actions', 'title' => 'Ações', 'orderable' => false, 'searchable' => false, 'width' => '120px'],
    ]"
    tableId="group-table"
    :sortable="true"
    :bulkActions="true"
/>



@include('sistema.group._modal_form')

@endsection