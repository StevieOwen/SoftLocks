<?php

namespace App\Http\Controllers;
use App\Services\PurchaseService;
use App\Services\InventoryMovementService;
use App\Services\StockReceiptService;
use App\Models\Purchase;
use App\Models\Purchase_item;
use App\Models\Product;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;


use Illuminate\Http\Request;

class PurchaseController extends Controller
{
   public function purchases()
    {
        $purchases = Purchase::with(['items.product'])
            ->latest()
            ->get();

        $products = Product::where('is_active', true)
            ->orderBy('title')
            ->get(['id', 'title', 'reference', 'unit_cost']);

        return view('manager.purchases', compact('purchases', 'products'));
    }

        
    
    public function storePurchase(Request $request)
    {
        $data = $request->validate([
            'supplier_name' => 'required|string|max:255',
            'supplier_contact' => 'required|string|max:255',
            'purchase_date' => 'required|date',
            'additional_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:255',

            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.unit_cost' => 'required|numeric|min:0',
            'items.*.quantity' => 'required|numeric|min:0.01',
        ]);

        try {
            $purchase = DB::transaction(function () use ($data) {

                $purchaseData = [
                    'reference' => 'SUPPLY-' . now()->format('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(5)),
                    'supplier_name' => $data['supplier_name'],
                    'supplier_contact' => $data['supplier_contact'],
                    'purchase_date' => $data['purchase_date'],
                    'additional_cost' => $data['additional_cost'] ?? 0,
                    'notes' => $data['notes'] ?? null,
                    'created_by' => auth()->id(),
                ];

                $purchase = app(PurchaseService::class)->createPurchase(
                    $purchaseData,
                    $data['items']
                );

                app(AuditLogService::class)->log(
                    'purchase_created',
                    "Created purchase {$purchase->reference}",
                    'Purchase',
                    (string) $purchase->id
                );

                return $purchase;
            });

            return redirect()
                ->route('manager.purchases')
                ->with('success', 'Purchase created successfully.');

        } catch (\Throwable $e) {

            Log::error('Purchase creation failed', [
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to create purchase. Please try again.');
        }
    }


    
    public function updatePurchase(Request $request, $purchaseId)
    {
        $data = $request->validate([
            'supplier_name' => 'required|string|max:255',
            'supplier_contact' => 'required|string|max:255',
            'purchase_date' => 'required|date',
            'additional_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:255',

            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id|distinct',
            'items.*.unit_cost' => 'required|numeric|min:0',
            'items.*.quantity' => 'required|numeric|min:0.01',
        ]);

        try {

            $purchase = DB::transaction(function () use ($purchaseId, $data) {

                // Lock the purchase to prevent concurrent modifications.
                $purchase = Purchase::whereKey($purchaseId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($purchase->status !== 'draft') {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'purchase' => 'Only draft purchases can be modified.',
                    ]);
                }

                $items = $data['items'];

                unset($data['items']);

                $updatedPurchase = app(PurchaseService::class)
                    ->updatePurchase($purchase, $data, $items);

                app(AuditLogService::class)->log(
                    'purchase_updated',
                    "Updated purchase: {$updatedPurchase->reference}",
                    'Purchase',
                    (string) $updatedPurchase->id
                );

                return $updatedPurchase;
            });

            return redirect()
                ->route('manager.purchases')
                ->with('success', 'Purchase updated successfully.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;

        } catch (\Throwable $e) {

            Log::error('Purchase update failed', [
                'purchase_id' => $purchaseId,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to update purchase. Please try again.');
        }
    }

    
    public function confirmOrder(Request $request, Purchase $purchase)
    {
        try {

            DB::transaction(function () use ($purchase) {

                // Lock the purchase before changing its status.
                $purchase = Purchase::whereKey($purchase->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $updatedPurchase = app(PurchaseService::class)
                    ->change_status_to_ordered($purchase);

                app(AuditLogService::class)->log(
                    'purchase_ordered',
                    "Confirmed purchase order: {$updatedPurchase->reference}",
                    'Purchase',
                    (string) $updatedPurchase->id
                );
            });

            return redirect()
                ->route('manager.purchases')
                ->with('success', 'Purchase order confirmed successfully.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;

        } catch (\Throwable $e) {

            Log::error('Purchase order confirmation failed', [
                'purchase_id' => $purchase->id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->with('error', 'Unable to confirm purchase order. Please try again.');
        }
    }
   
    public function confirmReception(Request $request, Purchase $purchase)
    {
        $data = $request->validate([
            'received_date' => ['required', 'date', 'before_or_equal:today'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            DB::transaction(function () use ($purchase, $data) {

                // Lock purchase to prevent concurrent reception.
                $lockedPurchase = Purchase::whereKey($purchase->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $receipt = app(PurchaseService::class)
                    ->change_status_to_received(
                        $lockedPurchase,
                        (string) auth()->user()->user_id,
                        $data['note'] ?? null,
                        $data['received_date']
                    );

                app(AuditLogService::class)->log(
                    'purchase_received',
                    "Confirmed reception of purchase {$lockedPurchase->reference}. "
                        . "Stock receipt: {$receipt->reference}",
                    'Purchase',
                    (string) $lockedPurchase->id
                );
            });

            return redirect()
                ->route('manager.purchases')
                ->with('success', 'Purchase reception confirmed and stock updated successfully.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;

        } catch (\Throwable $e) {

            Log::error('Purchase reception failed', [
                'purchase_id' => $purchase->id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to confirm purchase reception: ' . $e->getMessage());
        }
    }


    
    public function cancellPurchase(Request $request, Purchase $purchase)
    {
        try {

            DB::transaction(function () use ($purchase) {

                // Lock purchase to prevent concurrent status changes.
                $lockedPurchase = Purchase::whereKey($purchase->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $cancelledPurchase = app(PurchaseService::class)
                    ->change_status_to_cancell($lockedPurchase);

                app(AuditLogService::class)->log(
                    'purchase_cancelled',
                    "Cancelled purchase: {$cancelledPurchase->reference}",
                    'Purchase',
                    (string) $cancelledPurchase->id
                );
            });

            return redirect()
                ->route('manager.purchases')
                ->with('success', 'Purchase cancelled successfully.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;

        } catch (\Throwable $e) {

            Log::error('Purchase cancellation failed', [
                'purchase_id' => $purchase->id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->with('error', 'Unable to cancel purchase. Please try again.');
        }
    }



    
    public function deletePurchase($purchaseId)
    {
        try {

            DB::transaction(function () use ($purchaseId) {

                // Lock purchase before deletion.
                $purchase = Purchase::whereKey($purchaseId)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Preserve information for audit log before deletion.
                $purchaseReference = $purchase->reference;
                $purchaseId = $purchase->id;

                // Record deletion before deleting the purchase.
                app(AuditLogService::class)->log(
                    'purchase_deleted',
                    "Deleted draft purchase: {$purchaseReference}",
                    'Purchase',
                    (string) $purchaseId
                );

                // Delete purchase and its associated items.
                app(PurchaseService::class)->deletePurchase($purchase);
            });

            return redirect()
                ->route('manager.purchases')
                ->with('success', 'Purchase deleted successfully.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;

        } catch (\Throwable $e) {

            Log::error('Purchase deletion failed', [
                'purchase_id' => $purchaseId,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->with('error', 'Unable to delete purchase. Please try again.');
        }
    }
 
}
