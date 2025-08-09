<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $guarded = [];

    public function supplier(){
        return $this->belongsTo(Supplier::class,'supplier_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'EmployeeID');
    }

    public function returnInvoice(){
        return $this->hasMany(Purchase::class,'referenceID');
    }
    public function purchaseInvoice(){
        return $this->belongsTo(Purchase::class,'referenceID');
    }
    public function purchaseProducts(){
        return $this->hasMany(PurchaseProduct::class);
    }

    public function purchasePayments(){
        return $this->hasMany(PurchasePayments::class,'PurchaseID');
    }
    public function arabicDate()
    {
        return getArabicDate($this->invoice_date);
    }
    public function time()
    {
        $time = '';
        $time .= date('H:m',strtotime($this->created_at));
        $time .= date('a',strtotime($this->created_at)) == 'am' ? 'ص' : 'م';
        return $time;
    }

    public function productsListHtml()
    {
        $products = '<small>';
        if ($this->purchaseProducts()->count() > 0) {
            foreach ($this->purchaseProducts()->get() as $key => $item) {
                $item_net_price = ($item['lineNetPrice']/$item['Amount']);
                if ($this->voucherDiscount > 0) {
                    $item_discount = ($item->lineNetPriceWithTax / $this->totalAfterTaxes) * $this->voucherDiscount;
                    $item_discount = $item_discount / $item['Amount'];
                    $item_net_price = $item_net_price - $item_discount;
                }
                if ($item != '' && $item->product !='') {
                    $products .= $item->product != '' ? $item->product->title : '';
                    // $products .= ' | <b>بسعر:</b> '.$item_net_price;
                    $products .= ' | <b>بسعر:</b> '.$item['Price'];
                    $products .= '<br>';
                }
            }
        }
        $products .= '</small>';
        return $products;
    }

    public function totals()
    {
        $return = 0;
        if ($this->returnInvoice()->count() > 0) {
            $return = $this->returnInvoice()->sum('totalAfterTaxes');
        }
        $total_paid = $this->purchasePayments()->sum('amount');
        $net_total = $this->totalAfterTaxes;
        $net_rest = $net_total - $total_paid;
        $netWithTax = ($this->total + $this->taxes + $this->lines_taxes)
                        - ($this->voucherDiscount + $this->linesDiscount);
        $totals = [
            'total_paid' => $total_paid,
            'net_total' => $net_total,
            'netWithTax' => $netWithTax,
            'net_rest' => $netWithTax - $return
        ];
        return $totals;
    }
    public function branch()
    {
        return $this->belongsTo(Branches::class,'branch_id');
    }

    public function attachmentsArray()
    {
        $arr = [];
        if ($this->Attachments != '') {
            $arr = unserialize(base64_decode($this->Attachments));
        }
        return $arr;
    }

    public function getAttachmentImageLink($image)
    {
        $link = '';
        if (in_array($image,$this->attachmentsArray())) {
            $link = asset('uploads/purchases/'.$this->id.'/'.$image);
        }
        return $link;
    }

    public function attachmentsHtml()
    {
        $arr = $this->attachmentsArray();
        $html = '';
        if (is_array($arr)) {
            if (count($arr) > 0) {
                foreach ($arr as $key => $value) {
                    $html .= '<div class="col-4" id="row_photo_'.$key.'">';
                    $html .= '<img class="img-fluid my-1" src="'.$this->getAttachmentImageLink($value).'" alt="avatar" width="100%">';
                    $html .= '<div class="col-12">';
                    $delete = route('admin.purchases.deletePhoto',['id'=>$this->id,'photo'=>$value,'X'=>$key]);
                    $html .= '<button type="button" class="btn btn-icon btn-danger" onclick="';
                    $html .= "confirmDelete('".$delete."','photo_".$key."')";
                    $html .= '">';
                    $html .= '<i data-feather="trash-2"></i>';
                    $html .= '</button>';
                    $html .= '</div>';
                    $html .= '</div>';
                }
            }
        }
        return $html;
    }
}
