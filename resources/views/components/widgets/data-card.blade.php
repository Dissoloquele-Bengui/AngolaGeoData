{{-- resources/views/components/widgets/data-card.blade.php --}}
{{--
    Card de dados estruturados para páginas show de entidades.
    Agrupa data-card-row e data-card-actions num layout consistente.

    Uso:
        <x-widgets.data-card title="Informação geral" icon="bx bx-user">
            <x-widgets.data-card-row label="Nome"  :value="$item->vc_name" />
            <x-widgets.data-card-row label="Email" :value="$item->vc_email" icon="bx bx-envelope" />
            <x-widgets.data-card-row label="Estado">
                <x-ui.badge-status :status="$item->en_status" />
            </x-widgets.data-card-row>

            <x-slot name="actions">
                <x-widgets.data-card-actions
                    :editUrl="route('users.edit', $item)"
                    :deleteUrl="route('users.destroy', $item)"
                    :itemName="$item->vc_name"
                />
            </x-slot>
        </x-widgets.data-card>
--}}
@props([
    'title'    => null,
    'icon'     => null,
    'subtitle' => null,
    'flush'    => false,   {{-- remove padding interno das rows --}}
])

<div class="card h-100">

    @if($title)
        <div class="card-header d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                @if($icon)
                    <i class="icon-base {{ $icon }} text-primary"></i>
                @endif
                <div>
                    <h5 class="card-title mb-0">{{ $title }}</h5>
                    @if($subtitle)
                        <small class="text-muted">{{ $subtitle }}</small>
                    @endif
                </div>
            </div>

            @isset($actions)
                <div class="d-flex align-items-center gap-2">
                    {{ $actions }}
                </div>
            @endisset
        </div>
    @endif

    <div class="card-body {{ $flush ? 'p-0' : '' }}">
        <dl class="row mb-0">
            {{ $slot }}
        </dl>
    </div>

    @isset($footer)
        <div class="card-footer d-flex align-items-center justify-content-end gap-2">
            {{ $footer }}
        </div>
    @endisset

</div>
