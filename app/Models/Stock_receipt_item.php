<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stock_receipt_item extends Model
{
    /** @use HasFactory<\Database\Factories\StockReceiptItemFactory> */
    use HasFactory;

    protected $fillable = [
        'stock_receipt_id',
        'purchase_item_id',
        'quantity_received',
    ];

    public function stock_receipt(): BelongsTo
    {
        return $this->belongsTo(Stock_receipt::class);
    }

    public function purchase_item(): BelongsTo
    {
        return $this->belongsTo(Purchase_item::class);
    }
}
