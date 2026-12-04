<?php

namespace App\Services;
use App\Models\User;
use App\Models\Stock_receipt;

class StockReceiptService
{
    public function createStockReceipt(array $data): Stock_receipt
    {
        return Stock_receipt::create($data);
    }

}