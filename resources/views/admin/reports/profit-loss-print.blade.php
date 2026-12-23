<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Kiddy Campus | Profit & Loss Report</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            margin: 30px;
            font-size: 14px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
            color: #222;
        }

        .header p {
            margin: 5px 0;
            color: #666;
        }

        .report-title {
            text-align: center;
            margin: 25px 0;
            font-size: 22px;
            font-weight: bold;
        }

        .report-info {
            margin-bottom: 25px;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .summary td {
            border: 1px solid #ddd;
            padding: 15px;
            width: 33.33%;
            text-align: center;
        }

        .summary h3 {
            margin: 0 0 10px;
            font-size: 14px;
            color: #666;
        }

        .summary h2 {
            margin: 0;
            font-size: 22px;
        }

        .revenue {
            color: #198754;
        }

        .expense {
            color: #dc3545;
        }

        .profit {
            color: {{ $netProfit >= 0 ? '#198754' : '#dc3545' }};
        }

        .section-title {
            font-size: 18px;
            margin: 25px 0 12px;
        }

        table.details {
            width: 100%;
            border-collapse: collapse;
        }

        table.details th,
        table.details td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        table.details th {
            background: #f2f2f2;
            text-align: left;
        }

        .text-end {
            text-align: right;
        }

        .total-row {
            font-weight: bold;
            background: #f5f5f5;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }

        .print-button {
            text-align: center;
            margin-bottom: 25px;
        }

        .print-button button {
            background: #0d6efd;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 14px;
        }

        @media print {
            body {
                margin: 15px;
            }

            .print-button {
                display: none;
            }
        }
    </style>
</head>

<body>

{{-- Print Button --}}
<div class="print-button">
    <button onclick="window.print()">
        Print / Save as PDF
    </button>
</div>

{{-- Header --}}
<div class="header">
    <h1>KIDDY CAMPUS</h1>
    <p>Children's Clothing, Toys & Accessories</p>
    <p>Profit & Loss Financial Report</p>
</div>

{{-- Report Title --}}
<div class="report-title">
    PROFIT & LOSS REPORT
</div>

{{-- Report Information --}}
<div class="report-info">
    <strong>Report Period:</strong>

    @if($fromDate && $toDate)
        {{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }}
        -
        {{ \Carbon\Carbon::parse($toDate)->format('d M Y') }}
    @elseif($fromDate)
        From {{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }}
    @elseif($toDate)
        Until {{ \Carbon\Carbon::parse($toDate)->format('d M Y') }}
    @else
        All Time
    @endif

    <br>

    <strong>Generated Date:</strong>
    {{ now()->format('d M Y, h:i A') }}
</div>

{{-- Financial Summary --}}
<table class="summary">
    <tr>
        <td>
            <h3>Total Revenue</h3>
            <h2 class="revenue">
                ৳{{ number_format($totalRevenue, 2) }}
            </h2>
        </td>

        <td>
            <h3>Total Expenses</h3>
            <h2 class="expense">
                ৳{{ number_format($totalExpenses, 2) }}
            </h2>
        </td>

        <td>
            <h3>Net {{ $profitStatus }}</h3>
            <h2 class="profit">
                ৳{{ number_format(abs($netProfit), 2) }}
            </h2>
        </td>
    </tr>
</table>

{{-- Category-wise Expense Details --}}
<h3 class="section-title">
    Category-wise Expense Summary
</h3>

<table class="details">

    <thead>
    <tr>
        <th style="width: 10%;">SL</th>
        <th>Expense Category</th>
        <th class="text-end">Total Amount</th>
    </tr>
    </thead>

    <tbody>

    @forelse($categoryExpenses as $index => $expense)

        <tr>
            <td>{{ $index + 1 }}</td>

            <td>
                {{ $expense->category }}
            </td>

            <td class="text-end">
                ৳{{ number_format($expense->total_amount, 2) }}
            </td>
        </tr>

    @empty

        <tr>
            <td colspan="3" style="text-align: center;">
                No expense records found.
            </td>
        </tr>

    @endforelse

    </tbody>

    <tfoot>
    <tr class="total-row">
        <td colspan="2" class="text-end">
            Total Expenses
        </td>

        <td class="text-end">
            ৳{{ number_format($totalExpenses, 2) }}
        </td>
    </tr>
    </tfoot>

</table>

{{-- Profit & Loss Calculation --}}
<h3 class="section-title">
    Profit & Loss Calculation
</h3>

<table class="details">

    <tr>
        <td>Total Revenue</td>

        <td class="text-end revenue">
            ৳{{ number_format($totalRevenue, 2) }}
        </td>
    </tr>

    <tr>
        <td>Total Expenses</td>

        <td class="text-end expense">
            ৳{{ number_format($totalExpenses, 2) }}
        </td>
    </tr>

    <tr class="total-row">
        <td>Net {{ $profitStatus }}</td>

        <td class="text-end profit">
            ৳{{ number_format(abs($netProfit), 2) }}
        </td>
    </tr>

</table>

{{-- Footer --}}
<div class="footer">
    <p>This report is generated automatically by Kiddy Campus Admin Panel.</p>
    <p>Thank you.</p>
</div>

</body>
</html>
