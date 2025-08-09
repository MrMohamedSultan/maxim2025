<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $guarded = [];

    public function purchases(){
        return $this->hasMany(Purchase::class);
    }
    public function account()
    {
        return $this->hasMany(AccountTree::class, 'linked_id')->where('type','Supplier')->first();
    }
    public function fullOperations($date = null)
    {

        $operations = Entry::whereHas('operation', function ($query) use ($date) {
            $query->where(function ($subQuery) use ($date) {
                $subQuery->where('linked_id', null)->where('date',$date);
            });
        })->where('account_tree_id', $this->account()->id)->get();

        // $selectedOperations = Entry::where('account_tree_id', $this->account()->id)->pluck('operation_id')->toArray();
        // $operations = Operation::whereIn('id',$selectedOperations)->whereNull('linked_id');
        // if ($date != null) {
        //     $operations = $operations->whereDate('created_at',$date);
        // }
        // $operations = $operations->orderBy('id','desc')->get();
        return $operations;
    }
    // public function entriesWithoutPayment($date)
    // {
    //     $list = [];
    //     if ($this->account() != '') {
    //         if (count($this->account()->fullOperations($date)) > 0) {
    //             $list = $this->account()->fullOperations($date);
    //         }
    //     }
    //     return $list;
    // }
    public function purchasesTotals($fromDate = null,$toDate = null)
    {
        $allPurchasesTotal = $this->purchases()->where('type','new')->sum('total')
                                - $this->purchases()->where('type','new')->sum('linesDiscount')
                                - $this->purchases()->where('type','new')->sum('voucherDiscount')
                                + $this->purchases()->where('type','new')->sum('taxes')
                                + $this->purchases()->where('type','new')->sum('lines_taxes');
        $allReturnPurchasesTotal = $this->purchases()->where('type','return')->sum('totalAfterTaxes')
                                - $this->purchases()->where('type','return')->sum('linesDiscount')
                                - $this->purchases()->where('type','return')->sum('voucherDiscount');
        $netPurchases = $allPurchasesTotal - $allReturnPurchasesTotal;
        $totals = [
            'totalPurchases' => number_format($this->purchases()->where('type','new')->sum('total')),
            'totalPurchasesAfterDiscount' => $allPurchasesTotal,
            'totalReturns' => number_format($allReturnPurchasesTotal),
            'netPurchases' => $netPurchases
        ];

        return $totals;
    }
    public function payments()
    {
        return $this->hasMany(PurchasePayments::class, 'SupplierID');
    }
    public function paymentsTotal($fromDate = null,$toDate = null)
    {
        $net = filter_var($this->purchasesTotals()['netPurchases'])
                            - $this->payments()->whereIn('type',['new','inAdvance','down_payment'])->sum('amount');
        $totals = [
            'purchasesPayments' => $this->payments()->whereIn('type',['new','inAdvance','down_payment'])->sum('amount'),
            'returnPayments' => $this->payments()->where('type','return')->sum('amount'),
            'net' => $net
        ];
        return $totals;
    }
}
