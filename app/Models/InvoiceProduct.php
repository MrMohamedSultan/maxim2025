<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceProduct extends Model
{
    protected $guarded = [];

    public function invoice(){
        return $this->belongsTo(Invoice::class, 'InvoiceID');
    }
    public function product(){
        return $this->belongsTo(Product::class, 'ProductID');
    }

}
