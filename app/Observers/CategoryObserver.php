<?php

namespace App\Observers;

use App\Models\Category;
use App\Models\AccountTree;

class CategoryObserver
{
    /**
     * Handle the Category "created" event.
     */
    public function created(Category $category): void
    {
        //تسجيل حسابات المخزون
        $products_main_acc_id = getSettingValue('products_main_acc_id');
        // $new_inventory_account = AccountTree::create([
        //     'mainAcc_id' => $products_main_acc_id,
        //     'account_name' => 'مخزون: '.$category->name,
        //     'accountType' => 'Debit',
        //     'linked_id' => $category->id,
        //     'type' => 'products_cate_'.$category->id
        // ]);

        //تسجيل حسابات المشتريات
        // $purchases_main_acc_id = getSettingValue('purchases_main_acc_id');
        // $new_purchase_account = AccountTree::create([
        //     'mainAcc_id' => $purchases_main_acc_id,
        //     'account_name' => $category->name,
        //     'accountType' => 'Debit',
        //     'linked_id' => $category->id,
        //     'type' => 'purchases_cate_'.$category->id
        // ]);

        //تسجيل حسابات إيراد المبيعات
        // $sales_revenue_main_acc_id = getSettingValue('sales_revenue_main_acc_id');
        // $new_sales_revenue_account = AccountTree::create([
        //     'mainAcc_id' => $sales_revenue_main_acc_id,
        //     'account_name' => 'مبيعات: '.$category->name,
        //     'accountType' => 'Credit',
        //     'linked_id' => $category->id,
        //     'type' => 'sales_revenue_cate_'.$category->id
        // ]);

        //تسجيل حسابات إيراد التأجير
        // $rent_revenue_main_acc_id = getSettingValue('rent_revenue_main_acc_id');
        // $new_rent_revenue_account = AccountTree::create([
        //     'mainAcc_id' => $rent_revenue_main_acc_id,
        //     'account_name' => 'تأجير: '.$category->name,
        //     'accountType' => 'Credit',
        //     'linked_id' => $category->id,
        //     'type' => 'rent_revenue_cate_'.$category->id
        // ]);

        //تسجيل حسابات تكلفة البيع
        // $sales_cost_main_acc_id = getSettingValue('sales_cost_main_acc_id');
        // $new_sales_cost_account = AccountTree::create([
        //     'mainAcc_id' => $sales_cost_main_acc_id,
        //     'account_name' => 'تكلفة بيع: '.$category->name,
        //     'accountType' => 'Credit',
        //     'linked_id' => $category->id,
        //     'type' => 'sales_cost_cate_'.$category->id
        // ]);

        //تسجيل حسابات إهلاك التأجير
        // $rent_cost_main_acc_id = getSettingValue('rent_cost_main_acc_id');
        // $new_rent_cost_account = AccountTree::create([
        //     'mainAcc_id' => $rent_cost_main_acc_id,
        //     'account_name' => 'تكلفة إيجار: '.$category->name,
        //     'accountType' => 'Credit',
        //     'linked_id' => $category->id,
        //     'type' => 'rent_cost_cate_'.$category->id
        // ]);

        //تسجيل حسابات مردودات البيع
        // $sales_return_main_acc_id = getSettingValue('sales_return_main_acc_id');
        // $new_sales_return_account = AccountTree::create([
        //     'mainAcc_id' => $sales_return_main_acc_id,
        //     'account_name' => 'مردودات بيع: '.$category->name,
        //     'accountType' => 'Debit',
        //     'linked_id' => $category->id,
        //     'type' => 'sales_return_cate_'.$category->id
        // ]);

        //تسجيل حسابات مردودات التأجير
        // $rent_return_main_acc_id = getSettingValue('rent_return_main_acc_id');
        // $new_rent_return_account = AccountTree::create([
        //     'mainAcc_id' => $rent_return_main_acc_id,
        //     'account_name' => 'مردودات إيجار: '.$category->name,
        //     'accountType' => 'Debit',
        //     'linked_id' => $category->id,
        //     'type' => 'rent_return_cate_'.$category->id
        // ]);
        //تسجيل حسابات الفروع للمشتريات والمخازن والإيرادات والإهلاكات
        // foreach (branchesArrayList() as $key => $branch) {
        //     // createAccountInTree($new_purchase_account->id,
        //     //                     'مشتريات فرع: '.$branch->name.' ('.$category->account_name.')',
        //     //                     'Debit', $branch->id, $branch->id, 'purchases_cate_'.$category->id);
        //     createAccountInTree($new_inventory_account->id,
        //                         'مخزن فرع: '.$branch->name.' ('.$category->name.')',
        //                         'Debit', $branch->id, $branch->id, 'products_cate_'.$category->id);
        //     createAccountInTree($new_sales_revenue_account->id,
        //                         'إيردات بيع: '.$branch->name.' ('.$category->name.')',
        //                         'Credit', $branch->id, $branch->id, 'sales_revenue_cate_'.$category->id);
        //     createAccountInTree($new_rent_revenue_account->id,
        //                         'إيردات تأجير: '.$branch->name.' ('.$category->name.')',
        //                         'Credit', $branch->id, $branch->id, 'rent_revenue_cate_'.$category->id);
        //     createAccountInTree($new_sales_cost_account->id,
        //                         'تكلفة بيع: '.$branch->name.' ('.$category->name.')',
        //                         'Debit', $branch->id, $branch->id, 'sales_cost_cate_'.$category->id);
        //     createAccountInTree($new_rent_cost_account->id,
        //                         'إهلاك تأجير: '.$branch->name.' ('.$category->name.')',
        //                         'Debit', $branch->id, $branch->id, 'rent_cost_cate_'.$category->id);
        //     createAccountInTree($new_sales_return_account->id,
        //                         'مردودات بيع: '.$branch->name.' ('.$category->name.')',
        //                         'Debit', $branch->id, $branch->id, 'sales_return_cate_'.$category->id);
        //     createAccountInTree($new_rent_return_account->id,
        //                         'مردودات تأجير: '.$branch->name.' ('.$category->name.')',
        //                         'Debit', $branch->id, $branch->id, 'rent_return_cate_'.$category->id);
        // }
    }

    /**
     * Handle the Category "updated" event.
     */
    public function updated(Category $category): void
    {
        //
    }

    /**
     * Handle the Category "deleted" event.
     */
    public function deleted(Category $category): void
    {
        //
        if ($category->account() != '') {
            $category->account()->delete();
        }
        if ($category->salesAccount() != '') {
            $category->salesAccount()->delete();
        }
        if ($category->rentAccount() != '') {
            $category->rentAccount()->delete();
        }
        if ($category->salesCostAccount() != '') {
            $category->salesCostAccount()->delete();
        }
        if ($category->rentCostAccount() != '') {
            $category->rentCostAccount()->delete();
        }
        if ($category->salesReturnAccount() != '') {
            $category->salesReturnAccount()->delete();
        }
        if ($category->rentReturnAccount() != '') {
            $category->rentReturnAccount()->delete();
        }
    }

    /**
     * Handle the Category "restored" event.
     */
    public function restored(Category $category): void
    {
        //
    }

    /**
     * Handle the Category "force deleted" event.
     */
    public function forceDeleted(Category $category): void
    {
        //
    }
}
