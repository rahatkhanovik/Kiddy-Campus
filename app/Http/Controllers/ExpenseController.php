<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExpenseController extends Controller
{
    // Expense List

    public function index(Request $request)
    {
        // Validate Date Filter
        $validated = $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        $fromDate = $validated['from_date'] ?? null;
        $toDate = $validated['to_date'] ?? null;

        // Expense Query
        $query = Expense::query();

        if ($fromDate) {
            $query->whereDate('expense_date', '>=', $fromDate);
        }

        if ($toDate) {
            $query->whereDate('expense_date', '<=', $toDate);
        }

        // Total Expenses
        $totalExpenses = (clone $query)->sum('amount');

        // Category-wise Expense Summary
        $categoryExpenses = (clone $query)
            ->select(
                'category',
                \Illuminate\Support\Facades\DB::raw('SUM(amount) as total_amount')
            )
            ->groupBy('category')
            ->orderByDesc('total_amount')
            ->get();

        // Expense List
        $expenses = (clone $query)
            ->latest('expense_date')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.expenses.index', compact(
            'expenses',
            'totalExpenses',
            'categoryExpenses',
            'fromDate',
            'toDate'
        ));
    }


    // Add Expense Form
    public function create()
    {
        return view('admin.expenses.create');
    }

    // Store Expense
    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        Expense::create($validated);

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Expense added successfully.');
    }

    // Edit Expense Form
    public function edit(Expense $expense)
    {
        return view('admin.expenses.edit', compact('expense'));
    }

    // Update Expense
    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'expense_title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $expense->update($validated);

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Expense updated successfully.');
    }

    // Delete Expense
    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Expense deleted successfully.');
    }

    // Export Expenses to CSV
    public function export(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        $query = Expense::query();

        if (!empty($validated['from_date'])) {
            $query->whereDate('expense_date', '>=', $validated['from_date']);
        }

        if (!empty($validated['to_date'])) {
            $query->whereDate('expense_date', '<=', $validated['to_date']);
        }

        $expenses = $query->latest('expense_date')
            ->latest()
            ->get();

        return response()->streamDownload(function () use ($expenses) {

            $file = fopen('php://output', 'w');

            // Excel UTF-8 Support
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // CSV Header
            fputcsv($file, [
                'Expense Title',
                'Category',
                'Amount',
                'Expense Date',
                'Description',
            ]);

            // Expense Data
            foreach ($expenses as $expense) {
                fputcsv($file, [
                    $expense->expense_title,
                    $expense->category,
                    $expense->amount,
                    $expense->expense_date->format('Y-m-d'),
                    $expense->description,
                ]);
            }

            fclose($file);

        }, 'expense-report.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }


// Print Expense Report
    public function print(Request $request)
    {
        $validated = $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        $fromDate = $validated['from_date'] ?? null;
        $toDate = $validated['to_date'] ?? null;

        // Expense Query
        $query = Expense::query();

        if ($fromDate) {
            $query->whereDate('expense_date', '>=', $fromDate);
        }

        if ($toDate) {
            $query->whereDate('expense_date', '<=', $toDate);
        }

        // Total Expenses
        $totalExpenses = (clone $query)->sum('amount');

        // Category-wise Expense Summary
        $categoryExpenses = (clone $query)
            ->select(
                'category',
                \Illuminate\Support\Facades\DB::raw('SUM(amount) as total_amount')
            )
            ->groupBy('category')
            ->orderByDesc('total_amount')
            ->get();

        // All Expenses
        $expenses = (clone $query)
            ->latest('expense_date')
            ->latest()
            ->get();

        return view('admin.expenses.print', compact(
            'expenses',
            'totalExpenses',
            'categoryExpenses',
            'fromDate',
            'toDate'
        ));
    }


}
