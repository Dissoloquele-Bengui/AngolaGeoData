@extends('layouts.app')

@section('title', 'Detalhe — Município')

@section('content')


<x-actions.page-actions
    :title="$item->vc_nome ?? 'Detalhe'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Municípios', 'url' => route('geografia.municipio.index')],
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
                label="Provincia"
                :value="$item->provincia->id ?? '—'"
            />


            <x-widgets.data-card-row label="Nome" :value="$item->vc_nome ?? '—'" />


            <x-widgets.data-card-row label="Administrador" :value="$item->vc_administrador ?? '—'" />


            <x-widgets.data-card-row label="Data de fundação" :value="$item->dt_data_fundacao ? $item->dt_data_fundacao->format('d/m/Y') : '—'" />


            <x-widgets.data-card-row label="Número de comunas" :value="$item->it_numero_comunas ?? '—'" />


            <x-widgets.data-card-row label="Número de distritos" :value="$item->it_numero_distritos ?? '—'" />


            <x-widgets.data-card-row label="Criado em" :value="$item->created_at->format('d/m/Y H:i')" />
            <x-widgets.data-card-row label="Última Actualização" :value="$item->updated_at->format('d/m/Y H:i')" />

            <div class="mt-4" name="actions" data-tour="card-actions">
                <x-widgets.data-card-actions
                    editUrl="{{ route('geografia.municipio.edit', $item->id) }}"
                    deleteUrl="{{ route('geografia.municipio.destroy', $item->id) }}"
                    backUrl="{{ route('geografia.municipio.index') }}"
                    :itemId="$item->id"
                    :itemName="(string)($item->vc_nome ?? $item->id)"
                />
            </div>
        </x-widgets.data-card>

    </x-slot>

    

    





</x-card.with-tabs>


@endsection