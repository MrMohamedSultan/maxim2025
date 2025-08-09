<?php

namespace App\Observers;

use App\Models\PurchasePayments;

class PurchasePaymentsObserver
{
    /**
     * Handle the PurchasePayments "created" event.
     */
    public function created(PurchasePayments $purchasePayments): void
    {
        //
        if ($purchasePayments->type != 'down_payment') {
            $date = $purchasePayments->PaymentDate;
            if ($purchasePayments->purchase->type == 'return') {
                $debitAccounts[] = $purchasePayments->safe->account->id;
                $debitAmounts[] = $purchasePayments['amount'];

                $creditAccounts[] = $purchasePayments->purchase->supplier->account()->id;
                $creditAmounts[] = $purchasePayments['amount'];
                $comment = 'تحصيل أموال من فاتورة مردود شراء رقم: '.$purchasePayments->purchase->id.' من المورد: '.$purchasePayments->purchase->supplier->CompanyName.' إلى الخزينة: '.$purchasePayments->safe->Title;
            } else {
                $debitAccounts[] = $purchasePayments->purchase->supplier->account()->id;
                $debitAmounts[] = $purchasePayments['amount'];

                if ($purchasePayments->paymentMethod == 'partener') {
                    $creditAccounts[] = $purchasePayments->safeID;
                    $comment = 'دفع أموال من فاتورة شراء رقم: '.$purchasePayments->purchase->id.' لصالح المورد: '.$purchasePayments->purchase->supplier->CompanyName.' من جاري الشريك: '.$purchasePayments->partener->account_name;
                } else {
                    $creditAccounts[] = $purchasePayments->safe->account->id;
                    $comment = 'دفع أموال من فاتورة شراء رقم: '.$purchasePayments->purchase->id.' لصالح المورد: '.$purchasePayments->purchase->supplier->CompanyName.' من الخزينة: '.$purchasePayments->safe->Title;
                }

                $creditAmounts[] = $purchasePayments['amount'];
            }
            submitEntry($date, $comment, $purchasePayments->id,'payToSupplier' ,$debitAccounts, $debitAmounts, $creditAccounts, $creditAmounts,null,null,'0');
        }
    }

    /**
     * Handle the PurchasePayments "updated" event.
     */
    public function updated(PurchasePayments $purchasePayments): void
    {
        //
    }

    /**
     * Handle the PurchasePayments "deleted" event.
     */
    public function deleted(PurchasePayments $purchasePayments): void
    {
        //
    }

    /**
     * Handle the PurchasePayments "restored" event.
     */
    public function restored(PurchasePayments $purchasePayments): void
    {
        //
    }

    /**
     * Handle the PurchasePayments "force deleted" event.
     */
    public function forceDeleted(PurchasePayments $purchasePayments): void
    {
        //
    }
}
