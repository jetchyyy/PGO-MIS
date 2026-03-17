@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100">

    {{-- Government Page Banner --}}
    <div class="bg-[#1a2c5b] border-b-4 border-[#c8a84b] shadow-lg">
        <div class="w-full px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-start">
            <div class="text-left">
                <p class="text-xs font-semibold uppercase tracking-widest text-[#c8a84b]">PGSO Reports</p>
                <p class="text-white font-bold text-lg leading-tight mt-0.5">Audit Logs</p>
                <p class="text-blue-200 text-[11px]">Provincial General Services Office &mdash; Surigao Del Norte</p>
            </div>
        </div>
    </div>

    {{-- Breadcrumb --}}
    <div class="bg-white border-b border-gray-200 shadow-sm">
        <div class="flex w-full flex-col gap-3 px-4 py-2 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
            <div class="flex flex-wrap items-center gap-2 text-xs text-gray-500">
                <a href="{{ route('dashboard') }}" class="hover:text-[#1a2c5b]">Home</a>
                <span>&rsaquo;</span>
                <a href="{{ route('reports.index') }}" class="hover:text-[#1a2c5b]">Reports</a>
                <span>&rsaquo;</span>
                <span class="text-[#1a2c5b] font-semibold">Audit Logs</span>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('reports.export', ['report' => 'logs', 'format' => 'pdf'] + $filterQuery) }}" target="_blank" class="inline-flex items-center gap-2 rounded border border-[#1a2c5b] bg-[#1a2c5b] px-4 py-1.5 text-xs font-semibold text-white hover:bg-[#253d82] transition">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11v6m0 0-3-3m3 3 3-3m2 5H7a2 2 0 01-2-2V7a2 2 0 012-2h3.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V17a2 2 0 01-2 2z"/></svg>
                    Export PDF
                </a>
                <a href="{{ route('reports.export', ['report' => 'logs', 'format' => 'csv'] + $filterQuery) }}" class="inline-flex items-center gap-2 rounded border border-emerald-300 bg-emerald-50 px-4 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100 transition">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h10"/></svg>
                    Export CSV
                </a>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="w-full px-4 pt-4 pb-8 sm:px-6 lg:px-8">
        <div class="mb-4 rounded border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 bg-gray-50 px-4 py-2.5">
                <h2 class="text-xs font-bold uppercase tracking-widest text-gray-600">Filter Logs</h2>
            </div>
            <form method="GET" action="{{ route('reports.logs') }}" class="flex flex-col gap-3 p-4 sm:flex-row sm:flex-wrap sm:items-end">
                <div class="min-w-[180px] flex-1">
                    <label class="mb-1 block text-xs font-semibold text-gray-600">User</label>
                    <select name="user_id" class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
                        <option value="">All Users</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}" @selected((string) request('user_id') === (string) $user->id)>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="min-w-[180px] flex-1">
                    <label class="mb-1 block text-xs font-semibold text-gray-600">Module</label>
                    <input type="text" name="module" value="{{ request('module') }}" class="w-full rounded border border-gray-300 px-3 py-2 text-sm" placeholder="issuance, reports, print">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-gray-600">Date From</label>
                    <input type="date" name="from" value="{{ request('from') }}" class="rounded border border-gray-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-gray-600">Date To</label>
                    <input type="date" name="to" value="{{ request('to') }}" class="rounded border border-gray-300 px-3 py-2 text-sm">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="rounded border border-[#1a2c5b] bg-[#1a2c5b] px-4 py-2 text-sm font-semibold text-white hover:bg-[#253d82]">Apply</button>
                    <a href="{{ route('reports.logs') }}" class="rounded border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50">Reset</a>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b-2 border-[#1a2c5b]">
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-[#1a2c5b]">Date &amp; Time</th>
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-[#1a2c5b]">User</th>
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-[#1a2c5b]">Action</th>
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-[#1a2c5b]">Module</th>
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-[#1a2c5b]">Record</th>
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-[#1a2c5b]">Details</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($logs ?? [] as $i => $log)
                    @php
                        $eventParts = explode('.', (string) $log->event, 2);
                        $module = $eventParts[0] ?? '-';
                        $action = $eventParts[1] ?? ($eventParts[0] ?? '-');
                        $record = ($log->subject_type && $log->subject_id) ? (class_basename($log->subject_type).'#'.$log->subject_id) : '-';
                        $details = !empty($log->context) ? json_encode($log->context) : '-';
                    @endphp
                    <tr class="border-b border-gray-200 hover:bg-blue-50/50 transition {{ $i % 2 === 0 ? 'bg-white' : 'bg-gray-50/40' }}">
                        <td class="px-5 py-4 text-gray-500 text-xs whitespace-nowrap">{{ $log->created_at?->format('M d, Y h:i A') }}</td>
                        <td class="px-5 py-4 font-semibold text-[#1a2c5b]">{{ $log->user->name ?? '-' }}</td>
                        <td class="px-5 py-4">
                            <span class="inline-block rounded px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide border border-amber-300 bg-amber-50 text-amber-700">
                                {{ ucfirst(str_replace('_', ' ', $action)) }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-gray-700">{{ ucfirst(str_replace('_', ' ', $module)) }}</td>
                        <td class="px-5 py-4 font-mono text-gray-600 text-xs">{{ $record }}</td>
                        <td class="px-5 py-4 text-gray-500 text-xs max-w-xs truncate">{{ \Illuminate\Support\Str::limit((string) $details, 140) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-16 text-center">
                            <div class="flex flex-col items-center gap-2 text-gray-400">
                                <svg class="h-10 w-10 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <p class="text-sm font-medium italic">&mdash; No audit log records found &mdash;</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if(!empty($logs) && method_exists($logs, 'hasPages') && $logs->hasPages())
        <div class="mt-4 px-2">{{ $logs->links() }}</div>
        @endif
    </div>

</div>
@endsection
