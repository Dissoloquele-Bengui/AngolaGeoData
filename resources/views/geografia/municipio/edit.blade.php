@extends('layouts.app')

@section('title', 'Editar Município')

@section('content')

<x-actions.page-actions
    :title="'Editar Município #' . $item->nome_registro"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Municípios', 'url' => route('geografia.municipio.index')],
        ['label' => 'Editar'],
    ]"
/>


@if(session('business_rule_warn'))
    <x-ui.business-rule-warn
        :message="session('business_rule_warn.message')"
        :suggestions="session('business_rule_warn.suggestions', [])"
    />
@endif

<x-card.with-tabs
    :title="'Dados do Registo'"
    :tabs="[
        ['id' => 'dados', 'label' => 'Dados', 'icon' => 'bx bx-detail', 'active' => true],
    ]"
    tour-id="form-card"
>
    <x-slot name="tab_dados">
        <form
            method="POST"
            action="{{ route('geografia.municipio.update', $item->id) }}"
        >
            @csrf

            @include('forms.municipio.index')

            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2 waves-effect waves-light" data-tour="btn-submit">
                    <i class="bx bx-save me-1"></i> Guardar alterações
                </button>
                <a href="{{ route('geografia.municipio.index') }}"
                   class="btn btn-label-secondary waves-effect" data-tour="btn-cancel">
                    Cancelar
                </a>
            </div>
        </form>
    </x-slot>




</x-card.with-tabs>


@endsection