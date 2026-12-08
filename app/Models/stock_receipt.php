<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class stock_receipt extends Model
{
    /** @use HasFactory<\Database\Factories\StockReceiptFactory> */
    use HasFactory;

    protected $fillable = [
        'purchase_id',
        'reference',
        'note',
        'receipt_date',
        'recorded_by',
    ];


    protected function casts(): array
    {
        return [
            'receipt_date' => 'datetime',
        ];
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by', 'user_id');
    }

    public function stock_receipt_items(): HasMany
    {
        return $this->hasMany(Stock_receipt_item::class);
    }
}
