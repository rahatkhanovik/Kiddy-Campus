@extends('layouts.app')

@section('title', 'Edit Expense')

@section('body')

    <div class="container-fluid">

        <div class="row">
            <div class="col-lg-8">

                <div class="card">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <h4 class="card-title mb-0">
                                Edit Expense
                            </h4>

                            <a href="{{ route('admin.expenses.index') }}"
                               class="btn btn-secondary">

                                <i class="bx bx-arrow-back"></i>
                                Back

                            </a>

                        </div>

                        <form action="{{ route('admin.expenses.update', $expense->id) }}"
                              method="POST">

                            @csrf
                            @method('PUT')

                            {{-- Expense Title --}}
                            <div class="mb-3">

                                <label class="form-label">
                                    Expense Title <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="expense_title"
                                       class="form-control @error('expense_title') is-invalid @enderror"
                                       value="{{ old('expense_title', $expense->expense_title) }}"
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

                                    @php
                                        $categories = [
                                            'Delivery',
                                            'Packaging',
                                            'Marketing',
                                            'Office Expense',
                                            'Salary',
                                            'Other'
                                        ];
                                    @endphp

                                    @foreach($categories as $category)

                                        <option value="{{ $category }}"
                                            {{ old('category', $expense->category) == $category ? 'selected' : '' }}>

                                            {{ $category }}

                                        </option>

                                    @endforeach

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
                                       value="{{ old('amount', $expense->amount) }}"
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
                                       value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}"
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
                                          placeholder="Enter expense details">{{ old('description', $expense->description) }}</textarea>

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
                                    Update Expense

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
