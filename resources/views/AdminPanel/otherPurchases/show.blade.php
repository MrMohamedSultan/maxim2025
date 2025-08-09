@extends('Layouts.master')

@section('title')
    لوحة التحكم | عرض تفاصيل الفاتورة
@endsection

<style>
    @page { size: auto;  margin: 0mm; }
    @media print
    {
        #no-print{
            display: none !important;
        }
    }
</style>

@section('content')
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <!-- BreadCrumb -->
            <div class="content-header row">
                @include('Layouts.breadcrumb')
                <div class="content-header-right col-md-6 mb-2">
                    <a target="_blank" onclick="printContent('printContent')" class="btn btn-sm btn-outline-secondary pull-left mr-1">طباعة الفاتورة</a>
                </div>
            </div>

            <div class="content-header row">
            </div>
            <div class="content-body" id="printContent">
                <div class="card-body invoice-padding pb-0">
                    <div class="d-flex justify-content-between flex-md-row flex-column invoice-spacing mt-0">
                        <div>
                            <div class="logo-wrapper">
                                <h3 class="text-primary invoice-logo">أتيليه ماكسيم</h3>
                            </div>
                            <p class="card-text mb-25">لتأجير فساتين الزفاف - الخطوبة - السوارية </p>
                        </div>
                        <div class="mt-md-0 mt-2">
                            <div class="invoice-date-wrapper">
                                <p class="invoice-date-title">
                                    @if ($otherPurchase->type == 'new')
                                    فاتورة مشتريات أخري:
                                    <span class="invoice-number">#{{ $otherPurchase->id }}</span>
                                    @elseif($otherPurchase->type == 'return')
                                     فاتورة مرتجع مشتريات أخرى:
                                    <span class="invoice-number">#{{ $otherPurchase->id }}</span>
                                    @endif
                                </p>
                            </div>
                            <div class="invoice-date-wrapper">
                                <p class="invoice-date-title">تاريخ الفاتورة: {{$otherPurchase->invoice_date}}</p>
                            </div>
                            <div class="invoice-date-wrapper">
                                <p class="invoice-date-title">
                                    <?php
                                    $emoloyee = App\Models\User::where('id', $otherPurchase->EmployeeID)->first();
                                    ?>
                                    الموظف: {{$emoloyee->name}}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>

                <section class="invoice-preview-wrapper">
                    <div class="row invoice-preview">
                        <div class="col-md-8">
                            <div class="card-body invoice-padding pb-0">
                                <div class="logo-wrapper">
                                    <h3 class="text-primary invoice-logo">بيانات الفاتورة</h3>
                                </div>
                            </div>
                            <div class="card invoice-preview-card">
                                <div class="table-responsive">
                                    <?php
                                    $otherPurchaseProducts = App\OtherPurchasePoducts::where('other_purchases_id', $otherPurchase->id)->get();
                                    ?>
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="py-1">الصنف</th>
                                                <th class="py-1">عدد القطع</th>
                                                <th class="py-1"> سعر القطعة</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($otherPurchaseProducts as $otherPurchaseProduct)
                                                <tr>
                                                    <td class="py-1">{{ $otherPurchaseProduct->productName }}</td>
                                                    <td class="py-1">{{ $otherPurchaseProduct->piecesNumber }}</td>
                                                    <td class="py-1">{{ $otherPurchaseProduct->wholeSalePrice }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        @if (userCan(['Admin' ,'add_other_purchase_payments']))
                            <div class="row col-md-4" id="no-print">
                                <div class="col-md-12" id="no-print">
                                    <div class="card-body invoice-padding pb-0">
                                        <div class="logo-wrapper">
                                            <h3 class="text-primary invoice-logo">إضافة دفعة جديدة</h3>
                                        </div>
                                    </div>
                                    <div class="card invoice-preview-card">
                                        <div class="card-body invoice-padding pb-0">
                                            <form action="{{ route('otherPurchases.store.payment') }}" method="POST" class="">
                                                @csrf
                                                <input type="hidden" name="otherPurchaseID" value="{{ $otherPurchase->id }}">
                                                <input type="hidden" name="EmployeeID" value="{{ auth()->user()->id }}">
                                                <div class="form-group col-md-12">
                                                    <label for="a_choose_for_her">تاريخ الدفع:</label>
                                                    <input type="date" class="form-control" name="PaymentDate" value="{{old('PaymentDate')}}" placeholder="تاريخ الدفع" required>
                                                    @error('PaymentDate')
                                                    <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                    @enderror
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label for="a_choose_for_her"> المبلغ:</label>
                                                    <input type="number" class="form-control" name="amount" value="" placeholder="المبلغ" required>
                                                    @error('amount')
                                                    <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                    @enderror
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label class="form-a_choose_for_her"> الخزنة:</label>
                                                    <?php
                                                    $safes = App\Models\Safe::orderBy('id','asc')->get();
                                                    ?>
                                                    <select class="select2 form-control form-control-lg" data-select2-id="2" data-live-search="true" name="safeID" required>
                                                        <option value=''>أختر الخزنة</option>
                                                        @foreach ($safes as $safe)
                                                            <option {{ old('safeID') == $safe->id ? 'selected' : '' }} value="{{$safe->id}}">{{$safe->name}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('safeID')
                                                    <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                    @enderror
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label for="a_choose_for_her"> إضافة:</label>
                                                    <button class="btn-primary form-control">إضافة</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <?php
                            $otherPurchasePayments = App\OtherPurchasePayments::where('other_purchases_id', $otherPurchase->id)->get();
                            $otherPurchasePaymentsSum = App\OtherPurchasePayments::where('other_purchases_id', $otherPurchase->id)->sum('amount');
                            $rest = $otherPurchase->total - $otherPurchasePaymentsSum;
                        ?>
                        <div class="row col-md-12">
                            @if (userCan(['Admin' ,'view_other_purchase_payments']))
                                <div class="col-md-8">
                                    <div class="card-body invoice-padding pb-0">
                                        <div class="logo-wrapper">
                                            <h3 class="text-primary invoice-logo">مدفوعات الفاتورة</h3>
                                        </div>
                                    </div>
                                    <div class="card invoice-preview-card">
                                        <div class="card-body invoice-padding pb-0">
                                            <div class="d-flex justify-content-between flex-md-row flex-column invoice-spacing mt-0">
                                                <div class="col-md-12">
                                                    <table class="table">
                                                        <thead>
                                                        <tr>
                                                            <th class="py-1">التاريخ</th>
                                                            <th class="py-1">إسم الموظف</th>
                                                            <th class="py-1">المبلغ</th>
                                                            @if (userCan(['Admin','delete_other_purchase_payments']))
                                                                <th class="py-1">أدوات</th>
                                                            @endif
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($otherPurchasePayments as $payment)
                                                            <tr>
                                                                <td class="py-1">{{ $payment->PaymentDate }}</td>
                                                                <td class="py-1">
                                                                    <?php
                                                                        $emoloyee = App\Models\User::where('id', $payment->EmployeeID)->first();
                                                                    ?>
                                                                    <span class="font-weight-bold">{{ $emoloyee->name }}</span>
                                                                </td>
                                                                <td class="py-1">
                                                                    <span class="font-weight-bold">{{ $payment->amount }}</span>
                                                                </td>
                                                                <td class="py-1">
                                                                    <div class="dropdown">
                                                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow waves-effect waves-float waves-light" data-bs-toggle="dropdown" aria-expanded="false">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                                                                        </button>
                                                                        <div class="dropdown-menu" style="">
                                                                            @if (userCan(['Admin','delete_other_purchase_payments']))
                                                                                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#exampleModal{{$payment->id}}">
                                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash me-50"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                                                                    <span>حذف</span>
                                                                                </a>
                                                                            @endif
                                                                        </div>
                                                                        <!-- Modal -->
                                                                        <div class="modal fade" id="exampleModal{{$payment->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                                            <div class="modal-dialog">
                                                                                <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <h5 class="modal-title" id="exampleModalLabel">تأكيد الحذف</h5>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    هل أنت متأكد من حذف الدفعة
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <form action="{{route('otherPurchasePayments.destroy', $payment->id)}}" method="post">
                                                                                        @method('DELETE')
                                                                                        @csrf
                                                                                        <button type="submit" class="btn btn-primary">تأكيد الحذف</button>
                                                                                    </form>
                                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                                                                                </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if (userCan(['Admin' ,'view_other_purchase_details']))
                                <div class="col-md-4">
                                    <div class="card-body invoice-padding pb-0">
                                        <div class="logo-wrapper">
                                            <h3 class="text-primary invoice-logo">تفاصيل الفاتورة</h3>
                                        </div>
                                    </div>
                                    <div class="card invoice-preview-card">
                                        <div class="card-body invoice-padding pb-0">
                                            <div class="d-flex justify-content-between flex-md-row flex-column invoice-spacing mt-0">
                                                <div class="col-md-12">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th class="py-1">الإجمالي</th>
                                                                <th class="py-1">المدفوع</th>
                                                                <th class="py-1">المتبقي</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td class="py-1">{{$otherPurchase->total}}</td>
                                                                <td class="py-1">{{$otherPurchasePaymentsSum}}</td>
                                                                <td class="py-1">{{$rest}}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        function printContent(){
        var printcontent = document.getElementById('printContent').innerHTML;
        document.body.innerHTML = printcontent;
        window.print();
        }
    </script>
@endsection
