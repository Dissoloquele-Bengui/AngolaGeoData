@extends('layouts.app')

@section('title', 'Criar Comuna')

@section('content')

<!-- ── Barra de acções topo ────────────────────────────────────────────────── -->
<x-actions.page-actions
    :title="'Novo Comuna'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Comunas', 'url' => route('geografia.comuna.index')],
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
    action="{{ route('geografia.comuna.store') }}">
    @csrf


    <!-- ── Card simples ───────────────────────────────────────────────────── -->
    <x-card.basic
        :title="'Novo Comuna'"
        icon="bx bx-detail"
        tour-id="form-card"
    >

        <!-- ── Campos do formulário (partial) ──────────────────────────────── -->
        @include('forms.comuna.index')

        <!-- ── Botões de submit ────────────────────────────────────────────── -->
        <div name="footer">
            <button type="submit" class="btn btn-primary me-2 waves-effect waves-light" data-tour="btn-submit">
                <i class="bx bx-save me-1"></i> Criar Comuna
            </button>
            <a href="{{ route('geografia.comuna.index') }}"                class="btn btn-label-secondary waves-effect" data-tour="btn-cancel">
                Cancelar
            </a>
        </div>

    </x-card.basic>

</form>

@endsection