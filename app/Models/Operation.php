<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operation extends Model
{
    protected $guarded = [];
    public function entries(){
        return $this->hasMany(Entry::class,'operation_id');
    }
    public function debits(){
        return $this->entries()->where('debit','!=',null);
    }
    public function credits(){
        return $this->entries()->where('credit','!=',null);
    }
    public function purchase()
    {
        return $this->belongsTo(Purchase::class,'linked_id');
    }
}
