{{-- resources/views/components/calendar/month.blade.php --}}
{{--
    Wrapper para forçar a vista mensal do fullcalendar.
    Útil quando se quer um calendário fixo na vista de mês.

    Uso:
        <x-calendar.month :eventsUrl="route('appointments.calendar-events')" />
--}}
@props([
    'eventsUrl',
    'createUrl' => null,
    'filters'   => [],
])

<x-calendar.fullcalendar
    :eventsUrl="$eventsUrl"
    :createUrl="$createUrl"
    :filters="$filters"
    initialView="dayGridMonth"
    {{ $attributes }}
/>
