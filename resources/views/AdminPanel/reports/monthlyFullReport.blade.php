@extends('AdminPanel.layouts.master')
@section('content')
<?php
    $month = date('m');
    if (isset($_GET['month'])) {
        if ($_GET['month'] != '') {
            $month = $_GET['month'];
        }
    }
    $year = date('Y');
    if (isset($_GET['year'])) {
        if ($_GET['year'] != '') {
            $year = $_GET['year'];
        }
    }
    $branch = auth()->user()->branch_id;
    if (isset($_GET['branch_id'])) {
        if ($_GET['branch_id'] != '') {
            $branch_id = $_GET['branch_id'];
        }
    }
?>

<div class="row">
    <div class="col-12">
        <div class="divider divider-center mb-1">
            <div class="divider-text">
                إحصائيات: شهر {{isset($_GET['month']) ? $_GET['month'] : date('m')}} إلى {{isset($_GET['year']) ? $_GET['year'] : date('Y')}}
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <table class="table mb-0 text-center" id="invoice-print">
                    <thead>
                        <tr>
                            <th scope="col" class="text-nowrap">التاريخ</th>
                            <th scope="col" class="text-nowrap">إجمالي الإيراد</th>
                            <th scope="col" class="text-nowrap">المرتبات</th>
                            <th scope="col" class="text-nowrap">مشتريات بضاعة</th>
                            <th scope="col" class="text-nowrap">مشتريات أخرى</th>
                            <th scope="col" class="text-nowrap">مصروفات عمومية</th>
                            <th scope="col" class="text-nowrap">جارى الشركاء</th>
                            <th scope="col" class="text-nowrap">الإجمالى</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            // if (isset($_GET['month'])) {
                            //     $last_day = date("Y-m-t", strtotime($year.'-'.$month.'-1'));
                            // } else {
                            //     $last_day = date('d');
                            // }
                            $days = [];
                            for ($i=1; $i <= cal_days_in_month(CAL_GREGORIAN, $month, $year); $i++) {
                                // if ($i <= $last_day) {
                                    $days[] = date('Y-m-d',strtotime(date('Y-'.$month.'-'.$i)));
                                // }
                            }
                            $total_of_totals = $total_salary_requests = 0;
                            $X = 1;
                        ?>
                        @foreach ($days as $day)
                            <?php
                                $row_total = 0;
                                $all_in_payments = App\Models\InvoicePayments::where('PaymentDate', $day);
                                if (isset($_GET['branch_id'])) {
                                    if ($_GET['branch_id'] != 'all') {
                                        $all_in_payments = $all_in_payments->where('branch_id', $_GET['branch_id']);
                                    }
                                }
                                $all_in_payments = $all_in_payments->whereIn('Type',['sale','rent'])
                                                                    ->where('Status','new')->get()->groupBy('branch_id');
                            ?>
                            <tr>
                                <td class="text-nowrap p-1">
                                    {{DayMonthOnly($day)}}
                                </td>
                                <td class="text-nowrap p-1">
                                    @php
                                        $total_payments = 0;

                                        // Group all payments by invoice ID to determine first/middle/last
                                        $invoicePayments = [];
                                        foreach ($all_in_payments as $branchPayments) {
                                            foreach ($branchPayments as $p) {
                                                $invoicePayments[$p['InvoiceID']][] = $p;
                                            }
                                        }
                                    @endphp

                                    @foreach ($all_in_payments as $branch_id => $payments)
                                        <strong>الفرع: {{ getBranchDetails($branch_id)['name'] }}</strong><br>

                                        @foreach ($payments as $item)
                                            @php
                                                $invoiceID = $item['InvoiceID'];
                                                $group = $invoicePayments[$invoiceID] ?? [];
                                                $positions = array_values($group);
                                                $currentIndex = -1;

                                                // Locate current payment index based on matching ID and amount
                                                foreach ($positions as $k => $v) {
                                                    if ($v['id'] == $item['id']) {
                                                        $currentIndex = $k;
                                                        break;
                                                    }
                                                }

                                                $isFirst = $currentIndex === 0;
                                                $isLast = $currentIndex === count($positions) - 1;

                                                $bgColor = '#069'; // default: in-between
                                                if ($isFirst) $bgColor = '#28a745'; // green
                                                elseif ($isLast) $bgColor = '#dc3545'; // red
                                            @endphp

                                            <small style="background-color: {{ $bgColor }}; padding: 2px 4px; display:block; margin-bottom:1px; color:white;">
                                                @if ($item['Type'] == 'rent')
                                                    ف.إ:
                                                @else
                                                    ف.ب:
                                                @endif
                                                {{ $item['InvoiceID'] }} => {{ $item['amount'] }}
                                                <br>
                                                @php $total_payments += $item['amount']; @endphp
                                            </small>
                                        @endforeach
                                        <hr>
                                    @endforeach

                                    @php
                                        $total_of_totals += $total_payments;
                                        $row_total += $total_payments;
                                    @endphp
                                    <small>الإجمالي:</small> {{$total_payments}}
                                </td>
                                <td class="text-nowrap p-1">
                                    <?php
                                        $total_day_salary_requests = 0;
                                        $SalaryRequests = App\Models\SalaryRequest::where('Date', $day);
                                        if (isset($_GET['branch_id'])) {
                                            if ($_GET['branch_id'] != 'all') {
                                                $SalaryRequests = $SalaryRequests->where('branch_id', $_GET['branch_id']);
                                            }
                                        }
                                        $SalaryRequests = $SalaryRequests->get();
                                    ?>
                                    @foreach ($SalaryRequests as $item)
                                        {{$item->forUser != '' ? $item->forUser->name : ''}}
                                        <br>
                                        <?php $total_day_salary_requests += $item['DeliveredSalary']; ?>
                                    @endforeach
                                    <?php
                                        $total_of_totals -= $total_day_salary_requests;
                                        $row_total -= $total_day_salary_requests;
                                    ?>
                                    <small>الإجمالي:</small> {{$total_day_salary_requests}}
                                </td>
                                <td class="text-nowrap">
                                    <?php
                                        $total_day_purchases_payments = 0;
                                        $purchases_payments = App\Models\PurchasePayments::where('PaymentDate', $day);
                                        if (isset($_GET['branch_id'])) {
                                            if ($_GET['branch_id'] != 'all') {
                                                $purchases_payments = $purchases_payments->where('branch_id', $_GET['branch_id']);
                                            }
                                        }
                                        $purchases_payments = $purchases_payments->get();
                                    ?>
                                    @foreach ($purchases_payments as $item)
                                        ف.ش: {{$item->PurchaseID}} / بقيمة: {{$item->amount}}
                                        <br>
                                        <?php $total_day_purchases_payments += $item->amount; ?>
                                    @endforeach
                                    <?php
                                        $total_of_totals -= $total_day_purchases_payments;
                                        $row_total -= $total_day_purchases_payments;
                                    ?>
                                    <small>الإجمالي:</small> {{$total_day_purchases_payments}}
                                </td>
                                <td class="text-wrap">
                                    <?php
                                        $total_day_other_purchases_payments = 0;
                                        // $purchases_payments = App\Models\OtherPurchasePayments::where('PaymentDate', $day)->get();
                                        $purchases_payments = [];
                                    ?>
                                    @foreach ($purchases_payments as $item)
                                        ف.ش: {{$item->other_purchases_id}} / بقيمة: {{$item->amount}}
                                        <br>
                                        <?php $total_day_other_purchases_payments += $item->amount; ?>
                                    @endforeach
                                    <?php
                                        $total_of_totals -= $total_day_other_purchases_payments;
                                        $row_total -= $total_day_other_purchases_payments;
                                    ?>
                                    <small>الإجمالي:</small> {{$total_day_other_purchases_payments}}
                                </td>
                                <td class="text-wrap">
                                    <?php
                                        $total_day_Expenses = 0;
                                        $parteners_withdrow = App\Models\MoneyTransfeers::where('date', $day)
                                                                                    ->where('to_type','partener');
                                        $expenses = App\Models\Expenses::where('ExpenseDate', $day);
                                        if (isset($_GET['branch_id'])) {
                                            if ($_GET['branch_id'] != 'all') {
                                                $expenses = $expenses->where('branch_id', $_GET['branch_id']);
                                                $parteners_withdrow = $parteners_withdrow->where('branch_id', $_GET['branch_id']);
                                            }
                                        }
                                        $expenses = $expenses->get();
                                        $parteners_withdrow = $parteners_withdrow->get();
                                    ?>
                                    @foreach ($expenses as $item)
                                            مصروف: {{$item->id}} / بقيمة: {{$item->Expense}}
                                            <br>
                                            <?php $total_day_Expenses += $item->amount; ?>
                                    @endforeach
                                    @foreach ($parteners_withdrow as $item)
                                            {{$item->toSafe->account_name ?? '-'}}: {{$item->amount}}
                                            <br>
                                            <?php $total_day_Expenses += $item->amount; ?>
                                    @endforeach
                                    <?php
                                        $total_of_totals -= $total_day_Expenses;
                                        $row_total -= $total_day_Expenses;
                                    ?>
                                    <small>الإجمالي:</small> {{$total_day_Expenses}}
                                </td>
                                <td class="text-nowrap">
                                    <?php
                                        $total_day_deposits = 0;
                                        $expenses = App\Models\Expenses::where('ExpenseDate', $day);
                                        if (isset($_GET['branch_id'])) {
                                            if ($_GET['branch_id'] != 'all') {
                                                $expenses = $expenses->where('branch_id', $_GET['branch_id']);
                                            }
                                        }
                                        $expenses = $expenses->get();
                                    ?>
                                    @foreach ($expenses as $item)
                                        مصروف: {{$item->id}} / بقيمة: {{$item->Expense}}
                                        <?php $total_day_deposits += $item->amount; ?>
                                        <br>
                                    @endforeach
                                    <?php
                                        $total_of_totals -= $total_day_deposits;
                                        $row_total -= $total_day_deposits;
                                    ?>
                                    <small>الإجمالي:</small> {{$total_day_deposits}}
                                </td>
                                <td class="text-nowrap">
                                    {{$row_total}}
                                </td>
                            </tr>
                        @endforeach
                        <tr style="background: #333; color: #fff;">
                            <td colspan="7" class="text-right">إجمالي</td>
                            <td>
                                {{$total_of_totals}}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@stop

@section('scripts')
    <script>
        function printContent(el){
            var restorepage = $('body').html();
            var printcontent = $('#' + el).clone();
            $('body').empty().html(printcontent);
            window.print();
            $('body').html(restorepage);
        }
    </script>
@stop
@section('page_buttons')
<button type="button" class="btn btn-primary btn-sm" onclick="printContent('invoice-print')">طباعة</button>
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
                        <div class="col-md-6 text-md-left">
                            <div class="mb-1">
                                <label class="form-label" for="month">الشهر:</label>
                                {{Form::select('month',monthArray(),isset($_GET['month']) ? $_GET['month'] : date('Y-m-d'),['class'=>'form-control form-control-md'])}}
                            </div>
                        </div>
                        <div class="col-md-6 text-md-left">
                            <div class="mb-1">
                                <label class="form-label" for="year">السنة:</label>
                                {{Form::select('year',yearArray(),isset($_GET['year']) ? $_GET['year'] : date('Y-m-d'),['class'=>'form-control form-control-md'])}}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <h5>
                                الفرع:
                                @if(!userCan(['Admin']))
                                    <input type="hidden" name="branch_id" value="{{auth()->user()->id}}">
                                    {{auth()->user()->name}}
                                @else
                                    {!! Form::select('branch_id', ['all'=>'جميع الفروع'] + branchesList(),isset($_GET['branch_id']) ? $_GET['branch_id'] : '', ['class'=>'selectpicker form-control form-control-sm','id'=>'branch_id']) !!}
                                @endif
                            </h5>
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

@stop
