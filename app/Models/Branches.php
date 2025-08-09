<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branches extends Model
{
    //
    protected $guarded = [];

    public function users()
    {
        return $this->belongsTo(User::class,'branch_id');
    }
    public function clients()
    {
        return $this->belongsTo(Clients::class,'branch_id');
    }
    public function safes()
    {
        return $this->belongsTo(SafesBanks::class,'branch_id');
    }
    public function revenues()
    {
        return $this->hasMany(InvoicePayments::class,'branch_id')->whereIn('Type',['rent','sale']);
    }
    public function expenses()
    {
        return $this->hasMany(Expenses::class,'branch_id');
    }
    public function totals()
    {
        $totals = [
            'income' => $this->revenues()->sum('amount'),
            'outcome' => $this->expenses()->sum('Expense'),
            'salaries' => 0
        ];
        $totals['balance'] = $totals['income'] - $totals['outcome'] - $totals['salaries'];
        return $totals;
    }
    function accounts() {
        $list = [
            'branch_cash_safe', 'branch_bank_safe', 'branch_wallet_safe'
        ];
        return $this->hasMany(AccountTree::class, 'linked_id')->whereIn('type',$list);
    }
    function clientsAccounts() {
        return $this->hasMany(AccountTree::class, 'linked_id')->whereIn('mainAcc_id',[26,27,28])->where('branch_id',$this->id);
    }

    public function getFullInventoryFromAccounts()
    {
        return 0;
    }
}
