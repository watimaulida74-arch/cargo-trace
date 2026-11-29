@extends('layouts.app')

@section('title', 'Exception & Incident Management')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Shipment Exceptions &amp; Incident Log</h1>
            <p class="text-xs text-slate-500 mt-1">Operational resolution workspace for customs holds, weather delays, and route discrepancies</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('exceptions.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <div>
                <label class="block font-bold text-slate-600 uppercase mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-300">
                    <option value="">All Statuses</option>
                    @foreach(['OPEN', 'INVESTIGATING', 'RESOLVED'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-bold text-slate-600 uppercase mb-1">Exception Type</label>
                <select name="type" class="w-full px-3 py-2 rounded-xl border border-slate-300">
                    <option value="">All Types</option>
                    @foreach(['CUSTOMS_HOLD', 'WEATHER_DELAY', 'PORT_CONGESTION', 'DAMAGED', 'MISROUTED', 'DOCUMENTATION_ISSUE'] as $tp)
                        <option value="{{ $tp }}" {{ request('type') === $tp ? 'selected' : '' }}>{{ $tp }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-bold text-slate-600 uppercase mb-1">Severity</label>
                <select name="severity" class="w-full px-3 py-2 rounded-xl border border-slate-300">
                    <option value="">All Severities</option>
                    @foreach(['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'] as $sv)
                        <option value="{{ $sv }}" {{ request('severity') === $sv ? 'selected' : '' }}>{{ $sv }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full py-2 px-3 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-bold transition">
                    Filter
                </button>
                <a href="{{ route('exceptions.index') }}" class="py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Exceptions Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($exceptions as $ex)
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between text-xs space-y-3">
            <div>
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <a href="{{ route('shipments.show', $ex->shipment_id) }}" class="font-mono font-bold text-sky-600 hover:underline text-sm">
                            #{{ $ex->shipment->shipment_number }}
                        </a>
                        <div class="text-[11px] text-slate-400">Carrier: {{ $ex->shipment->carrier->name }}</div>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $ex->severity === 'HIGH' || $ex->severity === 'CRITICAL' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $ex->severity }}
                        </span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $ex->status === 'RESOLVED' ? 'bg-emerald-100 text-emerald-800' : ($ex->status === 'INVESTIGATING' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                            {{ $ex->status }}
                        </span>
                    </div>
                </div>

                <div class="mt-2 font-bold text-slate-800 flex items-center gap-1.5">
                    <i class="fa-solid fa-circle-exclamation text-amber-500"></i>
                    {{ $ex->exception_type }}
                </div>

                <p class="text-slate-600 mt-1 leading-relaxed">
                    {{ $ex->description }}
                </p>

                @if($ex->resolution_notes)
                <div class="mt-2 p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-[11px]">
                    <strong>Resolution Summary:</strong> {{ $ex->resolution_notes }}
                </div>
                @endif
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                <div>
                    Detected: {{ $ex->detected_at->format('M d, H:i') }} UTC
                </div>

                @if(($ex->status === 'OPEN' || $ex->status === 'INVESTIGATING') && (auth()->user()->isAdmin() || auth()->user()->isOperator()))
                <form action="{{ route('exceptions.update', $ex->id) }}" method="POST" class="flex items-center gap-1.5">
                    @csrf
                    @method('PATCH')
                    @if($ex->status === 'OPEN')
                        <button type="submit" name="status" value="INVESTIGATING" class="px-2.5 py-1 rounded bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white font-bold transition">
                            Investigate
                        </button>
                    @endif
                    <button type="button" onclick="showResolveInput('res-{{ $ex->id }}')" class="px-2.5 py-1 rounded bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white font-bold transition">
                        Resolve...
                    </button>
                    <div id="res-{{ $ex->id }}" class="hidden flex items-center gap-1">
                        <input type="hidden" name="status" value="RESOLVED">
                        <input type="text" name="resolution_notes" placeholder="Notes..." class="px-2 py-0.5 rounded border border-slate-300 text-[10px] w-28" required>
                        <button type="submit" class="px-2 py-0.5 rounded bg-emerald-600 text-white font-bold text-[10px]">OK</button>
                    </div>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-2 p-8 text-center text-slate-400 bg-white rounded-2xl border border-slate-200">
            No exceptions recorded under current filter. All shipments operate with zero reported disruptions.
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="p-4 bg-white rounded-2xl border border-slate-200">
        {{ $exceptions->links() }}
    </div>
</div>

<script>
    function showResolveInput(id) {
        document.getElementById(id).classList.toggle('hidden');
    }
</script>
@endsection
