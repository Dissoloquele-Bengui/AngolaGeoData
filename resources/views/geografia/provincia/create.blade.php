@extends('layouts.app')

@section('title', 'Criar Província')

@section('content')

<!-- ── Barra de acções topo ────────────────────────────────────────────────── -->
<x-actions.page-actions
    :title="'Novo Província'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Províncias', 'url' => route('geografia.provincia.index')],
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
    action="{{ route('geografia.provincia.store') }}">
    @csrf


    <!-- ── Card simples ───────────────────────────────────────────────────── -->
    <x-card.basic
        :title="'Novo Província'"
        icon="bx bx-detail"
        tour-id="form-card"
    >

        <!-- ── Campos do formulário (partial) ──────────────────────────────── -->
        @include('forms.provincia.index')

        <!-- ── Botões de submit ────────────────────────────────────────────── -->
        <div name="footer">
            <button type="submit" class="btn btn-primary me-2 waves-effect waves-light" data-tour="btn-submit">
                <i class="bx bx-save me-1"></i> Criar Província
            </button>
            <a href="{{ route('geografia.provincia.index') }}"                class="btn btn-label-secondary waves-effect" data-tour="btn-cancel">
                Cancelar
            </a>
        </div>

    </x-card.basic>

</form>

@endsection