@extends('layouts.app')

@section('title', 'Criar Vice-Governador')

@section('content')

<!-- ── Barra de acções topo ────────────────────────────────────────────────── -->
<x-actions.page-actions
    :title="'Novo Vice-Governador'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Vice-Governadores', 'url' => route('geografia.vice_governador.index')],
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
    action="{{ route('geografia.vice_governador.store') }}">
    @csrf


    <!-- ── Card simples ───────────────────────────────────────────────────── -->
    <x-card.basic
        :title="'Novo Vice-Governador'"
        icon="bx bx-detail"
        tour-id="form-card"
    >

        <!-- ── Campos do formulário (partial) ──────────────────────────────── -->
        @include('forms.vice_governador.index')

        <!-- ── Botões de submit ────────────────────────────────────────────── -->
        <div name="footer">
            <button type="submit" class="btn btn-primary me-2 waves-effect waves-light" data-tour="btn-submit">
                <i class="bx bx-save me-1"></i> Criar Vice-Governador
            </button>
            <a href="{{ route('geografia.vice_governador.index') }}"                class="btn btn-label-secondary waves-effect" data-tour="btn-cancel">
                Cancelar
            </a>
        </div>

    </x-card.basic>

</form>

@endsection