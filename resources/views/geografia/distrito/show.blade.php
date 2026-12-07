@extends('layouts.app')

@section('title', 'Detalhe — Distrito')

@section('content')


<x-actions.page-actions
    :title="$item->vc_nome ?? 'Detalhe'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Distritos', 'url' => route('geografia.distrito.index')],
        ['label' => (string)($item->vc_nome ?? $item->id)],
    ]"
/>



<x-card.with-tabs
    :title="(string)($item->vc_nome ?? 'Informação Geral')"
    :tabs="[
        ['id' => 'info', 'label' => 'Informação', 'icon' => 'bx bx-detail', 'active' => true],
    ]"
>

    <x-slot name="tab_info">
        <x-widgets.data-card icon="bx bx-detail" tour-id="info-card">

            <x-widgets.data-card-row
                label="Municipio"
                :value="$item->municipio->id ?? '—'"
            />


            <x-widgets.data-card-row label="Nome" :value="$item->vc_nome ?? '—'" />


            <x-widgets.data-card-row label="Criado em" :value="$item->created_at->format('d/m/Y H:i')" />
            <x-widgets.data-card-row label="Última Actualização" :value="$item->updated_at->format('d/m/Y H:i')" />

            <div class="mt-4" name="actions" data-tour="card-actions">
                <x-widgets.data-card-actions
                    editUrl="{{ route('geografia.distrito.edit', $item->id) }}"
                    deleteUrl="{{ route('geografia.distrito.destroy', $item->id) }}"
                    backUrl="{{ route('geografia.distrito.index') }}"
                    :itemId="$item->id"
                    :itemName="(string)($item->vc_nome ?? $item->id)"
                />
            </div>
        </x-widgets.data-card>

    </x-slot>

    

    





</x-card.with-tabs>


@endsection