{{-- resources/views/components/card/with-timeline.blade.php --}}
{{--
    Card com timeline vertical lateral — útil para mostrar
    histórico de actividade, logs, ou steps de um processo.

    Uso:
        <x-card.with-timeline title="Histórico" :events="$events">
            {{-- conteúdo principal à direita --}}
            <x-widgets.data-card-row label="Nome" :value="$item->vc_name" />
        </x-card.with-timeline>

    Cada evento em $events:
        ['date' => '12 Jan', 'time' => '10:30', 'title' => 'Criado', 'description' => '...', 'color' => 'success', 'icon' => 'bx bx-plus']
--}}
@props([
    'title'  => null,
    'icon'   => null,
    'events' => [],
    'layout' => 'side',   {{-- side (timeline lateral) | bottom (timeline em baixo) --}}
])

<div class="card">

    @if($title)
        <div class="card-header d-flex align-items-center gap-2">
            @if($icon)
                <i class="icon-base {{ $icon }} text-primary"></i>
            @endif
            <h5 class="card-title mb-0">{{ $title }}</h5>
        </div>
    @endif

    <div class="card-body">
        @if($layout === 'side' && count($events))
            <div class="row g-4">
                {{-- Conteúdo principal --}}
                <div class="col-md-8">
                    {{ $slot }}
                </div>
                {{-- Timeline lateral --}}
                <div class="col-md-4 border-start">
                    <ul class="timeline timeline-sm mb-0">
                        @foreach($events as $event)
                            @php $color = $event['color'] ?? 'primary'; @endphp
                            <li class="timeline-item timeline-item-transparent">
                                <span class="timeline-point timeline-point-{{ $color }}"></span>
                                <div class="timeline-event pb-3">
                                    <div class="timeline-header mb-1">
                                        <h6 class="mb-0 small fw-medium">{{ $event['title'] }}</h6>
                                        @if(($event['date'] ?? null) || ($event['time'] ?? null))
                                            <small class="text-muted">
                                                {{ $event['date'] ?? '' }}
                                                @if($event['time'] ?? null)
                                                    <span class="ms-1">{{ $event['time'] }}</span>
                                                @endif
                                            </small>
                                        @endif
                                    </div>
                                    @if($event['description'] ?? null)
                                        <p class="mb-0 small text-muted">{{ $event['description'] }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @else
            {{-- Conteúdo principal --}}
            {{ $slot }}

            @if(count($events))
                <hr class="my-4">
                {{-- Timeline horizontal em baixo --}}
                <ul class="timeline mb-0">
                    @foreach($events as $event)
                        @php $color = $event['color'] ?? 'primary'; @endphp
                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point timeline-point-{{ $color }}"></span>
                            <div class="timeline-event">
                                <div class="timeline-header mb-1">
                                    <h6 class="mb-0 small fw-medium">{{ $event['title'] }}</h6>
                                    @if(($event['date'] ?? null) || ($event['time'] ?? null))
                                        <small class="text-muted">
                                            {{ $event['date'] ?? '' }}
                                            @if($event['time'] ?? null)
                                                · {{ $event['time'] }}
                                            @endif
                                        </small>
                                    @endif
                                </div>
                                @if($event['description'] ?? null)
                                    <p class="mb-0 small text-muted">{{ $event['description'] }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        @endif
    </div>

    @isset($footer)
        <div class="card-footer d-flex align-items-center justify-content-end gap-2">
            {{ $footer }}
        </div>
    @endisset

</div>
