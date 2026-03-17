@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100" x-data="issuanceForm(@js($issuance->lines->map(function($line) {
    return [
        'item_id' => $line->item_id,
        'inventory_item_id' => $line->inventory_item_id,
        'quantity' => $line->quantity,
        'available_quantity' => null,
        'unit' => $line->unit,
        'description' => $line->description,
        'property_no' => $line->property_no,
        'date_acquired' => $line->date_acquired?->format('Y-m-d'),
        'unit_cost' => (float)$line->unit_cost,
        'estimated_useful_life' => $line->estimated_useful_life,
        'remarks' => $line->remarks,
    ];
})->toArray()))">
    <div class="bg-[#1a2c5b] border-b-4 border-[#c8a84b] shadow-lg">
        <div class="w-full px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-start">
            <div class="text-left">
                <p class="text-xs font-semibold uppercase tracking-widest text-[#c8a84b]">Document Issuance</p>
                <p class="text-white font-bold text-lg leading-tight mt-0.5">Edit Issuance: {{ $issuance->control_no }}</p>
                <p class="text-blue-200 text-[11px]">Provincial General Services Office &mdash; Surigao Del Norte</p>
            </div>
        </div>
    </div>

    <div class="bg-white border-b border-gray-200 shadow-sm">
        <div class="w-full px-4 sm:px-6 lg:px-8 py-2 flex items-center gap-2 text-xs text-gray-500">
            <a href="{{ route('dashboard') }}" class="hover:text-[#1a2c5b]">Home</a>
            <span>&rsaquo;</span>
            <a href="{{ route('issuance.index') }}" class="hover:text-[#1a2c5b]">Issuance</a>
            <span>&rsaquo;</span>
            <a href="{{ route('issuance.show', $issuance) }}" class="hover:text-[#1a2c5b]">{{ $issuance->control_no }}</a>
            <span>&rsaquo;</span>
            <span class="text-[#1a2c5b] font-semibold">Edit</span>
        </div>
    </div>

    @if($errors->any())
    <div class="w-full px-4 sm:px-6 lg:px-8 pt-4">
        <div class="rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">
            <p class="font-semibold mb-1">Please correct the following errors:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <div class="w-full px-4 sm:px-6 lg:px-8 pt-4">
        <div class="flex flex-col gap-3 rounded border-2 border-amber-400 bg-amber-50 p-3 sm:flex-row sm:items-start">
            <svg class="h-5 w-5 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div>
                <p class="text-sm font-bold text-amber-800">Editing Approved Document</p>
                <p class="text-xs text-amber-700 mt-1">This document was already approved and may have been printed. Any changes you make will be reflected in newly generated documents. Changes are tracked in the audit log.</p>
            </div>
        </div>
    </div>

    <div class="w-full px-4 pt-5 pb-8 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('issuance.update', $issuance) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="bg-white border border-gray-200 rounded shadow-sm overflow-hidden">
                <div class="px-5 py-3 border-b border-gray-200 bg-[#1a2c5b] flex items-center gap-2">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#c8a84b] text-[#1a2c5b] text-xs font-black">1</span>
                    <h2 class="text-xs font-bold uppercase tracking-widest text-[#c8a84b]">Header Details</h2>
                </div>
                <div class="p-5 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Entity Name <span class="text-red-400">*</span></label>
                        <input name="entity_name" value="{{ old('entity_name', $issuance->entity_name) }}"
                            class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" required>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Office <span class="text-red-400">*</span></label>
                        <select name="office_id" class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" required>
                            <option value="">Select Office</option>
                            @foreach($offices as $office)
                            <option value="{{ $office->id }}" {{ old('office_id', $issuance->office_id) == $office->id ? 'selected' : '' }}>{{ $office->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Accountable Officer <span class="text-red-400">*</span></label>
                        <select name="employee_id" class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" required>
                            <option value="">Select Employee</option>
                            @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ old('employee_id', $issuance->employee_id) == $employee->id ? 'selected' : '' }}>{{ $employee->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Fund Cluster <span class="text-red-400">*</span></label>
                        <select name="fund_cluster_id" class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" required>
                            <option value="">Select Fund Cluster</option>
                            @foreach($fundClusters as $fc)
                            <option value="{{ $fc->id }}" {{ old('fund_cluster_id', $issuance->fund_cluster_id) == $fc->id ? 'selected' : '' }}>{{ $fc->code }} - {{ $fc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Transaction Date <span class="text-red-400">*</span></label>
                        <input type="date" name="transaction_date" value="{{ old('transaction_date', $issuance->transaction_date?->format('Y-m-d')) }}"
                            class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" required>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Reference No.</label>
                        <input name="reference_no" value="{{ old('reference_no', $issuance->reference_no) }}"
                            class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" placeholder="Optional">
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded shadow-sm overflow-hidden">
                <div class="flex flex-col gap-3 border-b border-gray-200 bg-[#1a2c5b] px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#c8a84b] text-[#1a2c5b] text-xs font-black">2</span>
                        <h2 class="text-xs font-bold uppercase tracking-widest text-[#c8a84b]">Line Items</h2>
                    </div>
                    <button type="button" @click="addLine()"
                        class="inline-flex w-full items-center justify-center gap-1.5 rounded border border-[#c8a84b] bg-transparent px-3 py-1 text-[11px] font-semibold text-[#c8a84b] transition hover:bg-[#c8a84b]/10 sm:w-auto">
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Line
                    </button>
                </div>

                <template x-for="(line, index) in lines" :key="index">
                    <div class="p-5 border-b border-gray-100 last:border-b-0">
                        <div class="mb-3 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-bold text-gray-400">ITEM #<span x-text="index + 1"></span></span>
                                <template x-if="line.unit_cost > 0">
                                    <span class="inline-flex items-center gap-1 rounded px-2 py-0.5 text-[10px] font-bold uppercase border"
                                          :class="getLineClassification(line).badgeClass"
                                          x-text="getLineClassification(line).label">
                                    </span>
                                </template>
                            </div>
                            <button type="button" x-show="lines.length > 1" @click="removeLine(index)"
                                class="text-red-400 hover:text-red-600 text-xs font-semibold transition">
                                &times; Remove
                            </button>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Quantity <span class="text-red-400">*</span></label>
                                <input :name="'lines['+index+'][quantity]'" type="number" min="1" x-model.number="line.quantity"
                                    @input="normalizeLineQuantity(line)"
                                    class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" placeholder="0" required>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Unit <span class="text-red-400">*</span></label>
                                <input :name="'lines['+index+'][unit]'" x-model="line.unit"
                                    class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" placeholder="e.g. pcs" required>
                            </div>
                            <div class="flex flex-col gap-1.5 md:col-span-2">
                                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Description <span class="text-red-400">*</span></label>
                                <input :name="'lines['+index+'][description]'" x-model="line.description"
                                    class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" placeholder="Item description" required>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Property No.</label>
                                <input :name="'lines['+index+'][property_no]'" x-model="line.property_no"
                                    class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" placeholder="Optional">
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Unit Cost (PHP) <span class="text-red-400">*</span></label>
                                <input :name="'lines['+index+'][unit_cost]'" type="number" step="0.01" min="0.01" x-model.number="line.unit_cost"
                                    class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" placeholder="0.00" required>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Est. Useful Life</label>
                                <input :name="'lines['+index+'][estimated_useful_life]'" x-model="line.estimated_useful_life"
                                    class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" placeholder="e.g. 5 years">
                            </div>
                        </div>

                        <div class="mt-3 flex flex-col gap-3 text-sm lg:flex-row lg:items-center">
                            <div class="flex items-center gap-2 bg-gray-50 rounded px-3 py-1.5 border border-gray-200">
                                <span class="text-gray-500 text-xs font-semibold">Total Cost:</span>
                                <span class="font-bold text-gray-800" x-text="'PHP ' + ((line.quantity || 0) * (line.unit_cost || 0)).toLocaleString('en-PH', { minimumFractionDigits: 2 })"></span>
                            </div>
                            <div class="flex flex-col gap-1.5 flex-1">
                                <input :name="'lines['+index+'][remarks]'" x-model="line.remarks"
                                    class="rounded border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" placeholder="Remarks (optional)">
                            </div>
                        </div>
                    </div>
                </template>

                <div class="flex flex-col gap-2 border-t border-gray-200 bg-gray-50 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <span class="text-xs text-gray-500"><span x-text="lines.length"></span> item(s)</span>
                    <div class="text-right">
                        <span class="text-xs text-gray-500 mr-2">Grand Total:</span>
                        <span class="text-lg font-black text-[#1a2c5b]" x-text="'PHP ' + grandTotal.toLocaleString('en-PH', { minimumFractionDigits: 2 })"></span>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded shadow-sm overflow-hidden">
                <div class="px-5 py-3 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-xs font-bold uppercase tracking-widest text-gray-600">Edit Details</h2>
                </div>
                <div class="p-5">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Reason for Edit (optional)</label>
                        <textarea name="edit_reason" rows="3"
                            class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" placeholder="Explain why this approved document is being edited..."></textarea>
                        <p class="text-xs text-gray-500 mt-1">This information will be recorded in the audit log for compliance and tracking purposes.</p>
                    </div>
                </div>
            </div>

            <div x-show="hasMixedClassifications" x-cloak
                 class="flex flex-col gap-3 rounded border-2 border-amber-400 bg-amber-50 p-3 sm:flex-row sm:items-center">
                <svg class="h-5 w-5 text-amber-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                <div>
                    <p class="text-sm font-bold text-amber-700">Mixed Classifications Detected</p>
                    <p class="text-xs text-amber-600">All line items in a single transaction must be the same classification (all PPE or all Semi-Expendable). Please adjust your changes.</p>
                </div>
            </div>

            <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:items-center">
                <button type="submit" :disabled="hasMixedClassifications"
                    class="inline-flex w-full items-center justify-center gap-2 rounded border border-[#1a2c5b] bg-[#1a2c5b] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#253d82] disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Save Changes
                </button>
                <a href="{{ route('issuance.show', $issuance) }}" class="rounded border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-semibold text-gray-600 transition hover:bg-gray-50 sm:w-auto">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
function issuanceForm(initialLines) {
    const blankLine = () => ({
        item_id: '',
        inventory_item_id: '',
        quantity: 1,
        available_quantity: null,
        unit: '',
        description: '',
        property_no: '',
        date_acquired: '',
        unit_cost: 0,
        estimated_useful_life: '',
        remarks: '',
    });

    return {
        lines: initialLines && initialLines.length > 0 ? initialLines : [blankLine()],

        addLine() {
            this.lines.push(blankLine());
        },

        removeLine(index) {
            if (this.lines.length > 1) this.lines.splice(index, 1);
        },

        normalizeLineQuantity(line) {
            const parsed = parseInt(line.quantity || 1, 10);
            line.quantity = Number.isNaN(parsed) || parsed < 1 ? 1 : parsed;
        },

        get grandTotal() {
            return this.lines.reduce((sum, line) => sum + ((line.quantity || 0) * (line.unit_cost || 0)), 0);
        },

        getLineClassification(line) {
            const cost = parseFloat(line.unit_cost) || 0;
            if (cost >= 50000) return { label: 'PPE', badgeClass: 'border-blue-300 bg-blue-50 text-blue-700', type: 'ppe' };
            if (cost >= 5000) return { label: 'SPHV', badgeClass: 'border-amber-300 bg-amber-50 text-amber-700', type: 'sphv' };
            if (cost > 0) return { label: 'SPLV', badgeClass: 'border-gray-300 bg-gray-100 text-gray-600', type: 'splv' };
            return { label: '', badgeClass: '', type: '' };
        },

        get hasMixedClassifications() {
            const validLines = this.lines.filter(line => (parseFloat(line.unit_cost) || 0) > 0);
            if (validLines.length <= 1) return false;

            const types = new Set(validLines.map(line => {
                const cost = parseFloat(line.unit_cost) || 0;
                return cost >= 50000 ? 'ppe' : 'semi';
            }));

            return types.size > 1;
        },
    };
}
</script>
@endsection
