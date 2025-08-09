<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clients extends Model
{
    protected $guarded = [];
    //
    public function employee() {
        return $this->belongsTo(User::class,'UID');
    }
    public function followups()
    {
        return $this->hasMany(ClientFollowUps::class,'ClientID');
    }
    public function accounts()
    {
        return $this->hasMany(AccountTree::class,'linked_id')->whereIn('type', ['clients_26','clients_27','clients_28']);
    }
    public function account()
    {
        return $this->hasOne(AccountTree::class,'linked_id')->where('type', 'clients');
    }
    public function lastFollowUp()
    {
        return $this->followups()->where('offerResponse','!=',null)->orderBy('id','desc')->first();
    }
    public function source()
    {
        return $this->belongsTo(ClientSources::class,'referral');
    }
    public function sourceText()
    {
        $text = '-';
        if ($this->source != '') {
            $text = $this->source->name;
        } elseif (isset(refferalList('ar')[$this->referral])) {
            $text = refferalList('ar')[$this->referral];
        }
        return $text;
    }


    public function sales(){
        return $this->hasMany(Invoice::class,'ClientID');
    }
    public function salesTotals($fromDate = null,$toDate = null)
    {
        $totalSales =  $this->sales()->whereIn('type',['rent','sale'])->where('Status','new')->sum('totalAfterTaxes');
        $totalReturns = $this->sales()->whereIn('type',['return_sale','return_rent'])->sum('Total')
                        - ($this->sales()->whereIn('type',['return_sale','return_rent'])->sum('linesDiscount')
                            + $this->sales()->whereIn('type',['return_sale','return_rent'])->sum('voucherDiscount'))
                        + $this->sales()->whereIn('type',['return_sale','return_rent'])->sum('lines_taxes');
        $totals = [
            'totalSales' => number_format($this->sales()->whereIn('type',['rent','sale'])->where('Status','new')->sum('totalAfterTaxes')),
            'totalSalesAfterDiscount' => number_format($this->sales()->whereIn('type',['rent','sale'])->where('Status','new')->sum('totalAfterTaxes')),
            'totalReturns' => number_format($totalReturns)
        ];
        $totals['netSales'] = number_format($totalSales - $totalReturns);

        return $totals;
    }
    public function payments()
    {
        return $this->hasMany(InvoicePayments::class, 'ClientID');
    }
    public function paymentsTotal($fromDate = null,$toDate = null)
    {
        $net = filter_var($this->salesTotals()['netSales'], FILTER_SANITIZE_NUMBER_INT) - $this->payments()->whereIn('type',['rent','sale'])->sum('amount');
        $totals = [
            'salesPayments' => $this->payments()->whereIn('type',['rent','sale'])->sum('amount'),
            'returnPayments' => $this->payments()->whereIn('type',['return_sale','return_rent'])->sum('amount'),
            'net' => $net
        ];
        return $totals;
    }
}
