<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Report - {{ $title ?? 'Office System Report' }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.4;
            color: #333;
            background: white;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px double #333;
            padding-bottom: 10px;
        }

        .header h1 {
            font-size: 24pt;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 12pt;
            color: #666;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 10pt;
        }

        .report-table th {
            background: #f8f9fa;
            border: 1px solid #333;
            padding: 8px 4px;
            text-align: left;
            font-weight: bold;
        }

        .report-table td {
            border: 1px solid #333;
            padding: 6px 4px;
            word-wrap: break-word;
        }

        .report-table tr:nth-child(even) {
            background: #f9f9f9;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9pt;
            color: #666;
            border-top: 2px solid #333;
            padding-top: 10px;
        }

        .total-row {
            font-weight: bold;
            background: #e8f4f8 !important;
        }

        /* Print Styles */
        @page {
            size: A4;
            margin: 0.1in;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
                margin: 0 !important;
                padding: 0.1in !important;
            }

            .no-print {
                display: none !important;
            }

            .report-table {
                font-size: 9pt;
                page-break-inside: avoid;
            }

            .report-table th, .report-table td {
                padding: 4px 2px;
                font-size: 8pt;
            }

            h1 {
                font-size: 20pt !important;
            }

            .page-break {
                page-break-before: always;
            }

            /* Ensure table fits page */
            .report-table {
                width: 100% !important;
                table-layout: fixed;
            }

            .report-table td {
                word-break: break-word;
            }
        }

        /* Screen styles */
        .print-button {
            background: #10b981;
            color: white;
            border: none;
            padding: 12px 24px;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            margin: 20px 0;
        }

        .print-button:hover {
            background: #059669;
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="printReport()" class="print-button">
            🖨️ Print Report
        </button>
    </div>

    <div class="print-content">
        <div class="header">
            <h1>{{ $title ?? 'Office System Report' }}</h1>
            <p>Generated on {{ now()->format('F d, Y \\a\\t g:i A') }}</p>
            @if(isset($subtitle))
                <p>{{ $subtitle }}</p>
            @endif
        </div>

        @if(isset($records) && count($records) > 0)
            <table class="report-table">
                <thead>
                    <tr>
                        @foreach($columns ?? [] as $col)
                            <th>{{ $col }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $record)
                        <tr>
                            @foreach($columns ?? [] as $key)
                                <td>{{ data_get($record, $key, '-') }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="text-align: center; font-style: italic; color: #666;">No data available for this report.</p>
        @endif

        <div class="footer">
            <p>Page {{ $page ?? 1 }} | Office System | Confidential</p>
        </div>
    </div>

    <script>
        function printReport() {
            window.print();
        }

        // Auto-print option (uncomment if needed)
        // window.onload = function() { printReport(); };
    </script>
</body>
</html>

