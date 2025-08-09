@extends('AdminPanel.layouts.master')
@section('content')

<?php
    $today = date('Y-m-d');
    if (isset($_GET['today'])) {
        if ($_GET['today'] != '') {
            $today = $_GET['today'];
        }
    }
?>

<div id="printIt">
    <div class="row">
        <div class="col-md-2 col-sm-6">
            <div class="card text-center bg-warning text-white">
                <div class="card-body">
                    <h2 class="font-weight-bolder text-white">{{ $safe_details->lastBalance() }}</h2>
                    <p class="card-text">رصيد سابق</p>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-sm-6">
            <div class="card text-center bg-success text-white">
                <div class="card-body">
                    <h2 class="font-weight-bolder text-white">{{$TotalTodaySalePaids + $TotalTodayRentPaids}}</h2>
                    <p class="card-text">إجمالي الإيرادات</p>
                </div>
            </div>
        </div>

        <div class="col-md-2 col-sm-6">
            <div class="card text-center bg-danger text-white">
                <div class="card-body">
                    <h2 class="font-weight-bolder text-white">{{$TotalExpenses + $TotalTodayReturnPaids}}</h2>
                    <p class="card-text">إجمالي المصروفات</p>
                </div>
            </div>
        </div>

        <div class="col-md-2 col-sm-6">
            <div class="card text-center bg-success text-white">
                <div class="card-body">
                    <h2 class="font-weight-bolder text-white">{{$totalTransfeerIn}}</h2>
                    <p class="card-text">محول إلى الخزينة</p>
                </div>
            </div>
        </div>

        <div class="col-md-2 col-sm-6">
            <div class="card text-center bg-danger text-white">
                <div class="card-body">
                    <h2 class="font-weight-bolder text-white">{{$totalTransfeerOut}}</h2>
                    <p class="card-text">محول من الخزينة</p>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-sm-6">
            <div class="card text-center">
                <div class="card-body">
                    <h2 class="font-weight-bolder">{{$TotalTodaySalePaids + $TotalTodayRentPaids + $totalTransfeerIn - $totalTransfeerOut - $TotalExpenses - $TotalTodayReturnPaids}}</h2>
                    <p class="card-text">رصيد حالي</p>
                </div>
            </div>
        </div>
    </div>
    <div class="row">

        <div class="col-12">
            <div class="divider divider-center mb-1">
                <div class="divider-text">
                    إحصائيات: من {{isset($_GET['from']) ? $_GET['from'] : date('Y-m-d')}} إلى {{isset($_GET['to']) ? $_GET['to'] : date('Y-m-d')}}
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <?php /*
            <div class="row">
                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card text-center">
                        <div class="card-body">
                            <h2 class="font-weight-bolder">{{ $TotalTodaySaleInvoices }}</h2>
                            <p class="card-text">مبيعات</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card text-center">
                        <div class="card-body">
                            <h2 class="font-weight-bolder">{{ $TotalTodaySalePaids }}</h2>
                            <p class="card-text">تحصيلات مبيعات</p>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card text-center">
                        <div class="card-body">
                            <h2 class="font-weight-bolder">{{ $TotalTodayRentInvoices }}</h2>
                            <p class="card-text">تأجير</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card text-center">
                        <div class="card-body">
                            <h2 class="font-weight-bolder">{{ $TotalTodayRentPaids }}</h2>
                            <p class="card-text">تحصيلات تأجير</p>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card text-center">
                        <div class="card-body">
                            <h2 class="font-weight-bolder">{{ $TotalTodayReturnInvoices }}</h2>
                            <p class="card-text">مرتجعات</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card text-center">
                        <div class="card-body">
                            <h2 class="font-weight-bolder">{{ $TotalTodayReturnPaids }}</h2>
                            <p class="card-text">دفع لعملاء</p>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card text-center">
                        <div class="card-body">
                            <h2 class="font-weight-bolder">{{ $TotalTodayPurchases }}</h2>
                            <p class="card-text">مشتريات</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card text-center">
                        <div class="card-body">
                            <h2 class="font-weight-bolder">{{ $TotalTodayPurchasePaids }}</h2>
                            <p class="card-text">دفع لموردين</p>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card text-center">
                        <div class="card-body">
                            <h2 class="font-weight-bolder">{{ $TotalTodayPurchaseReturns }}</h2>
                            <p class="card-text">مردود مشتريات</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card text-center">
                        <div class="card-body">
                            <h2 class="font-weight-bolder">{{ $TotalTodayPurchaseReturnsPaids }}</h2>
                            <p class="card-text">تحصيل من موردين</p>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card text-center">
                        <div class="card-body">
                            <h2 class="font-weight-bolder">{{ $TotalExpenses }}</h2>
                            <p class="card-text">مصروفات</p>
                        </div>
                    </div>
                </div>
            </div>
            */ ?>
            <div class="row"  >
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3>المبيعات</h3>
                            <small>عدد الفواتير: {{count($todaySalePaids)}}</small>
                        </div>
                        <div class="card-body">
                            <table class="table mb-0 text-center">
                                <thead>
                                <tr>
                                    <th scope="col" class="text-wrap">وقت/رقم<br>الفاتورة</th>
                                    <th scope="col" class="text-wrap">العميل</th>
                                    <th scope="col" class="text-wrap">إجمالي الفاتورة</th>
                                    <th scope="col" class="text-wrap">المدفوعات</th>
                                    <th scope="col" class="text-wrap">مبيعات</th>
                                    <th scope="col" class="text-wrap">تحصيل</th>
                                    <th scope="col" class="text-wrap">عمليات</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $X = 1; ?>
                                @foreach ($todaySalePaids as $paid)
                                    <tr>
                                        <td class="text-wrap">
                                            {{$paid->created_at->format('H:i:m')}}
                                            <br>
                                            <a href="{{ route('admin.invoices.show',$paid->invoice->id) }}">{{$paid->invoice->id}}</a>
                                        </td>
                                        <td >
                                            {{$paid->invoice->client != '' ? $paid->invoice->client->Name : 'تم حذف العميل'}}
                                        </td>
                                        <td class="text-wrap">
                                            <small>
                                                @if($paid->invoice->Discount > 0)
                                                    <b>إجمالي: </b> {{ $paid->invoice->Total }}<br>
                                                    <b>خصم: </b> {{ $paid->invoice->Discount }}<br>
                                                    <b>صافي: </b> {{ $paid->invoice->paymentsTotals()['net'] }}<br>
                                                @else
                                                    {{ $paid->invoice->Total }}
                                                @endif
                                            </small>
                                        </td>
                                        <td class="text-wrap">
                                            <small>
                                                <b>المبلغ المستلم: </b>{{ $paid->amount }}<br>
                                                <b>باقي من الفاتورة: </b>{{ $paid->invoice->paymentsTotals()['rest'] }}
                                            </small>

                                        </td>
                                        <td class="text-wrap">
                                            <small>
                                                {!!$paid->invoice->salesManHtml() != '' ? $paid->invoice->salesManHtml() : 'تم حذف الموظف'!!}
                                            </small>
                                        </td>
                                        <td class="text-wrap">
                                            <small>
                                                {{$paid->casher != '' ? $paid->casher->name : 'تم حذف الموظف'}}
                                            </small>
                                        </td>
                                        <td class="text-wrap">
                                            @if($paid->operation != '')
                                                @if($paid->operation->status == 0)
                                                    <small class="text-warning">
                                                        عملية رقم:
                                                        <a href="{{url('/entries/'.$paid->operation->id.'/edit')}}">
                                                            {{$paid->operation->id}}
                                                        </a>
                                                    </small>
                                                @else
                                                    <small class="text-success">
                                                        عملية رقم:
                                                        {{$paid->operation->id}}
                                                    </small>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="4">إجماليات المدفوع</td>
                                    <td>
                                        {{ $TotalTodaySalePaids }}
                                    </td>
                                    <td colspan="4"></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row"  >
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3>التأجير</h3>
                            <small>عدد الفواتير: {{count($todayRentPaids)}}</small>
                        </div>
                        <div class="card-body">
                            <table class="table mb-0 text-center">
                                <thead>
                                <tr>
                                    <th scope="col" class="text-wrap">التوقيت</th>
                                    <th scope="col" class="text-wrap">العميل</th>
                                    <th scope="col" class="text-wrap">رقم الفاتورة</th>
                                    <th scope="col" class="text-wrap">إجمالي الفاتورة</th>
                                    <th scope="col" class="text-wrap">المدفوع</th>
                                    <th scope="col" class="text-wrap">المتبقي</th>
                                    <th scope="col" class="text-wrap">مبيعات</th>
                                    <th scope="col" class="text-wrap">تحصيل</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $X = 1; ?>
                                @foreach ($todayRentPaids as $paid)
                                    <tr>
                                        <td class="text-wrap">{{$paid->created_at->format('H:i:m')}}</td>
                                        <td class="text-wrap">
                                            {{$paid->invoice->client != '' ? $paid->invoice->client->Name : 'تم حذف العميل'}}
                                        </td>
                                        <td class="text-wrap">
                                            <a href="{{ route('admin.invoices.show',$paid->invoice->id) }}">{{$paid->invoice->id}}</a>
                                        </td>
                                        <td class="text-wrap">
                                            @if($paid->invoice->Discount > 0)
                                                <b>إجمالي: </b> {{ $paid->invoice->Total }}<br>
                                                <b>خصم: </b> {{ $paid->invoice->Discount }}<br>
                                                <b>صافي: </b> {{ $paid->invoice->net }}<br>
                                            @else
                                                {{ $paid->invoice->Total }}
                                            @endif
                                        </td>
                                        <td class="text-wrap">{{ $paid->amount }}</td>
                                        <td class="text-wrap">{{ $paid->invoice->paymentsTotals()['rest'] }}</td>
                                        <td class="text-wrap">
                                            {!!$paid->invoice->salesManHtml() != '' ? $paid->invoice->salesManHtml() : 'تم حذف الموظف'!!}
                                        </td>
                                        <td class="text-wrap">
                                            {{$paid->casher != '' ? $paid->casher->name : 'تم حذف الموظف'}}
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="4">إجماليات المدفوع</td>
                                    <td>
                                        {{ $TotalTodayRentPaids }}
                                    </td>
                                    <td colspan="3"></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row"  >
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3>مرتجعات المبيعات والتأجير</h3>
                            <small>عدد الفواتير: {{count($todayReturnPaids)}}</small>
                        </div>
                        <div class="card-body">
                            <table class="table mb-0 text-center">
                                <thead>
                                <tr>
                                    <th scope="col" class="text-wrap" style="width:30px;">#</th>
                                    <th scope="col" class="text-wrap">التوقيت</th>
                                    <th scope="col" class="text-wrap">رقم الفاتورة</th>
                                    <th scope="col" class="text-wrap">الفاتورة الأصلية</th>
                                    <th scope="col" class="text-wrap">العميل</th>
                                    <th scope="col" class="text-wrap">المدفوع</th>
                                    <th scope="col" class="text-wrap">الموظف</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $X = 1; ?>
                                @foreach ($todayReturnPaids as $paid)
                                    <tr>
                                        <td class="text-wrap"><?php echo $X; $X++; ?></td>
                                        <td class="text-wrap">{{$paid->created_at->format('H:i:m')}}</td>
                                        <td class="text-wrap">
                                            <a href="{{ route('admin.invoices.show',$paid->InvoiceID) }}">{{$paid->InvoiceID}}</a>
                                        </td>
                                        <td class="text-wrap">
                                            @if ($paid->invoice != '')
                                                <a href="{{ route('admin.invoices.show',$paid->invoice->referenceID) }}">{{$paid->invoice->referenceID}}</a>
                                            @endif
                                        </td>
                                        <td class="text-wrap">
                                                {!!$paid->client->Name ?? '<span class="text-danger">تم حذف العميل</span>'!!}
                                        </td>
                                        <td class="text-wrap">{{ $paid->amount }}</td>
                                        <td class="text-wrap">
                                            {{$paid->casher->name ?? ''}}
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="5"></td>
                                    <td> الإجمالي <br>
                                        {{ $TotalTodayReturnPaids }}
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row"  >
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3>المشتريات</h3>
                            <small>عدد الفواتير: {{count($todayPurchasePaids)}}</small>
                        </div>
                        <div class="card-body">
                            <table class="table mb-0 text-center">
                                <thead>
                                <tr>
                                    <th scope="col" class="text-wrap" style="width:30px;">#</th>
                                    <th scope="col" class="text-wrap">التوقيت</th>
                                    <th scope="col" class="text-wrap">رقم الفاتورة</th>
                                    <th scope="col" class="text-wrap">المورد</th>
                                    <th scope="col" class="text-wrap">المدفوع</th>
                                    <th scope="col" class="text-wrap">الموظف</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $X = 1; ?>
                                @foreach ($todayPurchasePaids as $paid)
                                    <?php
                                        $purchase = \App\Models\Purchase::find($paid->PurchaseID);
                                        $purchasePaymentsSum = App\Models\PurchasePayments::where('PurchaseID', $paid->PurchaseID)->sum('amount');
                                        // $rest = $purchase->total - $purchasePaymentsSum;
                                    ?>
                                    <tr>
                                        <td class="text-wrap"><?php echo $X; $X++; ?></td>
                                        <td class="text-wrap">{{$paid->created_at->format('H:i:m')}}</td>
                                        <td class="text-wrap">
                                            @if ($paid->type == 'down_payment')
                                                مدفوعات مورد
                                            @else
                                                <a href="{{ route('admin.purchases.show',$purchase->id) }}">{{$purchase->id}}</a>
                                            @endif
                                        </td>
                                        <td class="text-wrap">
                                            {{$paid->supplier->CompanyName ?? ''}}
                                        </td>
                                        <td class="text-wrap">{{ $paid->amount }}</td>
                                        <td class="text-wrap">
                                            {{$paid->user->name ?? '-'}}
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="4"></td>
                                    <td> الإجمالي <br>
                                        {{ $TotalTodayPurchasePaids }}
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row"  >
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3>مرتجعات المشتريات</h3>
                            <small>عدد الفواتير: {{count($todayPurchaseReturnsPaids)}}</small>
                        </div>
                        <div class="card-body">
                            <table class="table mb-0 text-center">
                                <thead>
                                <tr>
                                    <th scope="col" class="text-wrap" style="width:30px;">#</th>
                                    <th scope="col" class="text-wrap">التوقيت</th>
                                    <th scope="col" class="text-wrap">رقم الفاتورة</th>
                                    <th scope="col" class="text-wrap">المورد</th>
                                    <th scope="col" class="text-wrap">المدفوع</th>
                                    <th scope="col" class="text-wrap">الموظف</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $X = 1; ?>
                                @foreach ($todayPurchaseReturnsPaids as $paid)
                                    <?php
                                        $purchase = \App\Models\Purchase::where(['id'=> $paid->PurchaseID, 'type'=>'return'])->first();
                                        $purchasePaymentsSum = App\Models\PurchasePayments::where('PurchaseID', $purchase->id)->sum('amount');
                                        $rest = $purchase->total - $purchasePaymentsSum;
                                    ?>
                                    <tr>
                                        <td class="text-wrap"><?php echo $X; $X++; ?></td>
                                        <td class="text-wrap">{{$paid->created_at->format('H:i:m')}}</td>
                                        <td class="text-wrap">
                                            <a href="{{ route('admin.purchases.show',$purchase->id) }}">{{$purchase->id}}</a>
                                        </td>
                                        <td class="text-wrap">
                                            <?php
                                            $supplier = App\Models\Supplier::where('id', $purchase->SupplierID)->first();
                                            ?>
                                            @if($supplier)
                                                {{$supplier->name}}
                                            @else
                                                <span class="text-danger">تم حذف المورد</span>
                                            @endif
                                        </td>
                                        <td class="text-wrap">{{ $paid->amount }}</td>
                                        <td class="text-wrap">
                                            <?php
                                            $emoloyee = App\Models\User::where('id', $purchase->EmployeeID)->first();
                                            ?>
                                            {{$emoloyee->name}}
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="4"></td>
                                    <td> الإجمالي <br>
                                        {{ $TotalTodayPurchaseReturnsPaids }}
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row"  >
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3>المصروفات والمخرجات</h3>
                            <small>عدد الفواتير: {{count($expenses)}}</small>
                        </div>
                        <div class="card-body">
                            <table class="table mb-0 text-center">
                                <thead>
                                    <tr>
                                        <th scope="col" class="text-wrap" style="width:30px;">#</th>
                                        <th scope="col" class="text-wrap">التوقيت</th>
                                        <th scope="col" class="text-wrap">نوع المصروف</th>
                                        <th scope="col" class="text-wrap">البيان</th>
                                        <th scope="col" class="text-wrap">المبلغ</th>
                                        <th scope="col" class="text-wrap">الموظف</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php $X = 1; $thisOutTotal = 0; ?>
                                @foreach ($expenses as $expense)
                                    <tr>
                                        <td class="text-wrap"><?php echo $X; $X++; ?></td>
                                        <td class="text-wrap">{{$expense->created_at->format('H:i:m')}}</td>
                                        <td class="text-wrap">
                                            {{$expense->expensesType->name ?? '-'}}
                                        </td>
                                        <td class="text-wrap">{{ $expense->Des }}</td>
                                        <td class="text-wrap">{{ $expense->Expense }}</td>
                                        <td class="text-wrap">
                                            {{$expense->responsible->name ?? '-'}}
                                        </td>
                                    </tr>
                                    <?php $thisOutTotal += $expense->Expense; ?>
                                @endforeach
                                <tr>
                                    <td colspan="4"></td>
                                    <td> الإجمالي <br>
                                        {{ $thisOutTotal }}
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-2">
                <h6 class="mb-2">إجمالي المبيعات: {{number_format($TotalTodaySaleInvoices)}}</h6>
                <table>
                    <tbody>
                        @foreach(App\Models\Category::where('isSale','yes')->get() as $cate)
                            <tr>
                                <td class="pe-1">#{{$cate->id}}: {{$cate->name}}</td>
                                <td><span class="fw-bold">{{number_format(getCateInvoicesTotal($days,'sale',$cate->id))}}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card p-2">
                <h6 class="mb-2">إجمالي الإيجارات: {{number_format($TotalTodayRentInvoices)}}</h6>
                <table>
                    <tbody>
                        @foreach(App\Models\Category::where('isRent','yes')->get() as $cate)
                            <tr>
                                <td class="pe-1">#{{$cate->id}}: {{$cate->name}}</td>
                                <td><span class="fw-bold">{{number_format(getCateInvoicesTotal($days,'rent',$cate->id))}}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- <div class="card p-2">
                <h6 class="mb-2">إجمالي إيرادات أخرى:</h6>
                <table>
                    <tbody>
                        <tr>
                            <td class="pe-1">أخرى</td>
                            <td><span class="fw-bold">0</span></td>
                        </tr>
                    </tbody>
                </table>
            </div> --}}
            <div class="card p-2">
                <h6 class="mb-2">إجمالي مصروفات:</h6>
                <table>
                    <tbody>
                        @foreach(App\Models\ExpensesTypes::get() as $expenseType)
                            <tr>
                                <td class="pe-1">{{$expenseType->name}}</td>
                                <td><span class="fw-bold">{{number_format($expenseType->expanses()->whereIn('ExpenseDate', $days)->sum('Expense'))}}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>




@stop

@section('page_buttons')
    <span class="btn btn-sm btn-primary" onclick="printdiv('printIt')">طباعة</span>
    <a class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#searchClientMoves">
        <i class="ficon" data-feather="search"></i>
        البحث
    </a>
    <div class="modal fade" id="searchClientMoves" tabindex="-1" aria-labelledby="searchClientMovesLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="searchLabel">مرشحات البحث</h5>
                </div>
                {{Form::open(['method'=>'GET'])}}
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 text-md-start">
                                <div class="mb-1">
                                    <label class="form-label" for="from">من يوم:</label>
                                    {{Form::date('from',isset($_GET['from']) ? $_GET['from'] : date('Y-m-d'),['class'=>'form-control form-control-md'])}}
                                </div>
                            </div>
                            <div class="col-md-6 text-md-start">
                                <div class="mb-1">
                                    <label class="form-label" for="to">إلى يوم:</label>
                                    {{Form::date('to',isset($_GET['to']) ? $_GET['to'] : date('Y-m-d'),['class'=>'form-control form-control-md'])}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">بحث</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                    </div>
                {{Form::close()}}
            </div>
        </div>
    </div>


    <a class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#transfeerMoney">
        <i class="ficon" data-feather="list"></i>
        سند صرف / قبض
    </a>
    <div class="modal fade" id="transfeerMoney" tabindex="-1" aria-labelledby="transfeerMoneyLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="searchLabel">اختر الدفع / التحصيل من الشركاء او العملاء أو الموردين</h5>
                </div>
                {{Form::open(['url'=>route('admin.safes.transfeer',['id'=>$safe_details->id])])}}
                    <div class="modal-body">
                        <div class="row text-start">
                            <div class="col-12 pb-2">
                                تاريخ الدفع: {!! getArabicDate(date('Y-m-d')) !!}
                            </div>
                            <div class="col-12 pb-2">
                                <label for="amount"> المبلغ:</label>
                                {{Form::number('amount','',['class'=>'form-control form-control-sm','required'])}}
                                @if($errors->has('amount'))
                                    <span class="text-danger" role="alert">
                                        <b>{{ $errors->first('amount') }}</b>
                                    </span>
                                @endif
                            </div>
                            <div class="col-3 pb-2">
                                <label for="fromTo"> صرف/قبض:</label>
                                {{Form::select('fromTo',[
                                                        'to' => 'صرف إلى',
                                                        'from' => 'قبض من',
                                                    ],'',['class'=>'form-control','id'=>'fromTo','required'])}}
                                @if($errors->has('fromTo'))
                                    <span class="text-danger" role="alert">
                                        <b>{{ $errors->first('fromTo') }}</b>
                                    </span>
                                @endif
                            </div>
                            <div class="col-9 pb-2">
                                <label for="paymentMethod"> النوع:</label>
                                {{Form::select('paymentMethod',[
                                                                    '' => 'اختر نوع الحساب',
                                                                ] + safeTypes() + [
                                                                    'supplier' => 'مورد',
                                                                    'client' => 'عميل'
                                                                ],'',['class'=>'form-control','id'=>'paymentMethod','required'])}}
                                @if($errors->has('paymentMethod'))
                                    <span class="text-danger" role="alert">
                                        <b>{{ $errors->first('paymentMethod') }}</b>
                                    </span>
                                @endif
                            </div>
                            <div class="col-12 pb-2" id="safe_id_div">
                                <label for="safeID" id="safe_id_label"> اختر الحساب / الخزينة:</label>
                                {{ Form::select('safeID',[
                                                        '' => 'اختر من القائمة'
                                                        ],'',['class'=>'form-control','id'=>'safe_id_select','required']) }}
                            </div>
                            <div class="col-12" id="voucher_id_div" style="display: none;">
                                <label for="voucherID" id="voucher_id_label"> رقم الفاتورة</label>
                                {{ Form::number('voucherID','',['class'=>'form-control','id'=>'voucher_id_select']) }}
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">نقل</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                    </div>
                {{Form::close()}}
            </div>
        </div>
    </div>
@stop
