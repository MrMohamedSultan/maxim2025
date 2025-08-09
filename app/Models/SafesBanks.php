<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafesBanks extends Model
{
    //
    protected $guarded = [];
    public function Shift()
    {
        return $this->hasMany(Shift::class, 'safe_id');
    }
    public function revenues()
    {
        return $this->hasMany(InvoicePayments::class, 'safeID')->whereIn('Type',['rent','sale']);
    }
    public function returns()
    {
        return $this->hasMany(InvoicePayments::class, 'safeID')->whereNotIn('Type',['rent','sale']);
    }
    public function parchasesPayments()
    {
        return $this->hasMany(PurchasePayments::class, 'safeID');
    }
    public function transfeersIn()
    {
        return $this->hasMany(MoneyTransfeers::class,'to_safe_id')->where('to_type','safe');
    }
    public function transfeersOut()
    {
        return $this->hasMany(MoneyTransfeers::class,'from_safe_id')->where('from_type','safe');
    }
    public function revenuesWithOutTransfeers()
    {
        $amount = 0;
        // if ($this->revenues()->where('Type','transfeerFromAnother')->count() > 0) {
        //     $amount = $this->revenues()->where('Type','transfeerFromAnother')->sum('amount');
        // }
        return $amount;
    }
    public function expenses()
    {
        return $this->hasMany(Expenses::class,'safe_id');
    }
    public function expensesWithOutTransfeers()
    {
        $amount = 0;
        if ($this->expenses()->where('Type','transfeerToAnother')->count() > 0) {
            $amount = $this->expenses()->where('Type','transfeerToAnother')->sum('Expense');
        }
        return $amount;
    }
    public function salaryRequests()
    {
        return $this->hasMany(SalaryRequest::class,'safe_id');
    }
    public function totals()
    {
        $totals = [
            'revenues' => $this->revenues()->sum('amount'),
            'transfeersIn' => $this->transfeersIn()->sum('amount'),
            'transfeersOut' => $this->transfeersOut()->sum('amount'),
            'expenses' => $this->expenses()->sum('Expense'),
            'purchases' => $this->parchasesPayments()->sum('amount'),
            'salaries' => $this->salaryRequests()->sum('DeliveredSalary'),
            'return_payments' => $this->returns()->sum('amount')
        ];
        $totals['income'] = $totals['revenues'] + $totals['transfeersIn'];
        $totals['singleTotal'] = $totals['revenues'] + $totals['transfeersIn'];
        $totals['outcome'] = $totals['expenses'] + $totals['transfeersOut'] + $totals['purchases'] + $totals['salaries'] + $totals['return_payments'];
        $totals['balance'] = $totals['income'] - $totals['outcome'];
        return $totals;
    }
    public function TypeText()
    {
        return safeTypes()[$this->mainAcc_id];
    }
    public function branch()
    {
        return $this->belongsTo(Branches::class,'branch_id');
    }
    public function account() {
        return $this->hasOne(AccountTree::class,'linked_id')->where('type',$this->Type);
    }
    public function lastBalance() {
        $net = 0;
        return $net;
    }
}
