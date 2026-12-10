<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class CheckoutService
{
    /**
     * Create an order from the customer's active cart.
     */
    public function createFromCart(string $sessionId, array $data): Order
    {
        return DB::transaction(function () use ($sessionId, $data) {

            // Retrieve and lock the active cart.
            $cart = Cart::where('session_id', $sessionId)
                ->where('status', 'active')
                ->with('items.product')
                ->lockForUpdate()
                ->firstOrFail();

            if ($cart->items->isEmpty()) {
                throw new RuntimeException('Your cart is empty.');
            }

            $subtotal = 0;

            // Validate products and calculate subtotal.
            foreach ($cart->items as $item) {
                $product = $item->product;

                if (!$product || !$product->is_active) {
                    throw new RuntimeException(
                        'One or more products in your cart are unavailable.'
                    );
                }

                $subtotal += $product->sell_price * $item->quantity;
            }

            // Create the order.
            $order = $this->createOrder($data, $subtotal);

            // Create order items.
            foreach ($cart->items as $item) {
                $this->createOrderItem(
                    $order,
                    $item->product,
                    $item->quantity
                );
            }

            // Convert the cart only after all order items are created.
            $cart->update([
                'status' => 'converted',
            ]);

            return $order->load('items.product');
        });
    }

    /**
     * Create an order directly from Buy Now.
     *
     * The existing customer cart remains untouched.
     */
    public function createBuyNow(
        Product $product,
        int $quantity,
        array $data
    ): Order {
        return DB::transaction(function () use ($product, $quantity, $data) {

            // Retrieve and lock the latest product record.
            $product = Product::whereKey($product->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if (!$product->is_active) {
                throw new RuntimeException(
                    'This product is currently unavailable.'
                );
            }

            if ($quantity < 1) {
                throw new RuntimeException(
                    'Product quantity must be at least one.'
                );
            }

            $subtotal = $product->sell_price * $quantity;

            // Create the order.
            $order = $this->createOrder($data, $subtotal);

            // Create its order item.
            $this->createOrderItem(
                $order,
                $product,
                $quantity
            );

            return $order->load('items.product');
        });
    }

    /**
     * Create the main order record.
     */
    private function createOrder(array $data, float $subtotal): Order
    {
        return Order::create([
            'reference' => 'ORD-' . strtoupper(Str::random(10)),

            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'customer_phone' => $data['customer_phone'],
            'customer_address' => $data['customer_address'],

            'delivery_method' => $data['delivery_method'],
            'notes' => $data['notes'] ?? null,

            'subtotal' => $subtotal,
            'delivery_fee' => 0,
            'total_amount' => $subtotal,

            'status' => 'pending',
        ]);
    }

    /**
     * Create an order item with a snapshot of product information.
     */
    private function createOrderItem(
        Order $order,
        Product $product,
        int $quantity
    ): void {
        $unitPrice = $product->sell_price;
        $unitCost = $product->unit_cost ?? 0;

        $order->items()->create([
            'product_id' => $product->id,

            // Product information snapshots.
            'product_name' => $product->title,
            'product_reference' => $product->reference,

            'quantity' => $quantity,

            'unit_price' => $unitPrice,
            'unit_cost' => $unitCost,

            // Total for this order item.
            'subtotal' => $unitPrice * $quantity,
        ]);
    }
}
