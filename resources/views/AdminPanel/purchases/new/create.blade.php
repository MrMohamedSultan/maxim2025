
@extends('AdminPanel.layouts.master')
@section('content')


<!-- Bordered table start -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                {{Form::open(['url'=>route('admin.purchases.store'),'class'=>'form-validate','files'=>'true'])}}
                    <div class="row invoice-preview">
                        {{-- @if ($errors->any())
                            <div class="col-lg-12">
                                <div class="card p-3">
                                    <div class="alert alert-danger p-2">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif --}}
                        <div class="col-lg-12">
                            <div class="card">
                                <!-- بيانات الفاتورة الأولية -->
                                <div class="row pt-3 m-0">
                                    <input type="hidden" name="type" value="new">
                                    <div class="col-md-8">
                                        <h5>
                                            رقم الفاتورة: #{{currentInvoiceId('purchase')}}
                                        </h5>
                                        <h5>
                                            تاريخ اليوم:
                                            {!! getArabicDate(date('Y-m-d')) !!}
                                        </h5>
                                        <h5>
                                            توقيت اليوم: {{date('H:m')}}
                                            {{date('a') == 'am' ? 'ص' : 'م'}}
                                            <input type="hidden" name="voucherType" id="voucherType" value="purchases">
                                        </h5>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <label class="form-label" for="EmployeeID"> إسم الموظف:</label>
                                                @if(!userCan(['Admin']))
                                                    <h5>
                                                        <input type="hidden" name="EmployeeID" value="{{auth()->user()->id}}">
                                                        {{auth()->user()->name}}
                                                    </h5>
                                                @else
                                                    <?php
                                                        $users = App\Models\User::orderBy('id','asc')->get();
                                                    ?>
                                                    <select class="select2 form-control form-control-md" data-select2-id="6" data-live-search="true" id="role" name="EmployeeID" value="{{auth()->user()->id}}" required>
                                                        @foreach ($users as $user)
                                                            <option {{ old('EmployeeID') == $user->id ? 'selected' : '' }} value="{{$user->id}}">{{$user->name}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('user')
                                                        <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                    @enderror
                                                @endif
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label" for="EmployeeID">الفرع:</label>

                                                @if(!userCan(['Admin']))
                                                    <h5>
                                                        <input type="hidden" name="branch_id" value="{{auth()->user()->id}}">
                                                        {{auth()->user()->name}}
                                                    </h5>
                                                @else
                                                    {!! Form::select('branch_id', branchesList(),'', ['class'=>'form-select','id'=>'branch_id']) !!}
                                                @endif
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label" for="EmployeeID">نوع المنتجات</label>
                                                {!! Form::select('forsale', [
                                                    '1' => 'أصناف للبيع',
                                                    '0' => 'مشتريات أخرى'
                                                ],'', ['class'=>'form-select','id'=>'forsale']) !!}
                                            </div>
                                        </div>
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
                                    <div class="col-md-9" id="">
                                        <div class="divider divider-left mb-1">
                                            <div class="divider-text">
                                                المنتجات بالفاتورة
                                            </div>
                                        </div>
                                        <div class="repeatableAddProduct">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="product">المنتج:</label>
                                                        {{-- <label class="form-label" for="product"> أختر المنتج:</label> --}}
                                                        {{Form::select('productName[]',[],'',['class'=>'select2-products-ajax form-control form-control-sm','data-live-search'=>'true','required'])}}

                                                        {{-- {{Form::text('productName[]','',['class'=>'form-control form-control-sm','required'])}} --}}
                                                    </div>
                                                </div>
                                                {{-- <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="productCate">القسم:</label>
                                                        {{Form::select('productCate[]',categoriesList(),'',['class'=>'selectpicker form-control form-control-sm','data-live-search'=>'true'])}}
                                                    </div>
                                                </div> --}}
                                                {{-- <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="productCode">كود الصنف</label>
                                                        {{Form::text('productCode[]','',['class'=>'form-control form-control-sm','required'])}}
                                                    </div>
                                                </div> --}}
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="amount">عدد القطع:</label>
                                                        {{Form::number('Amount[]',1,['class'=>'form-control form-control-sm','id'=>'amount','onkeyup'=>'updatePurchaseTotals(this)','required'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="linePrice">سعر القطعة:</label>
                                                        {{Form::number('Price[]',0,['class'=>'form-control form-control-sm','id'=>'linePrice','onkeyup'=>'updatePurchaseTotals(this)','required'])}}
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
                                                        {{Form::number('lineDiscountPrice[]',0,['class'=>'form-control form-control-sm lineDiscountPrice','id'=>'lineDiscountPrice','onkeyup'=>'updatePurchaseTotals(this)','required'])}}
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
                                                        <label class="form-label text-nowrap" for="lineAllowdDiscountPrice">خصم مكتسب للصنف:</label>
                                                        {{Form::number('lineAllowdDiscountPrice[]',0,['class'=>'form-control form-control-sm lineAllowdDiscountPrice','id'=>'lineAllowdDiscountPrice','readonly'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label text-nowrap" for="lineAllowdDiscountForUnit">خصم مكتسب للوحدة:</label>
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
                                                        {{Form::select('lineTax[]',getTaxesTypesList(),'',['class'=>'form-select form-control-sm lineTax','id'=>'lineTax','onchange'=>'updatePurchaseTotals(this)'])}}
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
                                                {{-- <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="Price">نوع التصنيع</label>
                                                        <input type="hidden" id="Totaldiscount" value="0">
                                                        {{Form::select('hand_made[]',[
                                                            '0' => 'مصنع',
                                                            '1' => 'هاند ميد'
                                                        ],'',['class'=>'form-select form-control-sm'])}}
                                                    </div>
                                                </div> --}}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="mb-1">
                                                    <label class="form-label" for="rows">عدد الصفوف:</label>
                                                    {{Form::number('rows',1,['class'=>'form-control form-control-sm','id'=>'rows','required'])}}
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="mb-1">
                                                    <span class="add_new_item btn btn-success btn-sm" style="margin-top:25px;">صنف أخر</span>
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
                                                            <span class="input-group-text"><b>الخصم المكتسب:</b></span>
                                                            <input type="text" class="form-control" id="voucherDiscount" name="voucherDiscount" onkeyup="updatePurchaseTotals(this)">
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
                                                            {{Form::select('voucherTax',getTaxesTypesList(),'',['class'=>'form-select form-control-sm voucherTax','id'=>'voucherTax','onkeyup'=>'updatePurchaseTotals(this)'])}}
                                                            {{-- <input type="text" class="form-control" id="voucherTax" name="voucherTax" onkeyup="updatePurchaseTotals(this)"> --}}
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
                                                {{-- <div class="row invoice-sales-total-wrapper">
                                                    <div class="col-md-4 d-flex justify-content-start order-md-2 order-1">
                                                        <div class="invoice-total-wrapper">
                                                            <div class="invoice-total-item">
                                                                <p class="invoice-total-title"></p>
                                                                <p class="invoice-total-amount"><span id="TotalSum">0</span> ج.م</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 d-flex justify-content-start order-md-2 order-1">
                                                        <div class="invoice-total-wrapper">
                                                            <div class="invoice-total-item">
                                                                <p class="invoice-total-title">خصم:</p>
                                                                <p class="invoice-total-amount"><span id="Discount">0</span> ج.م</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 d-flex justify-content-start order-md-2 order-1">
                                                        <div class="invoice-total-wrapper">
                                                            <div class="invoice-total-item">
                                                                <p class="invoice-total-title">صافي:</p>
                                                                <p class="invoice-total-amount"><span id="restSum">0</span> ج.م</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div> --}}
                                                <div class="row mt-2">
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="paid"> المدفوع:</label>
                                                            {{ Form::text('paid','',array('id'=>'paid','class'=>'form-control form-control-sm')) }}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="paymentMethod"> طريقة الدفع</label>
                                                        {{Form::select('paymentMethod',[
                                                                                    '' => 'اختر طريقة الدفع',
                                                                                ] + safeTypes(),'',['class'=>'form-control form-control-sm','id'=>'paymentMethod'])}}
                                                    </div>
                                                    <div class="col-md-3" id="safe_id_div">
                                                        <label for="safeID" id="safe_id_label"> الحساب/الخزينة</label>
                                                        {{ Form::select('safeID',[
                                                                                '' => 'اختر من القائمة'
                                                                                ],'',['class'=>'form-control','id'=>'safe_id_select']) }}
                                                    </div>
                                                    <div class="col-md-3" id="transaction_id_div">
                                                        <label for="transaction_id"> كود عملية التحويل:</label>
                                                        {{Form::number('transaction_id','',['class'=>'form-control form-control-sm'])}}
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
                                    <div class="col-md-3 text-left">

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-1">
                                                    <label class="form-label" for="supplier_id"> اختر مورد:</label>
                                                    {{Form::select('supplier_id',[''=>'اختر المورد'] + supliersList(),'',['class'=>'select2 form-control form-control-lg','data-select2-id'=>'3','data-live-search'=>'true','required'])}}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="invoice_date">تاريخ الفاتورة:</label>
                                            {{Form::date('invoice_date',date('Y-m-d'),['id'=>'invoice_date','class'=>'form-control form-control-md','required'])}}
                                        </div>

                                        <div class="form-group">
                                            <label for="demand_date">تاريخ الطلب:</label>
                                            {{Form::date('demand_date',date('Y-m-d'),['id'=>'invoice_date','class'=>'form-control form-control-md','required'])}}
                                        </div>

                                        <div class="form-group">
                                            <label for="recieve_date">تاريخ الاستلام:</label>
                                            {{Form::date('recieve_date',date('Y-m-d'),['id'=>'invoice_date','class'=>'form-control form-control-md','required'])}}
                                        </div>
                                        <div class="divider">
                                            <div class="divider-text">{{trans('common.files')}}</div>
                                        </div>

                                        <div class="row d-flex justify-content-center">
                                            <div class="col-md-12 text-center">
                                                <label class="form-label" for="Attachments">{{trans('common.attachment')}}</label>
                                                <div class="file-loading">
                                                    <input class="files" name="Attachments[]" type="file" multiple>
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>


                {{Form::close()}}
            </div>
        </div>
    </div>

@endsection


@section('scripts')
    <!--begin::Page Scripts(used by this page) -->
    <script type="text/template" id="RepeatAddProductTPL">
        <div class="More row">
                <div class="col-md-3">
                    <div class="mb-1">
                        <label class="form-label" for="product">المنتج:</label>
                        {{-- <label class="form-label" for="product"> أختر المنتج:</label> --}}
                        {{Form::select('productName[]',[],'',['class'=>'select2-products-ajax form-control form-control-sm','data-live-search'=>'true','required'])}}

                        {{-- {{Form::text('productName[]','',['class'=>'form-control form-control-sm','required'])}} --}}
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-1">
                        <label class="form-label" for="amount">عدد القطع:</label>
                        {{Form::number('Amount[]',1,['class'=>'form-control form-control-sm','id'=>'amount','onkeyup'=>'updatePurchaseTotals(this)','required'])}}
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-1">
                        <label class="form-label" for="linePrice">سعر القطعة:</label>
                        {{Form::number('Price[]',0,['class'=>'form-control form-control-sm','id'=>'linePrice','onkeyup'=>'updatePurchaseTotals(this)','required'])}}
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
                        {{Form::number('lineDiscountPrice[]',0,['class'=>'form-control form-control-sm lineDiscountPrice','id'=>'lineDiscountPrice','onkeyup'=>'updatePurchaseTotals(this)','required'])}}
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
                        <label class="form-label text-nowrap" for="lineAllowdDiscountPrice">خصم مكتسب للصنف:</label>
                        {{Form::number('lineAllowdDiscountPrice[]',0,['class'=>'form-control form-control-sm lineAllowdDiscountPrice','id'=>'lineAllowdDiscountPrice','readonly'])}}
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-1">
                        <label class="form-label text-nowrap" for="lineAllowdDiscountForUnit">خصم مكتسب للوحدة:</label>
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
                        {{Form::select('lineTax[]',getTaxesTypesList(),'',['class'=>'form-select form-control-sm lineTax','id'=>'lineTax','onchange'=>'updatePurchaseTotals(this)'])}}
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
                <div class="col-md-2">
                    <div class="mt-2">
                        <span class="delete btn btn-danger btn-sm" class="form-control">
                            حذف
                        </span>
                    </div>
                </div>
        </div>
    </script>

    <script type="text/javascript">
        $(document).ready(function () {
            var max_fields = 1000;
            var wrapper = $(".repeatableAddProduct");
            var add_debit_button = $(".add_new_item");
            var RepeatOpponentTPL = $("#RepeatAddProductTPL").html();

            var x = 1;
            $(add_debit_button).click(function (e) {
                e.preventDefault();
                if (x < max_fields) {
                    x++;
                    var rebeatable = '';
                    var rows = document.getElementById("rows").value;
                    for (let i = 0; i < rows; i++) {
                        rebeatable += RepeatOpponentTPL;
                    }
                    $(wrapper).append(rebeatable); //add input box
                    selectProduct('select2-products-ajax');
                } else {
                    alert('You Reached the limits')
                }
            });

            $(wrapper).on("click", ".delete", function (e) {
                e.preventDefault();
                $(this).closest('.More').remove();
                x--;
            })

        });
            // // Get all elements with the name 'discount[]'
            // const discountInputs = document.querySelectorAll('input[name="discount[]"]');

            // // Add event listeners to each input
            // discountInputs.forEach(input => {
            //     input.addEventListener('focus', function() {
            //         if (input.value === '0') {
            //             input.value = ''; // Clear the value
            //         }
            //     });
            // });



            function updatePurchaseTotals() {
                let voucherSubTotal = 0;
                let voucherTotalDiscountForLines = 0;
                let totalLineTax = 0;
                let totalAfterAllDiscounts = 0;

                const productRows = document.querySelectorAll('.repeatableAddProduct .row');

                productRows.forEach(row => {
                    const amount = parseFloat(row.querySelector('[name="Amount[]"]').value) || 0;
                    const price = parseFloat(row.querySelector('[name="Price[]"]').value) || 0;
                    const lineTotalPrice = amount * price;

                    const lineDiscount = parseFloat(row.querySelector('[name="lineDiscountPrice[]"]').value) || 0;
                    const netPrice = lineTotalPrice - lineDiscount;

                    const taxType = row.querySelector('[name="lineTaxType[]"]').value;
                    const taxSelect = row.querySelector('[name="lineTax[]"]');
                    let lineTaxAmount = 0;

                    const lineAllowdDiscountPrice = parseFloat(row.querySelector('[name="lineAllowdDiscountPrice[]"]').value) || 0;
                    voucherTotalDiscountForLines += lineDiscount;

                    const lineTotalAfterAllDiscounts = lineTotalPrice - lineDiscount - lineAllowdDiscountPrice;
                    row.querySelector('[name="lineTotalAfterAllDiscounts[]"]').value = lineTotalAfterAllDiscounts.toFixed(2);

                    totalAfterAllDiscounts += lineTotalAfterAllDiscounts;

                    if (taxType === 'taxable' || taxType === 'withTaxes') {
                        const tax = parseFloat(taxSelect.value) || 0;
                        lineTaxAmount = (lineTotalAfterAllDiscounts * tax) / 100;
                        taxSelect.disabled = false;
                    } else if (taxType === 'noneTaxable') {
                        taxSelect.disabled = true;
                    }

                    row.querySelector('[name="lineTaxesAmount[]"]').value = lineTaxAmount.toFixed(2);
                    totalLineTax += lineTaxAmount;

                    row.querySelector('[name="lineTotalPrice[]"]').value = lineTotalPrice.toFixed(2);
                    row.querySelector('[name="lineNetPrice[]"]').value = netPrice.toFixed(2);
                    row.querySelector('[name="lineNetPriceWithTax[]"]').value = (lineTotalAfterAllDiscounts + lineTaxAmount).toFixed(2);

                    voucherSubTotal += lineTotalPrice;
                });

                const voucherDiscount = parseFloat(document.getElementById('voucherDiscount').value) || 0;
                const voucherTotalDiscount = voucherTotalDiscountForLines + voucherDiscount;

                const voucherTaxElement = document.getElementById('voucherTax');
                const voucherTax = parseFloat(voucherTaxElement.options[voucherTaxElement.selectedIndex].value) || 0;

                const totalAfterDiscounts = voucherSubTotal - voucherTotalDiscount;
                const voucherTotalTax = (totalAfterDiscounts * voucherTax) / 100 + totalLineTax;
                const totalWithTax = totalAfterDiscounts + voucherTotalTax;

                document.getElementById('voucherSubTotal').innerText = voucherSubTotal.toFixed(2);
                document.getElementById('voucherTotalDiscount').innerText = voucherTotalDiscount.toFixed(2);
                document.getElementById('voucherTotalAfterDiscounts').innerText = totalAfterAllDiscounts.toFixed(2);
                document.getElementById('voucherTotalTax').innerText = voucherTotalTax.toFixed(2);
                document.getElementById('voucherNetTotal').innerText = totalWithTax.toFixed(2);
                document.getElementById('voucherTotalDiscountForLines').innerText = voucherTotalDiscountForLines.toFixed(2);

                productRows.forEach(row => {
                    const amount = parseFloat(row.querySelector('[name="Amount[]"]').value) || 0;
                    const lineTotalPrice = parseFloat(row.querySelector('[name="lineTotalPrice[]"]').value) || 0;

                    const allowedDiscountPercentage = (lineTotalPrice / voucherSubTotal) * voucherDiscount;
                    const allowedDiscountForUnit = allowedDiscountPercentage / amount;
                    const discountPriceForUnit = (parseFloat(row.querySelector('[name="lineDiscountPrice[]"]').value) || 0) / amount;

                    row.querySelector('[name="lineAllowdDiscountPrice[]"]').value = allowedDiscountPercentage.toFixed(2);
                    row.querySelector('[name="lineAllowdDiscountForUnit[]"]').value = allowedDiscountForUnit.toFixed(2);
                    row.querySelector('[name="lineDiscountPriceForUnit[]"]').value = discountPriceForUnit.toFixed(2);
                });
            }

            // Attach the function to input fields for live updates
            document.querySelectorAll('[name="Amount[]"], [name="Price[]"], [name="lineDiscountPrice[]"], [name="lineTax[]"], #voucherDiscount, #voucherTax').forEach(input => {
                input.addEventListener('input', updatePurchaseTotals);
            });

            // Attach the function to the select elements for lineTaxType and lineTax
            document.querySelectorAll('[name="lineTaxType[]"], [name="lineTax[]"], #voucherTax').forEach(select => {
                select.addEventListener('change', updatePurchaseTotals);
            });
    </script>

<style>
    .bootstrap-select .dropdown-menu {
        width: auto !important;
    }
    .bootstrap-select .dropdown-menu {
        left: auto !important;
        right: 0px !important;
    }
</style>
@stop
