@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100">

    {{-- Government Page Banner --}}
    <div class="bg-[#1a2c5b] border-b-4 border-[#c8a84b] shadow-lg">
        <div class="w-full px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-start">
            <div class="text-left">
                <p class="text-xs font-semibold uppercase tracking-widest text-[#c8a84b]">Document Issuance</p>
                <p class="text-white font-bold text-lg leading-tight mt-0.5">Property Issuance Transactions</p>
                <p class="text-blue-200 text-[11px]">Provincial General Services Office &mdash; Surigao Del Norte</p>
            </div>
        </div>
    </div>

    {{-- Breadcrumb & Actions --}}
    <div class="bg-white border-b border-gray-200 shadow-sm">
        <div class="flex w-full flex-col gap-3 px-4 py-2 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
            <div class="flex flex-wrap items-center gap-2 text-xs text-gray-500">
                <a href="{{ route('dashboard') }}" class="hover:text-[#1a2c5b]">Home</a>
                <span>&rsaquo;</span>
                <span class="text-[#1a2c5b] font-semibold">Issuance</span>
            </div>
            <a href="{{ route('issuance.create') }}"
               class="inline-flex w-full items-center justify-center gap-2 rounded border border-[#1a2c5b] bg-[#1a2c5b] px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-[#253d82] sm:w-auto">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                New Issuance
            </a>
        </div>
        <div class="w-full px-4 pb-3 sm:px-6 lg:px-8">
            <div class="flex flex-wrap gap-2">
                @php
                    $tabs = [
                        'all' => 'All Issuance',
                        'par' => 'PAR',
                        'ics' => 'ICS',
                        'splv' => 'SPLV',
                        'sphv' => 'SPHV',
                    ];
                @endphp
                @foreach($tabs as $tabKey => $tabLabel)
                <a href="{{ route('issuance.index', array_filter(['doc' => $tabKey !== 'all' ? $tabKey : null, 'status' => request('status')])) }}"
                    class="rounded border px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider transition {{ ($documentTab ?? 'all') === $tabKey ? 'border-[#1a2c5b] bg-[#1a2c5b] text-white' : 'border-gray-300 bg-white text-gray-600 hover:bg-gray-100' }}">
                    {{ $tabLabel }}
                </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Pagination Controls --}}
    <div class="bg-white border-b border-gray-200 shadow-sm my-4">
        <div class="w-full px-4 py-3 sm:px-6 lg:px-8 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-2">
                <label for="perPage" class="text-xs font-semibold text-gray-600">Items per page:</label>
                <select id="perPage" name="per_page" onchange="updatePerPage(this.value, 'issuance')" class="rounded border border-gray-300 px-3 py-1.5 text-sm text-gray-700 bg-white hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-[#1a2c5b]">
                    <option value="10" {{ ($perPage ?? 10) == 10 ? 'selected' : '' }}>10</option>
                    <option value="25" {{ ($perPage ?? 10) == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ ($perPage ?? 10) == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ ($perPage ?? 10) == 100 ? 'selected' : '' }}>100</option>
                </select>
            </div>
            <div class="text-xs text-gray-600">
                Showing {{ $issuances->firstItem() ?? 0 }} to {{ $issuances->lastItem() ?? 0 }} of {{ $issuances->total() }} records
            </div>
        </div>
    </div>

    {{-- Table: Full-width, no container box --}}
    <div class="w-full px-4 pt-4 pb-8 sm:px-6 lg:px-8">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b-2 border-[#1a2c5b]">
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-[#1a2c5b]">Control #</th>
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-[#1a2c5b]">Type</th>
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-[#1a2c5b]">Status</th>
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-[#1a2c5b]">Date</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                @forelse($issuances as $i => $row)
                    @php
                        $primaryTemplate = match ($documentTab ?? 'all') {
                            'splv' => 'classification_splv',
                            'sphv' => 'classification_sphv',
                            'ics' => 'ics',
                            'par' => 'par',
                            default => $row->document_type === 'PAR' ? 'par' : 'ics',
                        };
                        $primaryDocument = $row->documentControls->firstWhere('template_name', $primaryTemplate);
                    @endphp
                    <tr class="border-b border-gray-200 hover:bg-blue-50/50 transition {{ $i % 2 === 0 ? 'bg-white' : 'bg-gray-50/40' }}">
                        <td class="px-5 py-4 font-mono font-bold text-[#1a2c5b] text-base">{{ $primaryDocument?->control_no ?? $row->control_no }}</td>
                        <td class="px-5 py-4 text-gray-700">{{ $primaryDocument?->document_code ?? $row->document_type }}</td>
                        <td class="px-5 py-4">
                            <span class="inline-block rounded px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide border
                                {{ $row->status === 'approved' ? 'border-emerald-300 bg-emerald-50 text-emerald-700' : ($row->status === 'draft' ? 'border-gray-300 bg-gray-100 text-gray-500' : 'border-amber-300 bg-amber-50 text-amber-700') }}">
                                {{ ucfirst($row->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-gray-500">{{ $row->transaction_date?->format('M d, Y') }}</td>
                        <td class="px-5 py-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('issuance.show', $row) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#1a2c5b] hover:text-[#253d82]">
                                    View <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                                @if(in_array($row->status, ['draft', 'returned']))
                                <button onclick="openDeleteModal('{{ route('issuance.destroy', $row) }}', '{{ $row->control_no }}')" class="inline-flex items-center gap-1 text-xs font-semibold text-red-600 hover:text-red-800">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Delete
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-12 text-center text-gray-400 italic">&mdash; No issuance records found &mdash;</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($issuances->hasPages())
        <div class="mt-4 px-2">
            {{ $issuances->links() }}
        </div>
        @endif
    </div>

    {{-- Delete Confirmation Modal --}}
    <div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl max-w-sm w-full mx-4">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-900">Confirm Delete</h3>
            </div>
            <div class="px-6 py-4">
                <p class="text-gray-600">Are you sure you want to delete the issuance record <span id="deletingRecord" class="font-bold text-[#1a2c5b]"></span>? This action cannot be undone.</p>
            </div>
            <div class="flex gap-2 px-6 py-4 border-t border-gray-200 justify-end">
                <button onclick="closeDeleteModal()" class="px-4 py-2 text-sm font-semibold text-gray-700 border border-gray-300 rounded hover:bg-gray-50 transition">
                    Cancel
                </button>
                <form id="deleteForm" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 text-sm font-semibold text-white bg-red-600 rounded hover:bg-red-700 transition">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function updatePerPage(value, type) {
            const url = new URL(window.location);
            url.searchParams.set('per_page', value);
            window.location = url.toString();
        }

        function openDeleteModal(url, recordNo) {
            document.getElementById('deletingRecord').textContent = recordNo;
            document.getElementById('deleteForm').action = url;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if(e.target === this) closeDeleteModal();
        });
    </script>

</div>
@endsection
