{{-- resources/views/components/calendar/filters.blade.php --}}
{{--
    Painel de filtros standalone para o calendário.
    Pode ser usado fora do fullcalendar quando se quer sidebar customizada.

    Uso:
        <x-calendar.filters
            calendarId="fullcalendar-xyz"
            :filters="[
                ['value' => 'confirmed', 'label' => 'Confirmado', 'color' => 'success'],
                ['value' => 'pending',   'label' => 'Pendente',   'color' => 'warning'],
            ]"
            :resources="[
                ['id' => 1, 'label' => 'Dr. Silva'],
                ['id' => 2, 'label' => 'Dr. Santos'],
            ]"
        />
--}}
@props([
    'calendarId',
    'filters'   => [],
    'resources' => [],
    'title'     => 'Filtros',
])

<div class="p-4">
    <h6 class="text-body-secondary text-uppercase small fw-medium mb-3">{{ $title }}</h6>

    <div class="form-check mb-3 ms-1">
        <input
            class="form-check-input"
            type="checkbox"
            id="{{ $calendarId }}-filter-all"
            checked
            onchange="calendarToggleAll('{{ $calendarId }}', this.checked)"
        />
        <label class="form-check-label fw-medium" for="{{ $calendarId }}-filter-all">
            Ver todos
        </label>
    </div>

    <hr class="my-2" />

    @foreach($filters as $filter)
        <div class="form-check form-check-{{ $filter['color'] ?? 'primary' }} mb-3 ms-1">
            <input
                class="form-check-input {{ $calendarId }}-filter"
                type="checkbox"
                id="{{ $calendarId }}-f-{{ $filter['value'] }}"
                value="{{ $filter['value'] }}"
                checked
                onchange="calendarApplyFilters('{{ $calendarId }}')"
            />
            <label class="form-check-label" for="{{ $calendarId }}-f-{{ $filter['value'] }}">
                {{ $filter['label'] }}
            </label>
        </div>
    @endforeach

    @if(count($resources))
        <hr class="my-3" />
        <h6 class="text-body-secondary text-uppercase small fw-medium mb-3">Recurso</h6>
        <select
            id="{{ $calendarId }}-resource"
            class="form-select form-select-sm"
            onchange="calendarApplyFilters('{{ $calendarId }}')"
        >
            <option value="">Todos</option>
            @foreach($resources as $resource)
                <option value="{{ $resource['id'] }}">{{ $resource['label'] }}</option>
            @endforeach
        </select>
    @endif
</div>
