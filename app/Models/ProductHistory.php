<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductHistory extends Model
{
    use HasFactory;
    protected $guarded = [];
    function branch() {
        return $this->belongsTo(Branches::class,'branch_id');
    }
    public function movementTxt() {
        $text = '';
        if ($this->movement_type == 'purchase_new') {
            $text = '<span class="alert alert-success alert-sm px-2"><small>فاتورة شراء</small></span>';
        }
        if ($this->movement_type == 'purchase_return') {
            $text = '<span class="alert alert-danger alert-sm px-2"><small>مرتجعات شراء</small></span>';
        }
        if ($this->movement_type == 'sale') {
            $text = '<span class="alert alert-warning alert-sm px-2"><small>فاتورة بيع</small></span>';
        }
        if ($this->movement_type == 'rent') {
            $text = '<span class="alert alert-warning alert-sm px-2"><small>فاتورة تأجير</small></span>';
        }
        if (in_array($this->movement_type, ['return_sale','return_rent'])) {
            $text = '<span class="alert alert-danger alert-sm px-2"><small>مردود بيع/تأجير</small></span>';
        }
        return $text;
    }
    public function movementDescription() {
        $text = '';
        if ($this->movement_type == 'purchase_new') {
            $text = 'فاتورة شراء من المورد: ';
            $text .= $this->invoice->supplier->CompanyName ?? 'مورد محذوف';
        }
        if ($this->movement_type == 'purchase_return') {
            $text = 'فاتورة مردود شراء إلى المورد: ';
            $text .= $this->invoice->supplier->CompanyName ?? 'مورد محذوف';
        }
        if ($this->movement_type == 'sale') {
            $text = 'فاتورة بيع إلى العميل: ';
            $text .= $this->invoice->client->Name ?? 'عميل محذوف';
        }
        if ($this->movement_type == 'rent') {
            $text = 'فاتورة تأجير إلى العميل: ';
            $text .= $this->invoice->client->Name ?? 'عميل محذوف';
        }
        if ($this->movement_type == 'return_sale') {
            $text = 'فاتورة مردودات مبيعات من العميل: ';
            $text .= $this->invoice->client->Name ?? 'عميل محذوف';
        }
        if ($this->movement_type == 'return_rent') {
            $text = 'فاتورة مردودات تأجير من العميل: ';
            $text .= $this->invoice->client->Name ?? 'عميل محذوف';
        }
        return $text;
    }
    function invoice() {
        if (in_array($this->movement_type,['purchase_new','purchase_return'])) {
            return $this->belongsTo(Purchase::class,'movement_linked_id');
        }
        if (in_array($this->movement_type,['sale','rent','return_sale','return_rent'])) {
            return $this->belongsTo(Invoice::class,'movement_linked_id');
        }
    }
    function invoiceItem() {
        if (in_array($this->movement_type,['purchase_new','purchase_return'])) {
            return $this->invoice->purchaseProducts()->where('product_id',$this->product_id)->first();
        }
        if (in_array($this->movement_type,['sale','rent','return_sale','return_rent'])) {
            return $this->invoice() != '' ? $this->invoice->invoiceProducts()->where('ProductID',$this->product_id)->first() : '';
        }
    }
    function product() {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
