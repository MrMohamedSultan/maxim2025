<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtherIncomePayments extends Model
{
    protected $guarded = [];

    public function otherIncome(){
        return $this->belongsTo(OtherIncome::class, 'other_income_id');
    }
}
