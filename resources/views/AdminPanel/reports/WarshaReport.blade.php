@extends('AdminPanel.layouts.master')
@section('content')

<?php
    $fromDate = date('Y-m-d');
    if (isset($_GET['fromDate'])) {
        if ($_GET['fromDate'] != '') {
            $fromDate = $_GET['fromDate'];
        }
    }
    $toDate = date('Y-m-d');
    if (isset($_GET['toDate'])) {
        if ($_GET['toDate'] != '') {
            $toDate = $_GET['toDate'];
        }
    }
    $warsha_employee = 'all';
    if (isset($_GET['warsha_employee'])) {
        if ($_GET['warsha_employee'] != 'all') {
            $warsha_employee = $_GET['warsha_employee'];
        }
    }
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                {{Form::open(['method'=>'GET'])}}
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-0">
                                <label class="form-label" for="clientName"> من يوم:</label>
                                {{Form::date('fromDate',$fromDate,['class'=>'form-control'])}}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-0">
                                <label class="form-label" for="clientName"> إلى يوم:</label>
                                {{Form::date('toDate',$toDate,['class'=>'form-control'])}}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-0">
                                <label class="form-label" for="clientName"> المسؤل بالورشة:</label>
                                {{Form::select('warsha_employee',['all'=> 'كافة العاملين بالورشة'] + $warsha_employees,$warsha_employee,['class'=>'selectpicker form-control','data-live-search'=>'true'])}}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mt-2">
                                <button type="submit" class="form-control btn btn-primary mr-1">بحث</button>
                            </div>
                        </div>
                    </div>
                {{Form::close()}}
            </div>
        </div>
    </div>
</div>
<div class="row"  >
    <div class="col-12">
        <div class="divider divider-center mb-1">
            <div class="divider-text">
                فواتير الورشة في الفترة من: {{getArabicDate($fromDate)}} إلى: {{getArabicDate($toDate)}}
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="card">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="text-nowrap" style="width:20px;">#</th>
                        <th scope="col" class="text-nowrap">تاريخ الفاتورة</th>
                        <th scope="col" class="text-nowrap">رقم الفاتورة</th>
                        <th scope="col" class="text-nowrap">العميل</th>
                        <th scope="col" class="text-nowrap">المكان</th>
                        <th scope="col" class="text-nowrap">موظف البيع</th>
                        <th scope="col" class="text-nowrap">موظف الورشة</th>
                        <th scope="col" class="text-nowrap text-center">أدوات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $X = 1; ?>
                    @forelse ($warsha_report as $invoice)
                        <tr>
                            <td class="text-nowrap"><?php echo $X; $X++; ?></td>
                            <td class="text-nowrap"><small>{{getArabicDate($invoice->InvoiceDate)}}</small></td>
                            <td class="text-nowrap">{{$invoice->id}}</td>
                            <td class="text-nowrap">
                                {{$invoice->client != '' ? $invoice->client->name : '-'}}
                            </td>
                            <td class="text-wrap">
                                <small>{!! $invoice->arabicPosition() !!}</small>
                            </td>
                            <td class="text-nowrap">
                                <?php
                                    if ($invoice->salesMan()->where('user_position','sales')->count() > 0) {
                                        $salesman_html = '<ul>';
                                        foreach ($invoice->salesMan()->where('user_position','sales')->get() as $man_k => $man_v) {
                                            $salesman_html .= '<li>'.$man_v['name'].'</li>';
                                        }
                                        $salesman_html .= '</ul>';
                                    } else {
                                        echo '-';
                                    }
                                ?>
                            </td>
                            <td class="text-nowrap">
                                <?php
                                    if ($invoice->salesMan()->where('user_position','warsha')->count() > 0) {
                                        $warshaMan_html = '';
                                        foreach ($invoice->salesMan()->where('user_position','warsha')->get() as $man_k => $man_v) {
                                            $warshaMan_html .= $man_v['name'];
                                            if (($man_k+1) < $invoice->salesMan()->where('user_position','warsha')->count()) {
                                                $warshaMan_html .= ', ';
                                            }
                                        }
                                    } else {
                                        $warshaMan_html = '-';
                                    }
                                    echo $warshaMan_html;
                                ?>
                            </td>
                            <td>
                                <a class="btn btn-sm btn-primary" href="{{route('admin.invoices.show', $invoice->id)}}">
                                    التفاصيل
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                <small>
                                لا يوجد أي فواتير حسب مختارات البحث التي قمت بإختيارها
                                </small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if(count($warsha_report) > 25)
        <div class="col-12">
            <div class="card p-3">
                {{ $warsha_report->links() }}
            </div>
        </div>
    @endif
</div>


@stop

