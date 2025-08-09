<?php

namespace App\Observers;

use App\Models\SafesBanks;
use App\Models\AccountTree;

class SafesBanksObserver
{
    /**
     * Handle the SafesBanks "created" event.
     */
    public function created(SafesBanks $safesBanks): void
    {
        //
        // $branch_acc_id = getBranchAccountIdForThisType($safesBanks->mainAcc_id, $safesBanks->branch_id, 'branch_'.$safesBanks->Type);
        // if ($branch_acc_id != '') {
            $new_account = AccountTree::create([
                'mainAcc_id' => $safesBanks->mainAcc_id,
                'account_name' => $safesBanks->Title,
                'accountType' => 'Debit',
                'branch_id' => $safesBanks->branch_id,
                'linked_id' => $safesBanks->id,
                'type' => $safesBanks->Type
            ]);
        // }
        // else {
        //     $safesBanks->delete();
        // }
    }

    /**
     * Handle the SafesBanks "updated" event.
     */
    public function updated(SafesBanks $safesBanks): void
    {
        //
    }

    /**
     * Handle the SafesBanks "deleted" event.
     */
    public function deleted(SafesBanks $safesBanks): void
    {
        //
    }

    /**
     * Handle the SafesBanks "restored" event.
     */
    public function restored(SafesBanks $safesBanks): void
    {
        //
    }

    /**
     * Handle the SafesBanks "force deleted" event.
     */
    public function forceDeleted(SafesBanks $safesBanks): void
    {
        //
    }
}
