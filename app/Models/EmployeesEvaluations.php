<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeesEvaluations extends Model
{
    //
    protected $guarded = [];
    public function results()
    {
        return $this->hasMany(EmployeesEvaluationsResults::class, 'evaluation_id');
    }
    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function finalResult()
    {
        $full_mark = $this->results()->whereNotNull('evaluation')->count() * 3;
        $total = $this->results()->sum('evaluation');
        if ($full_mark == 0) {
            return '-';
        }
        $total = ($total/$full_mark) * 100;
        // return 'إجمالي: '.$total.' من '.$full_mark;
        return 'إجمالي: '.round($total,2).' من 100';
    }
}
