@extends('layouts.app')

@section('title', 'Utilizadores')

@section('content')


<x-actions.page-actions
    title="Utilizadores"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Utilizadores'],
    ]"
    onCreateClick="openModalUserCreate()"
    createModel="User"
    trashedUrl="{{ route('sistema.user.trashed') }}"
    exportUrl="{{ route('sistema.user.export') }}"
    tableId="user-table"
>
</x-actions.page-actions>

@if(session('business_rule_warn'))
    <x-ui.business-rule-warn
        :message="session('business_rule_warn.message')"
        :suggestions="session('business_rule_warn.suggestions', [])"
    />
@endif

<x-table.index
    ajaxUrl="{{ route('sistema.user.index') }}"
    data-tour="datatable"
    :columns="[
        ['data' => 'role_vc_name', 'title' => 'Papel'],

        ['data' => 'vc_name', 'title' => 'Nome'],
        ['data' => 'vc_email', 'title' => 'Email'],
        ['data' => 'vc_password', 'title' => 'Password'],
        ['data' => 'fp_profile_photo_path', 'title' => 'Fotografia'],
        ['data' => 'en_status', 'title' => 'Estado'],


        ['data' => 'actions', 'title' => 'Ações', 'orderable' => false, 'searchable' => false, 'width' => '120px'],
    ]"
    tableId="user-table"
    :exportable="true"
    :bulkActions="true"
    model="sistema.user"
/>



@include('sistema.user._modal_form')

@endsection