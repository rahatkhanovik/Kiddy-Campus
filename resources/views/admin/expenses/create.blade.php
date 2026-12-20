@extends('layouts.app')

@section('title', 'Add New Expense')

@section('body')

    <div class="container-fluid">

        <div class="row">
            <div class="col-lg-8">

                <div class="card">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <h4 class="card-title mb-0">
                                Add New Expense
                            </h4>

                            <a href="{{ route('admin.expenses.index') }}"
                               class="btn btn-secondary">

                                <i class="bx bx-arrow-back"></i>
                                Back

                            </a>

                        </div>

                        <form action="{{ route('admin.expenses.store') }}"
                              method="POST">

                            @csrf

                            {{-- Expense Title --}}
                            <div class="mb-3">

                                <label class="form-label">
                                    Expense Title <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="expense_title"
                                       class="form-control @error('expense_title') is-invalid @enderror"
                                       value="{{ old('expense_title') }}"
                                       placeholder="Example: Office Rent"
                                       required>

                                @error('expense_title')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>

                            {{-- Category --}}
                            <div class="mb-3">

                                <label class="form-label">
                                    Expense Category <span class="text-danger">*</span>
                                </label>

                                <select name="category"
                                        class="form-select @error('category') is-invalid @enderror"
                                        required>

                                    <option value="">Select Category</option>

                                    <option value="Delivery" {{ old('category') == 'Delivery' ? 'selected' : '' }}>
                                        Delivery
                                    </option>

                                    <option value="Packaging" {{ old('category') == 'Packaging' ? 'selected' : '' }}>
                                        Packaging
                                    </option>

                                    <option value="Marketing" {{ old('category') == 'Marketing' ? 'selected' : '' }}>
                                        Marketing
                                    </option>

                                    <option value="Office Expense" {{ old('category') == 'Office Expense' ? 'selected' : '' }}>
                                        Office Expense
                                    </option>

                                    <option value="Salary" {{ old('category') == 'Salary' ? 'selected' : '' }}>
                                        Salary
                                    </option>

                                    <option value="Other" {{ old('category') == 'Other' ? 'selected' : '' }}>
                                        Other
                                    </option>

                                </select>

                                @error('category')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>

                            {{-- Amount --}}
                            <div class="mb-3">

                                <label class="form-label">
                                    Amount (BDT) <span class="text-danger">*</span>
                                </label>

                                <input type="number"
                                       name="amount"
                                       class="form-control @error('amount') is-invalid @enderror"
                                       value="{{ old('amount') }}"
                                       placeholder="Enter amount"
                                       min="0.01"
                                       step="0.01"
                                       required>

                                @error('amount')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>

                            {{-- Expense Date --}}
                            <div class="mb-3">

                                <label class="form-label">
                                    Expense Date <span class="text-danger">*</span>
                                </label>

                                <input type="date"
                                       name="expense_date"
                                       class="form-control @error('expense_date') is-invalid @enderror"
                                       value="{{ old('expense_date', date('Y-m-d')) }}"
                                       required>

                                @error('expense_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>

                            {{-- Description --}}
                            <div class="mb-3">

                                <label class="form-label">
                                    Description
                                </label>

                                <textarea name="description"
                                          class="form-control @error('description') is-invalid @enderror"
                                          rows="4"
                                          placeholder="Enter expense details">{{ old('description') }}</textarea>

                                @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>

                            {{-- Submit --}}
                            <div class="mt-4">

                                <button type="submit" class="btn btn-primary">

                                    <i class="bx bx-save"></i>
                                    Save Expense

                                </button>

                                <a href="{{ route('admin.expenses.index') }}"
                                   class="btn btn-light">

                                    Cancel

                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </div>
        </div>

    </div>

@endsection
