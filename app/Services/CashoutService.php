<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function createFromCart(string $sessionId, array $customerData): Order
    {
        return DB::transaction(function () use ($sessionId, $customerData) {
            $cart = Cart::where('session_id', $sessionId)
                ->where('status', 'active')
                ->lockForUpdate()
                ->with('items.product')
                ->first();

            if (!$cart || $cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            foreach ($cart->items as $item) {
                if (!$item->product || !$item->product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'One or more products in your cart are no longer available.',
                    ]);
                }
            }

            $order = $this->createOrder($customerData);

            foreach ($cart->items as $item) {
                $this->createOrderItem($order, $item->product, $item->quantity);
            }

            $this->finalizeOrder($order);

            $cart->update(['status' => 'converted']);

            return $order->refresh();
        });
    }

    public function createBuyNow(
        Product $product,
        int $quantity,
        array $customerData
    ): Order {
        return DB::transaction(function () use ($product, $quantity, $customerData) {
            $product = Product::whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$product->is_active) {
                throw ValidationException::withMessages([
                    'product' => 'This product is currently unavailable.',
                ]);
            }

            if ($quantity < 1) {
                throw ValidationException::withMessages([
                    'quantity' => 'Quantity must be at least 1.',
                ]);
            }

            $order = $this->createOrder($customerData);

            $this->createOrderItem($order, $product, $quantity);

            $this->finalizeOrder($order);

            return $order->refresh();
        });
    }

    private function createOrder(array $customerData): Order
    {
        $orderId = DB::table('orders')->insertGetId([
            'reference' => $this->generateReference('ORD'),
            'customer_name' => $customerData['customer_name'],
            'customer_email' => $customerData['customer_email'],
            'customer_phone' => $customerData['customer_phone'],
            'customer_address' => $customerData['customer_address'],
            'delivery_method' => $customerData['delivery_method'],
            'delivery_fee' => 0,
            'subtotal' => 0,
            'total_amount' => 0,
            'status' => 'pending',
            'notes' => $customerData['notes'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return Order::findOrFail($orderId);
    }

    private function createOrderItem(
        Order $order,
        Product $product,
        int $quantity
    ): void {
        $unitPrice = $product->sell_price;
        $unitCost = $product->unit_cost;
        $subtotal = $quantity * $unitPrice;

        DB::table('order_items')->insert([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'product_name' => $product->title,
            'product_reference' => $product->reference,
            'unit_cost' => $unitCost,
            'subtotal' => $subtotal,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function finalizeOrder(Order $order): void
    {
        $subtotal = DB::table('order_items')
            ->where('order_id', $order->id)
            ->sum('subtotal');

        $deliveryFee = (float) $order->delivery_fee;
        $total = $subtotal + $deliveryFee;

        $order->update([
            'subtotal' => $subtotal,
            'total_amount' => $total,
        ]);

        DB::table('order_status_histories')->insert([
            'order_id' => $order->id,
            'previous_status' => 'none',
            'new_status' => 'pending',
            'changed_by' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function generateReference(string $prefix): string
    {
        do {
            $reference = $prefix . '-' . now()->format('Ymd')
                . '-' . Str::upper(Str::random(6));
        } while (
            DB::table('orders')->where('reference', $reference)->exists()
        );

        return $reference;
    }
}
