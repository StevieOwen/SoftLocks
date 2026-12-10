<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Cart_item;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    /**
     * Retrieve the active cart or create one for the current session.
     */
    public function getActiveCart(string $sessionId): Cart
    {
        return Cart::firstOrCreate([
            'session_id' => $sessionId,
            'status' => 'active',
        ]);
    }

    /**
     * Add a product to the cart.
     * If the product already exists, increase its quantity.
     */
    public function addItem(
        Cart $cart,
        Product $product,
        int $quantity = 1
    ): Cart_item {
        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'Quantity must be at least 1.',
            ]);
        }

        return DB::transaction(function () use ($cart, $product, $quantity) {

            // Lock the cart before modifying its items.
            $lockedCart = Cart::whereKey($cart->id)
                ->lockForUpdate()
                ->firstOrFail();

            $item = $lockedCart->items()
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            if ($item) {
                $item->increment('quantity', $quantity);
                return $item->refresh();
            }

            return $lockedCart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        });
    }

    /**
     * Update the quantity of an existing cart item.
     */
    public function updateItem(
        Cart $cart,
        Cart_item $item,
        int $quantity
    ): Cart_item {
        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'Quantity must be at least 1.',
            ]);
        }

        return DB::transaction(function () use ($cart, $item, $quantity) {

            $cartItem = $cart->items()
                ->whereKey($item->id)
                ->lockForUpdate()
                ->firstOrFail();

            $cartItem->update([
                'quantity' => $quantity,
            ]);

            return $cartItem->refresh();
        });
    }

    /**
     * Remove an item from the cart.
     */
    public function removeItem(Cart $cart, Cart_item $item): bool
    {
        return DB::transaction(function () use ($cart, $item) {

            $cartItem = $cart->items()
                ->whereKey($item->id)
                ->lockForUpdate()
                ->firstOrFail();

            return (bool) $cartItem->delete();
        });
    }

    /**
     * Calculate cart totals.
     */
    public function getCartTotals(Cart $cart): array
    {
        $cart->loadMissing('items.product');

        $items = $cart->items;

        $subtotal = $items->sum(function ($item) {
            return $item->quantity * $item->product->selling_price;
        });

        return [
            'items_count' => $items->count(),
            'quantity_count' => $items->sum('quantity'),
            'subtotal' => round($subtotal, 2),
        ];
    }
}