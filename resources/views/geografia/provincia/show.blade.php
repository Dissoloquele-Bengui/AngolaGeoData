@extends('layouts.app')

@section('title', 'Detalhe — Província')

@section('content')


<x-actions.page-actions
    :title="$item->vc_nome ?? 'Detalhe'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Províncias', 'url' => route('geografia.provincia.index')],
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



            <x-widgets.data-card-row label="Código" :value="$item->it_codigo ?? '—'" />


            <x-widgets.data-card-row label="Nome" :value="$item->vc_nome ?? '—'" />


            <x-widgets.data-card-row label="Capital" :value="$item->vc_capital ?? '—'" />


            <x-widgets.data-card-row label="Línguas" :value="$item->vc_linguas ?? '—'" />


            <x-widgets.data-card-row label="Etnias" :value="$item->vc_etnias ?? '—'" />


            <x-widgets.data-card-row label="Extensão territorial" :value="$item->vc_extensao ?? '—'" />


            <x-widgets.data-card-row label="Densidade populacional" :value="$item->vc_densidade_populacional ?? '—'" />


            <x-widgets.data-card-row label="Data de fundação" :value="$item->dt_data_fundacao ? $item->dt_data_fundacao->format('d/m/Y') : '—'" />


            <x-widgets.data-card-row label="Número de municípios" :value="$item->it_numero_municipios ?? '—'" />


            <x-widgets.data-card-row label="Criado em" :value="$item->created_at->format('d/m/Y H:i')" />
            <x-widgets.data-card-row label="Última Actualização" :value="$item->updated_at->format('d/m/Y H:i')" />

            <div class="mt-4" name="actions" data-tour="card-actions">
                <x-widgets.data-card-actions
                    editUrl="{{ route('geografia.provincia.edit', $item->id) }}"
                    deleteUrl="{{ route('geografia.provincia.destroy', $item->id) }}"
                    backUrl="{{ route('geografia.provincia.index') }}"
                    :itemId="$item->id"
                    :itemName="(string)($item->vc_nome ?? $item->id)"
                />
            </div>
        </x-widgets.data-card>

    </x-slot>

    

    





</x-card.with-tabs>


@endsection