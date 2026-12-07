@extends('layouts.app')

@section('title', 'Criar Papel')

@section('content')

<x-actions.page-actions
    :title="'Novo Papel'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Papéis', 'url' => route('sistema.role.index')],
        ['label' => 'Criar'],
    ]"
/>

<form
    method="POST"
    action="{{ route('sistema.role.store') }}">
    @csrf

    <x-card.basic
        :title="'Novo Papel'"
        icon="bx bx-detail"
        tour-id="form-card"
    >
        @include('forms.role.index')

        <x-slot name="footer">
            <button type="submit" class="btn btn-primary me-2 waves-effect waves-light" data-tour="btn-submit">
                <i class="bx bx-save me-1"></i> Criar Papel
            </button>
            <a href="{{ route('sistema.role.index') }}"                class="btn btn-label-secondary waves-effect" data-tour="btn-cancel">
                Cancelar
            </a>
        </x-slot>

    </x-card.basic>

</form>

@endsection