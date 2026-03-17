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

    {{-- Category Header (IT EQUIPMENT) --}}
    <div class="category-header">IT EQUIPMENT</div>

    {{-- Main Data Table --}}
    <table>
        <thead>
            <tr style="background: #1a2c5b;">
                <th rowspan="2" style="width: 5%;">OFFICE</th>
                <th rowspan="2" style="width: 5%;">Date</th>
                <th rowspan="2" style="width: 6%;">RCS No./PAOP</th>
                <th rowspan="2" style="width: 7%;">Semi Expendable Property No.</th>
                <th rowspan="2" style="width: 14%;">Item Description</th>
                
                {{-- REFERENCE Column Group --}}
                <th colspan="2" class="reference-header" style="width: 4%;">REFERENCE</th>
                
                {{-- ISSUED Column Group --}}
                <th colspan="4" class="issued-header" style="width: 12%;">ISSUED</th>
                
                {{-- RETURNED Column Group --}}
                <th colspan="4" class="returned-header" style="width: 12%;">RETURNED</th>
                
                {{-- RE-ISSUED Column Group --}}
                <th colspan="4" class="reissued-header" style="width: 12%;">RE-ISSUED</th>
                
                {{-- DISPOSED Column Group --}}
                <th colspan="4" class="disposed-header" style="width: 12%;">DISPOSED</th>
                
                {{-- BALANCE Column Group --}}
                <th colspan="3" class="balance-header" style="width: 11%;">BALANCE</th>
            </tr>
            <tr style="background: #1a2c5b;">
                {{-- REFERENCE subheaders --}}
                <th style="width: 2%;">Q</th>
                <th style="width: 2%;">Q</th>
                
                {{-- ISSUED subheaders --}}
                <th style="width: 3%;">Officer/Officer</th>
                <th style="width: 2%;">Q</th>
                <th style="width: 2%;">Q</th>
                <th style="width: 2%;">Unit</th>
                
                {{-- RETURNED subheaders --}}
                <th style="width: 3%;">Officer/Officer</th>
                <th style="width: 2%;">Q</th>
                <th style="width: 2%;">Q</th>
                <th style="width: 2%;">Unit</th>
                
                {{-- RE-ISSUED subheaders --}}
                <th style="width: 3%;">Officer/Officer</th>
                <th style="width: 2%;">Q</th>
                <th style="width: 2%;">Q</th>
                <th style="width: 2%;">Unit</th>
                
                {{-- DISPOSED subheaders --}}
                <th style="width: 3%;">Officer/Officer</th>
                <th style="width: 2%;">Q</th>
                <th style="width: 2%;">Q</th>
                <th style="width: 2%;">Unit</th>
                
                {{-- BALANCE subheaders --}}
                <th style="width: 3.5%;">Unit Cost</th>
                <th style="width: 3.5%;">Total Cost</th>
                <th style="width: 4%;">Remarks</th>
            </tr>
        </thead>
        <tbody>
            @php($remainingRows = max(15 - $issuance->lines->count(), 0))
            @foreach($issuance->lines as $line)
            <tr class="data-row">
                {{-- OFFICE --}}
                <td class="center">{{ $issuance->office->code ?? '' }}</td>
                
                {{-- Date --}}
                <td class="center">{{ $issuance->transaction_date ? \Carbon\Carbon::parse($issuance->transaction_date)->format('m/d/y') : '' }}</td>
                
                {{-- RCS No./PAOP --}}
                <td class="center">{{ $documentControlNo ?? $issuance->control_no }}</td>
                
                {{-- Semi Expendable Property No. --}}
                <td class="center">{{ $line->property_no ?? '' }}</td>
                
                {{-- Item Description --}}
                <td>{{ $line->description }}</td>
                
                {{-- REFERENCE --}}
                <td class="center">{{ $line->quantity ?? '' }}</td>
                <td class="numeric">{{ number_format($line->unit_cost, 2) }}</td>
                
                {{-- ISSUED --}}
                <td class="center"></td>
                <td class="center">{{ $line->quantity ?? '' }}</td>
                <td class="numeric">{{ number_format($line->unit_cost, 2) }}</td>
                <td class="center">{{ $line->unit ?? '' }}</td>
                
                {{-- RETURNED --}}
                <td class="center"></td>
                <td class="center"></td>
                <td class="numeric"></td>
                <td class="center"></td>
                
                {{-- RE-ISSUED --}}
                <td class="center"></td>
                <td class="center"></td>
                <td class="numeric"></td>
                <td class="center"></td>
                
                {{-- DISPOSED --}}
                <td class="center"></td>
                <td class="center"></td>
                <td class="numeric"></td>
                <td class="center"></td>
                
                {{-- BALANCE --}}
                <td class="numeric">{{ number_format($line->unit_cost, 2) }}</td>
                <td class="numeric">{{ number_format($line->total_cost, 2) }}</td>
                <td>{{ $line->remarks ?? '' }}</td>
            </tr>
            @endforeach
            
            {{-- Empty rows --}}
            @for($i = 0; $i < $remainingRows; $i++)
            <tr class="data-row">
                <td>&nbsp;</td><td></td><td></td><td></td><td></td>
                <td></td><td></td>
                <td></td><td></td><td></td><td></td>
                <td></td><td></td><td></td><td></td>
                <td></td><td></td><td></td><td></td>
                <td></td><td></td><td></td>
                <td></td><td></td><td></td>
            </tr>
            @endfor
            
            {{-- Total Row --}}
            <tr style="font-weight: bold;">
                <td colspan="6" style="text-align: right; background-color: #ffffcc;">TOTAL</td>
                <td class="numeric" style="background-color: #ffffcc;">{{ number_format($issuance->lines->sum('unit_cost'), 2) }}</td>
                <td colspan="4"></td>
                <td colspan="4"></td>
                <td colspan="4"></td>
                <td colspan="4"></td>
                <td class="numeric" style="background-color: #ffffcc;">{{ number_format($issuance->lines->sum('unit_cost'), 2) }}</td>
                <td class="numeric" style="background-color: #ffffcc;">{{ number_format($issuance->lines->sum('total_cost'), 2) }}</td>
                <td>&nbsp;</td>
            </tr>
        </tbody>
    </table>

    {{-- Signature Section --}}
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
    </div>

</body>
</html>
