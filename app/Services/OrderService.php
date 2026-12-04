<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Update the delivery fee agreed with the customer.
     */
    public function updateDeliveryFee(Order $order, string|float $deliveryFee): Order
    {
        return DB::transaction(function () use ($order, $deliveryFee) {
            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status !== 'pending') {
                throw ValidationException::withMessages([
                    'order' => 'Only pending orders can be modified.',
                ]);
            }

            if (DB::table('payments')->where('order_id', $order->id)->exists()) {
                throw ValidationException::withMessages([
                    'order' => 'The delivery fee cannot be changed after payment has been recorded.',
                ]);
            }

            $total = (float) $order->subtotal + (float) $deliveryFee;

            $order->update([
                'delivery_fee' => $deliveryFee,
                'total_amount' => $total,
            ]);

            return $order->refresh();
        });
    }

    /**
     * Record the one full payment for an order.
     */
    public function recordPayment(Order $order, array $data, string $userId): void
    {
        DB::transaction(function () use ($order, $data, $userId) {
            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status !== 'pending') {
                throw ValidationException::withMessages([
                    'order' => 'Payment can only be recorded for pending orders.',
                ]);
            }

            $existingPayment = DB::table('payments')
                ->where('order_id', $order->id)
                ->exists();

            if ($existingPayment) {
                throw ValidationException::withMessages([
                    'payment' => 'A payment has already been recorded for this order.',
                ]);
            }

            $amount = number_format((float) $data['amount'], 2, '.', '');
            $orderTotal = number_format((float) $order->total_amount, 2, '.', '');

            if ($amount !== $orderTotal) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment must equal the full order amount.',
                ]);
            }

            DB::table('payments')->insert([
                'order_id' => $order->id,
                'amount' => $amount,
                'reference' => $this->generatePaymentReference(),
                'payment_method' => $data['payment_method'],
                'notes' => $data['notes'] ?? null,
                'recorded_by' => $userId,
                'paid_at' => $data['paid_at'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }

    /**
     * Confirm an order after its full payment has been recorded.
     */
    public function confirmOrder(Order $order, string $userId): Order
    {
        return DB::transaction(function () use ($order, $userId) {
            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status !== 'pending') {
                throw ValidationException::withMessages([
                    'order' => 'Only pending orders can be confirmed.',
                ]);
            }

            $payment = DB::table('payments')
                ->where('order_id', $order->id)
                ->whereNotNull('paid_at')
                ->first();

            if (!$payment) {
                throw ValidationException::withMessages([
                    'payment' => 'Record the full payment before confirming this order.',
                ]);
            }

            if (
                number_format((float) $payment->amount, 2, '.', '') !==
                number_format((float) $order->total_amount, 2, '.', '')
            ) {
                throw ValidationException::withMessages([
                    'payment' => 'The recorded payment does not match the order total.',
                ]);
            }

            $receiptExists = DB::table('sale_receipts')
                ->where('order_id', $order->id)
                ->exists();

            if (!$receiptExists) {
                DB::table('sale_receipts')->insert([
                    'reference' => $this->generateReceiptReference(),
                    'order_id' => $order->id,
                    'issued_at' => now(),
                    'issued_by' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $this->changeStatus($order, 'confirmed', $userId);

            return $order->refresh();
        });
    }

    /**
     * Change the order status.
     */
    public function updateStatus(
        Order $order,
        string $newStatus,
        string $userId
    ): Order {
        return DB::transaction(function () use ($order, $newStatus, $userId) {
            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $transitions = [
                'confirmed' => ['processing'],
                'processing' => ['ready'],
                'ready' => ['out for delivery', 'completed'],
                'out for delivery' => ['completed'],
            ];

            if (
                !isset($transitions[$order->status]) ||
                !in_array($newStatus, $transitions[$order->status], true)
            ) {
                throw ValidationException::withMessages([
                    'status' => 'This status transition is not allowed.',
                ]);
            }

            if ($newStatus === 'out for delivery') {
                $this->recordSaleMovements($order);
            }

            $this->changeStatus($order, $newStatus, $userId);

            return $order->refresh();
        });
    }

    /**
     * Deduct inventory when the order is dispatched.
     *
     * Assumes inventory_movements.quantity uses signed values:
     * purchases positive, sales negative, adjustments signed.
     */
    private function recordSaleMovements(Order $order): void
    {
        $items = DB::table('order_items')
            ->where('order_id', $order->id)
            ->get();

        foreach ($items as $item) {
            $product = DB::table('products')
                ->where('id', $item->product_id)
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw ValidationException::withMessages([
                    'stock' => "Product {$item->product_name} no longer exists.",
                ]);
            }

            $availableStock = (int) DB::table('inventory_movements')
                ->where('product_id', $item->product_id)
                ->sum('quantity');

            if ($availableStock < $item->quantity) {
                throw ValidationException::withMessages([
                    'stock' => "Insufficient stock for {$item->product_name}. Available: {$availableStock}.",
                ]);
            }

            $alreadyDeducted = DB::table('inventory_movements')
                ->where('product_id', $item->product_id)
                ->where('reference_type', 'Order')
                ->where('reference_id', $order->id)
                ->where('movement_type', 'sale')
                ->exists();

            if (!$alreadyDeducted) {
                DB::table('inventory_movements')->insert([
                    'product_id' => $item->product_id,
                    'movement_type' => 'sale',
                    'quantity' => -$item->quantity,
                    'reference_type' => 'Order',
                    'reference_id' => $order->id,
                    'reason' => 'Order dispatch: ' . $order->reference,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    private function changeStatus(
        Order $order,
        string $newStatus,
        string $userId
    ): void {
        $previousStatus = $order->status;

        $order->update(['status' => $newStatus]);

        DB::table('order_status_histories')->insert([
            'order_id' => $order->id,
            'previous_status' => $previousStatus,
            'new_status' => $newStatus,
            'changed_by' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function generatePaymentReference(): string
    {
        do {
            $reference = 'PAY-' . now()->format('Ymd')
                . '-' . Str::upper(Str::random(6));
        } while (
            DB::table('payments')->where('reference', $reference)->exists()
        );

        return $reference;
    }

    private function generateReceiptReference(): string
    {
        do {
            $reference = 'REC-' . now()->format('Ymd')
                . '-' . Str::upper(Str::random(6));
        } while (
            DB::table('sale_receipts')->where('reference', $reference)->exists()
        );

        return $reference;
    }
}
