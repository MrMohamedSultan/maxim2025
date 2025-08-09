<?php

namespace App\Observers;

use App\Models\Purchase;
use App\Models\PurchaseProduct;
use App\Models\Product;

class PurchaseObserver
{
    /**
     * Handle the Purchase "created" event.
     */
    public function created(Purchase $purchase): void
    {
        // $date = $purchase->invoice_date;
        // $comment = $purchase->note;
        // $debitAccounts = [];
        // $debitAmounts = [];
        // $creditAccounts = [];
        // $creditAmounts = [];
        // $do_purchase = 1;

        // $request = request();
        // if ($do_purchase == 1) {
        //     if($purchase->type == 'new'){
        //         //this is for purchases entries
        //         $productIds = [];
        //         $total = 0;
        //         for ($i=0; $i <count($request['productName']) ; $i++) {
        //             $product = Product::create([
        //                 'title' => $request['productName'][$i],
        //                 'category_id' => $request['productCate'][$i],
        //                 'WholeSale' => $request['Price'][$i],
        //                 'available' => $request['Amount'][$i],
        //                 'hand_made' => $request['hand_made'][$i],
        //                 'forsale' => $request['forsale']
        //             ]);
        //             if ($product) {
        //                 createProductCode($product->id,$request->branch_id);
        //             }

        //             $total +=($request['Amount'][$i] * $request['Price'][$i]);

        //             $purchaseProduct = PurchaseProduct::create([
        //                 'purchase_id' => $purchase->id,
        //                 'product_id' => $product->id,
        //                 'Amount' => $request['Amount'][$i],
        //                 'Price' => $request['Price'][$i],
        //                 'discount' => $request['discount'][$i],
        //                 'net' => ($request['Price'][$i] - $request['discount'][$i]) * $request['Amount'][$i],
        //                 'branch_id' => $purchase['branch_id'],
        //             ]);

        //             increaseProductAmount($product->id,$purchase['branch_id'],$purchaseProduct->Amount);

        //         }

        //         $totalDiscount = 0;
        //         foreach ($purchase->purchaseProducts as $purchaseProduct) {
        //             //for purchases entry
        //             $product_accountTree = $purchaseProduct->product != '' ? $purchaseProduct->product->inventoryAccount()->where('branch_id',$purchase['branch_id'])->first() : '';
        //             if ($product_accountTree != '') {
        //                 $debitAccounts[] = $product_accountTree['id'];
        //                 $debitAmounts[] = ($purchaseProduct['Amount'] * $purchaseProduct['Price']);
        //             }
        //             //for purchases allowed entry
        //             if ($purchaseProduct['discount'] > 0) {
        //                 $totalDiscount += $purchaseProduct['discount']*$purchaseProduct['Amount'];
        //             }
        //         }
        //         if ($totalDiscount > 0) {
        //             $purchase->update(['Discount'=>$totalDiscount]);
        //             $debitAccounts[] = $purchase->supplier->account()->id;
        //             $debitAmounts[] = $totalDiscount;
        //             $creditAccounts[] = '76';
        //             $creditAmounts[] = $totalDiscount;
        //         }
        //         $creditAccounts[] = $purchase->supplier->account()->id;
        //         $creditAmounts[] = $purchase->total;

        //         $comment = 'فاتورة مشتريات رقم: '.$purchase->id.' لصالح المورد: '.$purchase->supplier->CompanyName;

        //         $operationId = submitEntry($date, $comment,$purchase->id,'newPurchase', $debitAccounts, $debitAmounts, $creditAccounts, $creditAmounts,null,null,'0',$purchase->branch_id);
        //         if ($operationId != '') {
        //             $purchase->operation_id = $operationId;
        //             $purchase->update();
        //         }
        //     }

        //     // if($purchase->type == 'return'){

        //     //     for ($i=0; $i <count($request['productId']) ; $i++) {
        //     //         if ($request['Amount'][$i] > 0) {
        //     //             $purchaseProduct = PurchaseProduct::create([
        //     //                 'purchase_id' => $purchase->id,
        //     //                 'product_id' => $request['productId'][$i],
        //     //                 'Amount' =>$request['Amount'][$i],
        //     //                 'branch_id' =>$purchase['branch_id'],
        //     //                 'Price' => $request['Price'][$i],
        //     //             ]);
        //     //             decreaseProductAmount($request['productId'][$i],$purchase['branch_id'],$purchaseProduct->Amount);
        //     //         }
        //     //     }

        //     //     $debitAccounts[] = $purchase->supplier->account()->id;
        //     //     $debitAmounts[] = $purchase->total;

        //     //     //this is for purchases entries
        //     //     foreach ($purchase->purchaseProducts as $purchaseProduct) {
        //     //         $product_accountTree = $purchaseProduct->product != '' ? $purchaseProduct->product->inventoryAccount() : '';
        //     //         if ($product_accountTree != '') {
        //     //             $creditAccounts[] = $product_accountTree['id'];
        //     //             $creditAmounts[] = ($purchaseProduct['Amount'] * $purchaseProduct['Price']);
        //     //         }
        //     //     }
        //     //     $comment = 'مرتجع مشتريات رقم: '.$purchase->id.' لصالح المورد: '.$purchase->supplier->CompanyName;
        //     //     submitEntry($date, $comment, $purchase->id,'returnPurchase' ,$debitAccounts, $debitAmounts, $creditAccounts, $creditAmounts,null,null,'0');
        //     // }
        // }
    }

    /**
     * Handle the Purchase "updated" event.
     */
    public function updated(Purchase $purchase): void
    {
        //
    }

    /**
     * Handle the Purchase "deleted" event.
     */
    public function deleted(Purchase $purchase): void
    {
        //
    }

    /**
     * Handle the Purchase "restored" event.
     */
    public function restored(Purchase $purchase): void
    {
        //
    }

    /**
     * Handle the Purchase "force deleted" event.
     */
    public function forceDeleted(Purchase $purchase): void
    {
        //
    }
}
