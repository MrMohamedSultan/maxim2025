<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeesEvaluationsItems extends Model
{
    protected $guarded = [];
    public function section()
    {
        return $this->belongsTo(EmployeesEvaluationsItemsSections::class, 'section_id');
    }
    public function results()
    {
        return $this->hasMany(EmployeesEvaluationsResults::class, 'item_id');
    }
    public function result($evaluation_id)
    {
        $result = 0;
        $evaluation = EmployeesEvaluations::find($evaluation_id);
        if ($evaluation != '') {
            $item_result = $this->results()->where('evaluation_id',$evaluation_id)->where('employee_id',$evaluation->employee_id)->first();
            $result = $item_result != '' ? $item_result->evaluation : '';
        }
        return $result;
    }
}
