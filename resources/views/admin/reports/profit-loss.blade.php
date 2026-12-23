@extends('layouts.app')

@section('title', 'Profit & Loss Report')

@section('body')

    <div class="container-fluid">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Profit & Loss Report</h4>

            <div>
                <a href="{{ route('admin.reports.profit-loss.export', request()->query()) }}"
                   class="btn btn-success me-2">
                    <i class="bx bx-download"></i> Export CSV
                </a>

                <a href="{{ route('admin.reports.profit-loss.print', request()->query()) }}"
                   target="_blank"
                   class="btn btn-info">
                    <i class="bx bx-printer"></i> Print Report
                </a>
            </div>
        </div>

        {{-- Date Filter --}}
        <div class="card mb-4">
            <div class="card-body">

                <form method="GET" action="{{ route('admin.reports.profit-loss') }}">
                    <div class="row align-items-end">

                        <div class="col-md-4 mb-3">
                            <label>From Date</label>
                            <input type="date"
                                   name="from_date"
                                   class="form-control"
                                   value="{{ $fromDate }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>To Date</label>
                            <input type="date"
                                   name="to_date"
                                   class="form-control"
                                   value="{{ $toDate }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-filter-alt"></i> Filter
                            </button>

                            <a href="{{ route('admin.reports.profit-loss') }}"
                               class="btn btn-secondary">
                                Reset
                            </a>
                        </div>

                    </div>
                </form>

            </div>
        </div>

        {{-- Financial Summary --}}
        <div class="row">

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="text-muted">Total Revenue</h6>
                        <h3 class="text-success">
                            ৳{{ number_format($totalRevenue, 2) }}
                        </h3>
                        <small>Delivered Orders Only</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="text-muted">Total Expenses</h6>
                        <h3 class="text-danger">
                            ৳{{ number_format($totalExpenses, 2) }}
                        </h3>
                        <small>Recorded Expenses</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="text-muted">Net {{ $profitStatus }}</h6>

                        <h3 class="{{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}">
                            ৳{{ number_format(abs($netProfit), 2) }}
                        </h3>

                        <span class="badge {{ $netProfit >= 0 ? 'bg-success' : 'bg-danger' }}">
                            {{ $profitStatus }}
                        </span>
                    </div>
                </div>
            </div>

        </div>

        {{-- Category-wise Expense Summary --}}
        <div class="row mt-4">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">
                            Category-wise Expense Summary
                        </h4>

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped">

                                <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Expense Category</th>
                                    <th class="text-end">Total Amount</th>
                                </tr>
                                </thead>

                                <tbody>

                                @forelse($categoryExpenses as $index => $expense)

                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $expense->category }}</td>
                                        <td class="text-end">
                                            ৳{{ number_format($expense->total_amount, 2) }}
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="3" class="text-center">
                                            No expense records found.
                                        </td>
                                    </tr>

                                @endforelse

                                </tbody>

                                <tfoot>
                                <tr>
                                    <th colspan="2" class="text-end">
                                        Total Expenses
                                    </th>
                                    <th class="text-end">
                                        ৳{{ number_format($totalExpenses, 2) }}
                                    </th>
                                </tr>
                                </tfoot>

                            </table>

                        </div>

                    </div>
                </div>

            </div>
        </div>

        {{-- Profit & Loss Calculation --}}
        <div class="card mt-4">
            <div class="card-body">

                <h4 class="card-title mb-4">Profit & Loss Calculation</h4>

                <table class="table">

                    <tr>
                        <td>Total Revenue</td>
                        <td class="text-end">
                            ৳{{ number_format($totalRevenue, 2) }}
                        </td>
                    </tr>

                    <tr>
                        <td>Total Expenses</td>
                        <td class="text-end">
                            ৳{{ number_format($totalExpenses, 2) }}
                        </td>
                    </tr>

                    <tr>
                        <th>Net {{ $profitStatus }}</th>
                        <th class="text-end {{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}">
                            ৳{{ number_format(abs($netProfit), 2) }}
                        </th>
                    </tr>

                </table>

            </div>
        </div>

    </div>

@endsection
