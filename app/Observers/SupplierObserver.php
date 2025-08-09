<?php

namespace App\Observers;

use App\Models\Supplier;
use App\Models\AccountTree;

class SupplierObserver
{
    /**
     * Handle the Supplier "created" event.
     */
    public function created(Supplier $supplier): void
    {
        $suppliers_main_acc_id = getSettingValue('suppliers_main_acc_id');
        $new_account = AccountTree::create([
            'mainAcc_id' => $suppliers_main_acc_id,
            'account_name' => $supplier->CompanyName.' ('.$supplier->OwnerName.')',
            'accountType' => 'Credit',
            'linked_id' => $supplier->id,
            'type' => 'supplier'
        ]);
    }

    /**
     * Handle the Supplier "updated" event.
     */
    public function updated(Supplier $supplier): void
    {
        //
        $the_account = $supplier->account();
        if ($the_account != '') {
            $the_account->update([
                'account_name' => $supplier->CompanyName.' ('.$supplier->OwnerName.')'
            ]);
        }
    }

    /**
     * Handle the Supplier "deleted" event.
     */
    public function deleted(Supplier $supplier): void
    {
        //
    }

    /**
     * Handle the Supplier "restored" event.
     */
    public function restored(Supplier $supplier): void
    {
        //
    }

    /**
     * Handle the Supplier "force deleted" event.
     */
    public function forceDeleted(Supplier $supplier): void
    {
        //
    }
}
