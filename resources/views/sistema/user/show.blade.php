@extends('layouts.app')

@section('title', 'Detalhe — Utilizador')

@section('content')


<x-actions.page-actions
    :title="$item->vc_name ?? 'Detalhe'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Utilizadores', 'url' => route('sistema.user.index')],
        ['label' => (string)($item->vc_name ?? $item->id)],
    ]"
/>



<x-card.with-tabs
    :title="(string)($item->vc_name ?? 'Informação Geral')"
    :tabs="[
        ['id' => 'info', 'label' => 'Informação', 'icon' => 'bx bx-detail', 'active' => true],
        ['id' => 'historico', 'label' => 'Histórico', 'icon' => 'bx bx-history', 'tour' => 'tab-historico'],                ['id' => 'media',     'label' => 'Média',     'icon' => 'bx bx-images', 'tour' => 'tab-media'],         ]"
>

    <x-slot name="tab_info">
        <x-widgets.data-card icon="bx bx-detail" tour-id="info-card">

            <x-widgets.data-card-row
                label="Role"
                :value="$item->role->id ?? '—'"
            />


            <x-widgets.data-card-row label="Nome" :value="$item->vc_name ?? '—'" />


            <x-widgets.data-card-row label="Email" :value="$item->vc_email ?? '—'" />


            <x-widgets.data-card-row label="Password" :value="$item->vc_password ?? '—'" />


            <x-widgets.data-card-row label="Fotografia" :value="$item->fp_profile_photo_path ?? '—'" />


            <x-widgets.data-card-row label="Estado">
                <x-table.status-badge :status="$item->en_status" />
            </x-widgets.data-card-row>


            <x-widgets.data-card-row label="Criado em" :value="$item->created_at->format('d/m/Y H:i')" />
            <x-widgets.data-card-row label="Última Actualização" :value="$item->updated_at->format('d/m/Y H:i')" />

            <div class="mt-4" name="actions" data-tour="card-actions">
                <x-widgets.data-card-actions
                    editUrl="{{ route('sistema.user.edit', $item->id) }}"
                    deleteUrl="{{ route('sistema.user.destroy', $item->id) }}"
                    backUrl="{{ route('sistema.user.index') }}"
                    :itemId="$item->id"
                    :itemName="(string)($item->vc_name ?? $item->id)"
                />
            </div>
        </x-widgets.data-card>

    </x-slot>

    

    

    <x-slot name="tab_historico">
        <x-ui.audit-log :logs="$item->histories()->with('changedBy')->latest('ts_occurred_at')->get()" />
    </x-slot>


    <x-slot name="tab_media">
        <x-media.gallery-grid
            :items="$item->mediaFiles ?? collect()"
            uploadUrl="{{ route('sistema.user.media.store', $item->id) }}"
            sortUrl="{{ route('sistema.user.media.reorder', $item->id) }}"
            deleteUrl="{{ route('sistema.user.media.destroy', [$item->id, ':id']) }}"
            :sortable="true"
            :uploadable="true"
        />
    </x-slot>


</x-card.with-tabs>


@endsection