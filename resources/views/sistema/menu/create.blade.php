@extends('layouts.app')

@section('title', 'Criar Menu')

@section('content')

<!-- ── Barra de acções topo ────────────────────────────────────────────────── -->
<x-actions.page-actions
    :title="'Novo Menu'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Menus', 'url' => route('sistema.menu.index')],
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
    action="{{ route('sistema.menu.store') }}">
    @csrf


    <!-- ── Card simples ───────────────────────────────────────────────────── -->
    <x-card.basic
        :title="'Novo Menu'"
        icon="bx bx-detail"
    >

        <!-- ── Campos do formulário (partial) ──────────────────────────────── -->
        @include('forms.menu.index')

        <!-- ── Botões de submit ────────────────────────────────────────────── -->
        <div name="footer">
            <button type="submit" class="btn btn-primary me-2 waves-effect waves-light">
                <i class="bx bx-save me-1"></i> Criar Menu
            </button>
            <a href="{{ route('sistema.menu.index') }}"               class="btn btn-label-secondary waves-effect">
                Cancelar
            </a>
        </div>

    </x-card.basic>

</form>

@endsection