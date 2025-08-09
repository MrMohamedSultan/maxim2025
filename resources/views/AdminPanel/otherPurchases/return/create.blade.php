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
                {{Form::open(['url'=>route('otherPurchases.return.store'),'class'=>'form-validate'])}}
                    @csrf
                    <div class="row"  >
                        <div class="col-9">
                            <section id="multiple-column-form">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title">تفاصيل الفاتورة:</h4>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <input type="hidden" value="return" name="type">

                                                    <div class="form-group col-3">
                                                        <label for="a_choose_for_her">تاريخ الفاتورة:</label>
                                                        <input type="date" class="form-control" name="invoice_date" value="{{ old('invoice_date') }}" placeholder="تاريخ الطلب" required>
                                                        @error('invoice_date')
                                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group col-3">
                                                        <label for="a_choose_for_her"> رقم الفاتورة:</label>
                                                        <input type="number" class="form-control" name="otherPurchaseReferenceID" value="{{ old('otherPurchaseReferenceID') }}" placeholder="رقم الفاتورة" required>
                                                        @error('otherPurchaseReferenceID')
                                                        <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group col-3">
                                                        <label for="a_choose_for_her">تاريخ الطلب:</label>
                                                        <input type="date" class="form-control" name="demand_date" value="{{ old('demand_date') }}" placeholder="تاريخ الطلب" required>
                                                        @error('demand_date')
                                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group col-3">
                                                        <label for="a_choose_for_her">تاريخ الاستلام:</label>
                                                        <input type="date" class="form-control" name="recieve_date"  value="{{ old('recieve_date') }}" placeholder="تاريخ الاستلام" required>
                                                        @error('recieve_date')
                                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                        @enderror
                                                    </div>

                                                    <div class="col-md-3">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="offer">الخصم ب (%)</label>
                                                            <input type="number" class="form-control" placeholder="الخصم" value="{{ old('offer') }}"  name="offer" id="offer"/>
                                                            @error('offer')
                                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="total">الإجمالي:</label>
                                                            <input type="number" class="form-control" placeholder="الإجمالي" value="{{ old('total') }}"  name="total" id="total" readonly/>
                                                            @error('total')
                                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="purchasesExpense"> مصروفات المشتربات:</label>
                                                            <input type="number" class="form-control" placeholder="مصروفات المشتربات" value="{{ old('purchasesExpense') }}"  name="purchasesExpense" id="purchasesExpense" />
                                                            @error('purchasesExpense')
                                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="paid">المبلغ المدفوع:</label>
                                                            <input type="number" class="form-control" placeholder="المبلغ المدفوع" value="{{ old('paid') }}"  name="paid" id="paid" required/>
                                                            @error('paid')
                                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="SafeID"> الخزنة:</label>
                                                            <?php
                                                                $safes = App\Models\Safe::orderBy('id','asc')->get();
                                                            ?>
                                                            <select class="select2 form-control form-control-lg" data-select2-id="2" data-live-search="true" name="SafeID">
                                                                <option value=''>أختر الخزنة</option>
                                                                @foreach ($safes as $safe)
                                                                    <option {{ old('SafeID') == $safe->id ? 'selected' : '' }} value="{{$safe->id}}">{{$safe->name}}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('SafeID')
                                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-md-8">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="note">البيان:</label>
                                                            <input type="text" class="form-control" placeholder="البيان" value="{{ old('note') }}"  name="note" id="note" />
                                                            @error('note')
                                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="repeatableAddProduct row">
                                                            <div class="col-md-5">
                                                                <div class="mb-1">
                                                                    <label class="form-label" for="product"> المنتج:</label>
                                                                    <input type="text" class="form-control" placeholder="المنتج"  name="product[]" id="product" required/>
                                                                    @error('product')
                                                                        <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <div class="mb-1">
                                                                    <label class="form-label" for="WholeSale">سعر القطعة:</label>
                                                                    <input type="number" class="form-control" placeholder="سعر القطعة"  name="WholeSale[]" id="WholeSale" required/>
                                                                    @error('WholeSale')
                                                                        <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <div class="mb-1">
                                                                    <label class="form-label" for="piecesNumber"> عدد القطع:</label>
                                                                    <input type="number" class="form-control" placeholder="عدد القطع"  name="piecesNumber[]" id="piecesNumber" required/>
                                                                    @error('piecesNumber')
                                                                        <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="mb-1">
                                                                    <span class="add_new_item btn btn-success" style="margin-top:25px;">صنف أخر</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>

                        <div class="col-3">
                            <section id="multiple-column-form">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="section">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <h4 class="card-title">بيانات الموظف:</h4>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="mb-1">
                                                                        <label class="form-label" for="EmployeeID"> إسم الموظف:</label>
                                                                        <?php
                                                                            $users = App\Models\User::orderBy('id','asc')->get();
                                                                        ?>
                                                                        <select class="select2 form-control form-control-lg" data-select2-id="2" data-live-search="true" name="EmployeeID" value="{{auth()->user()->id}}" required>
                                                                            @foreach ($users as $user)
                                                                                <option {{ old('EmployeeID') == $user->id ? 'selected' : '' }} value="{{$user->id}}">{{$user->name}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                        @error('user')
                                                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>

                        <div class="col-12 d-flex flex-sm-row flex-column mt-2">
                            <button type="submit" class="btn btn-primary mb-1 mb-sm-0 me-0 me-sm-1">حفظ</button>
                        </div>
                    </div>
                {{Form::close()}}
            </div>
        </div>
    </div>
@endsection


@section('script')
        <!--begin::Page Scripts(used by this page) -->
        <script type="text/template" id="RepeatAddProductTPL">
            <div class="More row">
                <div class="col-md-5">
                    <div class="mb-1">
                        <label class="form-label" for="product"> المنتج:</label>
                        <input type="text" class="form-control" placeholder="المنتج"  name="product[]" id="product" required/>
                        @error('product')
                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                        @enderror
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-1">
                        <label class="form-label" for="WholeSale">سعر القطعة:</label>
                        <input type="number" class="form-control" placeholder="سعر القطعة"   name="WholeSale[]" id="WholeSale" />
                        @error('WholeSale')
                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                        @enderror
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-1">
                        <label class="form-label" for="piecesNumber"> عدد القطع:</label>
                        <input type="number" class="form-control" placeholder="عدد القطع"  name="piecesNumber[]" id="piecesNumber" />
                        @error('piecesNumber')
                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                        @enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-1">
                        <span class="delete btn btn-danger" class="form-control" style="margin-top:25px;">
                            حذف
                        </span>
                    </div>
                </div>
                <div class="clearfix"></div>
            </div>
        </script>

        <script type="text/javascript">
            $(document).ready(function () {
                $('.select2').select2();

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
            $('#add_product').on('submit',function(e){
                // alert($('#category').val());
                e.preventDefault();
                let title    = $('#title').val();
                let code     = $('#code').val();
                let category = $('#category').val();
                let price    = $('#price').val();
                let offer    = $('#offer').val();
                let rental   = $('#rental').val();

                $.ajax({
                    url: "{{route('ajaxStoreProduct')}}",
                    type:"POST",
                    data:{
                        "_token": "{{ csrf_token() }}",
                        title:title,
                        code:code,
                        category:category,
                        price:price,
                        offer:offer,
                        rental:rental,
                    },
                    success: function(response) {
                        if (response) {
                            $("#title").val('');
                            $("#code").val('');
                            $("#category").val('');
                            $("#price").val('');
                            $("#offer").val('');
                            $("#rental").val('');
                        }
                    },
                    error: function(response) {
                        $('#title_error').text(response.responseJSON.errors.title);
                        $('#code_error').text(response.responseJSON.errors.code);
                        $('#category_error').text(response.responseJSON.errors.category);
                        $('#price_error').text(response.responseJSON.errors.price);
                        $('#offer_error').text(response.responseJSON.errors.offer);
                        $('#offer_rental').text(response.responseJSON.errors.rental);
                    }
                });
            });
        </script> --}}

        <script type="text/javascript">
            function sumTotal() {

            }
        </script>
@endsection
