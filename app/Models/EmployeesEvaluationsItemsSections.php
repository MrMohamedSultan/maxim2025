<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeesEvaluationsItemsSections extends Model
{
    protected $guarded = [];
    public function items()
    {
        return $this->hasMany(EmployeesEvaluationsItems::class, 'section_id');
    }
}
