<?php

namespace App\Services;
use App\Models\Purchase;


class PurchaseService
{
    public function createPurchase(array $data)
    {
        return Purchase::create($data);
    }

    public function updatePurchase(Purchase $purchase, array $data)
    {
        //Fields allowed for modification
        $allowedFields = ['reference','supplier_name','supplier_contact','purchase_date','subtotal','aditional cost','total amount','status','notes'];

        // Filter the incoming array to only include allowed keys, then update & save
        $purchase->update(array_intersect_key($data, array_flip($allowedFields)));

        return $purchase;
    }

    public function deletePurchase(Purchase $purchase)
    {
        return $purchase->delete();
    }
}