<?php

namespace App\Services;
use App\Models\Product;
use App\Models\Inventory_movement;

class InventoryMovementService
{
    public function createMovement(array $data): Inventory_movement
    {
        return Inventory_movement::create($data);
    }

    public function recordPurchaseMovement(
        int $productId,
        int $quantity,
        int $receiptId
    ): Inventory_movement {

        return $this->createMovement([
            'product_id' => $productId,
            'movement_type' => 'purchase',
            'quantity' => $quantity,
            'reference_type' => 'Stock_receipt',
            'reference_id' => $receiptId,
            'reason' => 'Stock received from purchase',
        ]);
    }

}