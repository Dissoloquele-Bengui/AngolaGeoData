{{-- resources/views/components/charts/leaflet/map-picker.blade.php --}}
{{--
    Mapa Leaflet interactivo para seleccionar coordenadas num formulário.
    Clicar no mapa preenche os campos fl_latitude e fl_longitude.
    Usado nos formulários create/edit de entidades com capability geolocation.

    Uso:
        <x-charts.leaflet.map-picker
            name="coordinates"
            :lat="old('fl_latitude', $item->fl_latitude ?? null)"
            :lng="old('fl_longitude', $item->fl_longitude ?? null)"
            latField="fl_latitude"
            lngField="fl_longitude"
        />
--}}
@props([
    'name'     => 'coordinates',
    'lat'      => null,
    'lng'      => null,
    'latField' => 'fl_latitude',
    'lngField' => 'fl_longitude',
    'zoom'     => 13,
    'height'   => 350,
    'label'    => 'Localização',
    'required' => false,
    'mapId'    => 'map-picker-' . uniqid(),
])

@php
    $defaultLat = $lat ?? 38.7169;
    $defaultLng = $lng ?? -9.1399;
    $hasValue   = $lat && $lng;
@endphp

<div class="mb-3">
    @if($label)
        <label class="form-label">
            {{ $label }}
            @if($required)<span class="text-danger">*</span>@endif
        </label>
    @endif

    {{-- Coordenadas em texto --}}
    <div class="d-flex gap-2 mb-2 align-items-center">
        <div class="input-group input-group-sm" style="max-width:220px">
            <span class="input-group-text">Lat</span>
            <input
                type="number"
                id="{{ $mapId }}-lat-display"
                class="form-control"
                step="any"
                placeholder="0.000000"
                value="{{ $lat }}"
                readonly
            />
        </div>
        <div class="input-group input-group-sm" style="max-width:220px">
            <span class="input-group-text">Lng</span>
            <input
                type="number"
                id="{{ $mapId }}-lng-display"
                class="form-control"
                step="any"
                placeholder="0.000000"
                value="{{ $lng }}"
                readonly
            />
        </div>
        @if($hasValue)
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearMapPicker('{{ $mapId }}')">
                <i class="icon-base bx bx-x me-1"></i> Limpar
            </button>
        @endif
    </div>

    {{-- Hidden inputs enviados no form --}}
    <input type="hidden" name="{{ $latField }}" id="{{ $mapId }}-lat" value="{{ $lat }}" />
    <input type="hidden" name="{{ $lngField }}" id="{{ $mapId }}-lng" value="{{ $lng }}" />

    {{-- Mapa --}}
    <div
        id="{{ $mapId }}"
        style="height:{{ $height }}px; width:100%; border-radius:var(--bs-border-radius); z-index:1"
    ></div>
    <div class="form-text">
        <i class="icon-base bx bx-info-circle me-1"></i>
        Clique no mapa para definir a localização.
    </div>
</div>

@push('scripts')
<script>
(function () {
    if (typeof L === 'undefined') return;

    const mapId = '{{ $mapId }}';
    const map   = L.map(mapId).setView([{{ $defaultLat }}, {{ $defaultLng }}], {{ $zoom }});

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    let marker = null;

    @if($hasValue)
        marker = L.marker([{{ $lat }}, {{ $lng }}], { draggable: true }).addTo(map);
        marker.on('dragend', updateFromMarker);
    @endif

    map.on('click', function (e) {
        const { lat, lng } = e.latlng;
        if (marker) {
            marker.setLatLng([lat, lng]);
        } else {
            marker = L.marker([lat, lng], { draggable: true }).addTo(map);
            marker.on('dragend', updateFromMarker);
        }
        setValues(lat, lng);
    });

    function updateFromMarker() {
        const pos = marker.getLatLng();
        setValues(pos.lat, pos.lng);
    }

    function setValues(lat, lng) {
        document.getElementById(mapId + '-lat').value         = lat.toFixed(6);
        document.getElementById(mapId + '-lng').value         = lng.toFixed(6);
        document.getElementById(mapId + '-lat-display').value = lat.toFixed(6);
        document.getElementById(mapId + '-lng-display').value = lng.toFixed(6);
    }

    window['clearMapPicker'] = function (id) {
        if (id !== mapId) return;
        if (marker) { map.removeLayer(marker); marker = null; }
        ['lat','lng','lat-display','lng-display'].forEach(f => {
            document.getElementById(id + '-' + f).value = '';
        });
    };

    setTimeout(() => map.invalidateSize(), 300);
})();
</script>
@endpush
