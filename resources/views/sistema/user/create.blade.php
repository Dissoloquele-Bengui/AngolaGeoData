@extends('layouts.app')

@section('title', 'Criar Utilizador')

@section('content')

<!-- ── Barra de acções topo ────────────────────────────────────────────────── -->
<x-actions.page-actions
    :title="'Novo Utilizador'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Utilizadores', 'url' => route('sistema.user.index')],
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
    action="{{ route('sistema.user.store') }}"    enctype="multipart/form-data"
>
    @csrf


    <!-- ── Card com tabs ──────────────────────────────────────────────────── -->
    <x-card.with-tabs
        :title="'Novo Utilizador'"
        :tabs="[
            ['id' => 'dados', 'label' => 'Dados', 'icon' => 'bx bx-detail', 'active' => true],
            ['id' => 'media',       'label' => 'Média',       'icon' => 'bx bx-images'],
        ]"
    >
        <x-slot name="tab_dados">

        <!-- ── Campos do formulário (partial) ──────────────────────────────── -->
        @include('forms.user.index')

        <!-- ── Botões de submit ────────────────────────────────────────────── -->
        <div name="footer">
            <button type="submit" class="btn btn-primary me-2 waves-effect waves-light" data-tour="btn-submit">
                <i class="bx bx-save me-1"></i> Criar Utilizador
            </button>
            <a href="{{ route('sistema.user.index') }}"                class="btn btn-label-secondary waves-effect" data-tour="btn-cancel">
                Cancelar
            </a>
        </div>

        </x-slot><!-- /tab_dados -->


        <x-slot name="tab_media">
            <x-ui.empty-state
                icon="bx bx-images"
                title="Sem média"
                description="Guarde primeiro o registo para adicionar ficheiros."
                size="sm"
            />
        </x-slot>

    </x-card.with-tabs>

</form>

@endsection