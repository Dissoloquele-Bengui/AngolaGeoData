@extends('layouts.app')

@section('title', 'Editar Grupo de Menu')

@section('content')

<x-actions.page-actions
    :title="'Editar Grupo de Menu #' . $item->nome_registro"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Grupos de Menu', 'url' => route('sistema.group.index')],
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
            action="{{ route('sistema.group.update', $item->id) }}"
        >
            @csrf

            @include('forms.group.index')

            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2 waves-effect waves-light">
                    <i class="bx bx-save me-1"></i> Guardar alterações
                </button>
                <a href="{{ route('sistema.group.index') }}"
                   class="btn btn-label-secondary waves-effect">
                    Cancelar
                </a>
            </div>
        </form>
    </x-slot>




</x-card.with-tabs>


@endsection