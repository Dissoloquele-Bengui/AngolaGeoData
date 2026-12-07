@props([
    'name'        => 'coordinates',
    'label'       => 'Localização',
    'latField'    => 'fl_latitude',
    'lngField'    => 'fl_longitude',
    'lat'         => null,
    'lng'         => null,
    'zoom'        => 13,
    'col'         => 'col-12',
    'helpText'    => null,
    'required'    => false,
    'height'      => '350px',
])

@php
    $mapId      = 'map_picker_' . uniqid();
    $defaultLat = $lat ?? -8.8383;
    $defaultLng = $lng ?? 13.2344;
@endphp

<div class="{{ $col }} mb-3">
    @if($label)
        <label class="form-label">
            <i class="ri-map-pin-line me-1"></i>
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    {{-- Campos hidden com coordenadas --}}
    <input type="hidden" id="{{ $mapId }}_lat" name="{{ $latField }}" value="{{ old($latField, $lat) }}" />
    <input type="hidden" id="{{ $mapId }}_lng" name="{{ $lngField }}" value="{{ old($lngField, $lng) }}" />

    {{-- Coordenadas visíveis só para leitura --}}
    <div class="d-flex gap-2 mb-2">
        <div class="flex-fill">
            <input
                type="text"
                id="{{ $mapId }}_lat_display"
                class="form-control form-control-sm @error($latField) is-invalid @enderror"
                placeholder="Latitude"
                value="{{ old($latField, $lat) }}"
                readonly
            />
            @error($latField)
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="flex-fill">
            <input
                type="text"
                id="{{ $mapId }}_lng_display"
                class="form-control form-control-sm @error($lngField) is-invalid @enderror"
                placeholder="Longitude"
                value="{{ old($lngField, $lng) }}"
                readonly
            />
            @error($lngField)
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button
            type="button"
            class="btn btn-sm btn-outline-secondary"
            id="{{ $mapId }}_clear"
            title="Limpar localização"
        >
            <i class="ri-close-line"></i>
        </button>
    </div>

    {{-- Mapa --}}
    <div
        id="{{ $mapId }}"
        class="rounded border"
        style="height:{{ $height }};width:100%;"
    ></div>

    @if($helpText)
        <div class="form-text text-muted mt-1">
            <i class="ri-information-line me-1"></i>{{ $helpText }}
        </div>
    @else
        <div class="form-text text-muted mt-1">
            <i class="ri-information-line me-1"></i>Clique no mapa para definir a localização.
        </div>
    @endif
</div>

@push('scripts')
<script>
(function () {
    if (typeof L === 'undefined') {
        console.warn('Leaflet não está carregado.');
        return;
    }

    const latInput     = document.getElementById('{{ $mapId }}_lat');
    const lngInput     = document.getElementById('{{ $mapId }}_lng');
    const latDisplay   = document.getElementById('{{ $mapId }}_lat_display');
    const lngDisplay   = document.getElementById('{{ $mapId }}_lng_display');
    const clearBtn     = document.getElementById('{{ $mapId }}_clear');

    const initialLat   = parseFloat(latInput?.value) || {{ $defaultLat }};
    const initialLng   = parseFloat(lngInput?.value) || {{ $defaultLng }};
    const hasInitial   = !!(latInput?.value && lngInput?.value);

    const map = L.map('{{ $mapId }}').setView([initialLat, initialLng], {{ $zoom }});

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19,
    }).addTo(map);

    let marker = null;

    function placeMarker(lat, lng) {
        if (marker) { marker.setLatLng([lat, lng]); }
        else        { marker = L.marker([lat, lng], { draggable: true }).addTo(map); }

        marker.on('dragend', function (e) {
            const pos = e.target.getLatLng();
            setCoords(pos.lat.toFixed(6), pos.lng.toFixed(6));
        });
    }

    function setCoords(lat, lng) {
        latInput.value    = lat;
        lngInput.value    = lng;
        latDisplay.value  = lat;
        lngDisplay.value  = lng;
    }

    if (hasInitial) {
        placeMarker(initialLat, initialLng);
    }

    map.on('click', function (e) {
        placeMarker(e.latlng.lat, e.latlng.lng);
        setCoords(e.latlng.lat.toFixed(6), e.latlng.lng.toFixed(6));
    });

    clearBtn?.addEventListener('click', function () {
        if (marker) { map.removeLayer(marker); marker = null; }
        latInput.value   = '';
        lngInput.value   = '';
        latDisplay.value = '';
        lngDisplay.value = '';
    });

    // Fix Leaflet tile rendering when inside hidden tabs
    document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tab => {
        tab.addEventListener('shown.bs.tab', () => map.invalidateSize());
    });
})();
</script>
@endpush
