<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $guarded = [];
    public function casher()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function time()
    {
        $time = '';
        $time .= date('H:m',strtotime($this->created_at));
        $time .= date('a',strtotime($this->created_at)) == 'am' ? 'ص' : 'م';
        return $time;
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }
    public function safe()
    {
        return $this->belongsTo(User::class, 'safe_id');
    }
}
