@extends('layouts.app')

@section('title', 'Shipment #' . $shipment->shipment_number)

@section('content')
<div class="space-y-6">

    <!-- Top Breadcrumb & Actions Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div class="flex items-center gap-3">
            <a href="{{ route('shipments.index') }}" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-xl font-mono font-black text-slate-800 tracking-tight">{{ $shipment->shipment_number }}</h1>
                    @php
                        $statusStyles = [
                            'CREATED' => 'bg-slate-100 text-slate-700 border-slate-300',
                            'BOOKED' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                            'PICKED_UP' => 'bg-purple-50 text-purple-700 border-purple-200',
                            'IN_TRANSIT' => 'bg-blue-50 text-blue-700 border-blue-200',
                            'DELIVERED' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'EXCEPTION' => 'bg-rose-50 text-rose-700 border-rose-200 animate-pulse',
                            'CANCELLED' => 'bg-gray-100 text-gray-500 border-gray-300',
                        ];
                    @endphp
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $statusStyles[$shipment->current_status] ?? 'bg-slate-100' }}">
                        {{ $shipment->current_status }}
                    </span>
                </div>
                <div class="text-xs text-slate-500 mt-0.5">
                    Customer: <strong class="text-slate-700">{{ $shipment->customer->company_name ?? $shipment->customer->name }}</strong> &bull; Carrier: <strong class="text-slate-700">{{ $shipment->carrier->name }}</strong>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            @if(auth()->user()->isAdmin() || auth()->user()->isOperator())
                <button type="button" onclick="openModal('addTrackingModal')" class="px-3.5 py-2 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                    <i class="fa-solid fa-location-dot"></i> Add Checkpoint
                </button>
                <button type="button" onclick="openModal('addExceptionModal')" class="px-3.5 py-2 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                    <i class="fa-solid fa-triangle-exclamation"></i> Flag Exception
                </button>
                <a href="{{ route('shipments.edit', $shipment->id) }}" class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition" title="Edit">
                    <i class="fa-solid fa-pen-to-square"></i>
                </a>
            @endif
        </div>
    </div>

    <!-- ETA & Delay Analysis Banner (Slide 8) -->
    <div class="p-5 rounded-2xl border {{ $shipment->is_delayed ? 'bg-rose-50/70 border-rose-200 text-rose-900' : 'bg-emerald-50/70 border-emerald-200 text-emerald-900' }} shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl {{ $shipment->is_delayed ? 'bg-rose-200 text-rose-700' : 'bg-emerald-200 text-emerald-700' }} flex items-center justify-center text-lg flex-shrink-0 mt-0.5">
                    <i class="fa-solid {{ $shipment->is_delayed ? 'fa-triangle-exclamation' : 'fa-circle-check' }}"></i>
                </div>
                <div>
                    <div class="font-bold text-sm">
                        {{ $shipment->is_delayed ? 'Deterministic Schedule Variance Detected' : 'Shipment Strict Adherence: On-Time' }}
                    </div>
                    <p class="text-xs {{ $shipment->is_delayed ? 'text-rose-700' : 'text-emerald-700' }} mt-0.5">
                        @if($shipment->is_delayed)
                            Estimated Arrival is delayed by <strong>{{ $shipment->delay_hours }} hours</strong> (Severity: <strong>{{ $shipment->delay_severity }}</strong>).
                        @else
                            Vessel/conveyance is operating within normal transit window.
                        @endif
                    </p>
                </div>
            </div>

            <!-- Schedule Timestamps -->
            <div class="flex flex-wrap items-center gap-4 text-xs font-mono">
                <div class="bg-white/80 px-3 py-1.5 rounded-xl border border-slate-200">
                    <span class="text-slate-500 block text-[10px] uppercase font-sans font-bold">Expected Arrival</span>
                    <strong class="text-slate-800">{{ $shipment->expected_arrival->format('Y-m-d H:i') }} UTC</strong>
                </div>
                <div class="bg-white/80 px-3 py-1.5 rounded-xl border border-slate-200">
                    <span class="text-slate-500 block text-[10px] uppercase font-sans font-bold">Estimated Arrival (ETA)</span>
                    <strong class="{{ $shipment->is_delayed ? 'text-rose-600 font-bold' : 'text-slate-800' }}">
                        {{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('Y-m-d H:i') : 'Not Set' }} UTC
                    </strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Grid: Interactive Leaflet Map & Weather Widget -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Interactive Leaflet Map (Slide 9) -->
        <div class="lg:col-span-2 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-map-location-dot text-sky-600"></i> Global Route &amp; Tracking Geopoints
                </h2>
                <span class="text-[11px] text-slate-400">OpenStreetMap + Leaflet.js</span>
            </div>

            <div id="shipmentMap" class="w-full h-80 rounded-xl border border-slate-200 z-0"></div>

            <div class="mt-3 flex flex-wrap items-center gap-4 text-[11px] text-slate-500">
                <div class="flex items-center gap-1.5">
                    <span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span> Origin Port: <strong>{{ $shipment->origin->name }}</strong>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="w-3 h-3 rounded-full bg-blue-500 inline-block"></span> Checkpoints / Waypoints
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span> Destination Port: <strong>{{ $shipment->destination->name }}</strong>
                </div>
            </div>
        </div>

        <!-- External Live Weather & Hub Metrics Widget (Slide 9) -->
        <div class="space-y-4">
            <!-- Weather Card -->
            <div class="bg-gradient-to-br from-slate-900 to-sky-950 text-white p-5 rounded-2xl shadow-sm border border-slate-800">
                <div class="flex items-center justify-between text-xs text-sky-300 font-bold uppercase mb-3">
                    <span class="flex items-center gap-1.5">
                        <i class="fa-solid fa-cloud-sun"></i> Maritime Weather
                    </span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-sky-500/20 text-sky-200 border border-sky-400/30">External API</span>
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-3xl font-black">{{ $weatherData['temperature_celsius'] ?? '--' }}&deg;C</div>
                        <div class="text-xs text-slate-300 mt-0.5">{{ $weatherData['condition_label'] ?? 'Fair Marine Conditions' }}</div>
                        <div class="text-[10px] text-slate-400 mt-1">
                            Destination: {{ $shipment->destination->name }} ({{ $shipment->destination->country }})
                        </div>
                    </div>
                    <div class="text-4xl text-sky-400">
                        <i class="fa-solid fa-temperature-half"></i>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2 mt-4 pt-3 border-t border-slate-800 text-[11px] text-slate-300">
                    <div>
                        <span class="text-slate-400 block text-[10px]">Wind Speed</span>
                        <strong>{{ $weatherData['wind_speed_kmh'] ?? 12 }} km/h</strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px]">Relative Humidity</span>
                        <strong>{{ $weatherData['humidity_pct'] ?? 75 }}%</strong>
                    </div>
                </div>

                <div class="text-[9px] text-slate-500 mt-3 font-mono">
                    Provider: {{ $weatherData['source'] ?? 'Open-Meteo' }}
                </div>
            </div>

            <!-- Shipment Specifications -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-2.5 text-xs">
                <div class="font-bold text-slate-800 text-sm mb-2 flex items-center gap-1.5">
                    <i class="fa-solid fa-circle-info text-sky-600"></i> Cargo Specifications
                </div>
                <div class="flex justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-500">Commodity Type</span>
                    <span class="font-semibold text-slate-800 text-right">{{ $shipment->cargo_type }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-500">Gross Weight</span>
                    <span class="font-mono font-bold text-slate-800">{{ number_format($shipment->total_weight_kg, 2) }} kg</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-500">Total Volume</span>
                    <span class="font-mono font-bold text-slate-800">{{ $shipment->total_volume_cbm ?? '--' }} CBM</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-500">Departure (ATD)</span>
                    <span class="font-mono text-slate-800">{{ $shipment->expected_departure->format('Y-m-d') }}</span>
                </div>
                @if($shipment->special_instructions)
                <div class="pt-2 text-[11px] text-slate-500 italic bg-slate-50 p-2 rounded-xl">
                    "{{ $shipment->special_instructions }}"
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Chronological Tracking Timeline (Slide 7) -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-timeline text-sky-600"></i> Chronological Journey Timeline
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Historical event sequence; verified non-destructive checkpoints</p>
            </div>
        </div>

        <div class="relative pl-6 space-y-6 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
            @forelse($shipment->trackingEvents as $event)
            <div class="relative flex items-start gap-4">
                <!-- Dot Icon -->
                <div class="absolute -left-6 top-1 w-5 h-5 rounded-full border-2 bg-white flex items-center justify-center {{ $event->is_exception ? 'border-rose-500 text-rose-500' : 'border-sky-600 text-sky-600' }} shadow-xs">
                    <div class="w-2 h-2 rounded-full {{ $event->is_exception ? 'bg-rose-500' : 'bg-sky-600' }}"></div>
                </div>

                <div class="flex-1 p-4 rounded-xl border {{ $event->is_exception ? 'bg-rose-50/60 border-rose-200' : 'bg-slate-50 border-slate-200' }}">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 mb-1">
                        <div class="font-bold text-xs text-slate-800 flex items-center gap-2">
                            <span>{{ $event->location_name }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] uppercase font-bold {{ $event->is_exception ? 'bg-rose-100 text-rose-800' : 'bg-sky-100 text-sky-800' }}">
                                {{ $event->event_type }}
                            </span>
                        </div>
                        <div class="font-mono text-[11px] text-slate-500">
                            {{ $event->event_time->format('M d, Y - H:i') }} UTC
                        </div>
                    </div>

                    @if($event->notes)
                    <div class="text-xs text-slate-600 mt-1">
                        {{ $event->notes }}
                    </div>
                    @endif

                    <div class="mt-2 text-[10px] text-slate-400 flex items-center gap-3">
                        <span>Recorded by: <strong>{{ $event->creator->name ?? 'Dispatcher' }}</strong></span>
                        @if($event->latitude && $event->longitude)
                            <span class="font-mono">Coordinates: [{{ $event->latitude }}, {{ $event->longitude }}]</span>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="text-xs text-slate-400 py-4 italic">
                No tracking checkpoints recorded yet. Shipment is at booking stage.
            </div>
            @endforelse
        </div>
    </div>

    <!-- Exceptions History (Slide 8) -->
    @if($shipment->exceptions->count() > 0)
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h2 class="text-base font-bold text-slate-800 flex items-center gap-2 mb-4">
            <i class="fa-solid fa-triangle-exclamation text-amber-500"></i> Incident &amp; Exception Records
        </h2>

        <div class="space-y-3">
            @foreach($shipment->exceptions as $ex)
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 flex flex-col md:flex-row md:items-center justify-between gap-3 text-xs">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-slate-800">{{ $ex->exception_type }}</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $ex->severity === 'HIGH' || $ex->severity === 'CRITICAL' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $ex->severity }} SEVERITY
                        </span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $ex->status === 'RESOLVED' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ $ex->status }}
                        </span>
                    </div>
                    <div class="text-slate-600 mt-1">{{ $ex->description }}</div>
                    @if($ex->resolution_notes)
                        <div class="text-emerald-700 text-[11px] mt-1 font-semibold">
                            Resolution: {{ $ex->resolution_notes }}
                        </div>
                    @endif
                </div>

                @if(($ex->status === 'OPEN' || $ex->status === 'INVESTIGATING') && (auth()->user()->isAdmin() || auth()->user()->isOperator()))
                <form action="{{ route('exceptions.update', $ex->id) }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="RESOLVED">
                    <input type="text" name="resolution_notes" placeholder="Resolution summary..." required
                        class="px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs focus:ring-1 focus:ring-emerald-500">
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs transition whitespace-nowrap">
                        Resolve
                    </button>
                </form>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Cargo Items Table (Slide 11) -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h2 class="text-base font-bold text-slate-800 flex items-center gap-2 mb-3">
            <i class="fa-solid fa-boxes-packing text-sky-600"></i> Container Cargo Manifest (Detail Barang)
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-600 uppercase font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-2.5 px-3">Item Description</th>
                        <th class="py-2.5 px-3">Category</th>
                        <th class="py-2.5 px-3">Quantity</th>
                        <th class="py-2.5 px-3">Weight (kg)</th>
                        <th class="py-2.5 px-3">Dimensions / Packaging</th>
                        <th class="py-2.5 px-3">HS Code</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($shipment->items as $item)
                    <tr>
                        <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $item->item_name }}</td>
                        <td class="py-2.5 px-3 text-slate-600">{{ $item->cargo_category ?? 'General' }}</td>
                        <td class="py-2.5 px-3 font-mono font-bold">{{ $item->quantity }}</td>
                        <td class="py-2.5 px-3 font-mono">{{ number_format($item->weight_kg, 2) }}</td>
                        <td class="py-2.5 px-3 text-slate-500">{{ $item->dimensions ?? '--' }}</td>
                        <td class="py-2.5 px-3 font-mono text-slate-500">{{ $item->hs_code ?? '--' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-4 text-center text-slate-400">No individual itemized records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal 1: Add Tracking Event -->
<div id="addTrackingModal" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 max-w-lg w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-800">Add Tracking Checkpoint</h3>
            <button onclick="closeModal('addTrackingModal')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>

        <form action="{{ route('tracking.store', $shipment->id) }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 uppercase mb-1">Status Update</label>
                <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-300">
                    @foreach(['PICKED_UP', 'IN_TRANSIT', 'DELIVERED'] as $st)
                        <option value="{{ $st }}" {{ $shipment->current_status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase mb-1">Event Type</label>
                <input type="text" name="event_type" required placeholder="e.g. PORT_DEPARTURE, CUSTOMS_INSPECTION" class="w-full px-3 py-2 rounded-xl border border-slate-300">
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase mb-1">Location Name</label>
                <input type="text" name="location_name" required placeholder="e.g. Singapore Port Berth 4" class="w-full px-3 py-2 rounded-xl border border-slate-300">
            </div>

            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Latitude</label>
                    <input type="number" step="0.000001" name="latitude" placeholder="e.g. 1.2644" class="w-full px-3 py-2 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Longitude</label>
                    <input type="number" step="0.000001" name="longitude" placeholder="e.g. 103.8220" class="w-full px-3 py-2 rounded-xl border border-slate-300">
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase mb-1">Timestamp</label>
                <input type="datetime-local" name="event_time" required value="{{ date('Y-m-d\TH:i') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300">
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase mb-1">Notes / Description</label>
                <textarea name="notes" rows="2" placeholder="Checkpoint activity remarks..." class="w-full px-3 py-2 rounded-xl border border-slate-300"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('addTrackingModal')" class="px-3 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-sky-600 text-white font-bold">Record Checkpoint</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Report Exception -->
<div id="addExceptionModal" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 max-w-lg w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-800">Flag Incident / Exception</h3>
            <button onclick="closeModal('addExceptionModal')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>

        <form action="{{ route('exceptions.store', $shipment->id) }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 uppercase mb-1">Exception Type (Slide 8)</label>
                <select name="exception_type" required class="w-full px-3 py-2 rounded-xl border border-slate-300">
                    <option value="CUSTOMS_HOLD">CUSTOMS_HOLD</option>
                    <option value="WEATHER_DELAY">WEATHER_DELAY</option>
                    <option value="PORT_CONGESTION">PORT_CONGESTION</option>
                    <option value="DAMAGED">DAMAGED</option>
                    <option value="MISROUTED">MISROUTED</option>
                    <option value="DOCUMENTATION_ISSUE">DOCUMENTATION_ISSUE</option>
                </select>
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase mb-1">Severity</label>
                <select name="severity" required class="w-full px-3 py-2 rounded-xl border border-slate-300">
                    <option value="LOW">LOW</option>
                    <option value="MEDIUM" selected>MEDIUM</option>
                    <option value="HIGH">HIGH</option>
                    <option value="CRITICAL">CRITICAL</option>
                </select>
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase mb-1">Description &amp; Incident Report</label>
                <textarea name="description" rows="3" required placeholder="Explain why the exception occurred and operational impact..." class="w-full px-3 py-2 rounded-xl border border-slate-300"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('addExceptionModal')" class="px-3 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-amber-600 text-white font-bold">Submit Exception</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

    // Initialize Leaflet Map (Slide 9)
    document.addEventListener("DOMContentLoaded", function () {
        const originLat = {{ $shipment->origin->latitude }};
        const originLng = {{ $shipment->origin->longitude }};
        const destLat = {{ $shipment->destination->latitude }};
        const destLng = {{ $shipment->destination->longitude }};

        const map = L.map('shipmentMap').setView([originLat, originLng], 3);

        // Esri World Street Map (Zero watermark, high resolution GIS)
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
        const originMarker = L.circleMarker([originLat, originLng], {
            color: '#10b981',
            fillColor: '#10b981',
            fillOpacity: 0.9,
            radius: 8
        }).addTo(map).bindPopup('<strong>Origin Port:</strong><br>{{ $shipment->origin->name }}<br>{{ $shipment->origin->city }}, {{ $shipment->origin->country }}');
        latLngs.push([originLat, originLng]);

        // Checkpoint Markers (Blue/Red)
        @foreach($shipment->trackingEvents as $ev)
            @if($ev->latitude && $ev->longitude)
                L.circleMarker([{{ $ev->latitude }}, {{ $ev->longitude }}], {
                    color: '{{ $ev->is_exception ? "#ef4444" : "#0284c7" }}',
                    fillColor: '{{ $ev->is_exception ? "#ef4444" : "#0284c7" }}',
                    fillOpacity: 0.9,
                    radius: 6
                }).addTo(map).bindPopup('<strong>{{ $ev->location_name }}</strong><br>Status: {{ $ev->status }} ({{ $ev->event_type }})<br>Time: {{ $ev->event_time->format("M d, H:i") }}<br>{{ addslashes($ev->notes ?? "") }}');
                latLngs.push([{{ $ev->latitude }}, {{ $ev->longitude }}]);
            @endif
        @endforeach

        // Destination Marker (Red)
        const destMarker = L.circleMarker([destLat, destLng], {
            color: '#ef4444',
            fillColor: '#ef4444',
            fillOpacity: 0.9,
            radius: 8
        }).addTo(map).bindPopup('<strong>Destination Port:</strong><br>{{ $shipment->destination->name }}<br>{{ $shipment->destination->city }}, {{ $shipment->destination->country }}');
        latLngs.push([destLat, destLng]);

        // Connect with polyline
        if (latLngs.length > 1) {
            const polyline = L.polyline(latLngs, {
                color: '#0284c7',
                weight: 3,
                dashArray: '6, 6',
                opacity: 0.8
            }).addTo(map);

            map.fitBounds(polyline.getBounds(), { padding: [30, 30] });
        }
    });
</script>
@endpush
