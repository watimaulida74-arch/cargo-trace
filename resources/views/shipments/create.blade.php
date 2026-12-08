@extends('layouts.app')

@section('title', 'Create New Shipment')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Create New Shipment</h1>
            <p class="text-xs text-slate-500 mt-0.5">Initialize a new cargo booking with origin, destination, and schedule validation</p>
        </div>
        <a href="{{ route('shipments.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
            Back to List
        </a>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('shipments.store') }}" method="POST" class="space-y-6 text-xs">
            @csrf

            <!-- Section 1: Customer & Carrier -->
            <div>
                <h2 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-handshake text-sky-600"></i> Parties &amp; Carrier Assignment
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">Customer Account *</label>
                        <select name="customer_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                            <option value="">Select Customer...</option>
                            @foreach($customers as $cust)
                                <option value="{{ $cust->id }}" {{ old('customer_id') == $cust->id ? 'selected' : '' }}>
                                    {{ $cust->name }} ({{ $cust->company_name ?? 'Individual' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">Carrier / Line Operator *</label>
                        <select name="carrier_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                            <option value="">Select Carrier...</option>
                            @foreach($carriers as $car)
                                <option value="{{ $car->id }}" {{ old('carrier_id') == $car->id ? 'selected' : '' }}>
                                    {{ $car->name }} ({{ $car->code }} - {{ $car->service_type }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Section 2: Route & Schedule -->
            <div class="pt-4 border-t border-slate-100">
                <h2 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-route text-sky-600"></i> Route &amp; Schedule Window
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">Origin Port / Hub *</label>
                        <select name="origin_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                            <option value="">Select Origin...</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" {{ old('origin_id') == $loc->id ? 'selected' : '' }}>
                                    {{ $loc->code }} - {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">Destination Port / Hub *</label>
                        <select name="destination_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                            <option value="">Select Destination...</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" {{ old('destination_id') == $loc->id ? 'selected' : '' }}>
                                    {{ $loc->code }} - {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">Expected Departure (ETD) *</label>
                        <input type="datetime-local" name="expected_departure" required value="{{ old('expected_departure', date('Y-m-d\TH:i')) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">Expected Arrival (ETA) *</label>
                        <input type="datetime-local" name="expected_arrival" required value="{{ old('expected_arrival', date('Y-m-d\TH:i', strtotime('+7 days'))) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                    </div>
                </div>
            </div>

            <!-- Section 3: Cargo Details -->
            <div class="pt-4 border-t border-slate-100">
                <h2 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-boxes-stacked text-sky-600"></i> Cargo &amp; Container Specifications
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">Commodity / Cargo Type *</label>
                        <input type="text" name="cargo_type" required placeholder="e.g. Telecommunication Equipment" value="{{ old('cargo_type') }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">Total Weight (kg) *</label>
                        <input type="number" step="0.01" name="total_weight_kg" required placeholder="e.g. 15400" value="{{ old('total_weight_kg') }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">Total Volume (CBM)</label>
                        <input type="number" step="0.01" name="total_volume_cbm" placeholder="e.g. 48.5" value="{{ old('total_volume_cbm') }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                    </div>

                    <div class="md:col-span-3">
                        <label class="block font-bold text-slate-700 uppercase mb-1">Handling Instructions</label>
                        <textarea name="special_instructions" rows="2" placeholder="e.g. Keep chilled, hazardous materials, priority transshipment..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">{{ old('special_instructions') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Section 4: Payment Method & Cost -->
            <div class="pt-4 border-t border-slate-100">
                <h2 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-credit-card text-emerald-600"></i> Billing &amp; Metode Pembayaran
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">Metode Pembayaran</label>
                        <select name="payment_method" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                            <option value="VA_BCA">Transfer Bank / VA BCA</option>
                            <option value="VA_MANDIRI">Transfer Bank / VA Mandiri</option>
                            <option value="QRIS">QRIS / E-Wallet</option>
                            <option value="CREDIT_CARD">Kartu Kredit Korporat</option>
                            <option value="LETTER_OF_CREDIT">Letter of Credit (L/C)</option>
                            <option value="COD_PORT">COD Pelabuhan Tujuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">Biaya Ongkir (Rp)</label>
                        <input type="number" step="1000" name="shipping_cost" value="{{ old('shipping_cost', 25000000) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">Status Pembayaran</label>
                        <select name="payment_status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                            <option value="UNPAID">UNPAID</option>
                            <option value="PENDING">PENDING</option>
                            <option value="PAID">PAID</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('shipments.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">
                    Cancel
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-bold shadow-md transition flex items-center gap-2">
                    <i class="fa-solid fa-check"></i> Book &amp; Create Shipment
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
