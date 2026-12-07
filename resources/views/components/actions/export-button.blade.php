{{-- resources/views/components/actions/export-button.blade.php --}}
{{--
    Botão de exportação com dropdown de formatos.

    Uso:
        <x-actions.export-button :url="route('users.export')" />
        <x-actions.export-button :url="route('users.export')" :formats="['xlsx', 'csv']" />
--}}
@props([
    'url',
    'label'   => 'Exportar',
    'formats' => ['xlsx', 'csv', 'pdf'],
    'size'    => 'md',
])

@php
    $btnSize   = $size === 'sm' ? 'btn-sm' : '';
    $formatMap = [
        'xlsx' => ['label' => 'Excel (.xlsx)', 'icon' => 'bx bxs-file-doc',  'ext' => 'xlsx'],
        'csv'  => ['label' => 'CSV (.csv)',     'icon' => 'bx bx-spreadsheet','ext' => 'csv'],
        'pdf'  => ['label' => 'PDF (.pdf)',     'icon' => 'bx bxs-file-pdf',  'ext' => 'pdf'],
    ];
@endphp

<div class="dropdown">
    <button
        type="button"
        class="btn btn-outline-secondary {{ $btnSize }} dropdown-toggle"
        data-bs-toggle="dropdown"
        aria-expanded="false"
    >
        <i class="icon-base bx bx-export me-1"></i>
        {{ $label }}
    </button>
    <ul class="dropdown-menu">
        @foreach($formats as $fmt)
            @php $f = $formatMap[$fmt] ?? null; @endphp
            @if($f)
                <li>
                    <a
                        class="dropdown-item"
                        href="{{ $url }}?format={{ $f['ext'] }}"
                        target="_blank"
                    >
                        <i class="icon-base {{ $f['icon'] }} me-2"></i>
                        {{ $f['label'] }}
                    </a>
                </li>
            @endif
        @endforeach
    </ul>
</div>
