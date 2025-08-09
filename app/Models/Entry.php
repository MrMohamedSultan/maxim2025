<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entry extends Model
{
    protected $guarded = [];
    public function operation(){
        return $this->belongsTo(Operation::class,'operation_id');
    }
    public function account()
    {
        return $this->belongsTo(AccountTree::class,'account_tree_id');
    }

}
