<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transfeer_voucher_item extends Model
{
    //
    protected $guarded = [];
    public function product()
    {
        return $this->belongsTo(Product::class,'product_id');
    }
    public function fromBranch()
    {
        return $this->belongsTo(Branches::class,'from_branch');
    }
    public function toBranch()
    {
        return $this->belongsTo(Branches::class,'to_branch');
    }
}
