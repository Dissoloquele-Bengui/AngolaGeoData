@extends('layouts.app')

@section('title', 'Editar Acção')

@section('content')

<x-actions.page-actions
    :title="'Editar Acção'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Acções', 'url' => route('sistema.action.index')],
        ['label' => 'Editar'],
    ]"
/>

<form
    method="POST"
    action="{{ route('sistema.action.update', $item->id) }}">
    @csrf

    <x-card.basic
        :title="'Editar Acção'"
        icon="bx bx-detail"
    >
        @include('forms.action.index')

        <div name="footer">
            <button type="submit" class="btn btn-primary me-2 waves-effect waves-light">
                <i class="bx bx-save me-1"></i> Guardar alterações
            </button>
            <a href="{{ route('sistema.action.index') }}"               class="btn btn-label-secondary waves-effect">
                Cancelar
            </a>
        </div>

    </x-card.basic>

</form>

@endsection