@extends('layouts.app')

@section('title', 'Criar Grupo de Menu')

@section('content')

<!-- ── Barra de acções topo ────────────────────────────────────────────────── -->
<x-actions.page-actions
    :title="'Novo Grupo de Menu'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Grupos de Menu', 'url' => route('sistema.group.index')],
        ['label' => 'Criar'],
    ]"
/>

<!-- ── Flash de regras de negócio ─────────────────────────────────────────── -->
@if(session('business_rule_warn'))
    <x-ui.business-rule-warn
        :message="session('business_rule_warn.message')"
        :suggestions="session('business_rule_warn.suggestions', [])"
    />
@endif

<form
    method="POST"
    action="{{ route('sistema.group.store') }}">
    @csrf


    <!-- ── Card simples ───────────────────────────────────────────────────── -->
    <x-card.basic
        :title="'Novo Grupo de Menu'"
        icon="bx bx-detail"
    >

        <!-- ── Campos do formulário (partial) ──────────────────────────────── -->
        @include('forms.group.index')

        <!-- ── Botões de submit ────────────────────────────────────────────── -->
        <div name="footer">
            <button type="submit" class="btn btn-primary me-2 waves-effect waves-light">
                <i class="bx bx-save me-1"></i> Criar Grupo de Menu
            </button>
            <a href="{{ route('sistema.group.index') }}"               class="btn btn-label-secondary waves-effect">
                Cancelar
            </a>
        </div>

    </x-card.basic>

</form>

@endsection