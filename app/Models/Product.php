<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'reference',
        'description',
        'sell_price',
        'image',
        'characteristics',
        'reorder_point',
        'product_category_id',
        'is_active',
        'created_at',
        'updated_at',
    ];

    public function product_category(): BelongsTo
    {
        return $this->belongsTo(Product_category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(Order_item::class);
    }
    
    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(Inventory_movement::class);
    }

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(Purchase_item::class);
    }
}
