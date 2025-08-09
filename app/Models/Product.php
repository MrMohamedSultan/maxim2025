<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    protected $guarded = [];

    public function category(){
        return $this->belongsTo(Category::class);
    }
    public function ProductFirstInventory(){
        return $this->hasMany(ProductFirstInventory::class, 'product_id');
    }
    public function invoices(){
        return $this->belongsToMany(Invoice::class,InvoiceProduct::class, 'ProductID','InvoiceID');
    }

    public function invoiceProducts(){
        return $this->hasMany(InvoiceProduct::class, 'ProductID');
    }
    public function getSalesCost(){
        $accounts = [];
        foreach ($this->inventoryAccount as $key => $value) {
            $accounts[] = $value->id;
        }
        $totalDifference = DB::table('entries')
                                ->select(DB::raw('SUM(debit) as total_debit'), DB::raw('SUM(credit) as total_credit'))
                                ->whereIn('account_tree_id',$accounts)
                                ->first();
        return $totalDifference->total_debit - $totalDifference->total_credit;
    }
    public function purchases(){
        return $this->belongsToMany(Purchase::class,PurchaseProduct::class, 'product_id','purchase_id');
    }
    public function inventoryAccount()
    {
        return $this->hasMany(AccountTree::class, 'linked_id')->where('type','product_inventory_'.$this->id);
    }
    public function purchaseAllowedDiscountAccount()
    {
        return AccountTree::where('linked_id', $this->id)->where('type','product_Income_Discount')->first();
    }
    public function salesIncomeAccount()
    {
        return AccountTree::where('linked_id', $this->id)->where('type','product_Income_Sales')->first();
    }
    public function rentIncomeAccount()
    {
        return AccountTree::where('linked_id', $this->id)->where('type','product_Income_Rent')->first();
    }
    public function salesCostAccount()
    {
        return AccountTree::where('linked_id', $this->id)->where('type','product_Cost_Sales')->first();
    }
    public function rentCostAccount()
    {
        return AccountTree::where('linked_id', $this->id)->where('type','product_Cost_Rent')->first();
    }
    public function transfeers()
    {
        return $this->hasMany(transfeer_voucher_item::class,'product_id');
    }
    public function totals()
    {
        // $list = [
        //     'amount' => $this->available,
        //     'transfeer' => $this->transfeers()->where('return','0')->sum('amount')
        // ];
        // $list['net'] = '<span class="text-danger bold">لا يوجد</span>';
        // if ($this['available'] > 0) {
        //     $list['net'] = $list['amount'] - $list['transfeer'];
        // }
        $list['amountsHtml'] = '<ul>';
        $list['total'] = 0;
        $list['rents'] = 0;
        foreach ($this->amounts as $key => $value) {
            $branch_rents = 0;
            $rent_invoices = $this->invoices()->where('Type','rent')->where('invoices.branch_id',$value['branch_id'])->whereNotIn('Status',['Done','done'])->count();
            $return_rent_invoices = $this->invoices()->where('Type','return_rent')->where('invoices.branch_id',$value['branch_id'])->count();
            if ($rent_invoices > 0) {
                $branch_rents += $rent_invoices;
            }
            if ($return_rent_invoices > 0) {
                $branch_rents -= $return_rent_invoices;
            }
            if ($value->amount > 0) {
                $branch = $value->branch != '' ? $value->branch->name : '(فرع محذوف)';
                $list['amountsHtml'] .= '<li>'.$branch.': '.($value->amount).'</li>';
            }
            if ($value->rents > 0) {
                $list['rents'] += $branch_rents;
            }
            $list['total'] += $value->amount - $branch_rents;
        }
        $list['amountsHtml'] .= '<li>'.'محجوز للإيجار: '.$list['rents'].'</li>';
        $list['amountsHtml'] .= '<li>'.'إجمالي: '.$list['total'].'</li>';
        $list['amountsHtml'] .= '</ul>';
        // $list['amountsHtml'] = $this->amounts;
        return $list;
    }

    public function saleRentCost($type = null)
    {
        $cost = 0;
        $purchaseEntrySum = $this->averageCost() ?? 0;
        $rentTimes = $this->invoices()->count();
        $saleCostEntrySum = $this->invoiceProducts()->where('invoice_type','sale')->sum('total');
        $rentCostEntrySum = $this->invoiceProducts()->where('invoice_type','rent')->sum('total');
        if ($type == 'sale') {

            $cost = $purchaseEntrySum;
            //reset the cose if this product is registered a rent cost before
            $oldCost = $saleCostEntrySum + $rentCostEntrySum;
            if (($purchaseEntrySum - $oldCost) > 0) {
                $cost = $purchaseEntrySum - $oldCost;
            }
        } else {
            $splitRate = getSettingValue('productCostRateForRent') != '' ? getSettingValue('productCostRateForRent') : '2';
            $cost = $purchaseEntrySum / $splitRate;
            if (($rentTimes - $splitRate) == 1) {
                $cost = ($purchaseEntrySum / $splitRate) - 200;
            }
            if ($rentTimes >= $splitRate) {
                $cost = 0;
            }
        }
        return $cost;
    }

    public function amounts() {
        return $this->hasMany(ProductAmounts::class,'product_id');
    }

    public function branch_amount($branch_id = null) {
        $row = $this->amounts();
        if ($branch_id != null) {
            $row = $row->where('branch_id',$branch_id);
        }
        return $row->sum('amount');
    }

    public function historyActions() {
        return $this->hasMany(ProductHistory::class,'product_id');
    }

    public function purchaseItem() {
        return $this->hasOne(PurchaseProduct::class,'product_id');
    }
    public function purchaseItems() {
        return $this->hasMany(PurchaseProduct::class,'product_id')->whereHas('purchase', function ($query) {
            $query->where('type', 'new');
        });
    }
    public function returnPurchaseItems() {
        return $this->hasMany(PurchaseProduct::class,'product_id')->whereHas('purchase', function ($query) {
            $query->where('type', 'return');
        });
    }

    function averageCost() {
        $cost = 0;

        if ($this->purchaseItem != '') {
            $purchasesTotal = $this->purchaseItems()->sum('lineTotalPrice');
            $purchasesAmount = $this->purchaseItems()->sum('Amount');
            $returnPurchasesTotal = $this->returnPurchaseItems()->sum('lineTotalPrice');
            $returnPurchasesAmount = $this->returnPurchaseItems()->sum('Amount');
            if (($purchasesAmount - $returnPurchasesAmount) > 0) {
                $cost = ($purchasesTotal - $returnPurchasesTotal) / ($purchasesAmount - $returnPurchasesAmount);
            } else {
                $cost = 0;
            }

        }
        return $cost;
    }

    function latestPurchasePrice() {
        $price = 0;

        if ($this->purchaseItems()->count() > 0) {
            $price = $this->purchaseItems()->orderBy('id','desc')->first()->lineNetPriceWithTax / $this->purchaseItems()->orderBy('id','desc')->first()->Amount;
        }
        return $price;
    }

    function fullCostQuantity($year = null) {
        if ($year == null) {
            $year = date('Y');
        }
        $total_quantity = 0;
        $total_cost = 0;

        if ($this->purchaseItem != '') {
            //get purchases
            $purchasesTotal = $this->purchaseItems()->whereYear('created_at',$year)->sum('lineNetPriceWithTax');
            $purchasesAmount = $this->purchaseItems()->whereYear('created_at',$year)->sum('Amount');
            //get return purchases
            $returnPurchasesTotal = $this->returnPurchaseItems()->whereYear('created_at',$year)->sum('lineNetPriceWithTax');
            $returnPurchasesAmount = $this->returnPurchaseItems()->whereYear('created_at',$year)->sum('Amount');
            //get out for sale
            $salesTotal = $this->invoiceProducts()->where('invoice_type','sale')->whereYear('created_at',$year)->sum('lineNetPriceWithTax');
            $salesAmount = $this->invoiceProducts()->where('invoice_type','sale')->whereYear('created_at',$year)->sum('amount');
            //get in for return sale
            $returnSalesTotal = $this->invoiceProducts()->where('invoice_type','return_sale')->whereYear('created_at',$year)->sum('lineNetPriceWithTax');
            $returnSalesAmount = $this->invoiceProducts()->where('invoice_type','return_sale')->whereYear('created_at',$year)->sum('amount');

            $total_quantity = ($purchasesAmount - $returnPurchasesAmount) - ($salesAmount-$returnSalesAmount);
            $total_cost = ($purchasesTotal - $returnPurchasesTotal) - ($salesTotal-$returnSalesTotal);
        }
        return [
            'total_quantity' => $total_quantity,
            'total_cost' => $total_cost
        ];
    }

    public function getProductDepreciation() {
        $total = $this->invoices()->where('Type','rent')->whereIn('position',['client','store'])->count();
        return $total;
    }


    public function attachmentsArray()
    {
        $arr = [];
        if ($this->Attachments != '') {
            $arr = unserialize(base64_decode($this->Attachments));
        }
        return $arr;
    }

    public function getAttachmentImageLink($image)
    {
        $link = '';
        if (in_array($image,$this->attachmentsArray())) {
            $link = asset('uploads/products/'.$this->id.'/'.$image);
        }
        return $link;
    }

    public function attachmentsHtml()
    {
        $arr = $this->attachmentsArray();
        $html = '';
        if (is_array($arr)) {
            if (count($arr) > 0) {
                foreach ($arr as $key => $value) {
                    $html .= '<div class="col-4" id="row_photo_'.$key.'">';
                    $html .= '<img class="img-fluid my-1" src="'.$this->getAttachmentImageLink($value).'" alt="avatar" width="100%">';
                    $html .= '<div class="col-12">';
                    $delete = route('admin.products.deletePhoto',['id'=>$this->id,'photo'=>$value,'X'=>$key]);
                    $html .= '<button type="button" class="btn btn-icon btn-danger" onclick="';
                    $html .= "confirmDelete('".$delete."','photo_".$key."')";
                    $html .= '">';
                    $html .= '<i data-feather="trash-2"></i>';
                    $html .= '</button>';
                    $html .= '</div>';
                    $html .= '</div>';
                }
            }
        }
        return $html;
    }
}
