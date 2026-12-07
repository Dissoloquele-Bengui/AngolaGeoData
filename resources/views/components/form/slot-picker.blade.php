{{-- resources/views/components/form/slot-picker.blade.php --}}
{{--
    Selector de slots disponíveis para um recurso (capability: schedulable).
    Carrega slots via AJAX e preenche ts_starts_at e ts_ends_at ao seleccionar.

    Uso:
        <x-form.slot-picker
            :resourceId="$resourceId"
            slotsUrl="/api/resources/{id}/slots"
            startField="ts_starts_at"
            endField="ts_ends_at"
            col="col-md-6"
        />
--}}
@props([
    'resourceId'  => null,
    'slotsUrl',
    'startField'  => 'ts_starts_at',
    'endField'    => 'ts_ends_at',
    'dateField'   => null,     {{-- campo de data para filtrar slots --}}
    'label'       => 'Horário disponível',
    'col'         => 'col-12',
    'required'    => false,
    'help'        => null,
    'duration'    => 60,       {{-- minutos por slot --}}
    'id'          => null,
])

@php
    $pickerId = $id ?? 'slot-picker-' . uniqid();
    $urlWithId = $resourceId
        ? str_replace('{id}', $resourceId, $slotsUrl)
        : $slotsUrl;
@endphp

<div class="{{ $col }}">
    @if($label)
        <label class="form-label">
            {{ $label }}
            @if($required)<span class="text-danger">*</span>@endif
        </label>
    @endif

    {{-- Selector de data para filtrar slots --}}
    <div class="mb-2">
        <input
            type="text"
            id="{{ $pickerId }}-date"
            class="form-control flatpickr"
            placeholder="Seleccionar data"
            autocomplete="off"
        />
    </div>

    {{-- Grid de slots --}}
    <div id="{{ $pickerId }}-slots" class="d-flex flex-wrap gap-2 min-height-50">
        <span class="text-muted small">Seleccione uma data para ver os slots disponíveis.</span>
    </div>

    {{-- Campos hidden preenchidos ao seleccionar slot --}}
    <input type="hidden" name="{{ $startField }}" id="{{ $pickerId }}-start"
           value="{{ old($startField) }}" {{ $required ? 'required' : '' }} />
    <input type="hidden" name="{{ $endField }}"   id="{{ $pickerId }}-end"
           value="{{ old($endField) }}" />

    {{-- Slot seleccionado (feedback visual) --}}
    <div id="{{ $pickerId }}-selected" class="mt-2 d-none">
        <span class="badge bg-label-primary">
            <i class="icon-base bx bx-time me-1"></i>
            <span id="{{ $pickerId }}-selected-label"></span>
        </span>
        <button type="button" class="btn btn-sm btn-text-secondary ms-1"
                onclick="clearSlot('{{ $pickerId }}')">
            <i class="icon-base bx bx-x"></i>
        </button>
    </div>

    @if($help)
        <div class="form-text">{{ $help }}</div>
    @endif
</div>

@push('scripts')
<script>
(function () {
    const pickerId   = '{{ $pickerId }}';
    const slotsUrl   = '{{ $urlWithId }}';
    const duration   = {{ $duration }};
    let selectedDate = null;

    // Flatpickr para selecção de data
    const dateEl = document.getElementById(pickerId + '-date');
    if (dateEl && typeof flatpickr !== 'undefined') {
        flatpickr(dateEl, {
            dateFormat: 'Y-m-d',
            altFormat:  'd/m/Y',
            altInput:   true,
            locale:     'pt',
            minDate:    'today',
            onChange:   function (dates) {
                if (dates[0]) {
                    selectedDate = dates[0].toISOString().split('T')[0];
                    loadSlots(selectedDate);
                }
            }
        });
    }

    function loadSlots(date) {
        const container = document.getElementById(pickerId + '-slots');
        container.innerHTML = '<div class="spinner-border spinner-border-sm text-primary" role="status"></div>';

        const url = slotsUrl + (slotsUrl.includes('?') ? '&' : '?') + 'date=' + date
            + '&duration=' + duration;

        fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        })
        .then(r => r.json())
        .then(slots => {
            container.innerHTML = '';
            if (!slots.length) {
                container.innerHTML = '<span class="text-muted small">Sem slots disponíveis para esta data.</span>';
                return;
            }
            slots.forEach(slot => {
                const btn = document.createElement('button');
                btn.type      = 'button';
                btn.className = 'btn btn-sm btn-outline-primary slot-btn';
                btn.textContent = slot.label || slot.start_time;
                btn.dataset.start = slot.start;
                btn.dataset.end   = slot.end;
                btn.dataset.label = slot.label || slot.start_time;
                btn.addEventListener('click', () => selectSlot(btn));
                container.appendChild(btn);
            });
        })
        .catch(() => {
            container.innerHTML = '<span class="text-danger small">Erro ao carregar slots.</span>';
        });
    }

    function selectSlot(btn) {
        // Remove selecção anterior
        document.querySelectorAll('#' + pickerId + '-slots .slot-btn').forEach(b => {
            b.classList.remove('btn-primary');
            b.classList.add('btn-outline-primary');
        });
        btn.classList.remove('btn-outline-primary');
        btn.classList.add('btn-primary');

        document.getElementById(pickerId + '-start').value = btn.dataset.start;
        document.getElementById(pickerId + '-end').value   = btn.dataset.end;
        document.getElementById(pickerId + '-selected-label').textContent = btn.dataset.label;
        document.getElementById(pickerId + '-selected').classList.remove('d-none');
    }

    window['clearSlot'] = function (id) {
        if (id !== pickerId) return;
        document.getElementById(id + '-start').value = '';
        document.getElementById(id + '-end').value   = '';
        document.getElementById(id + '-selected').classList.add('d-none');
        document.querySelectorAll('#' + id + '-slots .slot-btn').forEach(b => {
            b.classList.remove('btn-primary');
            b.classList.add('btn-outline-primary');
        });
    };
})();
</script>
@endpush
