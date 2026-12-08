@extends('layouts.app')

@section('title', 'Shipments Directory')

@section('content')
<div class="space-y-6">

    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Shipment Management &amp; Directory</h1>
            <p class="text-xs text-slate-500 mt-1">Multi-criteria server-side query, lifecycle tracking, and delay inspection</p>
        </div>

        @if(auth()->user()->isAdmin() || auth()->user()->isOperator())
        <a href="{{ route('shipments.create') }}" class="px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold transition flex items-center justify-center gap-2 shadow-sm">
            <i class="fa-solid fa-plus"></i> New Shipment
        </a>
        @else
        <button type="button" onclick="document.getElementById('customerOrderModal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition flex items-center justify-center gap-2 shadow-sm">
            <i class="fa-solid fa-box-open"></i> Kirim Barang Baru
        </button>
        @endif
    </div>

    <!-- Filter & Search Toolbar (Slide 10) -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('shipments.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
            <!-- Search Text -->
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Search Keyword</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Shipment No / Cargo..."
                        class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Lifecycle Status</label>
                <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    <option value="">All Statuses</option>
                    @foreach(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED', 'EXCEPTION', 'CANCELLED'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Carrier -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Carrier</label>
                <select name="carrier_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    <option value="">All Carriers</option>
                    @foreach($carriers as $c)
                        <option value="{{ $c->id }}" {{ request('carrier_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Delay Filter -->
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Delay State</label>
                <select name="is_delayed" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    <option value="">All Schedules</option>
                    <option value="1" {{ request('is_delayed') === '1' ? 'selected' : '' }}>Delayed Only</option>
                    <option value="0" {{ request('is_delayed') === '0' ? 'selected' : '' }}>On-Time Only</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex items-end gap-2">
                <button type="submit" class="w-full py-2 px-3 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-bold text-xs shadow-sm transition flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-filter"></i> Filter
                </button>
                <a href="{{ route('shipments.index') }}" class="py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition" title="Clear Filters">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Shipments Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-600 uppercase font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Shipment No.</th>
                        <th class="py-3 px-4">Customer</th>
                        <th class="py-3 px-4">Route</th>
                        <th class="py-3 px-4">Carrier</th>
                        <th class="py-3 px-4">Weight / Vol</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">ETA &amp; Delay</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($shipments as $s)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-3.5 px-4 font-mono font-bold text-slate-900">
                            <a href="{{ route('shipments.show', $s->id) }}" class="text-sky-600 hover:underline">
                                {{ $s->shipment_number }}
                            </a>
                            <div class="text-[11px] font-sans font-normal text-slate-400">{{ $s->cargo_type }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-slate-800">{{ $s->customer->company_name ?? $s->customer->name }}</div>
                            <div class="text-[10px] text-slate-400">{{ $s->customer->email }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="font-semibold text-slate-700">{{ $s->origin->code }}</span>
                            <span class="text-slate-400 text-[10px]">&rarr;</span>
                            <span class="font-semibold text-slate-700">{{ $s->destination->code }}</span>
                            <div class="text-[10px] text-slate-400">{{ $s->origin->city }} &rarr; {{ $s->destination->city }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-medium text-slate-700">{{ $s->carrier->name }}</div>
                            <div class="text-[10px] text-slate-400">{{ $s->carrier->service_type }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">
                            {{ number_format($s->total_weight_kg, 0) }} kg
                            @if($s->total_volume_cbm)
                                <div class="text-[10px] text-slate-400">{{ $s->total_volume_cbm }} CBM</div>
                            @endif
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
                                    <i class="fa-solid fa-check"></i> On-Time
                                </span>
                            @endif
                            <div class="text-[10px] text-slate-400 mt-0.5">
                                ETA: {{ $s->estimated_arrival ? $s->estimated_arrival->format('M d, Y') : 'TBD' }}
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-right space-x-1 whitespace-nowrap">
                            <a href="{{ route('shipments.show', $s->id) }}" class="p-1.5 rounded-lg bg-sky-50 text-sky-700 hover:bg-sky-600 hover:text-white transition font-bold" title="View Details & Map">
                                <i class="fa-solid fa-eye"></i>
                            </a>

                            @if(auth()->user()->isAdmin() || auth()->user()->isOperator())
                            <a href="{{ route('shipments.edit', $s->id) }}" class="p-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-700 hover:text-white transition font-bold" title="Edit Shipment">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            @endif

                            @if(auth()->user()->isAdmin())
                            <form action="{{ route('shipments.destroy', $s->id) }}" method="POST" class="inline" onsubmit="return confirm('Soft-delete shipment #{{ $s->shipment_number }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white transition font-bold" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-8 text-center text-slate-400">
                            No shipments match the selected search or filter criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-4 border-t border-slate-200">
            {{ $shipments->links() }}
        </div>
    </div>
</div>

@if(auth()->user()->isCustomer())
<!-- Customer Quick Cargo & Destination Booking Modal -->
<div id="customerOrderModal" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-lg w-full p-6 text-xs space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="font-black text-slate-800 text-base flex items-center gap-2">
                <i class="fa-solid fa-box-open text-emerald-600"></i> Kirim Barang &amp; Pilih Tujuan
            </h3>
            <button type="button" onclick="document.getElementById('customerOrderModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
        </div>
        <form action="{{ route('customer.shipments.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 uppercase mb-1">Barang yang Ingin Dikirim *</label>
                <input type="text" name="cargo_type" required placeholder="Contoh: Elektronik, Kopi Arabika, Pakaian..." class="w-full px-3 py-2 rounded-xl border border-slate-300">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Dikirim Dari (Asal) *</label>
                    <select name="origin_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300">
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}">{{ $loc->city }} ({{ $loc->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Mau Dikirim Ke Mana *</label>
                    <select name="destination_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300">
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ $loop->index === 2 ? 'selected' : '' }}>{{ $loc->city }}, {{ $loc->country }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Maskapai / Kapal *</label>
                    <select name="carrier_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300">
                        @foreach($carriers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Berat Barang (kg) *</label>
                    <input type="number" step="0.1" min="1" name="total_weight_kg" value="5000" required class="w-full px-3 py-2 rounded-xl border border-slate-300">
                </div>
            </div>
            <div>
                <label class="block font-bold text-slate-700 uppercase mb-1">Metode Pembayaran</label>
                <select name="payment_method" class="w-full px-3 py-2 rounded-xl border border-slate-300">
                    <option value="VA_BCA">Transfer Bank / VA BCA</option>
                    <option value="VA_MANDIRI">Transfer Bank / VA Mandiri</option>
                    <option value="QRIS">QRIS / E-Wallet</option>
                    <option value="CREDIT_CARD">Kartu Kredit Korporat</option>
                    <option value="LETTER_OF_CREDIT">Letter of Credit (L/C)</option>
                    <option value="COD_PORT">COD Pelabuhan Tujuan</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('customerOrderModal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold">Kirim Barang</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
