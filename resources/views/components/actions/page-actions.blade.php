{{-- resources/views/components/actions/page-actions.blade.php --}}
@props([
    'title'         => null,
    'breadcrumbs'   => [],
    'createUrl'     => null,
    'createLabel'   => 'Criar novo',
    'createModel'   => null,
    'onCreateClick' => null,
    'exportUrl'     => null,
    'exportFormats' => ['xlsx', 'csv', 'pdf'],
    'importUrl'     => null,
    'templateUrl'   => null,
    'reorderUrl'    => null,
    'tableId'       => null,
    'views'         => ['table'],
    'activeView'    => 'table',
    'viewMode'   => 'ajax',   // 'ajax' | 'navigate'
    'viewBaseUrl' => null,     // Usado para construir URLs de navegação de vistas (ex: /items?view=cards)
    'calendarUrl'   => null,
    'kanbanUrl'     => null,
    'mapUrl'        => null,
    'trashedUrl'    => null,
    'trashedLabel'  => 'Eliminados',
])
@php
    $viewIcons = [
        'table'    => ['icon' => 'bx bx-list-ul',  'label' => 'Tabela'],
        'cards'    => ['icon' => 'bx bx-grid-alt',  'label' => 'Cards'],
        'calendar' => ['icon' => 'bx bx-calendar',  'label' => 'Calendário'],
        'kanban'   => ['icon' => 'bx bx-columns',   'label' => 'Kanban'],
        'map'      => ['icon' => 'bx bx-map',       'label' => 'Mapa'],
    ];


    $inlineViews = ['table', 'cards'];

    $viewUrls = [
        'calendar' => $calendarUrl,
        'kanban'   => $kanbanUrl,
        'map'      => $mapUrl,
    ];

    $jsFnId = $tableId ? preg_replace('/[^a-zA-Z0-9_]/', '_', $tableId) : null;
@endphp

<div class="gap-3 mb-4 d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between">

    <div>
        @if($title)
            <h4 class="mb-1 fw-bold">{{ $title }}</h4>
        @endif
        @if(count($breadcrumbs))
            <x-ui.breadcrumb :items="$breadcrumbs" style="chevron" />
        @endif
    </div>

    <div class="flex-wrap gap-2 d-flex align-items-center">

        {{-- ── Toggle de vistas ──────────────────────────────────────────── --}}
        @if(count($views) > 1)
            <div class="btn-group" role="group">
                @foreach($views as $view)
                    @php
                        $icons = [
                            'table'    => 'bx bx-table',
                            'cards'    => 'bx bx-grid-alt',
                            'kanban'   => 'bx bx-layout',
                            'calendar' => 'bx bx-calendar',
                            'map'      => 'bx bx-map',
                        ];
                        $isActive = $view === $activeView;
                    @endphp

                    @if($viewMode === 'navigate')
                        @php
                            $baseUrl = $viewBaseUrl ?? request()->url();
                            $href = $view === 'table'
                                ? $baseUrl
                                : $baseUrl . '?' . http_build_query(array_merge(request()->except(['view','page']), ['view' => $view]));
                        @endphp
                        <a href="{{ $href }}"
                        class="btn btn-sm {{ $isActive ? 'btn-primary' : 'btn-outline-secondary' }}"
                        title="{{ ucfirst($view) }}">
                            <i class="{{ $icons[$view] ?? 'bx bx-grid' }}"></i>
                        </a>
                    @else
                        <button type="button"
                                class="btn btn-sm {{ $isActive ? 'btn-primary' : 'btn-outline-secondary' }}"
                                title="{{ ucfirst($view) }}"
                                onclick="document.dispatchEvent(new CustomEvent('view:switch', {detail:{tableId:'{{ $tableId }}',view:'{{ $view }}'}}))"
                        >
                            <i class="{{ $icons[$view] ?? 'bx bx-grid' }}"></i>
                        </button>
                    @endif
                @endforeach
            </div>
        @endif

        {{-- Reordenar --}}
        @if($reorderUrl && $tableId)
            <x-actions.reorder-button :tableId="$tableId" :url="$reorderUrl" size="sm" />
        @endif

        {{-- Template de importação --}}
        @if($templateUrl)
            <x-actions.template-button :url="$templateUrl" size="sm" />
        @endif

        {{-- Importar --}}
        @if($importUrl)
            <x-actions.import-button size="sm" />
        @endif

        {{-- Exportar --}}
        @if($exportUrl)
            <x-actions.export-button :url="$exportUrl" :formats="$exportFormats" size="sm" />
        @endif

        {{-- Ver eliminados --}}
        @if($trashedUrl)
            <a href="{{ $trashedUrl }}" class="btn btn-outline-secondary btn-sm" title="{{ $trashedLabel }}">
                <i class="icon-base bx bx-trash me-1"></i>{{ $trashedLabel }}
            </a>
        @endif

        {{-- Criar — suporta modal (onCreateClick) ou navegação (createUrl) --}}
        @if($onCreateClick || $createUrl)
            <x-actions.create-button
                :url="$createUrl"
                :label="$createLabel"
                :model="$createModel"
                :onCreateClick="$onCreateClick"
                size="sm"
            />
        @endif

        {{-- Slot para botões extras --}}
        {{ $slot }}

    </div>
</div>
