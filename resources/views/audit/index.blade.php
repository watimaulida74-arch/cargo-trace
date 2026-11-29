@extends('layouts.app')

@section('title', 'System Audit Trail')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">System Audit Trail &amp; Governance</h1>
            <p class="text-xs text-slate-500 mt-1">Immutable change log recording user actions, state machine transitions, and IP addresses</p>
        </div>
        <span class="px-3 py-1 rounded-xl bg-slate-900 text-slate-300 text-xs font-mono">
            <i class="fa-solid fa-lock text-emerald-400"></i> Admin View Only
        </span>
    </div>

    <!-- Audit Logs Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-600 uppercase font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Timestamp (UTC)</th>
                        <th class="py-3 px-4">Actor</th>
                        <th class="py-3 px-4">Action</th>
                        <th class="py-3 px-4">Target Entity</th>
                        <th class="py-3 px-4">Diff Details</th>
                        <th class="py-3 px-4">Client IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50/80 transition font-mono">
                        <td class="py-3 px-4 text-slate-500 whitespace-nowrap">
                            {{ $log->created_at->format('Y-m-d H:i:s') }}
                        </td>
                        <td class="py-3 px-4 font-sans font-semibold text-slate-800">
                            {{ $log->user->name ?? 'System Automated' }}
                            <div class="text-[10px] text-slate-400 font-mono">{{ $log->user->role ?? 'worker' }}</div>
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-800 border border-slate-300">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="py-3 px-4 font-sans text-slate-700">
                            <strong>{{ $log->entity_type }}</strong> #{{ $log->entity_id }}
                        </td>
                        <td class="py-3 px-4 max-w-xs truncate text-[11px] text-slate-600">
                            @if($log->new_values)
                                <span title="{{ json_encode($log->new_values, JSON_PRETTY_PRINT) }}">
                                    {{ Str::limit(json_encode($log->new_values), 50) }}
                                </span>
                            @else
                                <span class="text-slate-400">N/A</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-slate-500">
                            {{ $log->ip_address ?? '127.0.0.1' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400">No audit events logged.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
