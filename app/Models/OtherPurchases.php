<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtherPurchases extends Model
{
    protected $guarded = [];

    public function otherPurchaseProducts(){
        return $this->hasMany(OtherPurchasePoducts::class);
    }

    public function otherPurchasePayments(){
        return $this->hasMany(OtherPurchasePayments::class);
    }
}
