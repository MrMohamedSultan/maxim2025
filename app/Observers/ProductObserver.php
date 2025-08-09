<?php

namespace App\Observers;

use App\Models\Product;
use App\Models\AccountTree;

class ProductObserver
{
    /**
     * Handle the Product "created" event.
     */
    public function created(Product $product): void
    {
        //
        // $category = $product->category;
        // if ($category->account() != '') {
        //     foreach ($category->account()->subs as $key => $value) {
        //         createAccountInTree($value->id,
        //                             'مخزون: '.$product->title.' ('.$product->code.')',
        //                             'Debit', $value->branch_id, $product->id, 'product_inventory_'.$product->id);
        //     }
        // }
    }

    /**
     * Handle the Product "updated" event.
     */
    public function updated(Product $product): void
    {
        // $the_account = $product->inventoryAccount();
        // if ($the_account != '') {
        //     $the_account->update([
        //         'account_name' => 'الصنف: '.$product->title.' ('.$product->code.')'
        //     ]);
        // }
    }

    /**
     * Handle the Product "deleted" event.
     */
    public function deleted(Product $product): void
    {
        //
    }

    /**
     * Handle the Product "restored" event.
     */
    public function restored(Product $product): void
    {
        //
    }

    /**
     * Handle the Product "force deleted" event.
     */
    public function forceDeleted(Product $product): void
    {
        //
    }
}
