<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAmounts extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function branch()
    {
        return $this->belongsTo(Branches::class,'branch_id');
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function category()
    {
        return $this->product->category();
    }
}
