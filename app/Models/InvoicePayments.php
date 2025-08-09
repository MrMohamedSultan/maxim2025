<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoicePayments extends Model
{
    protected $guarded = [];
    protected $table = 'invoice_payments';

    public function invoice(){
        return $this->belongsTo(Invoice::class, 'InvoiceID');
    }
    public function partener()
    {
        return $this->belongsTo(AccountTree::class, 'safeID');
    }
    public function safe(){
        return $this->belongsTo(SafesBanks::class, 'safeID');
    }
    public function casher(){
        return $this->belongsTo(User::class, 'EmployeeID');
    }
    public function operation(){
        return $this->belongsTo(Operation::class, 'operation_id');
    }
    public function client(){
        return $this->belongsTo(Clients::class, 'ClientID');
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
    public function getTypeIdentifierAttribute()
    {
        return 'payment';
    }
}
