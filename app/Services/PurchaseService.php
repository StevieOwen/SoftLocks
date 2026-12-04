<?php

namespace App\Services;
use App\Models\Purchase;
use App\Models\Stock_receipt;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use App\Services\InventoryMovementService;

class PurchaseService
{
    
    public function createPurchase(array $data, array $items): Purchase
    {
        // Calculate purchase subtotal from its items.
        $subtotal = 0;

        $purchaseItems = [];

        foreach ($items as $item) {

            $itemSubtotal = round(
                $item['unit_cost'] * $item['quantity'],
                2
            );

            $subtotal += $itemSubtotal;

            $purchaseItems[] = [
                'product_id' => $item['product_id'],
                'unit_cost' => $item['unit_cost'],
                'quantity' => $item['quantity'],
                'subtotal' => $itemSubtotal,
            ];
        }

        $data['subtotal'] = round($subtotal, 2);

        $data['total_amount'] = round(
            $subtotal + ($data['additional_cost'] ?? 0),
            2
        );

        // Create purchase.
        $purchase = Purchase::create($data);

        // Create associated purchase items.
        $purchase->items()->createMany($purchaseItems);

        return $purchase->load('items');
    }


   
    public function updatePurchase(
        Purchase $purchase,
        array $data,
        array $items
    ): Purchase {

        // Only draft purchases can be modified.
        if ($purchase->status !== 'draft') {
            throw new \RuntimeException(
                'Only draft purchases can be modified.'
            );
        }

        // Fields allowed for modification.
        $allowedFields = [
            'supplier_name',
            'supplier_contact',
            'purchase_date',
            'additional_cost',
            'notes',
        ];

        $purchaseData = array_intersect_key(
            $data,
            array_flip($allowedFields)
        );

        // Calculate purchase subtotal.
        $subtotal = 0;
        $purchaseItems = [];

        foreach ($items as $item) {

            $itemSubtotal = round(
                $item['unit_cost'] * $item['quantity'],
                2
            );

            $subtotal += $itemSubtotal;

            $purchaseItems[] = [
                'product_id' => $item['product_id'],
                'unit_cost' => $item['unit_cost'],
                'quantity' => $item['quantity'],
                'subtotal' => $itemSubtotal,
            ];
        }

        $purchaseData['subtotal'] = round($subtotal, 2);

        $additionalCost = $purchaseData['additional_cost']
            ?? $purchase->additional_cost
            ?? 0;

        $purchaseData['total_amount'] = round(
            $subtotal + $additionalCost,
            2
        );

        // Update purchase information.
        $purchase->update($purchaseData);

        // Replace existing purchase items.
        $purchase->items()->delete();

        $purchase->items()->createMany($purchaseItems);

        return $purchase->refresh()->load('items');
    }

    
    public function change_status_to_ordered(Purchase $purchase): Purchase
    {
        // Only draft purchases can be confirmed.
        if ($purchase->status !== 'draft') {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'status' => 'Only draft purchases can be confirmed as ordered.',
            ]);
        }

        // A purchase must contain at least one item.
        if (!$purchase->items()->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'items' => 'A purchase must contain at least one item before confirmation.',
            ]);
        }

        $purchase->status = 'ordered';
        $purchase->save();

        return $purchase->refresh();
    }

    
    public function change_status_to_received(
        Purchase $purchase,
        string $userId,
        ?string $note = null
    ): Stock_receipt {

        // Only ordered purchases can be received.
        if ($purchase->status !== 'ordered') {
            throw ValidationException::withMessages([
                'status' => 'Only ordered purchases can be received.',
            ]);
        }

        // Prevent receiving an empty purchase.
        $items = $purchase->items;

        if ($items->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => 'This purchase has no items to receive.',
            ]);
        }

        // Prevent duplicate stock receipts.
        if ($purchase->stockReceipts()->exists()) {
            throw ValidationException::withMessages([
                'purchase' => 'A stock receipt already exists for this purchase.',
            ]);
        }

        // Generate stock receipt reference.
        $reference = 'REC-' . now()->format('Ymd') . '-'
            . strtoupper(Str::random(5));

        // Create stock receipt.
        $receipt = app(StockReceiptService::class)->createStockReceipt([
            'purchase_id' => $purchase->id,
            'reference' => $reference,
            'note' => $note,
            'receipt_date' => now(),
            'recorderd_by' => $userId,
        ]);

        // Create an inventory movement for each purchase item.
        $inventoryService = app(InventoryMovementService::class);

        foreach ($items as $item) {

            $quantity = (int) $item->quantity;

            if ($quantity <= 0 || $quantity != $item->quantity) {
                throw ValidationException::withMessages([
                    'items' => 'Purchase quantities must be positive whole numbers.',
                ]);
            }

            $inventoryService->recordPurchaseMovement(
                productId: $item->product_id,
                quantity: $quantity,
                receiptId: $receipt->id
            );
        }

        // Update purchase status only after all movements are created.
        $purchase->status = 'received';
        $purchase->save();

        return $receipt;
    }


    
    public function change_status_to_cancell(Purchase $purchase): Purchase
    {
        // Only draft or ordered purchases can be cancelled.
        if (!in_array($purchase->status, ['draft', 'ordered'], true)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'status' => 'Only draft or ordered purchases can be cancelled.',
            ]);
        }

        $purchase->status = 'cancelled';
        $purchase->save();

        return $purchase->refresh();
    }


   
    public function deletePurchase(Purchase $purchase): bool
    {
        // Only draft purchases can be deleted.
        if ($purchase->status !== 'draft') {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'purchase' => 'Only draft purchases can be deleted.',
            ]);
        }

        // Prevent deletion if a stock receipt exists.
        if ($purchase->stockReceipts()->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'purchase' => 'A purchase with stock receipts cannot be deleted.',
            ]);
        }

        return (bool) $purchase->delete();
    }

}