{{-- Símbolo AngolaGeoData: pino com a rede de dados (brand board, 02 — Logótipo). --}}
@php($tamanho = $tamanho ?? 32)
<svg width="{{ $tamanho }}" height="{{ round($tamanho * 56 / 48) }}" viewBox="0 0 48 56" aria-hidden="true" focusable="false">
    <path class="simbolo-pin" d="M24 53C24 53 5 37 5 22.5a19 19 0 0 1 38 0C43 37 24 53 24 53Z" stroke-width="3.6" stroke-linejoin="round"/>
    <g class="simbolo-ligacao" stroke-width="1.8" stroke-linecap="round">
        <path d="M17 18.5 31 16.5M17 18.5 23.5 26.5M31 16.5 23.5 26.5M14.5 29.5 23.5 26.5"/>
    </g>
    <circle class="simbolo-no" cx="17" cy="18.5" r="3"/>
    <circle class="simbolo-no" cx="31" cy="16.5" r="3"/>
    <circle class="simbolo-no" cx="14.5" cy="29.5" r="3"/>
    <circle class="simbolo-centro" cx="23.5" cy="26.5" r="4.6"/>
</svg>
