<?php

namespace App\Observers;

use App\Models\InvoicePayments;

class InvoicePaymentsObserver
{
    /**
     * Handle the InvoicePayments "created" event.
     */
    public function created(InvoicePayments $invoicePayments): void
    {
        //
    }

    /**
     * Handle the InvoicePayments "updated" event.
     */
    public function updated(InvoicePayments $invoicePayments): void
    {
        //
    }

    /**
     * Handle the InvoicePayments "deleted" event.
     */
    public function deleted(InvoicePayments $invoicePayments): void
    {
        //
    }

    /**
     * Handle the InvoicePayments "restored" event.
     */
    public function restored(InvoicePayments $invoicePayments): void
    {
        //
    }

    /**
     * Handle the InvoicePayments "force deleted" event.
     */
    public function forceDeleted(InvoicePayments $invoicePayments): void
    {
        //
    }
}
