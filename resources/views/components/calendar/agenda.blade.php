{{-- resources/views/components/calendar/agenda.blade.php --}}
@props(['eventsUrl', 'createUrl' => null, 'filters' => []])

<x-calendar.fullcalendar
    :eventsUrl="$eventsUrl"
    :createUrl="$createUrl"
    :filters="$filters"
    initialView="listMonth"
    {{ $attributes }}
/>
