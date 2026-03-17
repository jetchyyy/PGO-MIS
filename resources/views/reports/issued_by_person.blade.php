@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100">

    {{-- Government Page Banner --}}
    <div class="bg-[#1a2c5b] border-b-4 border-[#c8a84b] shadow-lg">
        <div class="w-full px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-start">
            <div class="text-left">
                <p class="text-xs font-semibold uppercase tracking-widest text-[#c8a84b]">PGSO Reports</p>
                <p class="text-white font-bold text-lg leading-tight mt-0.5">Items Issued by Person</p>
                <p class="text-blue-200 text-[11px]">Provincial General Services Office &mdash; Surigao Del Norte</p>
            </div>
        </div>
    </div>

    {{-- Breadcrumb --}}
    <div class="bg-white border-b border-gray-200 shadow-sm">
        <div class="w-full px-4 sm:px-6 lg:px-8 py-2 flex items-center gap-2 text-xs text-gray-500">
            <a href="{{ route('dashboard') }}" class="hover:text-[#1a2c5b]">Home</a>
            <span>&rsaquo;</span>
            <a href="{{ route('reports.index') }}" class="hover:text-[#1a2c5b]">Reports</a>
            <span>&rsaquo;</span>
            <span class="text-[#1a2c5b] font-semibold">Issued by Person</span>
        </div>
    </div>

    <div class="w-full px-4 py-6 sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white border border-gray-200 rounded shadow-sm overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-200 bg-[#1a2c5b]">
                <h2 class="text-xs font-bold uppercase tracking-widest text-[#c8a84b]">Filter</h2>
            </div>
            <div class="p-5">
                <form method="GET" action="{{ route('reports.issued_by_person') }}" class="grid gap-4 md:grid-cols-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Employee</label>
                        <select name="employee_id" class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]">
                            <option value="">All employees</option>
                            @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ (string) $selectedEmployeeId === (string) $employee->id ? 'selected' : '' }}>{{ $employee->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">From</label>
                        <input type="date" name="from" value="{{ $from }}" class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">To</label>
                        <input type="date" name="to" value="{{ $to }}" class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded border border-[#1a2c5b] bg-[#1a2c5b] px-4 py-2 text-sm font-semibold text-white hover:bg-[#253d82] transition">
                            Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if($summary)
        <div class="bg-white border border-gray-200 rounded shadow-sm overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-200 bg-[#1a2c5b]">
                <h2 class="text-xs font-bold uppercase tracking-widest text-[#c8a84b]">Summary</h2>
            </div>
            <div class="p-5 grid gap-4 md:grid-cols-4">
                <div class="rounded border border-gray-200 bg-gray-50 p-4">
                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Employee</div>
                    <div class="mt-1 font-semibold text-gray-800">{{ $summary->employee_name }}</div>
                </div>
                <div class="rounded border border-gray-200 bg-gray-50 p-4">
                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Issuance Transactions</div>
                    <div class="mt-1 font-semibold text-gray-800">{{ number_format($summary->transaction_count) }}</div>
                </div>
                <div class="rounded border border-gray-200 bg-gray-50 p-4">
                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Item Lines</div>
                    <div class="mt-1 font-semibold text-gray-800">{{ number_format($summary->line_count) }}</div>
                </div>
                <div class="rounded border border-gray-200 bg-gray-50 p-4">
                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Total Quantity</div>
                    <div class="mt-1 font-semibold text-gray-800">{{ number_format($summary->total_quantity) }}</div>
                </div>
                <div class="rounded border border-gray-200 bg-gray-50 p-4 md:col-span-2">
                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Total Cost</div>
                    <div class="mt-1 font-semibold text-gray-800">PHP {{ number_format($summary->total_cost, 2) }}</div>
                </div>
            </div>
        </div>
        @endif

        <div class="bg-white border border-gray-200 rounded shadow-sm overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-200 bg-[#1a2c5b]">
                <h2 class="text-xs font-bold uppercase tracking-widest text-[#c8a84b]">Issued Items</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 bg-gray-50">
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-[#1a2c5b]">Control #</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-[#1a2c5b]">Date</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-[#1a2c5b]">Description</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-[#1a2c5b]">Property No.</th>
                            <th class="px-5 py-3 text-center text-xs font-bold uppercase tracking-wider text-[#1a2c5b]">Qty</th>
                            <th class="px-5 py-3 text-center text-xs font-bold uppercase tracking-wider text-[#1a2c5b]">Unit</th>
                            <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wider text-[#1a2c5b]">Unit Cost</th>
                            <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wider text-[#1a2c5b]">Total Cost</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lines as $line)
                        <tr class="border-b border-gray-100">
                            <td class="px-5 py-3 font-mono text-[#1a2c5b]">{{ $line->control_no }}</td>
                            <td class="px-5 py-3 text-gray-700">{{ \Carbon\Carbon::parse($line->transaction_date)->format('M d, Y') }}</td>
                            <td class="px-5 py-3 text-gray-700">{{ $line->description }}</td>
                            <td class="px-5 py-3 text-gray-700">{{ $line->property_no }}</td>
                            <td class="px-5 py-3 text-center text-gray-700">{{ $line->quantity }}</td>
                            <td class="px-5 py-3 text-center text-gray-700">{{ $line->unit }}</td>
                            <td class="px-5 py-3 text-right text-gray-700">{{ number_format($line->unit_cost, 2) }}</td>
                            <td class="px-5 py-3 text-right text-gray-700">{{ number_format($line->total_cost, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-gray-400 italic">No issued items found for the selected filters.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4">
                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div>
                        {{ $lines->links() }}
                    </div>
                    <form method="GET" action="{{ route('reports.issued_by_person') }}" class="flex items-center gap-2">
                        <input type="hidden" name="employee_id" value="{{ $selectedEmployeeId }}">
                        <input type="hidden" name="from" value="{{ $from }}">
                        <input type="hidden" name="to" value="{{ $to }}">

                        <label class="text-xs font-semibold text-gray-500">Go to page</label>
                        <input
                            type="number"
                            name="page"
                            min="1"
                            max="{{ $lines->lastPage() }}"
                            value="{{ $lines->currentPage() }}"
                            class="w-20 rounded border border-gray-300 bg-white px-2 py-1 text-sm focus:border-[#1a2c5b] focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]"
                        />
                        <button type="submit" class="inline-flex items-center gap-1 rounded border border-[#1a2c5b] bg-[#1a2c5b] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#253d82]">
                            Go
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
