<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;


class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;

    protected $fillable = [
        'reference',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'delivery_method',
        'delivery_fee',
        'subtotal',
        'total_amount',
        'status',
        'notes',
    ];

    
    public function items(): HasMany
    {
        return $this->hasMany(Order_item::class,'order_id','id');
    }
    public function statusHistories(): HasMany
    {
        return $this->hasMany(Order_status_history::class,'order_id','id');
    }

    public function saleReceipts(): HasOne
    {
        return $this->hasMany(Sale_receipt::class,'order_id','id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class,'order_id','id');
    }

    
}
