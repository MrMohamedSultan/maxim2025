<?php

namespace App\Observers;

use App\Models\Branches;
use App\Models\AccountTree;

class BranchesObserver
{
    /**
     * Handle the Branches "created" event.
     */
    public function created(Branches $branch): void
    {
        //create branches for safes and banks
        foreach (safeTypes() as $id => $name) {
            if ($id != 'partener') {
                $type = null;
                if ($id == '14') {
                    $type = 'branch_cash_safe';
                } elseif ($id == '15') {
                    $type = 'branch_bank_safe';
                } else {
                    $type = 'branch_wallet_safe';
                }
                createAccountInTree($id,
                                    'فرع: '.$branch->name.' ('.$name.')',
                                    'Credit', $branch->id, $branch->id, $type);
            }
        }
        //create branches for clients
        foreach (clientsTypes() as $key => $value) {
            // createAccountInTree($value->id,
            //                     'فرع: '.$branch->name.' ('.$value->account_name.')',
            //                     'Debit', $branch->id, $branch->id, $value->type);
        }
        //create branches for purchases
        // foreach (getCategoriesList() as $key => $value) {
        //     if ($value->purchaseAccount() != '') {
        //         createAccountInTree($value->purchaseAccount()->id,
        //                             'مشتريات فرع: '.$branch->name.' ('.$value->account_name.')',
        //                             'Debit', $branch->id, $branch->id, 'purchases_cate_'.$value->id);
        //     }
        // }

        //create branches for inventory ctegories
        foreach (getCategoriesList() as $key => $value) {
            if ($value->account() != '') {
                createAccountInTree($value->account()->id,
                                    'مخزن فرع: '.$branch->name.' ('.$value->name.')',
                                    'Debit', $branch->id, $branch->id, 'products_cate_'.$value->id);
                // createAccountInTree($value->salesAccount()->id,
                //                     'إيردات بيع: '.$branch->name.' ('.$value->name.')',
                //                     'Debit', $branch->id, $branch->id, 'sales_revenue_cate_'.$value->id);
                // createAccountInTree($value->rentAccount()->id,
                //                     'إيردات تأجير: '.$branch->name.' ('.$value->name.')',
                //                     'Debit', $branch->id, $branch->id, 'rent_revenue_cate_'.$value->id);
                // createAccountInTree($value->salesCostAccount()->id,
                //                     'تكلفة بيع: '.$branch->name.' ('.$value->name.')',
                //                     'Debit', $branch->id, $branch->id, 'sales_cost_cate_'.$value->id);
                // createAccountInTree($value->rentCostAccount()->id,
                //                     'إهلاك تأجير: '.$branch->name.' ('.$value->name.')',
                //                     'Debit', $branch->id, $branch->id, 'rent_cost_cate_'.$value->id);
                // createAccountInTree($value->salesReturnAccount()->id,
                //                     'مردودات بيع: '.$branch->name.' ('.$value->name.')',
                //                     'Debit', $branch->id, $branch->id, 'sales_return_cate_'.$value->id);
                // createAccountInTree($value->rentReturnAccount()->id,
                //                     'مردودات تأجير: '.$branch->name.' ('.$value->name.')',
                //                     'Debit', $branch->id, $branch->id, 'rent_return_cate_'.$value->id);
            }
        }

        //create branches for expenses types
        foreach (expensesTypesArrayList() as $key => $value) {
            if ($value->account != '') {
                createAccountInTree($value->account->id,
                                    $value->name.' (فرع: '.$branch->name.')',
                                    'Debit', $branch->id, $branch->id, 'expenses_type');
            }
        }

        //create branches for salaries
        foreach (salariesTypesArrayList() as $key => $value) {
            createAccountInTree($value->id,
                                $value->account_name.' (فرع: '.$branch->name.')',
                                'Debit', $branch->id, $branch->id, 'salary_type_'.$value->id);
        }

        // //create branches for return invoices revenues
        // createAccountInTree(70,
        //                     'إيرادات إرجاع فرع: '.$branch->name,
        //                     'Credit', $branch->id, $branch->id, 'return_invoice_revenue');
    }

    /**
     * Handle the Branches "updated" event.
     */
    public function updated(Branches $branch): void
    {


    }

    /**
     * Handle the Branches "deleted" event.
     */
    public function deleted(Branches $branches): void
    {
        //
        $branches->accounts()->delete();
    }

    /**
     * Handle the Branches "restored" event.
     */
    public function restored(Branches $branches): void
    {
        //
    }

    /**
     * Handle the Branches "force deleted" event.
     */
    public function forceDeleted(Branches $branches): void
    {
        //
    }
}
