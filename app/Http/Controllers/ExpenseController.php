<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Expense_category;
use App\Services\ExpenseService;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ExpenseController extends Controller
{
    
    public function expenses()
    {
        $expenses = Expense::with('category')
            ->latest('expense_date')
            ->paginate(15);

        $categories = Expense_category::withCount('expenses')
            ->orderBy('name')
            ->get();

        $totalExpenses = Expense::sum('amount');

        $monthlyExpenses = Expense::whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->sum('amount');

        $expenseCount = Expense::count();

        return view('manager.expenses', compact(
            'expenses',
            'categories',
            'totalExpenses',
            'monthlyExpenses',
            'expenseCount'
        ));
    }


    public function storeExpenses(Request $request)
    {
        $data = $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:1000',
            'expense_date' => 'required|date',
            'payment_method' => 'required|string|max:100',
            'receipt_path' => 'nullable|string|max:2048',
        ]);

        try {
            DB::transaction(function () use ($data) {

                $expense = app(ExpenseService::class)
                    ->createExpense($data);

                app(AuditLogService::class)->log(
                    'expense_created',
                    "Created expense of {$expense->amount} for expense #{$expense->id}",
                    'Expense',
                    (string) $expense->id
                );
            });

            return redirect()
                ->route('manager.expenses')
                ->with('success', 'Expense recorded successfully.');

        } catch (\Throwable $e) {

            Log::error('Expense creation failed', [
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to record expense. Please try again.');
        }
    }

    public function updateExpense(Request $request, Expense $expense)
    {
        $data = $request->validate([
            'expense_category_id' => 'sometimes|required|exists:expense_categories,id',
            'amount' => 'sometimes|required|numeric|min:0.01',
            'description' => 'nullable|string|max:1000',
            'expense_date' => 'sometimes|required|date',
            'payment_method' => 'sometimes|required|string|max:100',
            'receipt_path' => 'nullable|string|max:2048',
        ]);

        try {
            DB::transaction(function () use ($expense, $data) {

                $lockedExpense = Expense::whereKey($expense->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $updatedExpense = app(ExpenseService::class)
                    ->updateExpense($lockedExpense, $data);

                app(AuditLogService::class)->log(
                    'expense_updated',
                    "Updated expense #{$updatedExpense->id}",
                    'Expense',
                    (string) $updatedExpense->id
                );
            });

            return redirect()
                ->route('manager.expenses')
                ->with('success', 'Expense updated successfully.');

        } catch (\Throwable $e) {

            Log::error('Expense update failed', [
                'expense_id' => $expense->id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to update expense. Please try again.');
        }
    }

    public function deleteExpense(Expense $expense)
    {
        try {
            DB::transaction(function () use ($expense) {

                $lockedExpense = Expense::whereKey($expense->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $expenseId = $lockedExpense->id;
                $amount = $lockedExpense->amount;
                $expenseDate = $lockedExpense->expense_date;

                app(AuditLogService::class)->log(
                    'expense_deleted',
                    "Deleted expense #{$expenseId}, amount: {$amount}, date: {$expenseDate}",
                    'Expense',
                    (string) $expenseId
                );

                app(ExpenseService::class)
                    ->deleteExpense($lockedExpense);
            });

            return redirect()
                ->route('manager.expenses')
                ->with('success', 'Expense deleted successfully.');

        } catch (\Throwable $e) {

            Log::error('Expense deletion failed', [
                'expense_id' => $expense->id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->with('error', 'Unable to delete expense. Please try again.');
        }
    }

    public function storeExpensesCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:expense_categories,name',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'sometimes|boolean',
        ]);

        try {
            DB::transaction(function () use ($data) {

                $category = app(ExpenseService::class)
                    ->createExpenseCategory($data);

                app(AuditLogService::class)->log(
                    'expense_category_created',
                    "Created expense category: {$category->name}",
                    'ExpenseCategory',
                    (string) $category->id
                );
            });

            return redirect()
                ->route('manager.expenses')
                ->with('success', 'Expense category created successfully.');

        } catch (\Throwable $e) {

            Log::error('Expense category creation failed', [
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to create expense category. Please try again.');
        }
    }

    public function updateExpensesCategory(Request $request,Expense_category $expense_category) 
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:expense_categories,name,' . $expense_category->id,
            'description' => 'nullable|string|max:1000',
            'is_active' => 'sometimes|boolean',
        ]);

        try {
            DB::transaction(function () use ($expense_category, $data) {

                $lockedCategory = Expense_category::whereKey($expense_category->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $updatedCategory = app(ExpenseService::class)
                    ->updateExpenseCategory($data, $lockedCategory);

                app(AuditLogService::class)->log(
                    'expense_category_updated',
                    "Updated expense category: {$updatedCategory->name}",
                    'ExpenseCategory',
                    (string) $updatedCategory->id
                );
            });

            return redirect()
                ->route('manager.expenses')
                ->with('success', 'Expense category updated successfully.');

        } catch (\Throwable $e) {

            Log::error('Expense category update failed', [
                'category_id' => $expense_category->id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to update expense category. Please try again.');
        }
    }

    public function deleteExpenseCategory(Expense_category $expense_category)
    {
        try {
            DB::transaction(function () use ($expense_category) {

                $lockedCategory = Expense_category::whereKey($expense_category->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $categoryId = $lockedCategory->id;
                $categoryName = $lockedCategory->name;

                app(ExpenseService::class)
                    ->deleteExpenseCategory($lockedCategory);

                app(AuditLogService::class)->log(
                    'expense_category_deleted',
                    "Deleted expense category: {$categoryName}",
                    'ExpenseCategory',
                    (string) $categoryId
                );
            });

            return redirect()
                ->route('manager.expenses')
                ->with('success', 'Expense category deleted successfully.');

        } catch (ValidationException $e) {
            throw $e;

        } catch (\Throwable $e) {

            Log::error('Expense category deletion failed', [
                'category_id' => $expense_category->id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->with('error', 'Unable to delete expense category. Please try again.');
        }
    }

}
