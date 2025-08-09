<?php

namespace App\Observers;

use App\Models\PurchaseProduct;
use App\Models\ProductHistory;

class PurchaseProductObserver
{
    /**
     * Handle the PurchaseProduct "created" event.
     */
    public function created(PurchaseProduct $purchaseProduct): void
    {
        //
        if ($purchaseProduct->purchase->type == 'return') {
            $up_down = 'down';
            $movement_type = 'purchase_return';
        } else {
            $up_down = 'up';
            $movement_type = 'purchase_new';
        }
        $ProductHistory = ProductHistory::create([
            'product_id' => $purchaseProduct->product_id,
            'up_down' => $up_down,
            'movement_type' => $movement_type,
            'movement_linked_id' => $purchaseProduct->purchase_id,
            'amount' => $purchaseProduct->Amount,
            'branch_id' => $purchaseProduct->branch_id,
            'user_id' => auth()->user()->id
        ]);
    }

    /**
     * Handle the PurchaseProduct "updated" event.
     */
    public function updated(PurchaseProduct $purchaseProduct): void
    {
        //
    }

    /**
     * Handle the PurchaseProduct "deleted" event.
     */
    public function deleted(PurchaseProduct $purchaseProduct): void
    {
        //
    }

    /**
     * Handle the PurchaseProduct "restored" event.
     */
    public function restored(PurchaseProduct $purchaseProduct): void
    {
        //
    }

    /**
     * Handle the PurchaseProduct "force deleted" event.
     */
    public function forceDeleted(PurchaseProduct $purchaseProduct): void
    {
        //
    }
}
