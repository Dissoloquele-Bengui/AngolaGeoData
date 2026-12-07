@extends('layouts.app')

@section('title', 'Módulos do Sistema')

@section('content')


<x-actions.page-actions
    title="Módulos do Sistema"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Módulos do Sistema'],
    ]"
    onCreateClick="openModalModuleCreate()"
    reorderUrl="{{ route('sistema.module.reorder') }}"
    trashedUrl="{{ route('sistema.module.trashed') }}"
    tableId="module-table"
/>

@if(session('business_rule_warn'))
    <x-ui.business-rule-warn
        :message="session('business_rule_warn.message')"
        :suggestions="session('business_rule_warn.suggestions', [])"
    />
@endif

<x-table.index
    ajaxUrl="{{ route('sistema.module.index') }}"
    :columns="[

        ['data' => 'vc_name', 'title' => 'Nome do Módulo'],
        ['data' => 'vc_slug', 'title' => 'Slug'],
        ['data' => 'tx_description', 'title' => 'Descrição'],
        ['data' => 'vc_icon', 'title' => 'Ícone'],
        ['data' => 'bl_is_active', 'title' => 'Activo'],


        ['data' => 'actions', 'title' => 'Ações', 'orderable' => false, 'searchable' => false, 'width' => '120px'],
    ]"
    tableId="module-table"
    :sortable="true"
    :bulkActions="true"
/>



@include('sistema.module._modal_form')

@endsection