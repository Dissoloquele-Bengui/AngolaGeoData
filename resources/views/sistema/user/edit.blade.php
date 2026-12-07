@extends('layouts.app')

@section('title', 'Editar Utilizador')

@section('content')

<x-actions.page-actions
    :title="'Editar Utilizador #' . $item->nome_registro"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Utilizadores', 'url' => route('sistema.user.index')],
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
       ['id' => 'media',       'label' => 'Média',       'icon' => 'bx bx-images'],           ]"
    tour-id="form-card"
>
    <x-slot name="tab_dados">
        <form
            method="POST"
            action="{{ route('sistema.user.update', $item->id) }}"
enctype="multipart/form-data"        >
            @csrf

            @include('forms.user.index')

            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2 waves-effect waves-light" data-tour="btn-submit">
                    <i class="bx bx-save me-1"></i> Guardar alterações
                </button>
                <a href="{{ route('sistema.user.index') }}"
                   class="btn btn-label-secondary waves-effect" data-tour="btn-cancel">
                    Cancelar
                </a>
            </div>
        </form>
    </x-slot>



    <x-slot name="tab_media">
        <x-media.gallery-grid
            :items="$item->mediaFiles ?? collect()"
            uploadUrl="{{ route('sistema.user.media.store', $item->id) }}"
            sortUrl="{{ route('sistema.user.media.reorder', $item->id) }}"
            deleteUrl="{{ route('sistema.user.media.destroy', [$item->id, ':id']) }}"
            :sortable="true"
            :uploadable="true"
            :columns="3"
        />
    </x-slot>

</x-card.with-tabs>


@endsection