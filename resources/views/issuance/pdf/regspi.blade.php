<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        @page { size: A4 landscape; margin: 0; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 7.5pt; color: #000; background: #fff; margin: 0; padding: 10mm 12mm !important; line-height: 1.2; }

        /* Header Styles */
        .header-wrapper { width: 100%; margin-bottom: 8px; }
        .header-logo-section { display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px; }
        .header-logo { width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; }
        .header-logo img { max-width: 100%; max-height: 100%; }
        .header-center { text-align: center; flex: 1; padding: 0 20px; }
        .header-title { font-size: 13pt; font-weight: bold; letter-spacing: 1px; }
        .header-subtitle { font-size: 8pt; font-weight: normal; margin-top: 2px; }
        .header-right { text-align: right; width: 150px; font-size: 8pt; }
        .header-right-field { margin-bottom: 3px; }
        .header-right-label { font-weight: bold; }
        .header-right-value { border-bottom: 1px solid #000; }

        /* Province Section */
        .province-section { text-align: left; font-weight: bold; font-size: 8pt; margin-bottom: 4px; }

        /* Category Section */
        .category-header { background-color: #a8d08d; color: #000; font-weight: bold; text-align: center; padding: 3px; margin: 4px 0; font-size: 8pt; }

        /* Main Table Styles */
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 2px 3px; font-size: 7pt; vertical-align: middle; height: auto; }
        th { font-weight: bold; text-align: center; background: #4472c4; color: white; line-height: 1.2; }
        
        .column-group-header { background-color: #4472c4; color: white; font-weight: bold; text-align: center; }
        td.center { text-align: center; }
        td.numeric { text-align: right; padding-right: 4px; }
        .data-row td { height: auto; }

        /* Signature Section */
        .sig-section { margin-top: 10px; }
        .sig-row { display: flex; justify-content: space-between; gap: 40px; }
        .sig-block { flex: 1; }
        .sig-title { font-weight: bold; font-size: 8pt; margin-bottom: 28px; }
        .sig-line { border-top: 1px solid #000; width: 100%; margin-bottom: 2px; }
        .sig-name-label { font-size: 7pt; text-align: center; }

        /* Utility Classes */
        .reference-header { background-color: #a8a8a8; color: white; }
        .issued-header { background-color: #4472c4; color: white; }
        .returned-header { background-color: #4472c4; color: white; }
        .reissued-header { background-color: #4472c4; color: white; }
        .disposed-header { background-color: #4472c4; color: white; }
        .balance-header { background-color: #4472c4; color: white; }

        .note-row { font-style: italic; text-align: center; }
    </style>
</head>
<body>

    {{-- Header Section --}}
    <div class="header-wrapper">
        <div class="header-logo-section">
            <div class="header-logo">
                <svg width="60" height="60" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="50" cy="50" r="48" fill="none" stroke="#1a2c5b" stroke-width="2"/>
                    <text x="50" y="50" text-anchor="middle" dy=".3em" font-weight="bold" font-size="24" fill="#1a2c5b">PGO</text>
                </svg>
            </div>
            <div class="header-center">
                <div class="header-title">REGISTRY OF SEMI-EXPENDABLE PROPERTY ISSUED</div>
                <div class="header-subtitle">RegSPI - COA Appendix 73</div>
            </div>
            <div class="header-right">
                <div class="header-right-field">
                    <span class="header-right-label">RegSPI No.:</span>
                    <div class="header-right-value" style="height: 12px; margin-top: 2px;">&nbsp;</div>
                </div>
                <div class="header-right-field">
                    <span class="header-right-label">Date:</span>
                    <div class="header-right-value" style="height: 12px; margin-top: 2px;">&nbsp;</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Province Section --}}
    <div class="province-section">
        PROVINCE OF SURIGAO DEL NORTE
    </div>

<table>
    <thead>
        <tr>
            <th style="width:8%">Date</th>
            <th style="width:12%">ICS No.</th>
            <th style="width:22%">Item Description</th>
            <th style="width:10%">Estimated<br>Useful Life</th>
            <th style="width:7%">Qty<br>Issued</th>
            <th style="width:7%">Unit</th>
            <th style="width:9%">Unit Cost</th>
            <th style="width:9%">Total Cost</th>
            <th style="width:10%">Classification<br>(SPLV/SPHV)</th>
            <th style="width:6%">Remarks</th>
        </tr>
    </thead>
    <tbody>
        @php($rows = $regspiEntries ?? collect())
        @php($remainingRows = max(5 - $rows->count(), 0))
        @foreach($rows as $line)
        <tr class="data-row">
            <td class="center">{{ $line['date'] ? \Carbon\Carbon::parse($line['date'])->format('m/d/Y') : '' }}</td>
            <td class="center">{{ $line['reference_no'] ?? '' }}</td>
            <td>{{ $line['description'] ?? '' }}</td>
            <td class="center">{{ $line['estimated_useful_life'] ?? '' }}</td>
            <td class="center">{{ number_format((float) ($line['quantity'] ?? 0)) }}</td>
            <td class="center">{{ $line['unit'] ?? '' }}</td>
            <td class="numeric">{{ number_format((float) ($line['unit_cost'] ?? 0), 2) }}</td>
            <td class="numeric">{{ number_format((float) ($line['total_cost'] ?? 0), 2) }}</td>
            <td class="center">{{ $line['classification'] ?? '' }}</td>
            <td>{{ $line['remarks'] ?? '' }}</td>
        </tr>
        @endforeach
        @for($i = 0; $i < $remainingRows; $i++)
        <tr class="data-row">
            <td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
        </tr>
        @endfor
        <tr>
            <td colspan="10" class="center" style="font-style:italic;">------nothing follows-----</td>
        </tr>
    </tbody>
</table>

<table>
    <tr>
        <td style="width:66%; border:none;"></td>
        <td style="width:17%; border:1px solid #000; text-align:right; font-weight:bold; padding:3px 6px;">Total:</td>
        <td style="width:17%; border:1px solid #000; text-align:right; font-weight:bold; padding:3px 6px;">{{ number_format($issuance->lines->sum('total_cost'), 2) }}</td>
    </tr>
</table>

<div class="sig-section">
    <div class="sig-row">
        <div class="sig-block">
            <div class="sig-title">Certified Correct:</div>
            <div class="sig-line"></div>
            <div class="sig-name-label">Signature over Printed Name of<br>Supply and/or Property Custodian</div>
        </div>
        <div class="sig-block">
            <div class="sig-title">Approved by:</div>
            <div class="sig-line"></div>
            <div class="sig-name-label">Signature over Printed Name of Head of<br>Agency/Entity or Authorized Representative</div>
        </div>
    </div>

</body>
</html>
