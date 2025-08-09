
@extends('AdminPanel.layouts.master')
@section('content')

    <div class="row">
        <div class="col">
            <div class="card">
                <form action="{{ route('admin.invoices.update', $invoice->id) }}" method="POST" class="form-validate">
                    @method('PUT')
                    @csrf

                    <div class="row invoice-preview">
                        <div class="col-lg-12">
                            <div class="card">
                                <!-- بيانات الفاتورة الأولية -->
                                <div class="row pt-2 pr-2 pl-2 pb-0">
                                    <div class="col-md-8">
                                        <h5>
                                            رقم الفاتورة: #{{currentInvoiceId()}}
                                        </h5>
                                        <h5>
                                            تاريخ الفاتورة:
                                            {!! getArabicDate($invoice->InvoiceDate) !!}
                                        </h5>
                                        <h5>
                                            توقيت الفاتورة: {{date('H:m')}}
                                            {{date('a') == 'am' ? 'ص' : 'م'}}
                                        </h5>
                                        <h5>
                                            الموظف:
                                            @if($invoice->salesMan != '')
                                                <?php $lastElem = end($invoice->salesMan); ?>
                                                @foreach($invoice->salesMan as $employee)
                                                    {{$employee->name}}
                                                    @if($lastElem != $employee) , @endif
                                                @endforeach
                                            @endif
                                        </h5>
                                        {{$invoice->branch->name ?? '-'}}
                                    </div>
                                    <div class="col-md-4 text-right">
                                        @if (getSettingImageLink('logo') != '')
                                            <img src="{{getSettingImageLink('logo')}}" height="90" alt="">
                                        @endif
                                    </div>
                                </div>
                                <input type="hidden" name="Type" id="voucherType" value="{{$invoice->Type}}">
                                <input type="hidden" name="branch_id" id="branch_id" value="{{$invoice->branch_id}}">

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
                                            @foreach ( $invoice->invoiceProducts as $index => $invoiceProduct )
                                                <div class="More row">
                                                    <div class="col-md-4">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="product"> أختر المنتج:</label>
                                                            <select name="product[]" class="select2-products-ajax form-control form-control-sm" data-live-search='true' onchange='getProductDetails(this,{{$invoiceProduct->Type}})' required>
                                                                <option value="{{$invoiceProduct->product->id}}" selected="selected">
                                                                    {{$invoiceProduct->product->title}}
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="Amount"> عدد القطع:</label>
                                                            <input type="number" class="form-control form-control-sm" placeholder="0" value="{{$invoiceProduct->amount}}" onkeyup="updateInvoiceTotals(this)" name="Amount[]" id="amount" required/>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="Price">سعر القطعة:</label>
                                                            <input type="number" class="form-control form-control-sm" placeholder="0" value="{{$invoiceProduct->price}}" onkeyup="updateInvoiceTotals(this)" name="Price[]" id="SinglePrice" required/>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="lineTotalPrice">إجمالي</label>
                                                            {{Form::number('lineTotalPrice[]',$invoiceProduct->lineTotalPrice,['class'=>'form-control form-control-sm lineTotalPrice','id'=>'lineTotalPrice','readonly'])}}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="lineDiscountPrice">خصم الصنف:</label>
                                                            {{Form::number('lineDiscountPrice[]',$invoiceProduct->lineDiscountPrice,['class'=>'form-control form-control-sm lineDiscountPrice','id'=>'lineDiscountPrice','onkeyup'=>'updateInvoiceTotals(this)','required'])}}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label text-nowrap" for="lineDiscountPriceForUnit">خصم الصنف للوحدة:</label>
                                                            {{Form::number('lineDiscountPriceForUnit[]',$invoiceProduct->lineDiscountPriceForUnit,['class'=>'form-control form-control-sm lineDiscountPriceForUnit','id'=>'lineDiscountPriceForUnit','readonly'])}}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label text-nowrap" for="lineNetPrice">إجمالي بعد الخصم</label>
                                                            <input type="hidden" id="lineTotalDiscount" value="{{$invoiceProduct->lineAllowdDiscountForUnit}}">
                                                            {{Form::number('lineNetPrice[]',$invoiceProduct->lineNetPrice,['class'=>'form-control form-control-sm lineNetPrice','id'=>'lineNetPrice','readonly'])}}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label text-nowrap" for="lineAllowdDiscountPrice">خصم مسموح به للصنف:</label>
                                                            {{Form::number('lineAllowdDiscountPrice[]',$invoiceProduct->lineAllowdDiscountPrice,['class'=>'form-control form-control-sm lineAllowdDiscountPrice','id'=>'lineAllowdDiscountPrice','readonly'])}}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label text-nowrap" for="lineAllowdDiscountForUnit">خصم مسموح به للوحدة:</label>
                                                            {{Form::number('lineAllowdDiscountForUnit[]',$invoiceProduct->lineAllowdDiscountForUnit,['class'=>'form-control form-control-sm lineAllowdDiscountForUnit','id'=>'lineAllowdDiscountForUnit','readonly'])}}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label text-nowrap" for="lineTotalAfterAllDiscounts">الإجمالي بعد الخصومات:</label>
                                                            {{Form::number('lineTotalAfterAllDiscounts[]',$invoiceProduct->lineTotalAfterAllDiscounts,['class'=>'form-control form-control-sm lineTotalAfterAllDiscounts','id'=>'lineTotalAfterAllDiscounts','readonly'])}}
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








                                                    {{-- <div class="col-md-4">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="product"> أختر المنتج:</label>
                                                            <select name="product[]" class="select2-products-ajax form-control form-control-sm" data-live-search='true' onchange='getProductDetails(this,{{$invoiceProduct->Type}})' required>
                                                                <option value="{{$invoiceProduct->product->id}}" selected="selected">
                                                                    {{$invoiceProduct->product->title}}
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="Amount"> عدد القطع:</label>
                                                            <input type="number" class="form-control form-control-sm" placeholder="عدد القطع" value="{{$invoiceProduct->amount}}" onkeyup="updateInvoiceTotals(this)"  name="Amount[]" id="amount" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="Price">سعر القطعة:</label>
                                                            <input type="number" class="form-control form-control-sm" placeholder="سعر القطعة" value="{{$invoiceProduct->price}}" onkeyup="updateInvoiceTotals(this)"  name="Price[]" id="SinglePrice" />
                                                        </div>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="lineTotalPrice">إجمالي</label>
                                                            {{Form::number('lineTotalPrice[]',$invoiceProduct->lineTotalPrice,['class'=>'form-control form-control-sm lineTotalPrice','id'=>'lineTotalPrice'])}}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="lineDiscountPrice">خصم الصنف:</label>
                                                            {{Form::number('lineDiscountPrice[]',$invoiceProduct->lineDiscountPrice,['class'=>'form-control form-control-sm lineDiscountPrice','id'=>'lineDiscountPrice','onkeyup'=>'updateInvoiceTotals(this)','required'])}}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="lineNetPrice">إجمالي بعد الخصم</label>
                                                            <input type="hidden" id="lineTotalDiscount" value="0">
                                                            {{Form::number('lineNetPrice[]',$invoiceProduct->lineNetPrice,['class'=>'form-control form-control-sm lineNetPrice','id'=>'lineNetPrice'])}}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="lineTaxType">نوع الضريبة</label>
                                                            {{Form::select('lineTaxType[]',[
                                                                'taxable' => 'خاضع للضريبة',
                                                                'noneTaxable' => 'غير خاضع للضريبة',
                                                                'withTaxes' => 'ضريبة'
                                                            ],$invoiceProduct->lineTaxType,['class'=>'form-select form-control-sm lineTaxType','id'=>'lineTaxType'])}}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="lineTax">ضريبة الصنف (%)</label>
                                                            {{Form::select('lineTax[]',getTaxesTypesList(),$invoiceProduct->lineTax,['class'=>'form-select form-control-sm lineTax','id'=>'lineTax','onchange'=>'updateInvoiceTotals(this)'])}}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="lineNetPriceWithTax">صافي بعد الضريبة</label>
                                                            {{Form::number('lineNetPriceWithTax[]',$invoiceProduct->lineNetPriceWithTax,['class'=>'form-control form-control-sm lineNetPriceWithTax','id'=>'lineNetPriceWithTax'])}}
                                                        </div>
                                                    </div> --}}
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <span class="delete btn btn-danger btn-sm" class="form-control" style="margin-top:25px;">
                                                                حذف
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="clearfix"></div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="mb-1">
                                            <label class="form-label" for="Notes">ملحوظات:</label>
                                            {{Form::textarea('Notes',$invoice->Notes,['class'=>'form-control','rows'=>'3'])}}
                                            @error('Notes')
                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                            @enderror
                                        </div>
                                        <div class="mb-1">
                                            <label class="form-label" for="insurance_amount">مبلغ التأمين:</label>
                                            {{Form::textarea('insurance_amount',$invoice->insurance_amount,['class'=>'form-control','rows'=>'3'])}}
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
                                                        <span id="voucherSubTotal">{{$invoice->Total}}</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>خصم الأصناف:</b>
                                                        <span id="voucherTotalDiscountForLines">{{$invoice->linesDiscount}}</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-4">
                                                        <div class="input-group">
                                                            <span class="input-group-text"><b>الخصم المسموح:</b></span>
                                                            <input type="text" class="form-control" id="voucherDiscount" name="voucherDiscount" value="{{$invoice->voucherDiscount}}" onkeyup="updateInvoiceTotals(this)"@if(!userCan(['Admin','edit_discount'])) readonly @endif>
                                                            <span class="input-group-text" id="basic-addon2">ج.م</span>
                                                        </div>
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>إجمالي الخصومات:</b>
                                                        <span id="voucherTotalDiscount">{{$invoice->linesDiscount + $invoice->voucherDiscount}}</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>إجمالي بعد الخصومات:</b>
                                                        <span id="voucherTotalAfterDiscounts">{{$invoice->Total - ($invoice->linesDiscount + $invoice->voucherDiscount)}}</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-5">
                                                        <div class="input-group">
                                                            <span class="input-group-text"><b>ضريبة الفاتورة:</b></span>
                                                            {{Form::select('voucherTax',getTaxesTypesList(),$invoice->voucherTax,['class'=>'form-select form-control-sm voucherTax','id'=>'voucherTax','onkeyup'=>'updateInvoiceTotals(this)'])}}
                                                        </div>
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>إجمالي الضرائب:</b>
                                                        <span id="voucherTotalTax">{{$invoice->lines_taxes+$invoice->voucherTax}}</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-3 btn btn-info">
                                                        <b>الصافي:</b>
                                                        <span id="voucherNetTotal">{{($invoice->Total - ($invoice->linesDiscount + $invoice->voucherDiscount)) + $invoice->voucherTax + $invoice->lines_taxes}}</span> ج.م
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- <div id="totalCounts">
                                            <hr>
                                            <div class="card-body invoice-padding pb-0">
                                                <div class="row invoice-sales-total-wrapper">
                                                    <div class="col-md-4 d-flex justify-content-start order-md-2 order-1">
                                                        <div class="invoice-total-wrapper">
                                                            <div class="invoice-total-item">
                                                                <p class="invoice-total-title">الإجمالي:</p>
                                                                <p class="invoice-total-amount"><span id="TotalSum">{{$invoice->Total}}</span> ج.م</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @if(userCan(['Admin','edit_discount']))
                                                        <div class="col-md-4 d-flex justify-content-start order-md-2 order-1">
                                                            <div class="invoice-total-wrapper">
                                                                <div class="invoice-total-item">
                                                                    <p class="invoice-total-title">خصم:</p>
                                                                    <p class="invoice-total-amount">
                                                                        <div class="input-group">
                                                                            {{ Form::text('Discount',$invoice->Discount,array('id'=>'Discount','class'=>'form-control','onkeyup'=>'calculateTotals("sale")')) }}
                                                                            <div class="input-group-append">
                                                                                <span class="input-group-text" id="basic-addon2">ج.م</span>
                                                                            </div>
                                                                        </div>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div class="col-md-4 d-flex justify-content-start order-md-2 order-1">
                                                        <div class="invoice-total-wrapper">
                                                            <div class="invoice-total-item">
                                                                <p class="invoice-total-title">صافي:</p>
                                                                <p class="invoice-total-amount"><span id="restSum">{{$invoice->Total - $invoice->Discount}}</span> ج.م</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> --}}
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
                                            <label for="a_choose_for_her">ميعاد التسليم:</label>
                                            {{Form::date('DeliverDate',$invoice->DeliverDate,['class'=>'form-control'])}}
                                        </div>

                                        <div class="form-group">
                                            <label for="a_choose_for_her">ميعاد الفرح:</label>
                                            {{Form::date('WeddingDate',$invoice->WeddingDate,['class'=>'form-control'])}}
                                        </div>

                                        @if ($invoice->Type == 'rent')
                                            <div class="form-group">
                                                <label for="a_choose_for_her">ميعاد الإسترجاع:</label>
                                                {{Form::date('BackDate',$invoice->BackDate,['class'=>'form-control'])}}
                                            </div>
                                        @endif

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-1">
                                                    <label class="form-label" for="ClientID">صادرة بإسم العميل:</label>
                                                    @if($invoice->client != '')
                                                        <div class="mb-1">
                                                            <a href="javascript:;" data-bs-target="#editclient{{$invoice->client->id}}" data-bs-toggle="modal">
                                                                {{ $invoice->client->Name }}
                                                            </a>
                                                        </div>
                                                        <div class="mb-1">
                                                            <b>رقم الهاتف #1: </b>{{ $invoice->client->phone }}
                                                        </div>
                                                        <div class="mb-1">
                                                            <b>رقم الهاتف #2: </b>{{ $invoice->client->cellphone }}
                                                        </div>
                                                        <div class="mb-1">
                                                            <b>العنوان: </b>{{ $invoice->client->address }}
                                                        </div>
                                                    @else
                                                        غير معروف
                                                    @endif
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                @include('AdminPanel.clients.edit',['client'=>$invoice->client])
            </div>
        </div>
    </div>
@endsection
