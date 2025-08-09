<?php

namespace App\Observers;

use App\Models\Clients;
use App\Models\AccountTree;

class ClientsObserver
{
    /**
     * Handle the Clients "created" event.
     */
    public function created(Clients $client): void
    {
        //
        // $clients_accounts = AccountTree::where('mainAcc_id',25)->get();
        // foreach ($clients_accounts as $key => $value) {
        //     foreach ($value->subs as $sub_acc) {
        //         if ($sub_acc->branch_id == $client->branch_id) {
        //             $new_account = AccountTree::create([
        //                 'mainAcc_id' => $sub_acc->id,
        //                 'account_name' => $client->Name. '(حساب: '.$value->account_name.')',
        //                 'accountType' => 'Credit',
        //                 'linked_id' => $client->id,
        //                 'type' => 'clients_'.$value->id
        //             ]);
        //         }
        //     }
        // }
    }

    /**
     * Handle the Clients "updated" event.
     */
    public function updated(Clients $clients): void
    {
        //
    }

    /**
     * Handle the Clients "deleted" event.
     */
    public function deleted(Clients $clients): void
    {
        //
    }

    /**
     * Handle the Clients "restored" event.
     */
    public function restored(Clients $clients): void
    {
        //
    }

    /**
     * Handle the Clients "force deleted" event.
     */
    public function forceDeleted(Clients $clients): void
    {
        //
    }
}
