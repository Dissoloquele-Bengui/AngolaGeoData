{{-- resources/views/components/card/with-tabs.blade.php --}}
{{--
    Card com sistema de tabs — usado no show de entidades full.
    As tabs são passadas como array e o conteúdo de cada tab via named slots.

    Uso (nas páginas .j2 geradas):
        <x-card.with-tabs
            :tabs="[
                ['id' => 'details',   'label' => 'Detalhes',  'icon' => 'bx bx-detail',       'active' => true],
                ['id' => 'history',   'label' => 'Histórico', 'icon' => 'bx bx-history'],
                ['id' => 'versions',  'label' => 'Versões',   'icon' => 'bx bx-git-branch'],
                ['id' => 'approval',  'label' => 'Aprovação', 'icon' => 'bx bx-check-shield'],
                ['id' => 'media',     'label' => 'Média',     'icon' => 'bx bx-images'],
                ['id' => 'map',       'label' => 'Mapa',      'icon' => 'bx bx-map'],
                ['id' => 'relations', 'label' => 'Relações',  'icon' => 'bx bx-link'],
            ]"
            title="Detalhe do utilizador"
        >
            <x-slot name="tab_details">
                ...conteúdo da tab detalhes...
            </x-slot>
            <x-slot name="tab_history">
                <x-ui.audit-log :logs="$item->auditLogs" />
            </x-slot>
        </x-card.with-tabs>

    Convenção: o slot de cada tab é "tab_{id}" com hífenes substituídos por underscores.
--}}
@props([
    'tabs'        => [],
    'title'       => null,
    'icon'        => null,
    'orientation' => 'top',    {{-- top | left --}}
    'style'       => 'tabs',   {{-- tabs | pills --}}
])

@php
    $navClass     = $style === 'pills' ? 'nav-pills' : 'nav-tabs';
    $alignClass   = match($orientation) {
        'left'  => 'nav-align-left nav-tabs-shadow',
        default => 'nav-align-top nav-tabs-shadow',
    };
    $uniquePrefix = 'tab-' . uniqid();
@endphp

<div class="card">

    {{-- Header opcional acima das tabs --}}
    @if($title)
        <div class="card-header d-flex align-items-center gap-2 pb-0 border-bottom-0">
            @if($icon)
                <i class="icon-base {{ $icon }} text-primary"></i>
            @endif
            <h5 class="card-title mb-0">{{ $title }}</h5>
        </div>
    @endif

    <div class="card-body {{ $orientation === 'left' ? 'p-0' : 'pt-0' }}">
        <div class="{{ $alignClass }}">

            {{-- Nav tabs --}}
            <ul class="nav {{ $navClass }}" role="tablist">
                @foreach($tabs as $index => $tab)
                    @php
                        $tabId    = $uniquePrefix . '-' . $tab['id'];
                        $isActive = $tab['active'] ?? ($index === 0);
                    @endphp
                    <li class="nav-item" role="presentation">
                        <button
                            type="button"
                            class="nav-link d-flex align-items-center gap-1 {{ $isActive ? 'active' : '' }}"
                            role="tab"
                            data-bs-toggle="{{ $style === 'pills' ? 'pill' : 'tab' }}"
                            data-bs-target="#{{ $tabId }}"
                            aria-controls="{{ $tabId }}"
                            aria-selected="{{ $isActive ? 'true' : 'false' }}"
                        >
                            @if($tab['icon'] ?? null)
                                <i class="icon-base {{ $tab['icon'] }} icon-sm"></i>
                            @endif
                            {{ $tab['label'] }}
                            @if($tab['badge'] ?? null)
                                <span class="badge bg-label-primary rounded-pill ms-1">
                                    {{ $tab['badge'] }}
                                </span>
                            @endif
                        </button>
                    </li>
                @endforeach
            </ul>

            {{-- Tab content --}}
            <div class="tab-content {{ $orientation === 'left' ? 'p-4' : '' }}">
                @foreach($tabs as $index => $tab)
                    @php
                        $tabId    = $uniquePrefix . '-' . $tab['id'];
                        $isActive = $tab['active'] ?? ($index === 0);
                        $slotName = 'tab_' . str_replace('-', '_', $tab['id']);
                    @endphp
                    <div
                        class="tab-pane fade {{ $isActive ? 'show active' : '' }}"
                        id="{{ $tabId }}"
                        role="tabpanel"
                    >
                        @if(isset($$slotName))
                            {{ $$slotName }}
                        @elseif($slot->isNotEmpty() && $index === 0)
                            {{ $slot }}
                        @else
                            <x-ui.empty-state
                                size="sm"
                                title="Sem conteúdo"
                                description="Esta tab não tem conteúdo configurado."
                            />
                        @endif
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</div>
