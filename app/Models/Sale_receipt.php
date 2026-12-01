<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Sale_receipt extends Model
{
    /** @use HasFactory<\Database\Factories\SaleReceiptFactory> */
    use HasFactory;

    protected $fillable = [
        'reference',
        'order_id',
        'issued_at',
        'issued_by',
        'created_at',
        'updated_at',
    ];

    public function order():BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function issuedBy():BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by', 'user_id');
    }
}
