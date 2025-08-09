<?php

namespace App\Observers;

use App\Models\Partner;
use App\Models\AccountTree;

class PartnerObserver
{
    /**
     * Handle the Partner "created" event.
     */
    public function created(Partner $partner): void
    {
        //
        if (getSettingValue('parteners_main_acc_id') != '') {
            $new_account = AccountTree::create([
                'mainAcc_id' => getSettingValue('parteners_main_acc_id'),
                'account_name' => $partner->name,
                'accountType' => 'Credit',
                'linked_id' => $partner->id,
                'type' => 'partner_account'
            ]);
        }
        if (getSettingValue('capital_main_acc_id') != '') {
            $new_account = AccountTree::create([
                'mainAcc_id' => getSettingValue('capital_main_acc_id'),
                'account_name' => $partner->name,
                'accountType' => 'Credit',
                'linked_id' => $partner->id,
                'type' => 'partner_capital_account'
            ]);
        }
    }

    /**
     * Handle the Partner "updated" event.
     */
    public function updated(Partner $partner): void
    {
        //
    }

    /**
     * Handle the Partner "deleted" event.
     */
    public function deleted(Partner $partner): void
    {
        //
    }

    /**
     * Handle the Partner "restored" event.
     */
    public function restored(Partner $partner): void
    {
        //
    }

    /**
     * Handle the Partner "force deleted" event.
     */
    public function forceDeleted(Partner $partner): void
    {
        //
    }
}
