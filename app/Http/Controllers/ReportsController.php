<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\FundCluster;
use App\Models\Office;
use App\Models\PrintLog;
use App\Models\RegSPIEntry;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportsController extends Controller
{
    public function index(): View
    {
        $this->authorize('reports.view');

        return view('reports.index');
    }

    public function ppeCount(Request $request): View
    {
        $this->authorize('reports.view');

        return view('reports.ppe_count', [
            'rows' => $this->buildAssetCountQuery($request, 'ppe')->get(),
            'offices' => $this->reportOffices(),
            'fundClusters' => $this->reportFundClusters(),
            'filterQuery' => $this->exportQuery($request),
        ]);
    }

    public function semiCount(Request $request): View
    {
        $this->authorize('reports.view');

        return view('reports.semi_count', [
            'rows' => $this->buildAssetCountQuery($request, 'semi_expendable')->get(),
            'offices' => $this->reportOffices(),
            'fundClusters' => $this->reportFundClusters(),
            'filterQuery' => $this->exportQuery($request),
        ]);
    }

    public function breakdown(Request $request): View
    {
        $this->authorize('reports.view');

        $validated = $request->validate([
            'asset_type' => ['required', 'string'],
            'office_id' => ['required', 'integer', 'exists:offices,id'],
            'fund_cluster_id' => ['required', 'integer', 'exists:fund_clusters,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        abort_unless(in_array($validated['asset_type'], ['ppe', 'semi_expendable'], true), 404);

        $query = DB::table('property_transaction_lines as ptl')
            ->join('property_transactions as pt', 'pt.id', '=', 'ptl.property_transaction_id')
            ->leftJoin('employees as e', 'e.id', '=', 'pt.employee_id')
            ->where('pt.asset_type', $validated['asset_type'])
            ->whereIn('pt.status', ['approved', 'issued'])
            ->where('pt.office_id', (int) $validated['office_id'])
            ->where('pt.fund_cluster_id', (int) $validated['fund_cluster_id'])
            ->selectRaw('
                ptl.id,
                pt.control_no,
                pt.document_type,
                pt.transaction_date,
                ptl.description,
                ptl.property_no,
                ptl.quantity,
                ptl.unit,
                ptl.unit_cost,
                ptl.total_cost,
                e.name as accountable_officer
            ')
            ->orderByDesc('pt.transaction_date')
            ->orderByDesc('ptl.id');

        if (! empty($validated['from']) && ! empty($validated['to'])) {
            $query->whereBetween('pt.transaction_date', [$validated['from'], $validated['to']]);
        }

        if (! empty($validated['q'])) {
            $term = trim((string) $validated['q']);
            $query->where(function ($inner) use ($term): void {
                $inner->where('pt.control_no', 'like', '%'.$term.'%')
                    ->orWhere('ptl.description', 'like', '%'.$term.'%')
                    ->orWhere('ptl.property_no', 'like', '%'.$term.'%')
                    ->orWhere('e.name', 'like', '%'.$term.'%');
            });
        }

        $lines = $query->paginate(12)->withQueryString();

        return view('reports.partials.breakdown_modal_content', [
            'lines' => $lines,
            'officeName' => Office::whereKey((int) $validated['office_id'])->value('name') ?? '-',
            'fundClusterCode' => FundCluster::whereKey((int) $validated['fund_cluster_id'])->value('code') ?? '-',
        ]);
    }

    public function regspi(Request $request): View
    {
        $this->authorize('reports.view');

        $baseQuery = $this->buildRegspiQuery($request);
        $totalEntries = (clone $baseQuery)->count();
        $classificationCounts = (clone $baseQuery)
            ->select('classification', DB::raw('COUNT(*) as total'))
            ->groupBy('classification')
            ->pluck('total', 'classification');
        $filteredTotalCost = (clone $baseQuery)->sum('total_cost');

        return view('reports.regspi', [
            'rows' => $baseQuery->paginate(25)->withQueryString(),
            'offices' => $this->reportOffices(),
            'totalEntries' => $totalEntries,
            'classificationCounts' => $classificationCounts,
            'totalCost' => $filteredTotalCost,
            'filterQuery' => $this->exportQuery($request),
        ]);
    }

    public function logs(Request $request): View
    {
        $this->authorize('reports.view');

        return view('reports.logs', [
            'logs' => $this->buildAuditLogQuery($request)
                ->paginate(50)
                ->withQueryString(),
            'printLogs' => $this->buildPrintLogQuery($request)
                ->limit(50)
                ->get(),
            'users' => $this->reportUsers(),
            'filterQuery' => $this->exportQuery($request),
        ]);
    }

    public function issuedByPerson(Request $request): View
    {
        $this->authorize('reports.view');

        $selectedEmployeeId = $request->input('employee_id');
        $from = $request->input('from');
        $to = $request->input('to');

        // Get employees list
        $employees = Employee::orderBy('name')->get();

        // Build query for lines
        $query = DB::table('property_transaction_lines as ptl')
            ->join('property_transactions as pt', 'pt.id', '=', 'ptl.property_transaction_id')
            ->join('employees as e', 'e.id', '=', 'pt.employee_id')
            ->where('pt.document_type', 'issuance')
            ->whereIn('pt.status', ['approved', 'issued']);

        // Apply filters
        if (!empty($selectedEmployeeId)) {
            $query->where('pt.employee_id', $selectedEmployeeId);
        }
        if (!empty($from) && !empty($to)) {
            $query->whereBetween('pt.transaction_date', [$from, $to]);
        }

        // Get lines
        $lines = $query
            ->selectRaw('
                pt.control_no,
                pt.transaction_date,
                ptl.description,
                ptl.property_no,
                ptl.quantity,
                ptl.unit,
                ptl.unit_cost,
                ptl.total_cost
            ')
            ->orderByDesc('pt.transaction_date')
            ->orderByDesc('ptl.id')
            ->paginate(25)
            ->withQueryString();

        // Get summary if employee is selected
        $summary = null;
        if (!empty($selectedEmployeeId)) {
            $summaryQuery = DB::table('property_transaction_lines as ptl')
                ->join('property_transactions as pt', 'pt.id', '=', 'ptl.property_transaction_id')
                ->join('employees as e', 'e.id', '=', 'pt.employee_id')
                ->where('pt.employee_id', $selectedEmployeeId)
                ->where('pt.document_type', 'issuance')
                ->whereIn('pt.status', ['approved', 'issued']);

            if (!empty($from) && !empty($to)) {
                $summaryQuery->whereBetween('pt.transaction_date', [$from, $to]);
            }

            $summary = $summaryQuery->selectRaw('
                COALESCE(e.name, "Unknown") as employee_name,
                COUNT(DISTINCT pt.id) as transaction_count,
                COUNT(ptl.id) as line_count,
                COALESCE(SUM(ptl.quantity), 0) as total_quantity,
                COALESCE(SUM(ptl.total_cost), 0) as total_cost
            ')->first();
        }

        return view('reports.issued_by_person', [
            'employees' => $employees,
            'selectedEmployeeId' => $selectedEmployeeId,
            'from' => $from,
            'to' => $to,
            'lines' => $lines,
            'summary' => $summary,
        ]);
    }

    public function export(string $report, string $format, Request $request)
    {
        $this->authorize('reports.view');

        abort_unless(in_array($report, ['ppe-count', 'semi-count', 'regspi', 'logs'], true), 404);
        abort_unless(in_array($format, ['pdf', 'csv'], true), 404);

        return match ($report) {
            'ppe-count' => $this->exportPpeCount($format, $request),
            'semi-count' => $this->exportSemiCount($format, $request),
            'regspi' => $this->exportRegspi($format, $request),
            'logs' => $this->exportLogs($format, $request),
        };
    }

    private function exportPpeCount(string $format, Request $request)
    {
        $rows = $this->buildAssetCountQuery($request, 'ppe')->get();
        $filters = $this->describeFilters([
            'Office' => Office::whereKey($request->input('office_id'))->value('name'),
            'Fund Cluster' => FundCluster::whereKey($request->input('fund_cluster_id'))->value('code'),
            'From' => $request->input('from'),
            'To' => $request->input('to'),
        ]);

        if ($format === 'csv') {
            return $this->csvResponse(
                'ppe-physical-count',
                ['Office / Department', 'Fund Cluster', 'Transactions', 'Line Count', 'Quantity', 'Total Cost'],
                $rows->map(fn ($row) => [
                    $row->office_name ?? '-',
                    $row->fund_cluster_code ?? '-',
                    $row->transaction_count ?? 0,
                    $row->line_count ?? 0,
                    $row->qty ?? 0,
                    number_format((float) ($row->total_cost ?? 0), 2, '.', ''),
                ])->all()
            );
        }

        return $this->pdfResponse(
            'PPE Physical Count',
            'reports.pdf.table',
            [
                'subtitle' => 'Property, Plant and Equipment Summary',
                'filters' => $filters,
                'columns' => ['Office / Department', 'Fund Cluster', 'Transactions', 'Line Count', 'Quantity', 'Total Cost'],
                'rows' => $rows->map(fn ($row) => [
                    $row->office_name ?? '-',
                    $row->fund_cluster_code ?? '-',
                    (string) ($row->transaction_count ?? 0),
                    (string) ($row->line_count ?? 0),
                    number_format((float) ($row->qty ?? 0)),
                    number_format((float) ($row->total_cost ?? 0), 2),
                ])->all(),
            ],
            'ppe-physical-count'
        );
    }

    private function exportSemiCount(string $format, Request $request)
    {
        $rows = $this->buildAssetCountQuery($request, 'semi_expendable')->get();
        $filters = $this->describeFilters([
            'Office' => Office::whereKey($request->input('office_id'))->value('name'),
            'Fund Cluster' => FundCluster::whereKey($request->input('fund_cluster_id'))->value('code'),
            'From' => $request->input('from'),
            'To' => $request->input('to'),
        ]);

        if ($format === 'csv') {
            return $this->csvResponse(
                'semi-expendable-count',
                ['Office / Department', 'Fund Cluster', 'Transactions', 'Line Count', 'Quantity', 'Total Cost'],
                $rows->map(fn ($row) => [
                    $row->office_name ?? '-',
                    $row->fund_cluster_code ?? '-',
                    $row->transaction_count ?? 0,
                    $row->line_count ?? 0,
                    $row->qty ?? 0,
                    number_format((float) ($row->total_cost ?? 0), 2, '.', ''),
                ])->all()
            );
        }

        return $this->pdfResponse(
            'Semi-Expendable Physical Count',
            'reports.pdf.table',
            [
                'subtitle' => 'Semi-Expendable Property Summary',
                'filters' => $filters,
                'columns' => ['Office / Department', 'Fund Cluster', 'Transactions', 'Line Count', 'Quantity', 'Total Cost'],
                'rows' => $rows->map(fn ($row) => [
                    $row->office_name ?? '-',
                    $row->fund_cluster_code ?? '-',
                    (string) ($row->transaction_count ?? 0),
                    (string) ($row->line_count ?? 0),
                    number_format((float) ($row->qty ?? 0)),
                    number_format((float) ($row->total_cost ?? 0), 2),
                ])->all(),
            ],
            'semi-expendable-count'
        );
    }

    private function exportRegspi(string $format, Request $request)
    {
        $rows = $this->buildRegspiQuery($request)->get();
        $filters = $this->describeFilters([
            'Office' => Office::whereKey($request->input('office_id'))->value('name'),
            'Classification' => $request->filled('classification') ? strtoupper((string) $request->input('classification')) : null,
            'From' => $request->input('from'),
            'To' => $request->input('to'),
        ]);

        if ($format === 'csv') {
            return $this->csvResponse(
                'regspi-report',
                ['ICS No.', 'Description', 'Property No.', 'Accountable Officer', 'Office', 'Quantity', 'Unit Cost', 'Total Cost', 'Classification', 'Date Issued'],
                $rows->map(fn (RegSPIEntry $entry) => [
                    $entry->ics_no,
                    $entry->description,
                    $entry->property_no ?? '',
                    $entry->employee?->name ?? '',
                    $entry->office?->name ?? '',
                    $entry->quantity_issued,
                    number_format((float) $entry->unit_cost, 2, '.', ''),
                    number_format((float) $entry->total_cost, 2, '.', ''),
                    strtoupper((string) $entry->classification),
                    optional($entry->issue_date)->format('Y-m-d') ?? '',
                ])->all()
            );
        }

        return $this->pdfResponse(
            'RegSPI Masterlist',
            'reports.pdf.table',
            [
                'subtitle' => 'Registry of Semi-Expendable Property Issued',
                'filters' => $filters,
                'columns' => ['ICS No.', 'Description', 'Property No.', 'Officer', 'Office', 'Qty', 'Unit Cost', 'Total Cost', 'Class', 'Date Issued'],
                'rows' => $rows->map(fn (RegSPIEntry $entry) => [
                    $entry->ics_no,
                    $entry->description,
                    $entry->property_no ?? '-',
                    $entry->employee?->name ?? '-',
                    $entry->office?->name ?? '-',
                    (string) $entry->quantity_issued,
                    number_format((float) $entry->unit_cost, 2),
                    number_format((float) $entry->total_cost, 2),
                    strtoupper((string) $entry->classification),
                    optional($entry->issue_date)->format('M d, Y') ?? '-',
                ])->all(),
            ],
            'regspi-report',
            'landscape'
        );
    }

    private function exportLogs(string $format, Request $request)
    {
        $auditLogs = $this->buildAuditLogQuery($request)->get();
        $printLogs = $this->buildPrintLogQuery($request)->get();
        $filters = $this->describeFilters([
            'User' => $this->reportUsers()->firstWhere('id', $request->input('user_id'))?->name,
            'Module' => $request->input('module'),
            'From' => $request->input('from'),
            'To' => $request->input('to'),
        ]);

        if ($format === 'csv') {
            $rows = [];
            foreach ($auditLogs as $log) {
                $eventParts = explode('.', (string) $log->event, 2);
                $rows[] = [
                    'Audit',
                    optional($log->created_at)->format('Y-m-d H:i:s') ?? '',
                    $log->user->name ?? '',
                    $eventParts[0] ?? '',
                    $eventParts[1] ?? ($eventParts[0] ?? ''),
                    ($log->subject_type && $log->subject_id) ? (class_basename($log->subject_type).'#'.$log->subject_id) : '',
                    json_encode($log->context ?? []),
                ];
            }
            foreach ($printLogs as $log) {
                $rows[] = [
                    'Print',
                    optional($log->printed_at)->format('Y-m-d H:i:s') ?? '',
                    $log->printedByUser->name ?? '',
                    class_basename((string) $log->printable_type),
                    $log->template_name,
                    $log->printable_type && $log->printable_id ? (class_basename($log->printable_type).'#'.$log->printable_id) : '',
                    'Version '.$log->version,
                ];
            }

            return $this->csvResponse(
                'audit-print-logs',
                ['Type', 'Date Time', 'User', 'Module', 'Action / Template', 'Record', 'Details'],
                $rows
            );
        }

        return $this->pdfResponse(
            'Audit and Print Logs',
            'reports.pdf.logs',
            [
                'filters' => $filters,
                'auditLogs' => $auditLogs,
                'printLogs' => $printLogs,
            ],
            'audit-print-logs',
            'landscape'
        );
    }

    private function buildAssetCountQuery(Request $request, string $assetType): QueryBuilder
    {
        $query = DB::table('property_transaction_lines as ptl')
            ->join('property_transactions as pt', 'pt.id', '=', 'ptl.property_transaction_id')
            ->leftJoin('offices as o', 'o.id', '=', 'pt.office_id')
            ->leftJoin('fund_clusters as fc', 'fc.id', '=', 'pt.fund_cluster_id')
            ->where('pt.asset_type', $assetType)
            ->whereIn('pt.status', ['approved', 'issued'])
            ->selectRaw('
                pt.office_id,
                o.name as office_name,
                pt.fund_cluster_id,
                fc.code as fund_cluster_code,
                COUNT(DISTINCT pt.id) as transaction_count,
                COUNT(ptl.id) as line_count,
                COALESCE(SUM(ptl.quantity), 0) as qty,
                COALESCE(SUM(ptl.total_cost), 0) as total_cost
            ')
            ->groupBy('pt.office_id', 'o.name', 'pt.fund_cluster_id', 'fc.code')
            ->orderBy('o.name')
            ->orderBy('fc.code');

        if ($request->filled('office_id')) {
            $query->where('pt.office_id', $request->integer('office_id'));
        }
        if ($request->filled('fund_cluster_id')) {
            $query->where('pt.fund_cluster_id', $request->integer('fund_cluster_id'));
        }
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('pt.transaction_date', [$request->date('from'), $request->date('to')]);
        }

        return $query;
    }

    private function buildRegspiQuery(Request $request): Builder
    {
        $query = RegSPIEntry::with(['employee', 'office', 'fundCluster', 'semiExpendableCard', 'propertyTransaction'])
            ->latest('id');

        if ($request->filled('office_id')) {
            $query->where('office_id', $request->integer('office_id'));
        }
        if ($request->filled('classification')) {
            $query->where('classification', $request->input('classification'));
        }
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('issue_date', [$request->date('from'), $request->date('to')]);
        }

        return $query;
    }

    private function buildAuditLogQuery(Request $request): Builder
    {
        $query = AuditLog::query()
            ->with(['user', 'subject'])
            ->latest('id');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }
        if ($request->filled('module')) {
            $query->where('event', 'like', $request->string('module')->toString().'.%');
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->date('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->date('to'));
        }

        return $query;
    }

    private function buildPrintLogQuery(Request $request): Builder
    {
        $query = PrintLog::query()
            ->with(['printedByUser', 'printable'])
            ->latest('id');

        if ($request->filled('user_id')) {
            $query->where('printed_by', $request->integer('user_id'));
        }
        if ($request->filled('module')) {
            $needle = strtolower($request->string('module')->toString());
            $query->where(function (Builder $inner) use ($needle): void {
                $inner->whereRaw('LOWER(template_name) like ?', ['%'.$needle.'%'])
                    ->orWhereRaw('LOWER(printable_type) like ?', ['%'.$needle.'%']);
            });
        }
        if ($request->filled('from')) {
            $query->whereDate('printed_at', '>=', $request->date('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('printed_at', '<=', $request->date('to'));
        }

        return $query;
    }

    /**
     * @return array<int, array{label:string,value:string}>
     */
    private function describeFilters(array $filters): array
    {
        $described = [];
        foreach ($filters as $label => $value) {
            if ($value !== null && $value !== '') {
                $described[] = ['label' => $label, 'value' => (string) $value];
            }
        }

        if ($described === []) {
            $described[] = ['label' => 'Filters', 'value' => 'No filters applied'];
        }

        return $described;
    }

    private function csvResponse(string $baseFileName, array $headers, array $rows): StreamedResponse
    {
        $fileName = $baseFileName.'-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($headers, $rows): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $headers);
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function pdfResponse(string $title, string $view, array $data, string $baseFileName, string $orientation = 'portrait')
    {
        $fileName = $baseFileName.'-'.now()->format('Ymd-His').'.pdf';

        return Pdf::loadView($view, array_merge($data, [
            'title' => $title,
            'generatedAt' => now(),
        ]))
            ->setOption([
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
            ])
            ->setPaper('a4', $orientation)
            ->stream($fileName);
    }

    private function exportQuery(Request $request): array
    {
        return collect($request->query())
            ->reject(fn ($value, $key) => $key === 'page' || $value === null || $value === '')
            ->map(fn ($value) => is_scalar($value) ? (string) $value : $value)
            ->all();
    }

    private function reportOffices(): Collection
    {
        return Office::orderBy('name')->get();
    }

    private function reportFundClusters(): Collection
    {
        return FundCluster::orderBy('code')->get();
    }

    private function reportUsers(): Collection
    {
        return DB::table('users')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
    }
}
