<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Expense Report | Kiddy Campus</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            margin: 30px;
            font-size: 13px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h2 {
            margin-bottom: 5px;
        }

        .header p {
            color: #666;
            margin: 5px 0;
        }

        .report-info {
            margin-bottom: 20px;
            line-height: 1.8;
        }

        .summary-box {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 25px;
            width: 250px;
        }

        .summary-box h4 {
            margin: 0 0 10px;
            color: #666;
        }

        .summary-box h2 {
            margin: 0;
            color: #dc3545;
        }

        h3 {
            margin-top: 25px;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 9px;
            text-align: left;
        }

        th {
            background: #f2f2f2;
        }

        .amount {
            text-align: right;
            font-weight: bold;
        }

        .total-row {
            background: #f8f8f8;
            font-weight: bold;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            color: #777;
            font-size: 11px;
        }

        .no-print {
            margin-bottom: 20px;
            text-align: right;
        }

        .print-btn {
            background: #198754;
            color: white;
            border: none;
            padding: 10px 18px;
            cursor: pointer;
            border-radius: 4px;
        }

        @media print {
            body {
                margin: 15px;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

{{-- Print Button --}}
<div class="no-print">
    <button onclick="window.print()" class="print-btn">
        Print / Save as PDF
    </button>
</div>

{{-- Report Header --}}
<div class="header">

    <h2>KIDDY CAMPUS</h2>

    <h3>Expense Report</h3>

    <p>Business Expense Management Report</p>

</div>

{{-- Report Information --}}
<div class="report-info">

    <strong>Report Period:</strong>

    {{ $fromDate ? \Carbon\Carbon::parse($fromDate)->format('d M, Y') : 'All Dates' }}

    to

    {{ $toDate ? \Carbon\Carbon::parse($toDate)->format('d M, Y') : 'Present' }}

    <br>

    <strong>Generated Date:</strong>
    {{ now()->format('d M, Y h:i A') }}

    <br>

    <strong>Total Expense Records:</strong>
    {{ $expenses->count() }}

</div>

{{-- Total Expense --}}
<div class="summary-box">

    <h4>Total Expenses</h4>

    <h2>
        ৳{{ number_format($totalExpenses, 2) }}
    </h2>

</div>

{{-- Category Summary --}}
<h3>Category-wise Expense Summary</h3>

<table>

    <thead>
    <tr>
        <th>#</th>
        <th>Expense Category</th>
        <th class="amount">Total Amount</th>
    </tr>
    </thead>

    <tbody>

    @forelse($categoryExpenses as $category)

        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>{{ $category->category }}</td>

            <td class="amount">
                ৳{{ number_format($category->total_amount, 2) }}
            </td>
        </tr>

    @empty

        <tr>
            <td colspan="3" style="text-align:center;">
                No expense data available.
            </td>
        </tr>

    @endforelse

    </tbody>

</table>

{{-- All Expenses --}}
<h3>Expense Details</h3>

<table>

    <thead>
    <tr>
        <th>#</th>
        <th>Expense Title</th>
        <th>Category</th>
        <th>Expense Date</th>
        <th>Description</th>
        <th class="amount">Amount</th>
    </tr>
    </thead>

    <tbody>

    @forelse($expenses as $expense)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $expense->expense_title }}</td>

            <td>{{ $expense->category }}</td>

            <td>
                {{ $expense->expense_date->format('d M, Y') }}
            </td>

            <td>
                {{ $expense->description ?? 'N/A' }}
            </td>

            <td class="amount">
                ৳{{ number_format($expense->amount, 2) }}
            </td>

        </tr>

    @empty

        <tr>
            <td colspan="6" style="text-align:center;">
                No expenses found.
            </td>
        </tr>

    @endforelse

    </tbody>

    <tfoot>

    <tr class="total-row">

        <td colspan="5" class="amount">
            Grand Total
        </td>

        <td class="amount">
            ৳{{ number_format($totalExpenses, 2) }}
        </td>

    </tr>

    </tfoot>

</table>

{{-- Footer --}}
<div class="footer">

    <p>
        This is a computer-generated expense report.
    </p>

    <p>
        Kiddy Campus | Expense Management
    </p>

</div>

</body>
</html>
