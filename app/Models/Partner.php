<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $guarded = [];

    public function account($type = 'partner_account')
    {
        return $this->hasMany(AccountTree::class,'linked_id')->where('type',$type)->first();
    }
}
