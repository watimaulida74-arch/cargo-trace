@extends('layouts.app')

@section('title', 'Edit Shipment #' . $shipment->shipment_number)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Edit Shipment #{{ $shipment->shipment_number }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Modify carrier schedule, update estimated arrival (ETA), or update lifecycle state</p>
        </div>
        <a href="{{ route('shipments.show', $shipment->id) }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
            Back to Details
        </a>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('shipments.update', $shipment->id) }}" method="POST" class="space-y-6 text-xs">
            @csrf
            @method('PUT')

            <!-- Section 1: Carrier & Status -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Carrier / Line Operator</label>
                    <select name="carrier_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                        @foreach($carriers as $car)
                            <option value="{{ $car->id }}" {{ $shipment->carrier_id == $car->id ? 'selected' : '' }}>
                                {{ $car->name }} ({{ $car->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Current Lifecycle Status</label>
                    <select name="current_status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                        @foreach(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED', 'EXCEPTION', 'CANCELLED'] as $st)
                            <option value="{{ $st }}" {{ $shipment->current_status == $st ? 'selected' : '' }}>
                                {{ $st }}
                            </option>
                        @endforeach
                    </select>
                    <span class="text-[10px] text-slate-400 mt-1 block">Subject to backend lifecycle transition validation</span>
                </div>
            </div>

            <!-- Section 2: Expected vs Estimated Arrival (ETA) -->
            <div class="pt-4 border-t border-slate-100 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Expected Arrival (Contractual)</label>
                    <input type="datetime-local" name="expected_arrival" value="{{ $shipment->expected_arrival->format('Y-m-d\TH:i') }}"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Estimated Arrival (Live ETA)</label>
                    <input type="datetime-local" name="estimated_arrival" value="{{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('Y-m-d\TH:i') : '' }}"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                    <span class="text-[10px] text-slate-400 mt-1 block">Modifying ETA triggers deterministic delay calculation</span>
                </div>
            </div>

            <!-- Section 3: Cargo Details -->
            <div class="pt-4 border-t border-slate-100 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Cargo Type</label>
                    <input type="text" name="cargo_type" value="{{ $shipment->cargo_type }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Total Weight (kg)</label>
                    <input type="number" step="0.01" name="total_weight_kg" value="{{ $shipment->total_weight_kg }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-bold text-slate-700 uppercase mb-1">Special Instructions</label>
                    <textarea name="special_instructions" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">{{ $shipment->special_instructions }}</textarea>
                </div>
            </div>

            <!-- Section 4: Payment & Billing -->
            <div class="pt-4 border-t border-slate-100 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Metode Pembayaran</label>
                    <select name="payment_method" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                        @foreach(['VA_BCA' => 'Transfer Bank / VA BCA', 'VA_MANDIRI' => 'Transfer Bank / VA Mandiri', 'QRIS' => 'QRIS / E-Wallet', 'CREDIT_CARD' => 'Kartu Kredit Korporat', 'LETTER_OF_CREDIT' => 'Letter of Credit (L/C)', 'COD_PORT' => 'COD Pelabuhan Tujuan'] as $pmKey => $pmLbl)
                            <option value="{{ $pmKey }}" {{ ($shipment->payment_method ?? 'VA_BCA') == $pmKey ? 'selected' : '' }}>{{ $pmLbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Biaya Ongkir (Rp)</label>
                    <input type="number" step="1000" name="shipping_cost" value="{{ $shipment->shipping_cost ?? 25000000 }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Status Pembayaran</label>
                    <select name="payment_status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
                        @foreach(['UNPAID', 'PENDING', 'PAID'] as $pst)
                            <option value="{{ $pst }}" {{ ($shipment->payment_status ?? 'UNPAID') == $pst ? 'selected' : '' }}>{{ $pst }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('shipments.show', $shipment->id) }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">
                    Cancel
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-bold shadow-md transition flex items-center gap-2">
                    <i class="fa-solid fa-save"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
