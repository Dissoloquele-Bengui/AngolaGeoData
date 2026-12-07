{{-- resources/views/components/calendar/day.blade.php --}}
@props(['eventsUrl', 'createUrl' => null, 'filters' => []])

<x-calendar.fullcalendar
    :eventsUrl="$eventsUrl"
    :createUrl="$createUrl"
    :filters="$filters"
    initialView="timeGridDay"
    {{ $attributes }}
/>
