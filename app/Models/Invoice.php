<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $guarded = [];

    public function client()
    {
        return $this->belongsTo(Clients::class, 'ClientID');
    }
    public function branch()
    {
        return $this->belongsTo(Branches::class, 'branch_id');
    }
    public function salesMan()
    {
        return $this->belongsToMany(User::class,SalesManVouchers::class,'invoice_id', 'user_id')
                    ->withPivot('commission_rate', 'commission_ammount', 'type','user_position','status')->withTimestamps();
    }
    public function salesManHtml()
    {
        $salesMan = '';
        if ($this->salesMan()->where('user_position','sales')->count() > 0) {
            foreach ($this->salesMan()->where('user_position','sales')->get() as $key => $user) {
                if ($user != '') {
                    $salesMan .= $user['name'];
                    if (($key+1) > $this->salesMan()->where('user_position','sales')->count()) {
                        $salesMan .= ',';
                    }
                }
            }
        }
        return $salesMan;
    }
    public function warshaResposible()
    {
        $responsible = '';
        if ($this->salesMan()->where('user_position','warsha')->count() > 0) {
            $user = $this->salesMan()->where('user_position','warsha')->first();
            if ($user != '') {
                $responsible = $user['name'];
            }
        }
        return $responsible;
    }
    public function warshaReceiver()
    {
        $responsible = '';
        if ($this->salesMan()->where('user_position','warshaOut')->count() > 0) {
            $user = $this->salesMan()->where('user_position','warshaOut')->first();
            if ($user != '') {
                $responsible = $user['name'];
            }
        }
        return $responsible;
    }

    public function category(){
        return $this->belongsTo(Category::class, 'cate');
    }
    public function invoicePayments(){
        return $this->hasMany(InvoicePayments::class, 'InvoiceID');
    }
    public function accountOperations()
    {
        return $this->hasMany(Operation::class, 'linked_id')
                    ->whereIn('type', ['rent', 'rent_cost', 'sales', 'sales_cost']);
    }
    public function invoiceLogs(){
        return $this->hasMany(InvoiceLog::class, 'invoice_id');
    }
    public function invoiceFilterLogs(){
        return $this->invoiceLogs()->where('type',$this->Type);
    }
    public function paymentsTotals()
    {
        $total_paid = $this->invoicePayments()->sum('amount');
        $rest = $this->totalAfterTaxes - $total_paid;
        return [
            'net' => $this->Total - $this->Discount,
            'total_paid' => $total_paid > 0 ? $total_paid : '0',
            'rest' => $rest > 0 ? $rest : '0'
        ];
    }

    public function invoiceProducts(){
        return $this->hasMany(InvoiceProduct::class, 'InvoiceID');
    }

    public function productsListHtml()
    {
        $products = '<small>';
        if ($this->invoiceProducts()->count() > 0) {
            foreach ($this->invoiceProducts()->get() as $key => $item) {
                if ($item != '' && $item->product !='') {
                    $products .= $item->product != '' ? $item->product->title : '';
                    $products .= ' | <b>بسعر:</b> '.$item['lineTotalPrice'];
                    $products .= '<br>';
                }
            }
        }
        $products .= '</small>';
        return $products;
    }

    public function arabicDate()
    {
        return getArabicDate($this->InvoiceDate);
    }
    public function time()
    {
        $time = '';
        $time .= date('H:m',strtotime($this->created_at));
        $time .= date('a',strtotime($this->created_at)) == 'am' ? 'ص' : 'م';
        return $time;
    }
    public function arabicPosition()
    {
        $position = 'لم يتم التحديد بعد';
        switch ($this->position) {
            case 'casher':
                $position = "لدى الكاشير";
                break;
            case 'warsha':
                $position = "جاري العمل بالورشة من خلال المسؤل: <b>".$this->warshaResposible()."</b>";
                break;
            case 'client':
                $position = "تم التسليم للعميل";
                break;
            case 'store':
                $position = "تم الاسترداد إلى المخزن";
                break;
            case 'warshaDone':
                $position = 'تم الإنتهاء في الورشه وفي إنتظار الإستلام من مسؤل الورشة: <b>'.$this->warshaResposible().'</b>';
                break;
            case 'warshaOut':
                $position = 'تم الإستلام من الورشة بواسطة: <b>'.$this->warshaReceiver().'</b>';
                break;
            case 'warshaPinding':
                $position = 'تم النقل إلى الورشة وفي انتظار بدء العمل';
                break;
        }
        return $position;
    }
    public function rentalDays(Type $var = null)
    {
        return $this->hasMany(RentalDay::class, 'InvoiceID');
    }
    public function invoiceMeasurements($En_name = null)
    {
        $measurements = [
            'SleeveLength' => 'طول الكم',
            'AlZand' => 'الزند',
            'ShoulderWidth' => 'عرض الكتف',
            'Chest' => 'الصدر',
            'Bracelets' => 'الأساور',
            'Central' => 'الوسط',
            'ChestLength' => 'طول الصدر',
            'Corsage' => 'الكورساج',
            'TotalLength' => 'الطول الكلي',
            'Back' => 'الهنش',
            'DressSize' => 'مقاس الفستان'
        ];
        if ($En_name != null) {
            return $measurements[$En_name];
        } else {
            return $measurements;
        }
    }
    public function printableMeasurements()
    {
        $measurements = [
            'SleeveLength', 'AlZand', 'ShoulderWidth',
            'Chest', 'Bracelets', 'Central',
            'ChestLength', 'Corsage', 'TotalLength',
            'Back', 'DressSize'
        ];
        $filled_measurements = [];
        foreach ($this->invoiceMeasurements() as $key => $value) {
            if ($this->$key != '') {
                $filled_measurements[] = [
                                            'name' => $value,
                                            'measurement' => $this->$key
                                        ];
            }
        }
        $table = '';
        if (count($filled_measurements) > 0) {
            $table .= '<table class="table mb-0"><tbody><tr>';
            foreach ($filled_measurements as $counter => $measurement) {
                $table .= '<td>'.$measurement['name'].':</td>';
                $table .= '<td>'.$measurement['measurement'].'</td>';
                if (($counter + 1) % 3 == 0) {
                    $table .= '</tr><tr>';
                }
            }
            $table .= '</tr></tbody></table>';
        }
        return $table;
    }


    public function hasReturnInvoice()
    {
        return $this->hasOne(Invoice::class, 'referenceID');
    }

    public function originalInvoice()
    {
        return $this->belongsTo(Invoice::class, 'referenceID');
    }

    public function getTypeIdentifierAttribute()
    {
        return 'invoice';
    }
}
