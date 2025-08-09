
@extends('AdminPanel.layouts.master')
@section('content')
<?php
    if(isset($_GET['dress'])){
        if($_GET['dress'] == 'yes'){
            $productType = 'dress';
        }else{
            $productType = 'barcode';
        }
    }else{
        $productType = 'barcode';
    }
?>

<!-- Bordered table start -->
    <div class="row">
        <div class="col-12">
            <div class="card">

                <form action="{{ route('admin.invoices.store',['cate'=>$_GET['cate']]) }}" method="POST" class="form-validate">
                    @csrf
                    <div class="row invoice-preview">
                        <div class="col-lg-12">
                            <div class="card">
                                <!-- بيانات الفاتورة الأولية -->
                                <div class="row pt-3 m-0">
                                    <input type="hidden" name="Type" value="rent">
                                    <input type="hidden" name="Status" value="new">
                                    <input type="hidden" name="productType" value="{{ $productType }}">
                                    {{-- <input type="hidden" name="InvoiceDate" value="{{date('Y-m-d')}}"> --}}
                                    <div class="col-md-8">
                                        <input type="hidden" name="voucherType" id="voucherType" value="rent">
                                        @include('AdminPanel.invoices.includes.timeDetails')
                                    </div>
                                    <div class="col-md-4 text-center">
                                        @if (getSettingImageLink('logo') != '')
                                            <img src="{{getSettingImageLink('logo')}}" height="90" alt="">
                                        @endif
                                    </div>
                                </div>

                                <!-- بيانات الفاتورة الأساسية -->

                                <div class="row p-2">
                                    <!-- المنتجات -->
                                    <div class="col-md-8" id="">
                                        <div class="divider divider-left mb-1">
                                            <div class="divider-text">
                                                المنتجات بالفاتورة
                                            </div>
                                        </div>
                                        <div id="repeatableAddProduct">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="product"> أختر المنتج:</label>
                                                        {{Form::select('product[]',[],'',['class'=>'select2-products-ajax form-control form-control-sm','data-live-search'=>'true','onchange'=>'getProductDetails(this,"sale")','required'])}}
                                                        {{-- <select class="selectpicker form-control productSelect" data-select2-id="3" data-live-search="true" id="role" name="product[]" onchange="getProductDetails(this,'sale')" required>
                                                            <option value="" selected>أختر من المنتجات</option>
                                                            @foreach (getProductsList($_GET['cate']) as $key => $product)
                                                                <option {{ old('product') == $key ? 'selected' : '' }} value="{{$key}}">{{$product}}</option>
                                                            @endforeach
                                                        </select> --}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="Amount"> عدد القطع:</label>
                                                        <input type="number" class="form-control form-control-sm" placeholder="0" value="" onkeyup="updateInvoiceTotals(this)" name="Amount[]" id="amount" required/>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="Price">سعر القطعة:</label>
                                                        <input type="number" class="form-control form-control-sm" placeholder="0" value="" onkeyup="updateInvoiceTotals(this)" name="Price[]" id="SinglePrice" required/>
                                                    </div>
                                                </div>

                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="lineTotalPrice">إجمالي</label>
                                                        {{Form::number('lineTotalPrice[]',0,['class'=>'form-control form-control-sm lineTotalPrice','id'=>'lineTotalPrice','readonly'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="lineDiscountPrice">خصم الصنف:</label>
                                                        {{Form::number('lineDiscountPrice[]',0,['class'=>'form-control form-control-sm lineDiscountPrice','id'=>'lineDiscountPrice','onkeyup'=>'updateInvoiceTotals(this)','required'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label text-nowrap" for="lineDiscountPriceForUnit">خصم الصنف للوحدة:</label>
                                                        {{Form::number('lineDiscountPriceForUnit[]',0,['class'=>'form-control form-control-sm lineDiscountPriceForUnit','id'=>'lineDiscountPriceForUnit','readonly'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label text-nowrap" for="lineNetPrice">إجمالي بعد الخصم</label>
                                                        <input type="hidden" id="lineTotalDiscount" value="0">
                                                        {{Form::number('lineNetPrice[]',0,['class'=>'form-control form-control-sm lineNetPrice','id'=>'lineNetPrice','readonly'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label text-nowrap" for="lineAllowdDiscountPrice">خصم مسموح به للصنف:</label>
                                                        {{Form::number('lineAllowdDiscountPrice[]',0,['class'=>'form-control form-control-sm lineAllowdDiscountPrice','id'=>'lineAllowdDiscountPrice','readonly'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label text-nowrap" for="lineAllowdDiscountForUnit">خصم مسموح به للوحدة:</label>
                                                        {{Form::number('lineAllowdDiscountForUnit[]',0,['class'=>'form-control form-control-sm lineAllowdDiscountForUnit','id'=>'lineAllowdDiscountForUnit','readonly'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label text-nowrap" for="lineTotalAfterAllDiscounts">الإجمالي بعد الخصومات:</label>
                                                        {{Form::number('lineTotalAfterAllDiscounts[]',0,['class'=>'form-control form-control-sm lineTotalAfterAllDiscounts','id'=>'lineTotalAfterAllDiscounts','readonly'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="lineTaxType">نوع الضريبة</label>
                                                        {{Form::select('lineTaxType[]',[
                                                            'taxable' => 'خاضع للضريبة',
                                                            'noneTaxable' => 'غير خاضع للضريبة',
                                                            'withTaxes' => 'ضريبة'
                                                        ],'',['class'=>'form-select form-control-sm lineTaxType','id'=>'lineTaxType'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="lineTax">ضريبة الصنف (%)</label>
                                                        {{Form::select('lineTax[]',getTaxesTypesList(),'',['class'=>'form-select form-control-sm lineTax','id'=>'lineTax','onkeyup'=>'updateInvoiceTotals(this)'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="lineTaxes">قيمة الضريبة:</label>
                                                        {{Form::number('lineTaxesAmount[]',0,['class'=>'form-control form-control-sm lineTaxes','id'=>'lineTaxes','readonly'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="lineNetPriceWithTax">صافي بعد الضريبة</label>
                                                        {{Form::number('lineNetPriceWithTax[]',0,['class'=>'form-control form-control-sm lineNetPriceWithTax','id'=>'lineNetPriceWithTax','readonly'])}}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-1">
                                            <label class="form-label" for="Notes">ملحوظات:</label>
                                            {{Form::textarea('Notes','',['class'=>'form-control','rows'=>'3'])}}
                                            @error('Notes')
                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                            @enderror
                                        </div>
                                        <div class="mb-1">
                                            <label class="form-label" for="insurance_amount">مبلغ التأمين:</label>
                                            {{Form::text('insurance_amount','',['class'=>'form-control'])}}
                                            @error('insurance_amount')
                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                            @enderror
                                        </div>


                                        <div id="totalCounts">
                                            <hr>
                                            <div class="card-body invoice-padding pb-0">
                                                <div class="row">
                                                    <div class="my-1 col-md-2">
                                                        <b>الإجمالي:</b>
                                                        <span id="voucherSubTotal">0</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>خصم الأصناف:</b>
                                                        <span id="voucherTotalDiscountForLines">0</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-4">
                                                        <div class="input-group">
                                                            <span class="input-group-text"><b>الخصم المسموح:</b></span>
                                                            <input type="text" class="form-control" id="voucherDiscount" name="voucherDiscount" onkeyup="updateInvoiceTotals(this)">
                                                            <span class="input-group-text" id="basic-addon2">ج.م</span>
                                                        </div>
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>إجمالي الخصومات:</b>
                                                        <span id="voucherTotalDiscount">0</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>إجمالي بعد الخصومات:</b>
                                                        <span id="voucherTotalAfterDiscounts">0</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-5">
                                                        <div class="input-group">
                                                            <span class="input-group-text"><b>ضريبة الفاتورة:</b></span>
                                                            {{Form::select('voucherTax',getTaxesTypesList(),'',['class'=>'form-select form-control-sm voucherTax','id'=>'voucherTax','onkeyup'=>'updateInvoiceTotals(this)'])}}
                                                        </div>
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>إجمالي الضرائب:</b>
                                                        <span id="voucherTotalTax">0</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-3 btn btn-info">
                                                        <b>الصافي:</b>
                                                        <span id="voucherNetTotal">0</span> ج.م
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @if (isset($_GET['dress']))
                                            @if ($_GET['dress'] == 'yes')
                                                @include('AdminPanel.invoices.includes.dressMesures')
                                            @endif
                                        @endif
                                        <div class="row">
                                            <div class="col-12 d-flex flex-sm-row flex-column mt-2">
                                                <button type="submit" class="btn btn-primary mb-1 mb-sm-0 me-0 me-sm-1">حفظ</button>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- الباركود والإجمالي والخصم وبيانات العميل -->
                                    <div class="col-md-4 text-left">
                                        <div class="form-group">
                                            <label for="DeliverDate">ميعاد التسليم:</label>
                                            <input type="date" class="form-control" name="DeliverDate" value="{{ old('DeliverDate') }}" placeholder="تاريخ التسليم" required>
                                            @error('DeliverDate')
                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="WeddingDate">ميعاد الفرح:</label>
                                            <input type="date" class="form-control" name="WeddingDate" value="{{ old('WeddingDate') }}" placeholder="تاريخ التسليم" required>
                                            @error('WeddingDate')
                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="BackDate">ميعاد الاسترداد:</label>
                                            <input type="date" class="form-control" name="BackDate" value="{{ old('BackDate') }}" placeholder="تاريخ الاسترداد" required>
                                            @error('BackDate')
                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                            @enderror
                                        </div>


                                        @include('AdminPanel.invoices.includes.chooseClient')

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
