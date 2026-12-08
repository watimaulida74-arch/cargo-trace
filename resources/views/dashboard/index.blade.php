@extends('layouts.app')

@section('title', 'Operational Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Top Section: Maritime Fleet Hero Banner -->
    <div class="relative rounded-3xl overflow-hidden bg-slate-900 text-white shadow-lg border border-slate-800">
        <img src="{{ asset('images/cargo-ship-hero.jpg') }}" alt="Global Maritime Cargo Vessel"
             class="absolute inset-0 w-full h-full object-cover object-center opacity-50">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-900/90 to-sky-950/55"></div>

        <div class="relative z-10 p-6 md:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Shipment Visibility &amp; Operations Center</h1>
                <p class="text-xs text-slate-300 mt-1.5 max-w-2xl">Real-time maritime tracking overview, deterministic delay monitoring, and exception resolution metrics</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="px-3.5 py-1.5 rounded-xl bg-slate-950/80 backdrop-blur border border-white/15 text-white text-xs flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-sliders text-sky-400"></i>
                    <span>Active Scenario: <strong class="text-sky-300">{{ $thresholds['scenario'] }}</strong></span>
                    <span class="text-slate-400">|</span>
                    <span class="text-slate-300">Threshold: <strong class="text-amber-300">{{ $thresholds['group_threshold'] }}h</strong></span>
                </div>

                @if(auth()->user()->isAdmin() || auth()->user()->isOperator())
                <a href="{{ route('shipments.create') }}" class="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-lg shadow-sky-600/30">
                    <i class="fa-solid fa-plus"></i> New Shipment
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- 5 Key KPI Metric Cards (Slide 10) -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Total Shipments -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Total Shipments</span>
                <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-boxes-packing"></i>
                </div>
            </div>
            <div class="text-3xl font-black text-slate-800">{{ $totalShipments }}</div>
            <div class="text-[11px] text-slate-400 mt-1 flex items-center gap-1">
                <i class="fa-solid fa-server text-[9px] text-emerald-500"></i> Live Database Record
            </div>
        </div>

        <!-- In Transit -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">In Transit</span>
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-ship"></i>
                </div>
            </div>
            <div class="text-3xl font-black text-blue-600">{{ $inTransitCount }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Active oceanic / hub legs</div>
        </div>

        <!-- Delivered -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Delivered</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>
            <div class="text-3xl font-black text-emerald-600">{{ $deliveredCount }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Terminal successful arrival</div>
        </div>

        <!-- Delayed -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Delayed</span>
                <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
            </div>
            <div class="text-3xl font-black text-rose-600">{{ $delayedCount }}</div>
            <div class="text-[11px] text-rose-500 font-semibold mt-1">
                Delay Rate: {{ $delayRate }}%
            </div>
        </div>

        <!-- Open Exceptions -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Open Exceptions</span>
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
            <div class="text-3xl font-black text-amber-600">{{ $openExceptionsCount }}</div>
            <div class="text-[11px] text-amber-600 font-semibold mt-1">
                Incident Rate: {{ $exceptionRate }}%
            </div>
        </div>
    </div>

    <!-- Charts Section (Status Distribution & Carrier Volume) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Status Doughnut Chart -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-chart-pie text-sky-600"></i> Shipments by Lifecycle Status
                </h2>
                <span class="text-[11px] text-slate-400">Real-time status breakdown</span>
            </div>
            <div class="h-64 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Carrier Volume Bar Chart -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-chart-column text-sky-600"></i> Shipments by Carrier
                </h2>
                <span class="text-[11px] text-slate-400">Carrier volume distribution</span>
            </div>
            <div class="h-64 flex items-center justify-center">
                <canvas id="carrierChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Shipments Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-800">Operational Shipments Monitor</h2>
                <p class="text-xs text-slate-500 mt-0.5">Chronologically ordered active shipments</p>
            </div>
            <a href="{{ route('shipments.index') }}" class="text-xs font-bold text-sky-600 hover:text-sky-700 flex items-center gap-1">
                View All Shipments <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-600 uppercase font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Shipment No.</th>
                        <th class="py-3 px-4">Route (Origin &rarr; Destination)</th>
                        <th class="py-3 px-4">Carrier</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">ETA &amp; Delay</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentShipments as $s)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-3.5 px-4 font-mono font-bold text-slate-900">
                            <a href="{{ route('shipments.show', $s->id) }}" class="text-sky-600 hover:underline">
                                {{ $s->shipment_number }}
                            </a>
                            <div class="text-[11px] font-sans font-normal text-slate-400">{{ $s->cargo_type }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-slate-800">{{ $s->origin->name }} ({{ $s->origin->city }})</div>
                            <div class="text-slate-400 text-[11px]">&rarr; {{ $s->destination->name }} ({{ $s->destination->city }})</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="font-medium text-slate-700">{{ $s->carrier->name }}</span>
                            <span class="text-[10px] text-slate-400 block">{{ $s->carrier->code }}</span>
                        </td>
                        <td class="py-3.5 px-4">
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
                            <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $statusStyles[$s->current_status] ?? 'bg-slate-100' }}">
                                {{ $s->current_status }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            @if($s->is_delayed)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-rose-100 text-rose-800 font-bold text-[10px]">
                                    <i class="fa-solid fa-triangle-exclamation"></i> +{{ $s->delay_hours }}h ({{ $s->delay_severity }})
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[10px]">
                                    <i class="fa-solid fa-check"></i> On Schedule
                                </span>
                            @endif
                            <div class="text-[10px] text-slate-400 mt-0.5">
                                ETA: {{ $s->estimated_arrival ? $s->estimated_arrival->format('M d, H:i') : 'TBD' }}
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <a href="{{ route('shipments.show', $s->id) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-sky-600 hover:text-white text-slate-700 font-bold text-xs transition inline-flex items-center gap-1">
                                Details <i class="fa-solid fa-chevron-right text-[10px]"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400">
                            No shipments recorded in system yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Data passed from controller
    const statusData = @json($statusCounts);
    const carrierData = @json($carrierCounts);

    // 1. Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusData),
            datasets: [{
                data: Object.values(statusData),
                backgroundColor: [
                    '#38bdf8', // CREATED
                    '#6366f1', // BOOKED
                    '#a855f7', // PICKED_UP
                    '#2563eb', // IN_TRANSIT
                    '#10b981', // DELIVERED
                    '#ef4444', // EXCEPTION
                    '#94a3b8'  // CANCELLED
                ],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
            }
        }
    });

    // 2. Carrier Chart
    const carrierCtx = document.getElementById('carrierChart').getContext('2d');
    new Chart(carrierCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(carrierData),
            datasets: [{
                label: 'Active Shipments',
                data: Object.values(carrierData),
                backgroundColor: '#0284c7',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } } },
                x: { ticks: { font: { size: 11 } } }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endpush
