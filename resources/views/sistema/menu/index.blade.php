@extends('layouts.app')

@section('title', 'Menus')

@section('content')


<x-actions.page-actions
    title="Menus"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Menus'],
    ]"
    onCreateClick="openModalMenuCreate()"
    reorderUrl="{{ route('sistema.menu.reorder') }}"
    trashedUrl="{{ route('sistema.menu.trashed') }}"
    tableId="menu-table"
/>

@if(session('business_rule_warn'))
    <x-ui.business-rule-warn
        :message="session('business_rule_warn.message')"
        :suggestions="session('business_rule_warn.suggestions', [])"
    />
@endif

<x-table.index
    ajaxUrl="{{ route('sistema.menu.index') }}"
    :columns="[
        ['data' => 'group_vc_name', 'title' => 'Nome do Grupo'],
        ['data' => 'vc_name', 'title' => 'Nome do Menu'],
        ['data' => 'vc_slug', 'title' => 'Slug'],
        ['data' => 'vc_route_name', 'title' => 'Nome da Rota'],
        ['data' => 'vc_icon', 'title' => 'Ícone'],
        ['data' => 'bl_is_active', 'title' => 'Activo'],
        ['data' => 'actions', 'title' => 'Ações', 'orderable' => false, 'searchable' => false, 'width' => '120px'],
    ]"
    tableId="menu-table"
    :sortable="true"
    :bulkActions="true"
/>



@include('sistema.menu._modal_form')

@endsection