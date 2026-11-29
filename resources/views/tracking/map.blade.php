@extends('layouts.app')

@section('title', 'Live Map - Shipment #' . $shipment->shipment_number)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Geographic Route Map: {{ $shipment->shipment_number }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Route overview from {{ $shipment->origin->name }} to {{ $shipment->destination->name }}</p>
        </div>
        <a href="{{ route('shipments.show', $shipment->id) }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
            Back to Shipment
        </a>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div id="fullMap" class="w-full h-[550px] rounded-xl border border-slate-200"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const originLat = {{ $shipment->origin->latitude }};
        const originLng = {{ $shipment->origin->longitude }};
        const destLat = {{ $shipment->destination->latitude }};
        const destLng = {{ $shipment->destination->longitude }};

        const map = L.map('fullMap').setView([originLat, originLng], 3);

        const streetMap = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri &mdash; Street Navigation',
            maxZoom: 18
        }).addTo(map);

        const oceanMap = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Ocean/World_Ocean_Base/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri &mdash; NOAA, GEBCO Nautical Data',
            maxZoom: 13
        });

        L.control.layers({ "🗺️ Street GIS": streetMap, "🌊 Ocean Chart": oceanMap }).addTo(map);

        const latLngs = [];

        // Origin Marker (Green)
        L.circleMarker([originLat, originLng], {
            color: '#10b981',
            fillColor: '#10b981',
            fillOpacity: 0.9,
            radius: 9
        }).addTo(map).bindPopup('<strong>Origin Port:</strong><br>{{ $shipment->origin->name }}<br>{{ $shipment->origin->city }}, {{ $shipment->origin->country }}');
        latLngs.push([originLat, originLng]);

        // Checkpoint Markers
        @foreach($shipment->trackingEvents as $ev)
            @if($ev->latitude && $ev->longitude)
                L.circleMarker([{{ $ev->latitude }}, {{ $ev->longitude }}], {
                    color: '{{ $ev->is_exception ? "#ef4444" : "#0284c7" }}',
                    fillColor: '{{ $ev->is_exception ? "#ef4444" : "#0284c7" }}',
                    fillOpacity: 0.9,
                    radius: 7
                }).addTo(map).bindPopup('<strong>{{ $ev->location_name }}</strong><br>Status: {{ $ev->status }} ({{ $ev->event_type }})<br>Time: {{ $ev->event_time->format("M d, H:i") }}<br>{{ addslashes($ev->notes ?? "") }}');
                latLngs.push([{{ $ev->latitude }}, {{ $ev->longitude }}]);
            @endif
        @endforeach

        // Destination Marker (Red)
        L.circleMarker([destLat, destLng], {
            color: '#ef4444',
            fillColor: '#ef4444',
            fillOpacity: 0.9,
            radius: 9
        }).addTo(map).bindPopup('<strong>Destination Port:</strong><br>{{ $shipment->destination->name }}<br>{{ $shipment->destination->city }}, {{ $shipment->destination->country }}');
        latLngs.push([destLat, destLng]);

        if (latLngs.length > 1) {
            const polyline = L.polyline(latLngs, {
                color: '#0284c7',
                weight: 4,
                dashArray: '6, 6',
                opacity: 0.85
            }).addTo(map);

            map.fitBounds(polyline.getBounds(), { padding: [40, 40] });
        }
    });
</script>
@endpush
