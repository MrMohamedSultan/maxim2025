<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = [];

    public function products(){
        return $this->hasMany(Product::class);
    }
    public function sales()
    {
        $list = [
            'countSales' => $this->totals()['total_sales_quantity'],
            'amountSales' => $this->totals()['total_sales_money'],
            'countRent' => $this->totals()['total_rentals_quantity'],
            'amountSales' => $this->totals()['total_rentals_money']
        ];
        return $list;
    }
    public function invoiceItems()
    {
        return $this->hasMany(InvoiceProduct::class,'product_cate_id');
    }

    public function totals($month = null,$year = null)
    {
        if ($month == null && $year == null) {
            $rentals = $this->invoiceItems()->where('invoice_type','rent')
                            ->whereDay('created_at',date('Y-m-d'));
            $sales = $this->invoiceItems()->where('invoice_type','sale')
                            ->whereDay('created_at',date('Y-m-d'));
        } else {
            $rentals = $this->invoiceItems()->where('invoice_type','rent')
                            ->whereMonth('created_at',$month)->whereYear('created_at',$year);
            $sales = $this->invoiceItems()->where('invoice_type','sale')
                            ->whereMonth('created_at',$month)->whereYear('created_at',$year);
        }

        $list = [
            'total_rentals_money' => $rentals->sum('total'),
            'total_rentals_quantity' => $rentals->sum('amount'),
            'total_sales_money' => $sales->sum('total'),
            'total_sales_quantity' => $sales->sum('amount')
        ];
        $list['total_rentals_sales_money'] = $list['total_sales_money'] + $list['total_rentals_money'];
        $list['total_rentals_sales_quantity'] = $list['total_sales_quantity'] + $list['total_rentals_quantity'];
        $list['average_rentals_price'] = $list['total_rentals_quantity'] > 0 ? $list['total_rentals_money'] / $list['total_rentals_quantity'] : 0;
        $list['average_sales_price'] = $list['total_sales_quantity'] > 0 ? $list['total_sales_money'] / $list['total_sales_quantity'] : 0;
        return $list;
    }

    public function account() {
        return AccountTree::where('type','products_cate_'.$this->id)->where('linked_id',$this->id)->first();
    }
    // public function purchaseAccount() {
    //     return AccountTree::where('type','purchases_cate_'.$this->id)->where('linked_id',$this->id)->first();
    // }
    public function salesAccount() {
        return AccountTree::where('type','sales_revenue_cate_'.$this->id)->where('linked_id',$this->id)->first();
    }
    public function rentAccount() {
        return AccountTree::where('type','rent_revenue_cate_'.$this->id)->where('linked_id',$this->id)->first();
    }
    public function salesCostAccount() {
        return AccountTree::where('type','sales_cost_cate_'.$this->id)->where('linked_id',$this->id)->first();
    }
    public function rentCostAccount() {
        return AccountTree::where('type','rent_cost_cate_'.$this->id)->where('linked_id',$this->id)->first();
    }
    public function salesReturnAccount() {
        return AccountTree::where('type','sales_return_cate_'.$this->id)->where('linked_id',$this->id)->first();
    }
    public function rentReturnAccount() {
        return AccountTree::where('type','rent_return_cate_'.$this->id)->where('linked_id',$this->id)->first();
    }

}
