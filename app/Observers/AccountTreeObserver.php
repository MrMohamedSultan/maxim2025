<?php

namespace App\Observers;

use App\Models\AccountTree;

class AccountTreeObserver
{
    /**
     * Handle the AccountTree "created" event.
     */
    public function created(AccountTree $accountTree): void
    {
        //
    }

    /**
     * Handle the AccountTree "updated" event.
     */
    public function updated(AccountTree $accountTree): void
    {
        //
    }

    /**
     * Handle the AccountTree "deleted" event.
     */
    public function deleted(AccountTree $accountTree): void
    {
        //
        if ($accountTree->subs()->count() > 0) {
            $accountTree->subs()->delete();
        }
    }

    /**
     * Handle the AccountTree "restored" event.
     */
    public function restored(AccountTree $accountTree): void
    {
        //
    }

    /**
     * Handle the AccountTree "force deleted" event.
     */
    public function forceDeleted(AccountTree $accountTree): void
    {
        //
    }
}
