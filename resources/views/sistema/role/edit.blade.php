@extends('layouts.app')

@section('title', 'Editar Papel')

@section('content')

<x-actions.page-actions
    :title="'Editar Papel'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Papéis', 'url' => route('sistema.role.index')],
        ['label' => 'Editar'],
    ]"
    
/>

<form
    method="POST"
    action="{{ route('sistema.role.update', $item->id) }}">
    @csrf

    <x-card.basic
        :title="'Editar Papel'"
        icon="bx bx-detail"
        tour-id="form-card"
    >
        @include('forms.role.index')

        <div name="footer">
            <button type="submit" class="btn btn-primary me-2 waves-effect waves-light" data-tour="btn-submit" >
                <i class="bx bx-save me-1"></i> Guardar alterações
            </button>
            <a href="{{ route('sistema.role.index') }}"               class="btn btn-label-secondary waves-effect"  data-tour="btn-cancel">
                Cancelar
            </a>
        </div>

    </x-card.basic>

</form>

@endsection