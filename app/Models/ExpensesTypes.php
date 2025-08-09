<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpensesTypes extends Model
{
    //
    protected $guarded = [];
    public function account() {
        return $this->hasOne(AccountTree::class,'linked_id','id')->where('type','expenses_type');
    }
    public function expanses() {
        return $this->hasMany(Expenses::class, 'Type');
    }
}
