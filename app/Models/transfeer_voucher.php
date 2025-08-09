<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transfeer_voucher extends Model
{
    //
    protected $guarded = [];
    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
    public function fromBranch()
    {
        return $this->belongsTo(Branches::class,'from_branch');
    }
    public function toBranch()
    {
        return $this->belongsTo(Branches::class,'to_branch');
    }
    public function items()
    {
        return $this->hasMany(transfeer_voucher_item::class,'transfeer_voucher_id');
    }
    public function itemsCount()
    {
        $count = 0;
        foreach ($this->items as $value) {
            if ($value->return == 0) {
                $count += $value->amount;
            }
        }
        return $count;
    }

    public function productsListHtml()
    {
        $products = '<small>';
        if ($this->items()->count() > 0) {
            foreach ($this->items()->get() as $key => $item) {
                if ($item != '' && $item->product !='') {
                    $products .= $item->product != '' ? $item->product->title : '';
                    $products .= ' | <b>الكمية:</b> '.$item['amount'];
                    $products .= '<br>';
                }
            }
        }
        $products .= '</small>';
        return $products;
    }
}
