<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtherIncome extends Model
{
    protected $guarded = [];

    public function otherIncomePayments(){
        return $this->hasMany(OtherIncomePayments::class, 'other_income_id');
    }

    public function otherIncomeProducts(){
        return $this->hasMany(OtherIncomeProducts::class, 'other_income_id');
    }
}
