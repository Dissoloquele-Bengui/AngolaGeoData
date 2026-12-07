{{-- resources/views/components/calendar/event.blade.php --}}
{{--
    Formulário de criação/edição de evento dentro do offcanvas do calendário.

    Uso (dentro do fullcalendar ou standalone):
        <x-calendar.event
            calendarId="fullcalendar-xyz"
            :createUrl="route('appointments.store')"
        />
--}}
@props([
    'calendarId' => null,
    'createUrl'  => null,
    'event'      => null,    {{-- evento a editar (null = criar) --}}
    'categories' => [],      {{-- [['value'=>'...','label'=>'...','color'=>'...']] --}}
])

@php $isEdit = $event !== null; @endphp

<form
    id="{{ $calendarId }}-event-form"
    action="{{ $createUrl }}"
    method="POST"
    class="pt-2"
>
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="mb-4">
        <label class="form-label" for="{{ $calendarId }}-event-title">
            Título <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            class="form-control"
            id="{{ $calendarId }}-event-title"
            name="vc_title"
            placeholder="Título do evento"
            value="{{ $event?->vc_title }}"
            required
        />
    </div>

    @if(count($categories))
        <div class="mb-4">
            <label class="form-label" for="{{ $calendarId }}-event-category">Categoria</label>
            <select class="form-select" id="{{ $calendarId }}-event-category" name="en_category">
                @foreach($categories as $cat)
                    <option
                        value="{{ $cat['value'] }}"
                        @selected(($event?->en_category ?? '') === $cat['value'])
                    >
                        {{ $cat['label'] }}
                    </option>
                @endforeach
            </select>
        </div>
    @endif

    <div class="mb-4">
        <label class="form-label" for="{{ $calendarId }}-event-start">
            Data/hora início <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            class="form-control flatpickr"
            id="{{ $calendarId }}-event-start"
            name="ts_starts_at"
            placeholder="Seleccionar data"
            value="{{ $event?->ts_starts_at?->format('Y-m-d H:i') }}"
            required
        />
    </div>

    <div class="mb-4">
        <label class="form-label" for="{{ $calendarId }}-event-end">Data/hora fim</label>
        <input
            type="text"
            class="form-control flatpickr"
            id="{{ $calendarId }}-event-end"
            name="ts_ends_at"
            placeholder="Seleccionar data"
            value="{{ $event?->ts_ends_at?->format('Y-m-d H:i') }}"
        />
    </div>

    <div class="mb-4">
        <div class="form-check form-switch">
            <input
                class="form-check-input"
                type="checkbox"
                id="{{ $calendarId }}-all-day"
                name="bl_all_day"
                value="1"
                @checked($event?->bl_all_day)
            />
            <label class="form-check-label" for="{{ $calendarId }}-all-day">Dia inteiro</label>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label" for="{{ $calendarId }}-event-notes">Notas</label>
        <textarea
            class="form-control"
            id="{{ $calendarId }}-event-notes"
            name="tx_notes"
            rows="3"
            placeholder="Notas adicionais..."
        >{{ $event?->tx_notes }}</textarea>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-grow-1">
            <i class="icon-base bx bx-check me-1"></i>
            {{ $isEdit ? 'Actualizar' : 'Criar evento' }}
        </button>
        @if($isEdit)
            <button type="button" class="btn btn-danger" onclick="history.back()">
                <i class="icon-base bx bx-trash"></i>
            </button>
        @endif
    </div>
</form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    ['{{ $calendarId }}-event-start', '{{ $calendarId }}-event-end'].forEach(function (id) {
        const el = document.getElementById(id);
        if (el && typeof flatpickr !== 'undefined') {
            flatpickr(el, { enableTime: true, dateFormat: 'Y-m-d H:i', time_24hr: true, locale: 'pt' });
        }
    });
});
</script>
@endpush
