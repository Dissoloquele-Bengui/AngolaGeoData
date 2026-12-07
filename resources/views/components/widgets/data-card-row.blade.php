{{-- resources/views/components/widgets/data-card-row.blade.php --}}
{{--
    Linha de dados dentro de um data-card.
    Usa o padrão <dl><dt><dd> para semântica correcta.

    Uso:
        <x-widgets.data-card-row label="Nome"   :value="$item->vc_name" />
        <x-widgets.data-card-row label="Estado" icon="bx bx-check">
            <x-ui.badge-status :status="$item->en_status" />
        </x-widgets.data-card-row>
        <x-widgets.data-card-row label="Notas"  :value="$item->tx_notes" :multiline="true" />
--}}
@props([
    'label',
    'value'     => null,
    'icon'      => null,    {{-- ícone antes do label --}}
    'multiline' => false,   {{-- preserva quebras de linha --}}
    'copyable'  => false,   {{-- mostra botão de copiar --}}
    'url'       => null,    {{-- torna o valor um link --}}
    'empty'     => '—',     {{-- placeholder quando value é null/vazio --}}
])

<div class="row py-2 border-bottom border-light-subtle">
    <dt class="col-sm-4 col-md-3 text-muted small fw-normal d-flex align-items-start gap-1 pt-1">
        @if($icon)
            <i class="icon-base {{ $icon }} icon-xs mt-px"></i>
        @endif
        {{ $label }}
    </dt>
    <dd class="col-sm-8 col-md-9 mb-0 d-flex align-items-start justify-content-between gap-2">
        <span class="{{ $multiline ? 'text-break white-space-pre-line' : '' }}">
            @if($slot->isNotEmpty())
                {{ $slot }}
            @elseif($url && ($value !== null && $value !== ''))
                <a href="{{ $url }}" class="text-body fw-medium">{{ $value }}</a>
            @elseif($value !== null && $value !== '')
                <span class="fw-medium">{{ $value }}</span>
            @else
                <span class="text-muted">{{ $empty }}</span>
            @endif
        </span>

        @if($copyable && $value)
            <button
                type="button"
                class="btn btn-icon btn-sm btn-text-secondary flex-shrink-0"
                onclick="navigator.clipboard.writeText('{{ addslashes($value) }}').then(() => showToast && showToast('Copiado!', 'success', null, 1500))"
                title="Copiar"
            >
                <i class="icon-base bx bx-copy icon-xs"></i>
            </button>
        @endif
    </dd>
</div>
