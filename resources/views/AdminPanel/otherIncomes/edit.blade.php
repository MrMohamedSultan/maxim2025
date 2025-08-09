@extends('Layouts.master')

@section('title')
    لوحة التحكم | تعديل فاتورة بيع
@endsection

@section('content')
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
                @include('Layouts.breadcrumb')
            </div>

            <div class="content-body">
                <form action="{{ route('otherIncomes.update', $otherIncome->id) }}" method="POST" class="form-validate">
                    @method('PUT')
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
                                                    <div class="form-group col-3">
                                                        <label for="a_choose_for_her">تاريخ الفاتورة:</label>
                                                        <input type="date" class="form-control" name="InvoiceDate" value="{{ $otherIncome->InvoiceDate }}" placeholder="تاريخ الفاتورة" required>
                                                        @error('InvoiceDate')
                                                        <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                        @enderror
                                                    </div>

                                                    <div class="col-md-3">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="Total">الإجمالي:</label>
                                                            <input type="number" class="form-control" placeholder="الإجمالي" value="{{ $otherIncome->Total }}" name="Total" id="Total" disabled/>
                                                            @error('Total')
                                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="Notes">ملاجظات:</label>
                                                            <input type="text" class="form-control" placeholder="ملاجظات" value="{{ $otherIncome->Notes }}"  name="Notes" id="Notes" />
                                                            @error('Notes')
                                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <hr>
                                                    <div class="col-md-12">
                                                        <div class="repeatableAddProduct">
                                                            <?php
                                                                $otherIncomeProducts = App\OtherIncomeProducts::where('other_income_id', $otherIncome->id)->get();
                                                            ?>
                                                            @foreach ( $otherIncomeProducts as $otherIncomeProduct )
                                                                <div class="More row">
                                                                    <div class="col-md-5">
                                                                        <div class="mb-1">
                                                                            <label class="form-label" for="product"> المنتج:</label>
                                                                            <input type="text" class="form-control" placeholder="المنتج" value="{{ $otherIncomeProduct->productName }} " name="product[]" id="product" required/>
                                                                            @error('product')
                                                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                                            @enderror
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-2">
                                                                        <div class="mb-1">
                                                                            <label class="form-label" for="Price">سعر القطعة:</label>
                                                                            <input type="number" class="form-control" placeholder="سعر القطعة" value="{{ $otherIncomeProduct->price }}"  name="Price[]" id="Price" required/>
                                                                            @error('Price')
                                                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                                            @enderror
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-2">
                                                                        <div class="mb-1">
                                                                            <label class="form-label" for="Amount"> عدد القطع:</label>
                                                                            <input type="number" class="form-control" placeholder="عدد القطع" value="{{ $otherIncomeProduct->amount }}"  name="Amount[]" id="Amount" required/>
                                                                            @error('Amount')
                                                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                                            @enderror
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-2">
                                                                        <div class="mb-1">
                                                                            <span class="delete btn btn-danger" class="form-control" style="margin-top:25px;">
                                                                                حذف
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach

                                                            <div class="col-md-2">
                                                                <div class="mb-1">
                                                                    <span class="add_new_item btn btn-success" style="margin-top:25px;">صنف أخر</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </section>
                        </div>

                        <div class="col-3">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title"> بيانات الموظف:</h4>
                                </div>
                                <section id="multiple-column-form">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="mb-1">
                                                                <label class="form-label" for="EmployeeID"> إسم الموظف:</label>
                                                                <?php
                                                                    $user = App\Models\User::where('id',$otherIncome->EmployeeID)->first();
                                                                ?>
                                                                <input type="hidden" class="form-control" name="EmployeeID" value="{{$otherIncome->EmployeeID}}">
                                                                @if ($user)
                                                                    <input type="text" class="form-control" value="{{$user->name}}" name="EmployeeName" readonly required>
                                                                @else
                                                                    <input type="text" class="form-control" value="" placeholder="تم حذف الموظف" name="EmployeeName" readonly required>
                                                                @endif
                                                                @error('EmployeeID')
                                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 d-flex flex-sm-row flex-column mt-2">
                        <button type="submit" class="btn btn-primary mb-1 mb-sm-0 me-0 me-sm-1">حفظ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection



@section('script')
    <script type="text/template" id="RepeatAddProductTPL">
        <div class="More row">
            <div class="col-md-5">
                <div class="mb-1">
                    <label class="form-label" for="product"> المنتج:</label>
                    <input type="text" class="form-control" placeholder="المنتج" value="" name="product[]" id="product" required/>
                    @error('product')
                        <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                    @enderror
                </div>
            </div>
            <div class="col-md-2">
                <div class="mb-1">
                    <label class="form-label" for="Price">سعر القطعة:</label>
                    <input type="number" class="form-control" placeholder="سعر القطعة" value=""  name="Price[]" id="Price" />
                    @error('Price')
                    <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                    @enderror
                </div>
            </div>
            <div class="col-md-2">
                <div class="mb-1">
                    <label class="form-label" for="Amount"> عدد القطع:</label>
                    <input type="number" class="form-control" placeholder="عدد القطع" value=""  name="Amount[]" id="Amount" />
                    @error('Amount')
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
@endsection
