{{-- resources/views/components/calendar/week.blade.php --}}
@props(['eventsUrl', 'createUrl' => null, 'filters' => []])

<x-calendar.fullcalendar
    :eventsUrl="$eventsUrl"
    :createUrl="$createUrl"
    :filters="$filters"
    initialView="timeGridWeek"
    {{ $attributes }}
/>
