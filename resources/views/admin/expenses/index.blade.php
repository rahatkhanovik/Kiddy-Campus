@extends('layouts.app')

@section('title', 'Expense Management')

@section('body')

    <div class="container-fluid">

        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        {{-- Page Header --}}
                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <div>
                                <h4 class="card-title mb-1">
                                    Expense Management
                                </h4>

                                <p class="text-muted mb-0">
                                    Manage all business expenses.
                                </p>
                            </div>

                            <div>
                                {{-- Export CSV Button --}}
                                <a href="{{ route('admin.expenses.export', request()->query()) }}"
                                   class="btn btn-success me-2">

                                    <i class="bx bx-download"></i>
                                    Export CSV

                                </a>

                                {{-- Print Report Button --}}
                                <a href="{{ route('admin.expenses.print', request()->query()) }}"
                                   target="_blank"
                                   class="btn btn-info me-2">

                                    <i class="bx bx-printer"></i>
                                    Print Report

                                </a>

                                {{-- Add Expense Button --}}
                                <a href="{{ route('admin.expenses.create') }}"
                                   class="btn btn-primary">

                                    <i class="bx bx-plus"></i>
                                    Add New Expense

                                </a>
                            </div>

                        </div>

                        {{-- Success Message --}}
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">

                                {{ session('success') }}

                                <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="alert">
                                </button>

                            </div>
                        @endif

                        {{-- Validation Errors --}}
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Total Expense --}}
                        <div class="row mb-4">

                            <div class="col-md-4">

                                <div class="card bg-light">
                                    <div class="card-body">

                                        <h6 class="text-muted">
                                            Total Expenses
                                        </h6>

                                        <h3 class="text-danger mb-0">
                                            ৳{{ number_format($totalExpenses, 2) }}
                                        </h3>

                                    </div>
                                </div>

                            </div>

                        </div>

                        {{-- Date Filter --}}
                        <div class="card border mb-4">

                            <div class="card-body">

                                <h5 class="card-title mb-3">
                                    <i class="bx bx-filter-alt"></i>
                                    Filter Expenses
                                </h5>

                                <form action="{{ route('admin.expenses.index') }}"
                                      method="GET">

                                    <div class="row align-items-end">

                                        <div class="col-md-4 mb-3">

                                            <label class="form-label">
                                                From Date
                                            </label>

                                            <input type="date"
                                                   name="from_date"
                                                   class="form-control"
                                                   value="{{ $fromDate }}">

                                        </div>

                                        <div class="col-md-4 mb-3">

                                            <label class="form-label">
                                                To Date
                                            </label>

                                            <input type="date"
                                                   name="to_date"
                                                   class="form-control"
                                                   value="{{ $toDate }}">

                                        </div>

                                        <div class="col-md-4 mb-3">

                                            <button type="submit"
                                                    class="btn btn-primary">

                                                <i class="bx bx-filter-alt"></i>
                                                Apply Filter

                                            </button>

                                            <a href="{{ route('admin.expenses.index') }}"
                                               class="btn btn-secondary">

                                                <i class="bx bx-reset"></i>
                                                Reset

                                            </a>

                                        </div>

                                    </div>

                                </form>

                            </div>

                        </div>

                        {{-- Category-wise Expense Summary --}}
                        <div class="card border mb-4">

                            <div class="card-body">

                                <h5 class="card-title mb-3">
                                    <i class="bx bx-pie-chart-alt-2"></i>
                                    Category-wise Expense Summary
                                </h5>

                                <div class="table-responsive">

                                    <table class="table table-bordered table-striped mb-0">

                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Expense Category</th>
                                            <th>Total Amount</th>
                                        </tr>
                                        </thead>

                                        <tbody>

                                        @forelse($categoryExpenses as $category)

                                            <tr>

                                                <td>
                                                    {{ $loop->iteration }}
                                                </td>

                                                <td>
                                                    <span class="badge bg-info">
                                                        {{ $category->category }}
                                                    </span>
                                                </td>

                                                <td>
                                                    <strong class="text-danger">
                                                        ৳{{ number_format($category->total_amount, 2) }}
                                                    </strong>
                                                </td>

                                            </tr>

                                        @empty

                                            <tr>
                                                <td colspan="3"
                                                    class="text-center py-3">

                                                    No expense data available.

                                                </td>
                                            </tr>

                                        @endforelse

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </div>

                        {{-- Expense Table --}}
                        <div class="card border">

                            <div class="card-body">

                                <h5 class="card-title mb-3">
                                    All Expenses
                                </h5>

                                <div class="table-responsive">

                                    <table class="table table-bordered table-striped">

                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Expense Title</th>
                                            <th>Category</th>
                                            <th>Amount</th>
                                            <th>Expense Date</th>
                                            <th>Description</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>

                                        <tbody>

                                        @forelse($expenses as $expense)

                                            <tr>

                                                <td>
                                                    {{ $expenses->firstItem() + $loop->index }}
                                                </td>

                                                <td>
                                                    {{ $expense->expense_title }}
                                                </td>

                                                <td>
                                                    <span class="badge bg-info">
                                                        {{ $expense->category }}
                                                    </span>
                                                </td>

                                                <td>
                                                    <strong class="text-danger">
                                                        ৳{{ number_format($expense->amount, 2) }}
                                                    </strong>
                                                </td>

                                                <td>
                                                    {{ $expense->expense_date->format('d M, Y') }}
                                                </td>

                                                <td>
                                                    {{ $expense->description ?? 'N/A' }}
                                                </td>

                                                <td>

                                                    <a href="{{ route('admin.expenses.edit', $expense->id) }}"
                                                       class="btn btn-sm btn-warning">

                                                        <i class="bx bx-edit"></i>

                                                    </a>

                                                    <form action="{{ route('admin.expenses.destroy', $expense->id) }}"
                                                          method="POST"
                                                          class="d-inline"
                                                          onsubmit="return confirm('Are you sure you want to delete this expense?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="btn btn-sm btn-danger">

                                                            <i class="bx bx-trash"></i>

                                                        </button>

                                                    </form>

                                                </td>

                                            </tr>

                                        @empty

                                            <tr>
                                                <td colspan="7"
                                                    class="text-center py-4">

                                                    No expenses found.

                                                </td>
                                            </tr>

                                        @endforelse

                                        </tbody>

                                    </table>

                                </div>

                                {{-- Pagination --}}
                                <div class="mt-3">

                                    {{ $expenses->links() }}

                                </div>

                            </div>

                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection
