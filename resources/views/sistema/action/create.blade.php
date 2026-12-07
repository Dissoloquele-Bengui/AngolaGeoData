@extends('layouts.app')

@section('title', 'Criar Acção')

@section('content')

<x-actions.page-actions
    :title="'Novo Acção'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Acções', 'url' => route('sistema.action.index')],
        ['label' => 'Criar'],
    ]"
/>

<form
    method="POST"
    action="{{ route('sistema.action.store') }}">
    @csrf

    <x-card.basic
        :title="'Novo Acção'"
        icon="bx bx-detail"
    >
        @include('forms.action.index')

        <x-slot name="footer">
            <button type="submit" class="btn btn-primary me-2 waves-effect waves-light">
                <i class="bx bx-save me-1"></i> Criar Acção
            </button>
            <a href="{{ route('sistema.action.index') }}"               class="btn btn-label-secondary waves-effect">
                Cancelar
            </a>
        </x-slot>

    </x-card.basic>

</form>

@endsection