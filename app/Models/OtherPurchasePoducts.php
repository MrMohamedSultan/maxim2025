<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtherPurchasePoducts extends Model
{
    protected $guarded = [];
    protected $table = 'other_purchase_products';


    public function otherPurchase(){
        return $this->belongsTo(OtherPurchases::class);
    }
}
