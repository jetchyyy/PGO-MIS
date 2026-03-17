<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
    @page { size: A4 portrait; margin: 12mm; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 10pt; color: #111; }
    .title { font-size: 16pt; font-weight: bold; margin-bottom: 4px; }
    .subtitle { font-size: 10pt; color: #444; margin-bottom: 10px; }
    .meta { margin-bottom: 12px; }
    .meta-item { font-size: 9pt; margin-bottom: 2px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #333; padding: 6px 5px; vertical-align: top; }
    th { background: #efefef; font-size: 8pt; text-transform: uppercase; }
    td { font-size: 8.5pt; }
    .footer { margin-top: 12px; font-size: 8pt; color: #666; text-align: right; }
</style>
</head>
<body>
    <div class="title">{{ $title }}</div>
    @if(!empty($subtitle))
    <div class="subtitle">{{ $subtitle }}</div>
    @endif

    <div class="meta">
        @foreach($filters as $filter)
        <div class="meta-item"><strong>{{ $filter['label'] }}:</strong> {{ $filter['value'] }}</div>
        @endforeach
        <div class="meta-item"><strong>Generated:</strong> {{ $generatedAt->format('F d, Y h:i A') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                @foreach($columns as $column)
                <th>{{ $column }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
            <tr>
                @foreach($row as $value)
                <td>{{ $value }}</td>
                @endforeach
            </tr>
            @empty
            <tr>
                <td colspan="{{ count($columns) }}">No records found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">PGSO Property Management System</div>
</body>
</html>
