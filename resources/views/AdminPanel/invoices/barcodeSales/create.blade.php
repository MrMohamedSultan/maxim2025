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
    <div class="row">
        <div class="col-12">
            <div class="card">
                <form action="{{ route('admin.invoices.store.sale') }}" method="POST" class="form-validate">
                    @csrf
                    <div class="row invoice-preview">
                        <div class="col-lg-12">
                            <div class="card">
                                <!-- بيانات الفاتورة الأولية -->
                                <div class="row pt-3 m-0">
                                    <input type="hidden" name="Type" value="sale">
                                    <input type="hidden" name="Status" value="new">
                                    <input type="hidden" name="productType" value="{{ $productType }}">
                                    {{-- <input type="hidden" name="InvoiceDate" value="{{date('Y-m-d')}}"> --}}
                                    <div class="col-md-8">
                                        @include('AdminPanel.invoices.includes.timeDetails')
                                    </div>
                                    <div class="col-md-4 text-center">
                                        @if (getSettingImageLink('logo') != '')
                                            <img src="{{getSettingImageLink('logo')}}" height="90" alt="">
                                        @endif
                                    </div>
                                </div>

                                <!-- بيانات الفاتورة الأساسية -->

                                <div class="col-12">
                                    <div class="divider divider-left-center mb-1">
                                        <div class="divider-text">
                                            المنتجات بالفاتورة
                                        </div>
                                    </div>
                                </div>
                                <div class="row p-2">
                                    <!-- المنتجات -->
                                    <div class="col-md-8" id="">
                                        <div id="repeatableProducts"></div>
                                        <div id="totalCounts">
                                            <hr>
                                            <div class="card-body invoice-padding pb-0">
                                                <div class="row invoice-sales-total-wrapper">
                                                    <div class="col-md-6 d-flex justify-content-start order-md-2 order-1">
                                                        <div class="invoice-total-wrapper">
                                                            <div class="invoice-total-item">
                                                                <p class="invoice-total-title">الإجمالي:</p>
                                                                <p class="invoice-total-amount"><span id="TotalSum">0</span> ج.م</p>
                                                            </div>
                                                            @if(userCan(['Admin','add_discount']))
                                                                <div class="invoice-total-item mt-1 mb-1">
                                                                    <p class="invoice-total-title">خصم:</p>
                                                                    <p class="invoice-total-amount">
                                                                        <div class="input-group">
                                                                            {{ Form::text('Discount','',array('id'=>'Discount','class'=>'form-control','onkeyup'=>'calculateTotals("sale")')) }}
                                                                            <div class="input-group-append">
                                                                                <span class="input-group-text" id="basic-addon2">ج.م</span>
                                                                            </div>
                                                                        </div>
                                                                    </p>
                                                                </div>
                                                            @endif
                                                            {{-- <div class="invoice-total-item">
                                                                <p class="invoice-total-title">ضريبة:</p>
                                                                <p class="invoice-total-amount">0%</p>
                                                            </div> --}}
                                                            <hr class="my-50">
                                                            <div class="invoice-total-item">
                                                                <p class="invoice-total-title">صافي:</p>
                                                                <p class="invoice-total-amount"><span id="restSum">0</span> ج.م</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 d-flex flex-sm-row flex-column mt-2">
                                                <button type="submit" class="btn btn-primary mb-1 mb-sm-0 me-0 me-sm-1">حفظ</button>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- الباركود والإجمالي والخصم وبيانات العميل -->
                                    <div class="col-md-4 text-left">
                                        <div class="mb-1">
                                            <label class="form-label" for="barcodeScanner">كود المنتج:</label>
                                            {{ Form::text('barcodeScanner','',array('id'=>'barcodeScanner','class'=>'form-control','autofocus', 'onmouseover'=>'this.focus();','onkeypress'=>'return (event.charCode > 47 && event.charCode < 58)')) }}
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
