<?php

namespace App\Observers;

use App\Models\User;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        //create branches for salaries
        foreach (salariesTypesArrayList() as $key => $value) {
            foreach ($value->subs as $branch_account) {
                if ($branch_account->branch_id == $user->branch_id) {
                    createAccountInTree($branch_account->id,
                                        $user->name.' (حساب: '.$value->account_name.')',
                                        'Debit', $user->branch_id, $user->id, 'employee_salary_type_'.$value->id);
                }
            }
        }
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
