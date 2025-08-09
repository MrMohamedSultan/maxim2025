<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MoneyTransfeers extends Model
{
    protected $guarded = [];
    //
    public function fromSafe()
    {
        if ($this->from_type == 'safe') {
            return $this->belongsTo(SafesBanks::class,'from_safe_id');
        } else {
            return $this->belongsTo(AccountTree::class,'from_safe_id');
        }
    }
    public function toSafe()
    {
        if ($this->to_type == 'safe') {
            return $this->belongsTo(SafesBanks::class,'to_safe_id');
        } elseif ($this->to_type == 'safe') {
            return $this->belongsTo(AccountTree::class,'to_safe_id');
        } else {
            return $this->belongsTo(AccountTree::class,'to_safe_id');
        }
    }
}
