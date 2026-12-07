@extends('layouts.app')

@section('title', 'Detalhe — Papel')

@section('content')


<x-actions.page-actions
    :title="$item->vc_name ?? 'Detalhe'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Papéis', 'url' => route('sistema.role.index')],
        ['label' => (string)($item->vc_name ?? $item->id)],
    ]"
/>



<x-card.with-tabs
    :title="(string)($item->vc_name ?? 'Informação Geral')"
    :tabs="[
        ['id' => 'info', 'label' => 'Informação', 'icon' => 'bx bx-detail', 'active' => true],
    ]"
>

    <x-slot name="tab_info">
        <x-widgets.data-card icon="bx bx-detail" tour-id="info-card">



            <x-widgets.data-card-row label="Nome" :value="$item->vc_name ?? '—'" />


            <x-widgets.data-card-row label="Descrição" :value="$item->tx_description ?? '—'" />


            <x-widgets.data-card-row label="Criado em" :value="$item->created_at->format('d/m/Y H:i')" />
            <x-widgets.data-card-row label="Última Actualização" :value="$item->updated_at->format('d/m/Y H:i')" />

            <div class="mt-4" name="actions" data-tour="card-actions">
                <x-widgets.data-card-actions
                    editUrl="{{ route('sistema.role.edit', $item->id) }}"
                    deleteUrl="{{ route('sistema.role.destroy', $item->id) }}"
                    backUrl="{{ route('sistema.role.index') }}"
                    :itemId="$item->id"
                    :itemName="(string)($item->vc_name ?? $item->id)"
                />
            </div>
        </x-widgets.data-card>

    </x-slot>

    

    





</x-card.with-tabs>


@endsection