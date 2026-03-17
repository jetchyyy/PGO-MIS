@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100" x-data="disposalForm(@js($disposal->lines->map(function($line) {
    return [
        'particulars' => $line->particulars,
        'property_no' => $line->property_no,
        'quantity' => $line->quantity,
        'unit' => $line->unit,
        'unit_cost' => (float)$line->unit_cost,
    ];
})->toArray()))">
    <div class="bg-[#1a2c5b] border-b-4 border-[#c8a84b] shadow-lg">
        <div class="w-full px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-start">
            <div class="text-left">
                <p class="text-xs font-semibold uppercase tracking-widest text-[#c8a84b]">Property Disposal</p>
                <p class="text-white font-bold text-lg leading-tight mt-0.5">Edit Disposal: {{ $disposal->control_no }}</p>
                <p class="text-blue-200 text-[11px]">Provincial General Services Office &mdash; Surigao Del Norte</p>
            </div>
        </div>
    </div>

    <div class="bg-white border-b border-gray-200 shadow-sm">
        <div class="w-full px-4 sm:px-6 lg:px-8 py-2 flex items-center gap-2 text-xs text-gray-500">
            <a href="{{ route('dashboard') }}" class="hover:text-[#1a2c5b]">Home</a>
            <span>&rsaquo;</span>
            <a href="{{ route('disposal.index') }}" class="hover:text-[#1a2c5b]">Disposals</a>
            <span>&rsaquo;</span>
            <a href="{{ route('disposal.show', $disposal) }}" class="hover:text-[#1a2c5b]">{{ $disposal->control_no }}</a>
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
        <form method="POST" action="{{ route('disposal.update', $disposal) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="bg-white border border-gray-200 rounded shadow-sm overflow-hidden">
                <div class="px-5 py-3 border-b border-gray-200 bg-[#1a2c5b] flex items-center gap-2">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#c8a84b] text-[#1a2c5b] text-xs font-black">1</span>
                    <h2 class="text-xs font-bold uppercase tracking-widest text-[#c8a84b]">Disposal Details</h2>
                </div>
                <div class="p-5 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Entity Name <span class="text-red-400">*</span></label>
                        <input name="entity_name" value="{{ old('entity_name', $disposal->entity_name) }}"
                            class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" required>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Accountable Officer <span class="text-red-400">*</span></label>
                        <select name="employee_id" class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" required>
                            <option value="">Select Employee</option>
                            @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ old('employee_id', $disposal->employee_id) == $employee->id ? 'selected' : '' }}>{{ $employee->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Fund Cluster <span class="text-red-400">*</span></label>
                        <select name="fund_cluster_id" class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" required>
                            <option value="">Select Fund Cluster</option>
                            @foreach($fundClusters as $fc)
                            <option value="{{ $fc->id }}" {{ old('fund_cluster_id', $disposal->fund_cluster_id) == $fc->id ? 'selected' : '' }}>{{ $fc->code }} - {{ $fc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Designation</label>
                        <input name="designation" value="{{ old('designation', $disposal->designation) }}"
                            class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" placeholder="Optional">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Station</label>
                        <input name="station" value="{{ old('station', $disposal->station) }}"
                            class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" placeholder="Optional">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Disposal Date <span class="text-red-400">*</span></label>
                        <input type="date" name="disposal_date" value="{{ old('disposal_date', $disposal->disposal_date?->format('Y-m-d')) }}"
                            class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" required>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Official Receipt No.</label>
                        <input name="or_no" value="{{ old('or_no', $disposal->or_no) }}"
                            class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" placeholder="Optional">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Sale Amount (PHP)</label>
                        <input name="sale_amount" type="number" step="0.01" min="0" value="{{ old('sale_amount', $disposal->sale_amount) }}"
                            class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" placeholder="0.00">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Appraised Value (PHP)</label>
                        <input name="appraised_value" type="number" step="0.01" min="0" value="{{ old('appraised_value', $disposal->appraised_value) }}"
                            class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" placeholder="0.00">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Item Disposal Condition <span class="text-red-400">*</span></label>
                        <select name="item_disposal_condition" class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" required>
                            <option value="">Select Condition</option>
                            <option value="Unserviceable" {{ old('item_disposal_condition', $disposal->item_disposal_condition) === 'Unserviceable' ? 'selected' : '' }}>Unserviceable</option>
                            <option value="Obsolete" {{ old('item_disposal_condition', $disposal->item_disposal_condition) === 'Obsolete' ? 'selected' : '' }}>Obsolete</option>
                            <option value="Scrap" {{ old('item_disposal_condition', $disposal->item_disposal_condition) === 'Scrap' ? 'selected' : '' }}>Scrap</option>
                            <option value="For Sale" {{ old('item_disposal_condition', $disposal->item_disposal_condition) === 'For Sale' ? 'selected' : '' }}>For Sale</option>
                            <option value="Other" {{ old('item_disposal_condition', $disposal->item_disposal_condition) === 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5" x-show="@js(old('item_disposal_condition', $disposal->item_disposal_condition)) === 'Other'">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Other Condition (Specify)</label>
                        <input name="item_disposal_condition_other" value="{{ old('item_disposal_condition_other', $disposal->item_disposal_condition_other) }}"
                            class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" placeholder="Optional">
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded shadow-sm overflow-hidden">
                <div class="flex flex-col gap-3 border-b border-gray-200 bg-[#1a2c5b] px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#c8a84b] text-[#1a2c5b] text-xs font-black">2</span>
                        <h2 class="text-xs font-bold uppercase tracking-widest text-[#c8a84b]">Disposed Items</h2>
                    </div>
                    <button type="button" @click="addLine()"
                        class="inline-flex w-full items-center justify-center gap-1.5 rounded border border-[#c8a84b] bg-transparent px-3 py-1 text-[11px] font-semibold text-[#c8a84b] transition hover:bg-[#c8a84b]/10 sm:w-auto">
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Item
                    </button>
                </div>

                <template x-for="(line, index) in lines" :key="index">
                    <div class="p-5 border-b border-gray-100 last:border-b-0">
                        <div class="mb-3 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <span class="text-xs font-bold text-gray-400">ITEM #<span x-text="index + 1"></span></span>
                            <button type="button" x-show="lines.length > 1" @click="removeLine(index)"
                                class="text-red-400 hover:text-red-600 text-xs font-semibold transition">
                                &times; Remove
                            </button>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                            <div class="flex flex-col gap-1.5 md:col-span-2">
                                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Particulars <span class="text-red-400">*</span></label>
                                <input :name="'lines['+index+'][particulars]'" x-model="line.particulars"
                                    class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" required>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Property No.</label>
                                <input :name="'lines['+index+'][property_no]'" x-model="line.property_no"
                                    class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" placeholder="Optional">
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Quantity <span class="text-red-400">*</span></label>
                                <input :name="'lines['+index+'][quantity]'" type="number" min="1" x-model.number="line.quantity"
                                    class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" required>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Unit <span class="text-red-400">*</span></label>
                                <input :name="'lines['+index+'][unit]'" x-model="line.unit"
                                    class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" required>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Unit Cost (PHP) <span class="text-red-400">*</span></label>
                                <input :name="'lines['+index+'][unit_cost]'" type="number" step="0.01" min="0" x-model.number="line.unit_cost"
                                    class="rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm focus:border-[#1a2c5b] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1a2c5b]" required>
                            </div>
                        </div>
                    </div>
                </template>

                <div class="flex flex-col gap-2 border-t border-gray-200 bg-gray-50 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <span class="text-xs text-gray-500"><span x-text="lines.length"></span> item(s)</span>
                    <div class="text-right">
                        <span class="text-xs text-gray-500 mr-2">Total Book Value:</span>
                        <span class="text-lg font-black text-[#1a2c5b]" x-text="'PHP ' + totalValue.toLocaleString('en-PH', { minimumFractionDigits: 2 })"></span>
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

            <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:items-center">
                <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded border border-[#1a2c5b] bg-[#1a2c5b] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#253d82] sm:w-auto">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Save Changes
                </button>
                <a href="{{ route('disposal.show', $disposal) }}" class="rounded border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-semibold text-gray-600 transition hover:bg-gray-50 sm:w-auto">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
function disposalForm(initialLines) {
    const blankLine = () => ({
        particulars: '',
        property_no: '',
        quantity: 1,
        unit: '',
        unit_cost: 0,
    });

    return {
        lines: initialLines && initialLines.length > 0 ? initialLines : [blankLine()],

        addLine() {
            this.lines.push(blankLine());
        },

        removeLine(index) {
            if (this.lines.length > 1) this.lines.splice(index, 1);
        },

        get totalValue() {
            return this.lines.reduce((sum, line) => sum + ((line.quantity || 0) * (line.unit_cost || 0)), 0);
        },
    };
}
</script>
@endsection
