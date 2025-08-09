<?php

namespace App\Observers;

use App\Models\InvoiceProduct;
use App\Models\ProductHistory;

class InvoiceProductObserver
{
    /**
     * Handle the InvoiceProduct "created" event.
     */
    public function created(InvoiceProduct $invoiceProduct): void
    {
        if (in_array($invoiceProduct->invoice_type,['sale'])) {
            $up_down = 'down';
            $movement_type = $invoiceProduct->invoice_type;
        } elseif ($invoiceProduct->invoice_type == 'rent') {
            $up_down = 'rent';
            $movement_type = $invoiceProduct->invoice_type;
        } else {
            $up_down = 'up';
            $movement_type = $invoiceProduct->invoice_type;
        }
        $ProductHistory = ProductHistory::create([
            'product_id' => $invoiceProduct->ProductID,
            'up_down' => $up_down,
            'movement_type' => $movement_type,
            'movement_linked_id' => $invoiceProduct->InvoiceID,
            'amount' => $invoiceProduct->amount,
            'branch_id' => $invoiceProduct->branch_id,
            'user_id' => auth()->user()->id
        ]);
    }

    /**
     * Handle the InvoiceProduct "updated" event.
     */
    public function updated(InvoiceProduct $invoiceProduct): void
    {
        //
    }

    /**
     * Handle the InvoiceProduct "deleted" event.
     */
    public function deleted(InvoiceProduct $invoiceProduct): void
    {
        //
    }

    /**
     * Handle the InvoiceProduct "restored" event.
     */
    public function restored(InvoiceProduct $invoiceProduct): void
    {
        //
    }

    /**
     * Handle the InvoiceProduct "force deleted" event.
     */
    public function forceDeleted(InvoiceProduct $invoiceProduct): void
    {
        //
    }
}
