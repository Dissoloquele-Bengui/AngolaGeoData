{{-- resources/views/components/actions/create-button.blade.php --}}
@props([
    'url'           => null,
    'label'         => 'Criar novo',
    'model'         => null,
    'size'          => 'sm',
    'onCreateClick' => null,   {{-- ex: "openModalAlunoCreate()" --}}
])

@php
    $btnSize = $size ? 'btn-' . $size : '';
@endphp

@if($onCreateClick)
    {{-- Abre modal via JS --}}
    <button
        type="button"
        class="btn btn-primary {{ $btnSize }} waves-effect waves-light"
        onclick="{{ $onCreateClick }}"
    >
        <i class="bx bx-plus me-1"></i>
        {{ $label }}
    </button>
@elseif($url)
    {{-- Navega para página de criação --}}
    <a
        href="{{ $url }}"
        class="btn btn-primary {{ $btnSize }} waves-effect waves-light"
    >
        <i class="bx bx-plus me-1"></i>
        {{ $label }}
    </a>
@endif