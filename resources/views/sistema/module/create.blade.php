@extends('layouts.app')

@section('title', 'Criar Módulo do Sistema')

@section('content')

<!-- ── Barra de acções topo ────────────────────────────────────────────────── -->
<x-actions.page-actions
    :title="'Novo Módulo do Sistema'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Módulos do Sistema', 'url' => route('sistema.module.index')],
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
    action="{{ route('sistema.module.store') }}">
    @csrf


    <!-- ── Card simples ───────────────────────────────────────────────────── -->
    <x-card.basic
        :title="'Novo Módulo do Sistema'"
        icon="bx bx-detail"
    >

        <!-- ── Campos do formulário (partial) ──────────────────────────────── -->
        @include('forms.module.index')

        <!-- ── Botões de submit ────────────────────────────────────────────── -->
        <div name="footer">
            <button type="submit" class="btn btn-primary me-2 waves-effect waves-light">
                <i class="bx bx-save me-1"></i> Criar Módulo do Sistema
            </button>
            <a href="{{ route('sistema.module.index') }}"               class="btn btn-label-secondary waves-effect">
                Cancelar
            </a>
        </div>

    </x-card.basic>

</form>

@endsection