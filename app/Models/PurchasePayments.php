<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchasePayments extends Model
{
    protected $table = 'purchase_payments';
    protected $guarded = [];

    public function purchase(){
        return $this->belongsTo(Purchase::class,'PurchaseID');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'EmployeeID');
    }
    public function safe()
    {
        return $this->belongsTo(SafesBanks::class, 'safeID');
    }
    public function partener()
    {
        return $this->belongsTo(AccountTree::class, 'safeID');
    }
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'SupplierID');
    }
    public function paymentMethodText()
    {
        $text = '';
        if ($this->paymentMethod == 'cash') {
            $text = 'كاش';
        }
        if ($this->paymentMethod == 'bank') {
            $text = 'بنك';
        }
        if ($this->paymentMethod == 'wallet') {
            $text = 'محفظة إلكترونية';
        }
        if ($this->paymentMethod == 'Safe') {
            $text = 'خزينة الكاشير';
        }
        return $text;
    }
}
