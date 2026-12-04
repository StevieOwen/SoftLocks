<?php

namespace App\Services;
use App\Models\Expense;
use App\Models\Expense_category;
use Illuminate\Validation\ValidationException;

class ExpenseService 
{
    public function createExpenseCategory(array $data): Expense_category
    {
        return Expense_category::create($data);
    }


    public function updateExpenseCategory(array $data,Expense_category $category): Expense_category 
    {

        $allowedFields = [
            'name',
            'description',
            'is_active',
        ];

        $categoryData = array_intersect_key(
            $data,
            array_flip($allowedFields)
        );

        $category->update($categoryData);

        return $category->refresh();
    }


    public function deleteExpenseCategory(Expense_category $category): bool
    {
        // Prevent deleting categories that are already in use.
        if ($category->expenses()->exists()) {
            throw ValidationException::withMessages([
                'category' => 'This category cannot be deleted because it has associated expenses. You can deactivate it instead.',
            ]);
        }

        return (bool) $category->delete();
    }


    // =====================================================
    // EXPENSE METHODS
    // =====================================================

    public function createExpense(array $data): Expense
    {
        return Expense::create($data);
    }


    public function updateExpense(
        Expense $expense,
        array $data
    ): Expense {

        $allowedFields = [
            'expense_category_id',
            'amount',
            'description',
            'expense_date',
            'payment_method',
            'receipt_path',
        ];

        $expenseData = array_intersect_key(
            $data,
            array_flip($allowedFields)
        );

        $expense->update($expenseData);

        return $expense->refresh();
    }


    public function deleteExpense(Expense $expense): bool
    {
        return (bool) $expense->delete();
    }

}