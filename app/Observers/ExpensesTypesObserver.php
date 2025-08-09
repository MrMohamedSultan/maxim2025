<?php

namespace App\Observers;

use App\Models\ExpensesTypes;
use App\Models\AccountTree;
use App\Models\Branches;

class ExpensesTypesObserver
{
    /**
     * Handle the ExpensesTypes "created" event.
     */
    public function created(ExpensesTypes $expensesTypes): void
    {
        //
        $new_account = AccountTree::create([
            'mainAcc_id' => $expensesTypes->mainAcc_id,
            'account_name' => $expensesTypes->name,
            'accountType' => 'Credit',
            'linked_id' => $expensesTypes->id,
            'type' => 'expenses_type'
        ]);
        $branches = Branches::get();
        foreach ($branches as $key => $value) {
            $branch_account = AccountTree::create([
                'mainAcc_id' => $new_account->id,
                'account_name' => $expensesTypes->name.' (فرع: '.$value->name.')',
                'accountType' => 'Credit',
                'linked_id' => $value->id,
                'type' => 'expenses_type',
                'branch_id' => $value->id
            ]);
        }
    }

    /**
     * Handle the ExpensesTypes "updated" event.
     */
    public function updated(ExpensesTypes $expensesTypes): void
    {
        //
        if ($expensesTypes->account() != '') {
            $expensesTypes->account()->delete();
        }
    }

    /**
     * Handle the ExpensesTypes "deleted" event.
     */
    public function deleted(ExpensesTypes $expensesTypes): void
    {
        //

    }

    /**
     * Handle the ExpensesTypes "restored" event.
     */
    public function restored(ExpensesTypes $expensesTypes): void
    {
        //
    }

    /**
     * Handle the ExpensesTypes "force deleted" event.
     */
    public function forceDeleted(ExpensesTypes $expensesTypes): void
    {
        //
    }
}
