<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
    @page { size: A4 landscape; margin: 12mm; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 9pt; color: #111; }
    .title { font-size: 16pt; font-weight: bold; margin-bottom: 8px; }
    .meta { margin-bottom: 12px; }
    .meta-item { font-size: 9pt; margin-bottom: 2px; }
    .section { margin-top: 14px; }
    .section h2 { font-size: 11pt; margin: 0 0 6px 0; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #333; padding: 5px 4px; vertical-align: top; }
    th { background: #efefef; font-size: 8pt; text-transform: uppercase; }
    td { font-size: 8pt; }
</style>
</head>
<body>
    <div class="title">{{ $title }}</div>
    <div class="meta">
        @foreach($filters as $filter)
        <div class="meta-item"><strong>{{ $filter['label'] }}:</strong> {{ $filter['value'] }}</div>
        @endforeach
        <div class="meta-item"><strong>Generated:</strong> {{ $generatedAt->format('F d, Y h:i A') }}</div>
    </div>

    <div class="section">
        <h2>Audit Logs</h2>
        <table>
            <thead>
                <tr>
                    <th>Date & Time</th>
                    <th>User</th>
                    <th>Event</th>
                    <th>Record</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                @forelse($auditLogs as $log)
                <tr>
                    <td>{{ $log->created_at?->format('M d, Y h:i A') }}</td>
                    <td>{{ $log->user->name ?? '-' }}</td>
                    <td>{{ $log->event }}</td>
                    <td>{{ ($log->subject_type && $log->subject_id) ? class_basename($log->subject_type).'#'.$log->subject_id : '-' }}</td>
                    <td>{{ json_encode($log->context ?? []) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">No audit logs found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Print Logs</h2>
        <table>
            <thead>
                <tr>
                    <th>Date & Time</th>
                    <th>User</th>
                    <th>Template</th>
                    <th>Printable</th>
                    <th>Version</th>
                </tr>
            </thead>
            <tbody>
                @forelse($printLogs as $log)
                <tr>
                    <td>{{ $log->printed_at?->format('M d, Y h:i A') }}</td>
                    <td>{{ $log->printedByUser->name ?? '-' }}</td>
                    <td>{{ $log->template_name }}</td>
                    <td>{{ ($log->printable_type && $log->printable_id) ? class_basename($log->printable_type).'#'.$log->printable_id : '-' }}</td>
                    <td>{{ $log->version }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">No print logs found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
