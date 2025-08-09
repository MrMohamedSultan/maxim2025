<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryRequest extends Model
{
    //
    protected $guarded = [];
    public function user()
    {
        return $this->belongsTo(User::class,'UID');
    }
    public function employee()
    {
        return $this->belongsTo(User::class,'EmployeeID');
    }
    public function safe() {
        return $this->belongsTo(SafesBanks::class,'safe_id');
    }
    public function partener() {
        return $this->belongsTo(Partner::class,'safe_id');
    }

}
