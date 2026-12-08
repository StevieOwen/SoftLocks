<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Purchase extends Model
{
    /** @use HasFactory<\Database\Factories\PurchaseFactory> */
    use HasFactory;

    protected $fillable = [
        'reference',
        'supplier_name',
        'supplier_contact',
        'purchase_date',
        'subtotal',
        'aditional_cost',
        'total_amount',
        'status',
        'notes',
        'received_date',
        'created_by',
        'created_at',
        'updated_at',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(Purchase_item::class);
    }

    public function stockReceipts(): HasOne
    {
        return $this->hasOne(stock_receipt::class);
    }

}
