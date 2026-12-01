<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    /** @use HasFactory<\Database\Factories\ExpenseFactory> */
    use HasFactory;

    protected $fillable = [
        'expense_category_id',
        'amount',
        'description',
        'expense_date',
        'payment_method',
        'reference',
        'recorded_by',
        'receipt_path',
        'created_at',
        'updated_at',
    ];

    public function expenseCategory(): BelongsTo
    {
        return $this->belongsTo(Expense_category::class, 'expense_category_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }


}
