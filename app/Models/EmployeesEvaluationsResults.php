<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeesEvaluationsResults extends Model
{
    //
    protected $guarded = [];
    public function evaluation()
    {
        return $this->belongsTo(EmployeesEvaluations::class, 'evaluation_id');
    }
    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
