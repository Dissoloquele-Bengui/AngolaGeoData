@extends('layouts.app')

@section('title', 'Papéis')

@section('content')


<!-- ── Barra de acções topo ────────────────────────────────────────────────── -->
<x-actions.page-actions
    title="Papéis"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Papéis'],
    ]"
    onCreateClick="openModalRoleCreate()"
    createUrl="{{ route('sistema.role.create') }}"
    createModel="Role"
    reorderUrl="{{ route('sistema.role.reorder') }}"
    tableId="role-table"
/>

<!-- ── Tabela (lookup tem poucos registos — pageLength 50) ────────────────── -->
<x-table.simple
    :headers="[
        'Nome',
        'Descrição',
    ]"
    data-tour="datatable"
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
                    :show="route('sistema.role.show', $item)"
                    :edit="route('sistema.role.edit', $item)"
                    :delete="route('sistema.role.destroy', $item)"
                    model="sistema.role"
                    :id="$item->id"
                    :item-name="$item->nome_registro"
                />
            </td>
        </tr>
    @endforeach
</x-table.simple>

<!-- ── Modal create/edit rápido ────────────────────────────────────────────── -->
@include('sistema.role._modal_form')

<!-- ── Modal de confirmação de eliminação (partilhado) ─────────────────────── -->
<x-modals.confirm-delete />

@endsection