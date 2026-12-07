{{-- resources/views/components/card/basic.blade.php --}}
{{--
    Card básico reutilizável para show de entidades e secções.

    Uso:
        <x-card.basic title="Detalhes do utilizador" icon="bx bx-user">
            <x-widgets.data-card-row label="Nome" :value="$item->vc_name" />
            <x-widgets.data-card-row label="Email" :value="$item->vc_email" />
        </x-card.basic>

    Com footer:
        <x-card.basic title="Utilizador">
            <x-slot name="footer">
                <a href="{{ route('users.edit', $item) }}" class="btn btn-primary btn-sm">Editar</a>
            </x-slot>
            ...conteúdo...
        </x-card.basic>
--}}
@props([
    'title'       => null,
    'icon'        => null,
    'subtitle'    => null,
    'collapsible' => false,
    'collapsed'   => false,
    'noPadding'   => false,
    'class'       => '',
])

@php
    $cardId = 'card-' . uniqid();
@endphp

<div class="card {{ $class }}">

    @if($title || isset($header))
        <div class="card-header d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                @if($icon)
                    <i class="icon-base {{ $icon }} text-primary"></i>
                @endif
                <div>
                    @if($title)
                        <h5 class="card-title mb-0">{{ $title }}</h5>
                    @endif
                    @if($subtitle)
                        <small class="text-muted">{{ $subtitle }}</small>
                    @endif
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                {{-- Slot de acções no header --}}
                @isset($actions)
                    {{ $actions }}
                @endisset

                @if($collapsible)
                    <button
                        type="button"
                        class="btn btn-icon btn-sm btn-text-secondary"
                        data-bs-toggle="collapse"
                        data-bs-target="#{{ $cardId }}-body"
                        aria-expanded="{{ $collapsed ? 'false' : 'true' }}"
                    >
                        <i class="icon-base bx {{ $collapsed ? 'bx-chevron-down' : 'bx-chevron-up' }}"></i>
                    </button>
                @endif
            </div>
        </div>
    @endif

    <div
        id="{{ $cardId }}-body"
        class="{{ $collapsible ? 'collapse' . (!$collapsed ? ' show' : '') : '' }}"
    >
        <div class="{{ $noPadding ? '' : 'card-body' }}">
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="card-footer d-flex align-items-center justify-content-end gap-2">
                {{ $footer }}
            </div>
        @endisset
    </div>

</div>
