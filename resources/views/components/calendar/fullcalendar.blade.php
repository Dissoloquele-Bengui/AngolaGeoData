@props([
    'eventsUrl'     => null,
    'createUrl'     => null,
    'moveUrl'       => null,
    'initialView'   => 'dayGridMonth',
    'filters'       => [],
    'resourceField' => null,
    'calendarId'    => 'fc-' . uniqid(),
    'height'        => 650,   {{-- ← valor fixo em px em vez de 'auto' --}}
])

@php
    $filtersJson    = json_encode($filters);
    $activeStatuses = collect($filters)->pluck('value')->toJson();
    $safeId         = preg_replace('/[^a-zA-Z0-9_]/', '_', $calendarId);
@endphp

{{-- O card envolve tudo e define o limite visual --}}
<div class="card" style="overflow: hidden;">
    <div class="p-0 card-body" style="overflow: hidden;">

        {{-- Barra de filtros --}}
        @if(count($filters) > 0)
            <div class="flex-wrap gap-2 p-3 d-flex border-bottom align-items-center">
                <span class="text-muted small me-1">Filtrar:</span>
                @foreach($filters as $f)
                    <button type="button"
                            class="btn btn-sm btn-{{ $f['color'] ?? 'secondary' }} fc-filter-btn"
                            data-status="{{ $f['value'] }}"
                            onclick="toggleCalendarFilter_{{ $safeId }}(this)">
                        {{ $f['label'] }}
                    </button>
                @endforeach
            </div>
        @endif

        {{-- Container do calendário com padding interno --}}
        <div style="padding: 16px;">
            <div id="{{ $calendarId }}"></div>
        </div>

    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css"/>
<style>
    /* Garante que o FullCalendar não extrapola o container */
    #{{ $calendarId }} {
        max-width: 100%;
        overflow: hidden;
    }

    /* Remove o border-radius interno do FC que conflitua com o Sneat */
    #{{ $calendarId }} .fc-scrollgrid {
        border-radius: 0;
        border-color: var(--bs-border-color);
    }

    /* Cabeçalho do calendário — integra com o tema Sneat */
    #{{ $calendarId }} .fc-toolbar-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--bs-heading-color);
    }

    #{{ $calendarId }} .fc-button {
        background-color: transparent;
        border-color: var(--bs-border-color);
        color: var(--bs-body-color);
        font-size: 0.8125rem;
        padding: 0.375rem 0.75rem;
        border-radius: 0.375rem;
    }

    #{{ $calendarId }} .fc-button:hover,
    #{{ $calendarId }} .fc-button-active,
    #{{ $calendarId }} .fc-button:not(:disabled).fc-button-active {
        background-color: var(--bs-primary);
        border-color: var(--bs-primary);
        color: #fff;
    }

    #{{ $calendarId }} .fc-button:focus,
    #{{ $calendarId }} .fc-button:not(:disabled):active {
        box-shadow: none;
    }

    /* Hoje destacado subtilmente */
    #{{ $calendarId }} .fc-day-today {
        background-color: rgba(var(--bs-primary-rgb), 0.05) !important;
    }

    /* Eventos */
    #{{ $calendarId }} .fc-event {
        border-radius: 4px;
        border: none;
        padding: 1px 4px;
        cursor: pointer;
        font-size: 0.75rem;
    }

    #{{ $calendarId }} .fc-event:hover {
        opacity: 0.85;
        filter: brightness(0.95);
    }

    /* Filtros — estado activo/inactivo */
    .fc-filter-btn {
        opacity: 0.4;
        transition: opacity 0.15s;
    }
    .fc-filter-btn.active {
        opacity: 1;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script>
(function initCalendar_{{ $safeId }}() {
    if (typeof FullCalendar === 'undefined') {
        setTimeout(initCalendar_{{ $safeId }}, 150);
        return;
    }

    const el      = document.getElementById('{{ $calendarId }}');
    const filters = {!! $filtersJson !!};

    // Mapa de cores por status (Bootstrap → hex para o FullCalendar)
    const colorMap = {};
    const bsColors = {
        primary:   '#696cff',
        secondary: '#8592a3',
        success:   '#71dd37',
        danger:    '#ff3e1d',
        warning:   '#ffab00',
        info:      '#03c3ec',
    };
    filters.forEach(f => {
        colorMap[f.value] = bsColors[f.color] ?? '#8592a3';
    });

    // Activa todos os filtros ao iniciar
    let activeStatuses = new Set(filters.map(f => f.value));
    document.querySelectorAll('.fc-filter-btn').forEach(btn => btn.classList.add('active'));

    const calendar = new FullCalendar.Calendar(el, {
        locale:      'pt',
        initialView: '{{ $initialView }}',
        height:      {{ is_numeric($height) ? $height : "'{$height}'" }},
        expandRows:  true,   // ← preenche a altura definida sem scroll interno

        headerToolbar: {
            left:   'prev,next today',
            center: 'title',
            right:  'dayGridMonth,timeGridWeek,timeGridDay,listWeek',
        },

        buttonText: {
            today: 'Hoje',
            month: 'Mês',
            week:  'Semana',
            day:   'Dia',
            list:  'Lista',
        },

        // Hora de início visível na vista semanal/diária
        scrollTime:      '07:00:00',
        slotMinTime:     '06:00:00',
        slotMaxTime:     '23:00:00',
        slotDuration:    '00:30:00',
        slotLabelFormat: { hour: '2-digit', minute: '2-digit', hour12: false },

        // Fins-de-semana visíveis
        weekends: true,

        events: function (info, successCallback, failureCallback) {
            const url = new URL('{{ $eventsUrl }}', window.location.origin);
            url.searchParams.set('start',    info.startStr);
            url.searchParams.set('end',      info.endStr);
            url.searchParams.set('statuses', [...activeStatuses].join(','));

            fetch(url.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            })
            .then(r => r.json())
            .then(data => {
                const events = data.map(evt => ({
                    ...evt,
                    backgroundColor: colorMap[evt.status] ?? '#8592a3',
                    borderColor:     colorMap[evt.status] ?? '#8592a3',
                    textColor:       '#fff',
                }));
                successCallback(events);
            })
            .catch(failureCallback);
        },

        eventClick: function (info) {
            if (info.event.url) {
                info.jsEvent.preventDefault();
                window.location.href = info.event.url;
            }
        },

        @if($createUrl)
        dateClick: function (info) {
            const url = new URL('{{ $createUrl }}', window.location.origin);
            url.searchParams.set('date', info.dateStr);
            window.location.href = url.toString();
        },
        @endif

        editable:  true,
        droppable: true,
        eventDrop: function (info) {
            @if($moveUrl)
            const id  = info.event.id;
            const url = '{{ $moveUrl }}'.replace(':id', id);

            fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                },
                body: JSON.stringify({
                    start: info.event.startStr,
                    end:   info.event.endStr ?? null,
                }),
            })
            .then(r => { if (!r.ok) info.revert(); })
            .catch(() => info.revert());
            @else
            info.revert();
            @endif
        },

        eventContent: function (arg) {
            const wrapper = document.createElement('div');
            wrapper.style.cssText = 'overflow:hidden;max-width:100%;';

            const title = document.createElement('div');
            title.style.cssText = 'font-size:0.72rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;padding:1px 3px;';
            title.textContent = arg.event.title;

            wrapper.appendChild(title);

            // Hora só nas vistas não-mensais
            if (arg.view.type !== 'dayGridMonth' && !arg.event.allDay && arg.event.start) {
                const time = document.createElement('div');
                time.style.cssText = 'font-size:0.68rem;opacity:0.9;padding:0 3px;';
                time.textContent = arg.event.start.toLocaleTimeString('pt-PT', {
                    hour: '2-digit', minute: '2-digit'
                });
                wrapper.appendChild(time);
            }

            return { domNodes: [wrapper] };
        },
    });

    calendar.render();
    window['fc_{{ $safeId }}'] = calendar;

    // Toggle de filtro
    window['toggleCalendarFilter_{{ $safeId }}'] = function (btn) {
        const status = btn.dataset.status;
        btn.classList.toggle('active');

        if (activeStatuses.has(status)) {
            activeStatuses.delete(status);
        } else {
            activeStatuses.add(status);
        }

        calendar.refetchEvents();
    };

    // Re-renderiza se o container mudar de tamanho (sidebar collapse, etc.)
    const resizeObserver = new ResizeObserver(() => calendar.updateSize());
    resizeObserver.observe(el.parentElement);
})();
</script>
@endpush
