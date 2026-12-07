{{-- resources/views/components/ui/alert.blade.php --}}
{{--
    Uso:
        <x-ui.alert type="success" message="Registo guardado!" />
        <x-ui.alert type="danger" title="Erro" message="Não foi possível guardar." dismissible />
        <x-ui.alert type="warning" icon="bx bx-error" solid>
            Atenção: esta acção é irreversível.
        </x-ui.alert>
--}}
@props([
    'type'        => 'info',       {{-- primary | secondary | success | danger | warning | info | dark --}}
    'message'     => null,         {{-- texto simples (alternativa ao slot) --}}
    'title'       => null,
    'icon'        => null,         {{-- ex: 'bx bx-check-circle' — auto-detectado por type se null --}}
    'dismissible' => false,
    'solid'       => false,        {{-- usa alert-solid-* em vez de alert-* --}}
    'outline'     => false,        {{-- usa alert-outline-* --}}
])

@php
    $autoIcons = [
        'success'   => 'bx bx-check-circle',
        'danger'    => 'bx bx-error-circle',
        'warning'   => 'bx bx-error',
        'info'      => 'bx bx-info-circle',
        'primary'   => 'bx bx-bell',
        'secondary' => 'bx bx-bell',
        'dark'      => 'bx bx-bell',
    ];

    $resolvedIcon = $icon ?? ($autoIcons[$type] ?? null);

    $prefix     = $solid ? 'alert-solid' : ($outline ? 'alert-outline' : 'alert');
    $alertClass = "{$prefix}-{$type}";
    $hasContent = $slot->isNotEmpty() || $message;
@endphp

@if($hasContent || $title)
<div
    class="alert {{ $alertClass }} {{ $dismissible ? 'alert-dismissible' : '' }} {{ $resolvedIcon ? 'd-flex align-items-start gap-2' : '' }}"
    role="alert"
>
    @if($resolvedIcon)
        <span class="alert-icon rounded-circle flex-shrink-0">
            <i class="icon-base {{ $resolvedIcon }} icon-sm"></i>
        </span>
    @endif

    <div class="flex-grow-1">
        @if($title)
            <h6 class="alert-heading mb-1">{{ $title }}</h6>
            @if($hasContent)<hr class="my-2">@endif
        @endif

        @if($slot->isNotEmpty())
            {{ $slot }}
        @elseif($message)
            <span>{{ $message }}</span>
        @endif
    </div>

    @if($dismissible)
        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
            aria-label="Fechar"
        ></button>
    @endif
</div>
@endif
