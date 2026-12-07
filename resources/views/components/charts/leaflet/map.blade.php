@props([
    'mapId'    => 'leaflet-map-' . uniqid(),
    'lat'      => null,
    'lng'      => null,
    'zoom'     => 13,
    'height'   => 400,
    'markers'  => [],
    'cluster'  => false,
    'popup'    => null,
    'title'    => null,
    'tileUrl'  => 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
    'tileAttr' => '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
])

@php
    $hasMarkers = count($markers) > 0;
    $centerLat  = $lat ?? ($hasMarkers ? $markers[0]['lat'] : -8.8368);
    $centerLng  = $lng ?? ($hasMarkers ? $markers[0]['lng'] : 13.2343);
    $safeId     = preg_replace('/[^a-zA-Z0-9_]/', '_', $mapId);
    $initialZoom = $hasMarkers && count($markers) > 1 ? 6 : $zoom;
@endphp

<div id="{{ $mapId }}"
     style="height:{{ is_numeric($height) ? $height.'px' : $height }}; width:100%; z-index:1; border-radius: var(--bs-border-radius-lg);">
</div>

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.min.css"/>
@if($cluster)
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet.markercluster@1.5.3/dist/MarkerCluster.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css"/>
@endif
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.min.js"></script>
@if($cluster)
<script src="https://cdn.jsdelivr.net/npm/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.min.js"></script>
@endif

<script>
(function initMap_{{ $safeId }}() {
    const el = document.getElementById('{{ $mapId }}');
    if (!el) return;

    if (typeof L === 'undefined') {
        setTimeout(initMap_{{ $safeId }}, 150);
        return;
    }

    // Evita inicializar duas vezes (hot-reload / turbolinks)
    if (el._leaflet_id) return;

    const map = L.map('{{ $mapId }}').setView(
        [{{ $centerLat }}, {{ $centerLng }}],
        {{ $initialZoom }}
    );

    L.tileLayer('{{ $tileUrl }}', {
        attribution: '{{ $tileAttr }}',
        maxZoom: 19,
    }).addTo(map);

    // ── Cluster ou featureGroup ────────────────────────────────
    const group = {{ $cluster ? 'true' : 'false' }} && typeof L.markerClusterGroup !== 'undefined'
        ? L.markerClusterGroup({ chunkedLoading: true })
        : L.featureGroup();

    // ── Markers iniciais ───────────────────────────────────────
    @if($lat && $lng)
        const singleMarker = L.marker([{{ $lat }}, {{ $lng }}]).addTo(map);
        @if($popup || $title)
            singleMarker.bindPopup(`{!! addslashes($popup ?? $title) !!}`).openPopup();
        @endif

    @elseif($hasMarkers)
        const markersData = {!! json_encode($markers) !!};
        _addMarkersToGroup(markersData, group);
        group.addTo(map);

        if (markersData.length > 1) {
            try { map.fitBounds(group.getBounds().pad(0.15)); } catch (e) {}
        }
    @endif

    // ── Helper para adicionar markers ao grupo ─────────────────
    function _addMarkersToGroup(data, grp) {
        data.forEach(function (m) {
            if (!m.lat || !m.lng) return;
            const mk = L.marker([m.lat, m.lng]);
            if (m.popup || m.title) mk.bindPopup(m.popup || m.title);
            if (m.url) mk.on('click', function () { window.location = m.url; });
            grp.addLayer(mk);
        });
    }

    // ── Corrige tamanho em tabs e sidebars ─────────────────────
    setTimeout(() => map.invalidateSize(), 300);

    const resizeObserver = new ResizeObserver(() => map.invalidateSize());
    resizeObserver.observe(el);

    document.querySelectorAll('[data-bs-toggle="tab"]').forEach(el => {
        el.addEventListener('shown.bs.tab', () => map.invalidateSize());
    });

    // ── Expõe globalmente para reload externo ──────────────────
    // Uso: window['map_falta-map']._markerCluster para recarregar markers via Ajax
    map._markerCluster   = group;
    map._addMarkersToGroup = _addMarkersToGroup;
    window['map_{{ $mapId }}'] = map;

})();
</script>
@endpush
