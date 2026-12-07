@extends('layouts.app')

@section('title', 'Editar Módulo do Sistema')

@section('content')

<x-actions.page-actions
    :title="'Editar Módulo do Sistema #' . $item->nome_registro"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Módulos do Sistema', 'url' => route('sistema.module.index')],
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
>
    <x-slot name="tab_dados">
        <form
            method="POST"
            action="{{ route('sistema.module.update', $item->id) }}"
        >
            @csrf

            @include('forms.module.index')

            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2 waves-effect waves-light">
                    <i class="bx bx-save me-1"></i> Guardar alterações
                </button>
                <a href="{{ route('sistema.module.index') }}"
                   class="btn btn-label-secondary waves-effect">
                    Cancelar
                </a>
            </div>
        </form>
    </x-slot>




</x-card.with-tabs>


@endsection