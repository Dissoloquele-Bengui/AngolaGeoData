@extends('layouts.app')

@section('title', 'Detalhe — Menu')

@section('content')


<x-actions.page-actions
    :title="$item->vc_name ?? 'Detalhe'"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Menus', 'url' => route('sistema.menu.index')],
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
        <x-widgets.data-card icon="bx bx-detail">

            <x-widgets.data-card-row
                label="Group"
                :value="$item->group->id ?? '—'"
            />


            <x-widgets.data-card-row label="Nome do Menu" :value="$item->vc_name ?? '—'" />


            <x-widgets.data-card-row label="Slug" :value="$item->vc_slug ?? '—'" />


            <x-widgets.data-card-row label="Nome da Rota" :value="$item->vc_route_name ?? '—'" />


            <x-widgets.data-card-row label="Ícone" :value="$item->vc_icon ?? '—'" />


            <x-widgets.data-card-row label="Activo" :value="$item->bl_is_active ? 'Sim' : 'Não'" />


            <x-widgets.data-card-row label="Criado em" :value="$item->created_at->format('d/m/Y H:i')" />
            <x-widgets.data-card-row label="Última Actualização" :value="$item->updated_at->format('d/m/Y H:i')" />

            <div class="mt-4" name="actions">
                <x-widgets.data-card-actions
                    editUrl="{{ route('sistema.menu.edit', $item->id) }}"
                    deleteUrl="{{ route('sistema.menu.destroy', $item->id) }}"
                    backUrl="{{ route('sistema.menu.index') }}"
                    :itemId="$item->id"
                    :itemName="(string)($item->vc_name ?? $item->id)"
                />
            </div>
        </x-widgets.data-card>
    </x-slot>







</x-card.with-tabs>


@endsection