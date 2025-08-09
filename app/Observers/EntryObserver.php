<?php

namespace App\Observers;

use App\Models\Entry;
use App\Models\AccountsBalanceTotals;

class EntryObserver
{
    /**
     * Handle the Entry "created" event.
     */
    public function created(Entry $entry): void
    {
        //
        if ($entry->debit > 0) {
            $total_row = $entry->account->accountTotals()->where('year',date('Y'))->first();
            if ($total_row != '') {
                $total_row->update([
                    'debit_total'=>($total_row->debit_total+$entry->debit)
                ]);
            } else {
                $create_total_row = AccountsBalanceTotals::create([
                    'account_id' => $entry->account_tree_id,
                    'debit_total' => $entry->debit,
                    'year' => date('Y',strtotime($entry->operation->date))
                ]);
            }
        }


        if ($entry->credit > 0) {
            $total_row = $entry->account->accountTotals()->where('year',date('Y'))->first();
            if ($total_row != '') {
                $total_row->update([
                    'credit_total'=>($total_row->credit_total+$entry->credit)
                ]);
            } else {
                $create_total_row = AccountsBalanceTotals::create([
                    'account_id' => $entry->account_tree_id,
                    'credit_total' => $entry->credit,
                    'year' => date('Y',strtotime($entry->operation->date))
                ]);
            }
        }
    }

    /**
     * Handle the Entry "updated" event.
     */
    public function updated(Entry $entry): void
    {
        //
    }

    /**
     * Handle the Entry "deleted" event.
     */
    public function deleted(Entry $entry): void
    {
        if ($entry->debit > 0) {
            $total_row = $entry->account->accountTotals()->where('year',strtotime($entry->operation->date))->first();
            if ($total_row != '') {
                $total_row->update([
                    'debit_total'=>($total_row->debit_total-$entry->debit)
                ]);
            }
        }


        if ($entry->credit > 0) {
            $total_row = $entry->account->accountTotals()->where('year',strtotime($entry->operation->date))->first();
            if ($total_row != '') {
                $total_row->update([
                    'credit_total'=>($total_row->credit_total-$entry->credit)
                ]);
            }
        }
    }

    /**
     * Handle the Entry "restored" event.
     */
    public function restored(Entry $entry): void
    {
        //
    }

    /**
     * Handle the Entry "force deleted" event.
     */
    public function forceDeleted(Entry $entry): void
    {
        //
    }
}
