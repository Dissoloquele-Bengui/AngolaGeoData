@extends('layouts.app')

@section('title', 'Acções')

@section('content')


<!-- ── Barra de acções topo ────────────────────────────────────────────────── -->
<x-actions.page-actions
    title="Acções"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Acções'],
    ]"
    onCreateClick="openModalActionCreate()"
    createUrl="{{ route('sistema.action.create') }}"
    trashedUrl="{{ route('sistema.action.trashed') }}"
    tableId="action-table"
/>

<!-- ── Tabela (lookup tem poucos registos — pageLength 50) ────────────────── -->
<x-table.simple
    tableId="action-table"
    :headers="[
        'Nome',
        'Descrição',
    ]"
    :items="$items"
>
    @foreach($items as $item)
        <tr>
                   
            <td>
                {{ $item->vc_name }} 
            </td>
            <td>
                {{ $item->tx_description }} 
            </td>

            <td>
                <x-table.actions-column
                    :show="route('sistema.action.show', $item)"
                    :edit="route('sistema.action.edit', $item)"
                    :delete="route('sistema.action.destroy', $item)"
                    model="sistema.action"
                    :id="$item->id"
                    :item-name="$item->vc_name"
                />
            </td>
        </tr>
    @endforeach
</x-table.simple>

<!-- ── Modal create/edit rápido ────────────────────────────────────────────── -->
@include('sistema.action._modal_form')

@endsection