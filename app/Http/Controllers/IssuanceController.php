<?php

namespace App\Http\Controllers;

use App\Http\Requests\IssuanceStoreRequest;
use App\Models\Employee;
use App\Models\FundCluster;
use App\Models\Office;
use App\Models\PrintLog;
use App\Models\PropertyTransaction;
use App\Models\InventoryItem;
use App\Models\Signatory;
use App\Models\TransferLine;
use App\Support\AuditLogger;
use App\Support\DocumentControlRegistry;
use App\Support\NumberGenerator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class IssuanceController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('issuance.manage');

        $documentTab = strtolower($request->string('doc', 'all')->toString());
        $perPage = (int) $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;

        $issuances = PropertyTransaction::query()
            ->with(['office', 'employee', 'fundCluster', 'documentControls'])
            ->when($documentTab === 'par', fn ($q) => $q->where('document_type', 'PAR'))
            ->when($documentTab === 'ics', fn ($q) => $q->whereIn('document_type', ['ICS-SPLV', 'ICS-SPHV']))
            ->when($documentTab === 'splv', fn ($q) => $q->where('document_type', 'ICS-SPLV'))
            ->when($documentTab === 'sphv', fn ($q) => $q->where('document_type', 'ICS-SPHV'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest('id')
            ->paginate($perPage);

        return view('issuance.index', compact('issuances', 'documentTab', 'perPage'));
    }

    public function create(): View
    {
        $this->authorize('issuance.manage');

        $offices = Office::orderBy('name')->get();
        $employees = Employee::orderBy('name')->get();
        $fundClusters = FundCluster::orderBy('code')->get();

        return view('issuance.create', compact('offices', 'employees', 'fundClusters'));
    }

    public function store(IssuanceStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $issuance = DB::transaction(function () use ($request, $validated) {
            $classifications = collect($validated['lines'])->map(function (array $line): string {
                $cost = !empty($line['inventory_item_id'])
                    ? (float) InventoryItem::findOrFail((int) $line['inventory_item_id'])->unit_cost
                    : (float) $line['unit_cost'];
                if ($cost >= 50000) {
                    return 'ppe';
                }

                return $cost >= 5000 ? 'sphv' : 'splv';
            })->unique();

            if ($classifications->count() > 1) {
                throw ValidationException::withMessages([
                    'lines' => 'Mixed classifications are not allowed in one transaction.',
                ]);
            }

            $classification = $classifications->first();
            $assetType = $classification === 'ppe' ? 'ppe' : 'semi_expendable';
            $docType = match ($classification) {
                'ppe' => 'PAR',
                'splv' => 'ICS-SPLV',
                default => 'ICS-SPHV',
            };

            $tx = PropertyTransaction::create([
                'entity_name' => $validated['entity_name'],
                'office_id' => $validated['office_id'],
                'employee_id' => $validated['employee_id'],
                'fund_cluster_id' => $validated['fund_cluster_id'],
                'transaction_date' => $validated['transaction_date'],
                'reference_no' => $validated['reference_no'] ?? null,
                'control_no' => 'TMP',
                'document_type' => $docType,
                'asset_type' => $assetType,
                'status' => 'draft',
                'created_by' => $request->user()->id,
            ]);

            $tx->update([
                'control_no' => NumberGenerator::next($docType, $validated['transaction_date']),
            ]);

            foreach ($validated['lines'] as $lineIndex => $line) {
                $inventory = null;
                if (! empty($line['inventory_item_id'])) {
                    $inventory = InventoryItem::findOrFail((int) $line['inventory_item_id']);
                    if ($inventory->status !== 'in_stock') {
                        throw ValidationException::withMessages([
                            'inventory' => 'Selected inventory item is not available for issuance.',
                        ]);
                    }
                }

                if (! $inventory && ! empty($line['item_id'])) {
                    $availableQuantity = InventoryItem::query()
                        ->where('item_id', (int) $line['item_id'])
                        ->where('status', 'in_stock')
                        ->count();

                    if ($availableQuantity < (int) $line['quantity']) {
                        throw ValidationException::withMessages([
                            "lines.{$lineIndex}.quantity" => "Only {$availableQuantity} unissued item(s) are available for issuance.",
                        ]);
                    }
                }

                $qty = $inventory ? 1 : (int) $line['quantity'];
                $unit = $inventory?->unit ?? $line['unit'];
                $description = $inventory?->description ?? $line['description'];
                $propertyNo = $inventory?->property_no ?? ($line['property_no'] ?? null);
                $serialNumber = $inventory?->serial_number ?? ($line['serial_number'] ?? null);
                $dateAcquired = $inventory?->date_acquired ?? ($line['date_acquired'] ?? null);
                $unitCost = $inventory ? (float) $inventory->unit_cost : (float) $line['unit_cost'];
                $classificationPerLine = $unitCost >= 50000 ? 'ppe' : ($unitCost >= 5000 ? 'sphv' : 'splv');

                $tx->lines()->create([
                    'item_id' => $inventory?->item_id ?? ($line['item_id'] ?? null),
                    'inventory_item_id' => $inventory?->id ?? null,
                    'quantity' => $qty,
                    'unit' => $unit,
                    'description' => $description,
                    'property_no' => $propertyNo,
                    'serial_number' => $serialNumber,
                    'date_acquired' => $dateAcquired,
                    'unit_cost' => $unitCost,
                    'total_cost' => $qty * $unitCost,
                    'classification' => $classificationPerLine,
                    'estimated_useful_life' => $line['estimated_useful_life'] ?? null,
                    'remarks' => $line['remarks'] ?? null,
                    'item_status' => 'active',
                ]);
            }

            AuditLogger::log(
                $request->user()->id,
                'issuance.created',
                $tx,
                ['control_no' => $tx->control_no],
                $request->ip(),
                $request->userAgent()
            );

            return $tx;
        });

        return redirect()->route('issuance.show', $issuance)->with('status', 'Issuance draft created.');
    }

    public function show(PropertyTransaction $issuance): View
    {
        $this->authorize('issuance.manage');

        $issuance->load(['lines', 'office', 'employee', 'fundCluster', 'approvals', 'documentControls']);
        $returnableCount = InventoryItem::query()
            ->whereIn('property_transaction_line_id', $issuance->lines->pluck('id'))
            ->where('status', 'issued')
            ->where('current_employee_id', $issuance->employee_id)
            ->count();
        $generatedDocuments = in_array($issuance->status, ['approved', 'issued'], true)
            ? DocumentControlRegistry::listFor($issuance)
            : [];

        return view('issuance.show', compact('issuance', 'generatedDocuments', 'returnableCount'));
    }

    public function submit(PropertyTransaction $issuance, Request $request): RedirectResponse
    {
        $this->authorize('issuance.manage');
        $wasReturned = $issuance->status === 'returned';
        abort_if(! in_array($issuance->status, ['draft', 'returned'], true), 422, 'Only draft or returned transactions can be submitted.');

        DB::transaction(function () use ($issuance, $request): void {
            $issuance->update(['status' => 'submitted', 'submitted_at' => now()]);

            $issuance->approvals()->create(['status' => 'pending']);

            AuditLogger::log($request->user()->id, 'issuance.submitted', $issuance, [], $request->ip(), $request->userAgent());
        });

        return back()->with('status', $wasReturned ? 'Issuance resubmitted for approval.' : 'Issuance submitted for approval.');
    }

    public function edit(PropertyTransaction $issuance): View
    {
        $this->authorize('issuance.manage');
        
        // Only allow editing of approved or issued documents
        abort_if(! in_array($issuance->status, ['approved', 'issued'], true), 422, 'Only approved or issued documents can be edited.');
        
        $issuance->load(['lines', 'office', 'employee', 'fundCluster']);
        
        $offices = Office::orderBy('name')->get();
        $employees = Employee::orderBy('name')->get();
        $fundClusters = FundCluster::orderBy('code')->get();

        return view('issuance.edit', compact('issuance', 'offices', 'employees', 'fundClusters'));
    }

    public function destroy(PropertyTransaction $issuance, Request $request): RedirectResponse
    {
        $this->authorize('issuance.manage');
        
        // Only allow deletion of draft or returned records
        abort_if(! in_array($issuance->status, ['draft', 'returned'], true), 403, 'Only draft issuance records can be deleted.');

        DB::transaction(function () use ($request, $issuance): void {
            // Delete related lines
            $issuance->lines()->delete();
            
            // Delete related approvals
            $issuance->approvals()->delete();
            
            // Delete related document controls
            $issuance->documentControls()->delete();
            
            // Log the deletion
            AuditLogger::log($request->user()->id, 'issuance.deleted', $issuance, [], $request->ip(), $request->userAgent());
            
            // Delete the issuance record
            $issuance->delete();
        });

        return redirect()->route('issuance.index')
            ->with('status', 'Issuance record deleted successfully.');
    }

    public function update(PropertyTransaction $issuance, Request $request): RedirectResponse
    {
        $this->authorize('issuance.manage');
        
        // Only allow editing of approved or issued documents
        abort_if(! in_array($issuance->status, ['approved', 'issued'], true), 422, 'Only approved or issued documents can be edited.');

        $validated = $request->validate([
            'entity_name' => 'required|string|max:255',
            'office_id' => 'required|exists:offices,id',
            'employee_id' => 'required|exists:employees,id',
            'fund_cluster_id' => 'required|exists:fund_clusters,id',
            'transaction_date' => 'required|date',
            'reference_no' => 'nullable|string|max:255',
            'lines' => 'required|array|min:1',
            'lines.*.description' => 'required|string|max:255',
            'lines.*.quantity' => 'required|integer|min:1',
            'lines.*.unit' => 'required|string|max:50',
            'lines.*.unit_cost' => 'required|numeric|min:0',
            'lines.*.estimated_useful_life' => 'nullable|string|max:50',
            'lines.*.remarks' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request, $issuance, $validated): void {
            // Store previous values for audit
            $previousValues = [
                'entity_name' => $issuance->entity_name,
                'office_id' => $issuance->office_id,
                'employee_id' => $issuance->employee_id,
                'fund_cluster_id' => $issuance->fund_cluster_id,
                'transaction_date' => $issuance->transaction_date,
                'reference_no' => $issuance->reference_no,
            ];

            // Update transaction header
            $issuance->update([
                'entity_name' => $validated['entity_name'],
                'office_id' => $validated['office_id'],
                'employee_id' => $validated['employee_id'],
                'fund_cluster_id' => $validated['fund_cluster_id'],
                'transaction_date' => $validated['transaction_date'],
                'reference_no' => $validated['reference_no'] ?? null,
            ]);

            // Delete existing lines
            $issuance->lines()->delete();

            // Re-create lines with new data
            foreach ($validated['lines'] as $line) {
                $unitCost = (float) $line['unit_cost'];
                $classificationPerLine = $unitCost >= 50000 ? 'ppe' : ($unitCost >= 5000 ? 'sphv' : 'splv');

                $issuance->lines()->create([
                    'quantity' => (int) $line['quantity'],
                    'unit' => $line['unit'],
                    'description' => $line['description'],
                    'unit_cost' => $unitCost,
                    'total_cost' => ((int) $line['quantity']) * $unitCost,
                    'classification' => $classificationPerLine,
                    'estimated_useful_life' => $line['estimated_useful_life'] ?? null,
                    'remarks' => $line['remarks'] ?? null,
                    'item_status' => 'active',
                ]);
            }

            // Track the changes for audit
            $changedFields = [];
            foreach ($previousValues as $key => $value) {
                if ($value !== $validated[$key]) {
                    $changedFields[$key] = [
                        'old' => $value,
                        'new' => $validated[$key],
                    ];
                }
            }

            AuditLogger::log(
                $request->user()->id,
                'issuance.edited_after_approval',
                $issuance,
                array_merge(['changed_fields' => $changedFields], ['reason' => $request->input('edit_reason') ?? 'No reason provided']),
                $request->ip(),
                $request->userAgent()
            );
        });

        return redirect()->route('issuance.show', $issuance)->with('status', 'Issuance updated successfully. Changes reflected in documents.');
    }

    public function print(PropertyTransaction $issuance, string $template, Request $request)
    {
        $this->authorize('issuance.manage');
        abort_unless(in_array($template, ['par', 'ics', 'property_card', 'semi_property_card', 'regspi', 'sticker'], true), 404);
        abort_unless(in_array($issuance->status, ['approved', 'issued'], true), 422, 'Only approved transactions can be printed.');

        $version = (int) PrintLog::where('printable_type', PropertyTransaction::class)
            ->where('printable_id', $issuance->id)
            ->where('template_name', $template)
            ->count() + 1;

        PrintLog::create([
            'printable_type' => PropertyTransaction::class,
            'printable_id' => $issuance->id,
            'template_name' => $template,
            'version' => $version,
            'printed_by' => $request->user()->id,
            'printed_at' => now(),
        ]);

        $issuance->update(['status' => 'issued']);

        AuditLogger::log($request->user()->id, 'issuance.printed', $issuance, ['template' => $template, 'version' => $version], $request->ip(), $request->userAgent());

        $issuance->load(['lines.inventoryItem.currentEmployee', 'lines.inventoryItem.office', 'office', 'employee', 'fundCluster']);
        $document = DocumentControlRegistry::findFor($issuance->loadMissing('documentControls'), $template);

        $sig = Signatory::where('is_active', true)->get()->keyBy('role_key');
        $orientation = in_array($template, ['property_card', 'semi_property_card', 'regspi']) ? 'landscape' : 'portrait';
        $inventoryByLine = InventoryItem::with(['currentEmployee', 'office'])
            ->whereIn('property_transaction_line_id', $issuance->lines->pluck('id'))
            ->orderBy('id')
            ->get()
            ->groupBy('property_transaction_line_id');
        $reportEntries = $this->buildReportEntries($issuance, $document?->control_no ?? $issuance->control_no);
        $regspiEntries = $this->buildRegspiEntries($issuance, $document?->control_no ?? $issuance->control_no);

        return Pdf::loadView('issuance.pdf.'.$template, [
            'issuance' => $issuance,
            'version' => $version,
            'sig' => $sig,
            'documentControlNo' => $document?->control_no,
            'inventoryByLine' => $inventoryByLine,
            'reportEntries' => $reportEntries,
            'regspiEntries' => $regspiEntries,
        ])->setOption([
            'isRemoteEnabled' => true,
            'isHtml5ParserEnabled' => true,
        ])->setPaper('a4', $orientation)->stream($template.'-'.($document?->control_no ?? $issuance->control_no).'.pdf');
    }

    private function buildReportEntries(PropertyTransaction $issuance, string $issuanceReferenceNo): Collection
    {
        $initialQuantity = (int) $issuance->lines->sum('quantity');
        $initialAmount = (float) $issuance->lines->sum('total_cost');
        $runningQuantity = $initialQuantity;
        $runningAmount = $initialAmount;

        $entries = collect([
            [
                'type' => 'issuance',
                'date' => $issuance->transaction_date,
                'reference_no' => $issuanceReferenceNo,
                'qty_in' => $initialQuantity,
                'qty_out' => null,
                'unit_cost' => (float) ($issuance->lines->first()->unit_cost ?? 0),
                'office_officer' => trim(($issuance->office->name ?? '').' / '.($issuance->employee->name ?? '')),
                'transaction_amount' => $initialAmount,
                'running_balance_qty' => $runningQuantity,
                'running_balance_amount' => $runningAmount,
                'remarks' => $issuance->document_type.' issuance',
            ],
        ]);

        $transferGroups = TransferLine::query()
            ->with(['transfer.fromEmployee', 'transfer.toEmployee'])
            ->whereIn('property_transaction_line_id', $issuance->lines->pluck('id'))
            ->whereHas('transfer', fn ($query) => $query->whereIn('status', ['approved', 'issued']))
            ->get()
            ->groupBy('transfer_id')
            ->sortBy(fn (Collection $lines) => optional($lines->first()->transfer)->transfer_date?->format('Y-m-d') ?? '');

        foreach ($transferGroups as $lines) {
            $transfer = $lines->first()->transfer;
            if (! $transfer) {
                continue;
            }

            $qtyOut = (int) $lines->sum('quantity');
            $amountOut = (float) $lines->sum('amount');
            $runningQuantity = max(0, $runningQuantity - $qtyOut);
            $runningAmount = max(0, $runningAmount - $amountOut);

            $entries->push([
                'type' => 'transfer',
                'date' => $transfer->transfer_date,
                'reference_no' => $transfer->control_no,
                'qty_in' => null,
                'qty_out' => $qtyOut,
                'unit_cost' => $qtyOut > 0 ? ($amountOut / $qtyOut) : 0,
                'office_officer' => trim(($transfer->fromEmployee?->name ?? 'Unassigned').' to '.($transfer->toEmployee?->name ?? 'Unassigned')),
                'transaction_amount' => $amountOut,
                'running_balance_qty' => $runningQuantity,
                'running_balance_amount' => $runningAmount,
                'remarks' => 'Transferred via '.$transfer->document_type.' '.$transfer->control_no,
            ]);
        }

        return $entries;
    }

    private function buildRegspiEntries(PropertyTransaction $issuance, string $issuanceReferenceNo): Collection
    {
        $entries = $issuance->lines->map(function ($line) use ($issuance, $issuanceReferenceNo): array {
            return [
                'type' => 'issuance',
                'date' => $issuance->transaction_date,
                'reference_no' => $issuanceReferenceNo,
                'description' => $line->description,
                'estimated_useful_life' => $line->estimated_useful_life,
                'quantity' => (int) $line->quantity,
                'unit' => $line->unit,
                'unit_cost' => (float) $line->unit_cost,
                'total_cost' => (float) $line->total_cost,
                'classification' => strtoupper((string) $line->classification),
                'remarks' => $line->remarks ?? 'Issued',
            ];
        });

        $transferLines = TransferLine::query()
            ->with(['transfer.fromEmployee', 'transfer.toEmployee', 'sourceLine'])
            ->whereIn('property_transaction_line_id', $issuance->lines->pluck('id'))
            ->whereHas('transfer', fn ($query) => $query->whereIn('status', ['approved', 'issued']))
            ->get()
            ->sortBy(fn (TransferLine $line) => [
                optional($line->transfer)->transfer_date?->format('Y-m-d') ?? '',
                $line->id,
            ]);

        foreach ($transferLines as $line) {
            $transfer = $line->transfer;
            if (! $transfer) {
                continue;
            }

            $entries->push([
                'type' => 'transfer',
                'date' => $transfer->transfer_date,
                'reference_no' => $transfer->control_no,
                'description' => $line->description,
                'estimated_useful_life' => $line->sourceLine?->estimated_useful_life,
                'quantity' => (int) $line->quantity,
                'unit' => $line->unit,
                'unit_cost' => $line->quantity > 0 ? ((float) $line->amount / (int) $line->quantity) : 0,
                'total_cost' => (float) $line->amount,
                'classification' => strtoupper((string) ($line->sourceLine?->classification ?? '')),
                'remarks' => 'Transferred: '.($transfer->fromEmployee?->name ?? 'Unassigned').' to '.($transfer->toEmployee?->name ?? 'Unassigned'),
            ]);
        }

        return $entries->sortBy(fn (array $entry) => [
            optional($entry['date'])?->format('Y-m-d') ?? '',
            $entry['type'] === 'issuance' ? 0 : 1,
        ])->values();
    }
}
