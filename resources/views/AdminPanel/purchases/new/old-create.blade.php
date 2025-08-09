@extends('Layouts.master')

@section('title')
    لوحة التحكم | إضافة فاتورة جديد
@endsection


@section('content')
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
                @include('Layouts.breadcrumb')
            </div>

            <div class="content-header row">
            </div>
            <div class="content-body">
                {{Form::open(['url'=>route('purchases.store'),'class'=>'form-validate'])}}
                    <div class="row invoice-preview">
                        @if ($errors->any())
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
                        @endif
                        <div class="col-lg-12">
                            <div class="card">
                                <!-- بيانات الفاتورة الأولية -->
                                <div class="row pt-2 pr-2 pl-2 pb-0">
                                    <input type="hidden" name="type" value="new">
                                    <div class="col-md-8">
                                        <h5>
                                            رقم الفاتورة: #{{currentInvoiceId()}}
                                        </h5>
                                        <h5>
                                            تاريخ اليوم:
                                            {!! getArabicDate(date('Y-m-d')) !!}
                                        </h5>
                                        <h5>
                                            توقيت اليوم: {{date('H:m')}}
                                            {{date('a') == 'am' ? 'ص' : 'م'}}
                                        </h5>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <h5>
                                                    الموظف:
                                                    @if(!userCan(['Admin']))
                                                        <input type="hidden" name="EmployeeID" value="{{auth()->user()->id}}">
                                                        {{auth()->user()->name}}
                                                    @else
                                                        <div class="mb-1">
                                                            <?php
                                                                $users = App\Models\User::orderBy('id','asc')->get();
                                                            ?>
                                                            <select class="select2 form-control form-control-lg" data-select2-id="6" data-live-search="true" id="role" name="EmployeeID" value="{{auth()->user()->id}}" required>
                                                                @foreach ($users as $user)
                                                                    <option {{ old('EmployeeID') == $user->id ? 'selected' : '' }} value="{{$user->id}}">{{$user->name}}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('user')
                                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                            @enderror
                                                        </div>
                                                    @endif
                                                </h5>
                                            </div>
                                            <div class="col-2 pt-2">
                                                <?php /*
                                                <a class="btn btn-primary btn-sm btn-block" data-bs-toggle="modal" data-bs-target="#addNewProduct">
                                                    <span>منتج جديد</span>
                                                </a>
                                                */ ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-right">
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
                                                        <label class="form-label" for="product"> أختر المنتج:</label>
                                                        <?php
                                                            $products = App\Models\Product::orderBy('id','asc')->get();
                                                        ?>
                                                        <select class="selectpicker form-control productSelect" data-select2-id="3" data-live-search="true" id="role" name="product[]" onchange="getProductDetails(this,'sale')" required>
                                                            <option value="" selected>اختر من الأصناف</option>
                                                            @foreach ($products as $product)
                                                                <option {{ old('product') == $product->id ? 'selected' : '' }} value="{{$product->id}}">{{$product->title}} - {{ $product->code }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="Price">سعر القطعة:</label>
                                                        <input type="number" class="form-control form-control-sm" placeholder="0" value="" onkeyup="updateTotals(this)" name="Price[]" id="SinglePrice" required/>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="Amount"> عدد القطع:</label>
                                                        <input type="number" class="form-control form-control-sm" placeholder="0" value="" onkeyup="updateTotals(this)" name="Amount[]" id="amount" required/>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="SingleTotal"> إجمالي:</label>
                                                        <input type="number" class="form-control form-control-sm SingleTotal" placeholder="0" value=""  name="SingleTotal[]" id="SingleTotal" required/>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="SingleTotal"> إضافة للمخزون</label>
                                                        {{Form::select('addToInventory[]',[
                                                                                            'yes' => 'نعم',
                                                                                            'no' => 'لا'
                                                                                                ],'',['class'=>'selectpicker form-control'])}}
                                                        <?php /*<div class="custom-control custom-checkbox">
                                                            {{ Form::checkbox('addToInventory[]', 'yes', true,['class'=>'custom-control-input','id'=>'addToInventory']) }}
                                                            <label class="custom-control-label" for="addToInventory">إضافة للمخزون</label>
                                                        </div>*/ ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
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
                                                <div class="row invoice-sales-total-wrapper">
                                                    <div class="col-md-4 d-flex justify-content-start order-md-2 order-1">
                                                        <div class="invoice-total-wrapper">
                                                            <div class="invoice-total-item">
                                                                <p class="invoice-total-title">الإجمالي:</p>
                                                                <p class="invoice-total-amount"><span id="TotalSum">0</span> ج.م</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 d-flex justify-content-start order-md-2 order-1">
                                                        <div class="invoice-total-wrapper">
                                                            <div class="invoice-total-item">
                                                                <p class="invoice-total-title">خصم:</p>
                                                                <p class="invoice-total-amount">
                                                                    <div class="input-group">
                                                                        {{ Form::text('Discount','',array('id'=>'Discount','class'=>'form-control form-control-sm','onkeyup'=>'calculateTotals()')) }}
                                                                        <div class="input-group-append">
                                                                            <span class="input-group-text" id="basic-addon2">ج.م</span>
                                                                        </div>
                                                                    </div>
                                                                </p>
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
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="paid"> المدفوع:</label>
                                                            {{ Form::text('paid','',array('id'=>'paid','class'=>'form-control form-control-sm')) }}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="paymentMethod" class="text-white"> الخزينة:</label>
                                                        {{Form::select('paymentMethod',[
                                                                                    '' => 'اختر طريقة الدفع',
                                                                                    'cash' => 'كاش',
                                                                                    'bank' => 'فيزا/ماستر كارد',
                                                                                    'wallet' => 'فودافون / موبينيل / اتصالات / وي كاش'
                                                                                ],'',['class'=>'form-control form-control-sm','id'=>'paymentMethod'])}}
                                                    </div>
                                                    <div class="col-md-3" id="safe_id_div">
                                                        <label for="safeID" class="text-white" id="safe_id_label"> حساب البنك:</label>
                                                        {{ Form::select('safeID',[
                                                                                '' => 'اختر من القائمة'
                                                                                ],'',['class'=>'selectpicker form-control','id'=>'safe_id_select']) }}
                                                    </div>
                                                    <div class="col-md-3" id="transaction_id_div">
                                                        <label for="transaction_id" class="text-white"> كود عملية التحويل:</label>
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
                                                    <?php
                                                        $suppliers = App\Models\Supplier::orderBy('id','asc')->get();
                                                    ?>
                                                    <select class="select2 form-control form-control-lg" data-select2-id="3" data-live-search="true" name="supplier_id">
                                                        <option value="" selected>أختر مورد</option>
                                                        @foreach ($suppliers as $supplier)
                                                            <option {{ old('supplier_id') == $supplier->id ? 'selected' : '' }} value="{{$supplier->id}}">{{$supplier->CompanyName}}</option>
                                                        @endforeach
                                                    </select>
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



                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="divider divider-left mb-1">
                                                    <div class="divider-text">
                                                        في حالة المورد الجديد
                                                    </div>
                                                </div>
                                                <div class="row">

                                                    <div class="col-6 mb-1">
                                                        <label class="form-label" for="CompanyName">إسم الشركة:</label>
                                                        <input type="text" class="form-control form-control-sm" placeholder="إسم الشركة" value="{{ old('CompanyName') }}"  name="CompanyName" id="CompanyName" />
                                                        <label id="CompanyName_error" class="alert alert-danger" role="alert"></label>
                                                    </div>

                                                    <div class="col-6 mb-1">
                                                        <label class="form-label" for="OwnerName">إسم المسئول:</label>
                                                        <input type="text" class="form-control form-control-sm" placeholder="إسم المسئول" value="{{ old('OwnerName') }}"  name="OwnerName" id="OwnerName" />
                                                        <label id="OwnerName_error" class="alert alert-danger" role="alert"></label>
                                                    </div>

                                                    <div class="col-6 mb-1">
                                                        <label class="form-label" for="phone"> الهاتف:</label>
                                                        <input type="text" class="form-control form-control-sm" placeholder="الهاتف" value="{{ old('phone') }}"  name="phone" id="phone" />
                                                        <label id="phone_error" class="alert alert-danger" role="alert"></label>
                                                    </div>

                                                    <div class="col-6 mb-1">
                                                        <label class="form-label" for="cellphone"> المحمول:</label>
                                                        <input type="text" class="form-control form-control-sm" placeholder="المحمول" value="{{ old('cellphone') }}"  name="cellphone" id="cellphone" />
                                                        <label id="cellphone_error" class="alert alert-danger" role="alert"></label>
                                                    </div>

                                                </div>

                                                <div class="mb-1">
                                                    <label class="form-label" for="address"> العنوان:</label>
                                                    <input type="text" class="form-control form-control-sm" placeholder="العنوان" value="{{ old('address') }}"  name="address" id="address" />
                                                    <label id="address_error" class="alert alert-danger" role="alert"></label>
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

<?php /*
<!-- Modal -->
<div class="modal fade" id="addNewProduct" tabindex="-1" aria-labelledby="addNewProductLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addNewProductLabel">إضافة منتج جديد</h5>
            </div>
            {{Form::open(['id'=>'addNewProductForm'])}}
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8 mb-1">
                            <label class="form-label" for="productTitle">إسم الصنف:</label>
                            {{Form::text('productTitle','',['id'=>'productTitle','class'=>'form-control form-control-sm'])}}
                            <strong class="alert alert-danger" role="alert" id="title_error"></strong>
                        </div>

                        <div class="col-md-4 mb-1">
                            <label class="form-label" for="productCategory"> القسم:</label>
                            <?php
                                $categories = App\Models\Category::orderBy('id','asc')->pluck('name','id')->all();
                            ?>
                            {{Form::select('productCategory',$categories,'',['id'=>'productCategory','class'=>'selectpicker form-control form-control-sm','data-live-search'=>'true'])}}
                            <strong class="alert alert-danger" role="alert" id="category_error"></strong>
                        </div>

                        <div class="col-md-4 mb-1">
                            <label class="form-label" for="productPrice">سعر البيع:</label>
                            {{Form::number('productPrice','0',['id'=>'productPrice','class'=>'form-control form-control-sm'])}}
                        </div>

                        <div class="col-md-4 mb-1">
                            <label class="form-label" for="productOffer">السعر بعد الخصم:</label>
                            {{Form::number('productOffer','0',['id'=>'productOffer','class'=>'form-control form-control-sm'])}}
                        </div>

                        <div class="col-md-4 mb-1">
                            <label class="form-label" for="productRental">سعر التأجير:</label>
                            {{Form::number('productRental','0',['id'=>'productRental','class'=>'form-control form-control-sm'])}}
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn  btn-sm btn-primary">إضافة</button>
                    <button type="button" class="btn  btn-sm btn-secondary" data-bs-dismiss="modal">تراجع</button>
                </div>
            {{Form::close()}}
        </div>
    </div>
</div>
*/ ?>

@endsection


@section('script')
    <!--begin::Page Scripts(used by this page) -->
    <script type="text/template" id="RepeatAddProductTPL">
        <div class="More">
            <div class="row">
                <div class="col-md-3">
                    <div class="mb-1">
                        <label class="form-label" for="product"> أختر المنتج:</label>
                        <select class="selectpicker form-control productSelect" data-live-search="true"id="role" name="product[]" onchange="getProductDetails(this,'sale')">
                            <option value="" selected>أختر من المنتجات</option>
                            @foreach ($products as $product)
                                <option {{ old('product') == $product->id ? 'selected' : '' }} value="{{$product->id}}">{{$product->title}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-1">
                        <label class="form-label" for="Price">سعر القطعة:</label>
                        <input type="number" class="form-control form-control-sm" placeholder="سعر القطعة" value="0" onkeyup="updateTotals(this)"  name="Price[]" id="SinglePrice" />
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-1">
                        <label class="form-label" for="Amount"> عدد القطع:</label>
                        <input type="number" class="form-control form-control-sm" placeholder="عدد القطع" value="0" onkeyup="updateTotals(this)" name="Amount[]" id="amount" />
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-1">
                        <label class="form-label" for="SingleTotal"> إجمالي:</label>
                        <input type="number" class="form-control form-control-sm SingleTotal" placeholder="0" value="0"  name="SingleTotal[]" id="SingleTotal" required/>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-1">
                        <label class="form-label" for="SingleTotal"> إضافة للمخزون</label>
                        {{Form::select('addToInventory[]',[
                                                            'yes' => 'نعم',
                                                            'no' => 'لا'
                                                            ],'',['class'=>'selectpicker form-control'])}}
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-2">
                        <span class="delete btn btn-danger btn-sm" class="form-control">
                            حذف
                        </span>
                    </div>
                </div>
                <div class="clearfix"></div>
            </div>
        </div>
    </script>

    <script type="text/javascript">
        $(document).ready(function () {
            var max_fields = 50;
            var wrapper = $(".repeatableAddProduct");
            var add_debit_button = $(".add_new_item");
            var RepeatOpponentTPL = $("#RepeatAddProductTPL").html();

            var x = 1;
            $(add_debit_button).click(function (e) {
                e.preventDefault();
                if (x < max_fields) {
                    x++;
                    $(wrapper).append(RepeatOpponentTPL); //add input box
                    $('.selectpicker').selectpicker('refresh');
                    // $('label.custom-control-label').each(function(index) {
                    //     var forAttr = $(this).attr('for');
                    //     $next = $(this).prev();
                    //     if($next.attr('id') == forAttr) {
                    //         $(this).attr('for', forAttr + index);
                    //         $next.attr('id', forAttr + index);
                    //     }
                    // });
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

    </script>

        {{-- <script type="text/javascript">
            $('#add_supplier').on('submit',function(e){
                e.preventDefault();
                let CompanyName = $('#CompanyName').val();
                let OwnerName   = $('#OwnerName').val();
                let phone       = $('#phone').val();
                let cellphone   = $('#cellphone').val();
                let address      = $('#address').val();

                $.ajax({
                    url: "{{route('ajaxStoreSupplier')}}",
                    type:"POST",
                    data:{
                        "_token": "{{ csrf_token() }}",
                        CompanyName:CompanyName,
                        OwnerName:OwnerName,
                        phone:phone,
                        cellphone:cellphone,
                        address:address,
                    },
                    success: function(data) {
                        if (data) {
                            $("#CompanyName").val('');
                            $("#OwnerName").val('');
                            $("#phone").val('');
                            $("#cellphone").val('');
                            $("#address").val('');
                            // $('#addSupplierModal').modal('hide');
                        }
                    },
                    error: function(reject) {
                        $('#CompanyName_error').text(data.responseJSON.errors.CompanyName);
                        $('#OwnerName_error').text(data.responseJSON.errors.OwnerName);
                        $('#phone_error').text(data.responseJSON.errors.phone);
                        $('#cellphone_error').text(data.responseJSON.errors.cellphone);
                        $('#address_error').text(data.responseJSON.errors.address);
                    }
                });
            });
        </script>

        <script type="text/javascript">
            $('#addNewProductForm').on('submit',function(e){
                // alert($('#category').val());
                e.preventDefault();
                let title    = $('#productTitle').val();
                let category = $('#productCategory').val();
                let price    = $('#productPrice').val();
                let offer    = $('#productOffer').val();
                let rental   = $('#productRental').val();

                $.ajax({
                    url: "{{route('products.ajaxStoreProduct')}}",
                    type:"POST",
                    data:{
                        "_token": "{{ csrf_token() }}",
                        title:title,
                        category:category,
                        price:price,
                        offer:offer,
                        rental:rental,
                    },
                    success: function(response) {
                        if (response) {
                            $("#productTitle").val('');
                            $("#productCategory").val('');
                            $("#productPrice").val('');
                            $("#productOffer").val('');
                            $("#productRental").val('');
                        }
                        $('#addNewProduct').modal('hide');
                        $(':input[type="submit"]').prop('disabled', false);
                        $('#title_error').val('');
                        $('#category_error').val('');

                        updateProductsList();
                    },
                    error: function(response) {
                        $('#title_error').text(response.responseJSON.errors.title);
                        $('#category_error').text(response.responseJSON.errors.category);
                        $(':input[type="submit"]').prop('disabled', false);
                    }
                });
            });
        </script> --}}

<style>
    .bootstrap-select .dropdown-menu {
        width: auto !important;
    }
    .bootstrap-select .dropdown-menu {
        left: auto !important;
        right: 0px !important;
    }
</style>
@endsection
