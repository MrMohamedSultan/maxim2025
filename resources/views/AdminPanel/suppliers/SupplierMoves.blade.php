
@extends('AdminPanel.layouts.master')
@section('content')


<?php
    $month = date('m');
    if (isset($_GET['month'])) {
        $month = $_GET['month'];
    }
    $year = date('Y');
    if (isset($_GET['year'])) {
        $year = $_GET['year'];
    }
?>
<!-- Bordered table start -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">{{$title}}</h4>
            </div>
            <div class="table-responsive" id="printIt">
                <table class="table">
                    <thead>
                        <tr>
                            <th>م</th>
                            <th>رقم الفاتورة</th>
                            <th>نوع الحركة</th>
                            <th>الساعة</th>
                            <th>العملية</th>
                            <th>الأصناف</th>
                            <th>قيمة الفاتورة</th>
                            <th>خصم</th>
                            <th>صافي الفاتورة</th>
                            <th>رصيد سابق</th>
                            <th>الإجمالي</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $X = 1;
                            //إجمالي حسابات المورد قبل بداية فترة التقرير
                            $fromDate = $toDate = null;
                            if ($month != 'all' && $year != 'all') {
                                $fromDate = '2024-01-01';
                                $monthBefore = $month - 1;
                                $toDate = $year.'-'.$monthBefore.'-31';
                            }
                            $NetBefore = 0;
                        ?>
                        @foreach($thisPeriod as $thisDayK => $thisDayV)
                            <?php
                                $ThisDayPurchases = $supplier->purchases()->where('invoice_date',$thisDayV)->orderBy('id','desc')->get();
                                $ThisDayPayments = $supplier->payments()->where('PaymentDate',$thisDayV)->orderBy('id','asc')->get();
                                $ThisDayEntries = $supplier->fullOperations($thisDayV);
                            ?>
                            @if(count($ThisDayPurchases) > 0 || count($ThisDayPayments) > 0 || count($ThisDayEntries) > 0)
                                <tr style="background-color:#545353;color:#fff;">
                                    <td colspan="12"><small>{{ getArabicDate($thisDayV) }}</small></td>
                                </tr>

                                @forelse($ThisDayPurchases as $Purchase)
                                    <tr>
                                        <td><?php echo $X; $X++; ?></td>
                                        <td>
                                            <small>{{ $Purchase->id }}</small>
                                        </td>
                                        <td>
                                            <small>
                                                @if($Purchase->Paied < ($Purchase->total - $Purchase->Discount))
                                                    آجل
                                                @else
                                                    كاش
                                                @endif
                                            </small>
                                        </td>
                                        <td><small>{{ date('H:i',strtotime($Purchase->created_at)) }}</small></td>
                                        <td>
                                            <small>
                                            @if($Purchase->type== 'return')
                                                <?php $arrowType = 'down'; $arrowColor = 'green'; ?>
                                                <span class="btn btn-sm btn-danger">مردودات</span>
                                            @else
                                                <?php $arrowType = 'up'; $arrowColor = 'red'; ?>
                                                <span class="btn btn-sm btn-success">مشتريات</span>
                                            @endif
                                            </small>
                                        </td>
                                        <td>
                                            <a class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#PurchseProducts{{$Purchase->id}}">
                                                <i class="ficon" data-feather="search"></i>
                                                منتجات الفاتورة
                                            </a>
                                            <div class="modal fade" id="PurchseProducts{{$Purchase->id}}" tabindex="-1" aria-labelledby="PurchseProducts{{$Purchase->id}}Label" aria-hidden="true">
                                                <div class="modal-dialog modal-md">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="searchLabel">منتجات الفاتورة</h5>
                                                        </div>
                                                        <div class="modal-body">
                                                            @foreach($Purchase->purchaseProducts as $index => $item)
                                                                <h4>
                                                                    {{$item->product != '' ? $item->product->code.'- '.$item->product->title : 'منتج محذوف'}}
                                                                </h4>
                                                                <ul class="VoucherList">
                                                                    <li class="VoucherListItem">
                                                                        <b>العدد:</b> <small>{{ $item->Amount }} * {{$item->Price}} ج.م ({{$item->Price*$item->Amount}})</small>
                                                                    </li>
                                                                </ul>
                                                                @if($index < $Purchase->purchaseProducts()->count())
                                                                    <hr>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="btn btn-sm">
                                                <i data-feather='arrow-{{$arrowType}}' style="color:{{$arrowColor}}"></i>
                                                {{number_format($Purchase->total, 2, '.', ',')}}
                                            </span>
                                        </td>
                                        <td>{{in_array($Purchase->Discount,['0',null]) ? '0' : number_format($Purchase->Discount, 2, '.', ',')}}</td>
                                        <td>{{number_format($Purchase->total - $Purchase->Discount, 2, '.', ',')}}</td>
                                        <td>
                                            {{number_format($NetBefore, 2, '.', ',')}}
                                        </td>
                                        <td>
                                            @if($Purchase->type== 'return')
                                                <?php $NetBefore -= ($Purchase->total - $Purchase->Discount); ?>
                                            @else
                                                <?php $NetBefore += ($Purchase->total - $Purchase->Discount); ?>
                                            @endif
                                            {{number_format($NetBefore, 2, '.', ',')}}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="11">
                                            <small>ملاحظات: {{$Purchase->note != '' ? $Purchase->note : 'لا يوجد'}}</small>
                                        </td>
                                    </tr>
                                @empty
                                @endforelse

                                @forelse($ThisDayPayments as $Payment)
                                    <tr>
                                        <td><?php echo $X; $X++; ?></td>
                                        <td>
                                            <small>{{ $Payment->id }}</small>
                                        </td>
                                        <td>
                                            {{ $Payment->paymentMethodText() }}
                                        </td>
                                        <td><small>{{ date('H:i',strtotime($Payment->created_at)) }}</small></td>
                                        <td>
                                            <span class="btn btn-sm btn-info">
                                                تسديد
                                            </span>
                                        </td>
                                        <td>
                                            -
                                        </td>
                                        <td>
                                            <span class="btn btn-sm">
                                                <i data-feather='arrow-down' style="color:green"></i>
                                                {{number_format($Payment->amount, 2, '.', ',')}}
                                            </span>
                                        </td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>
                                            {{number_format($NetBefore, 2, '.', ',')}}
                                        </td>
                                        <td>
                                            <?php $NetBefore -= $Payment->amount; ?>
                                            {{number_format($NetBefore, 2, '.', ',')}}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="11">
                                            <small>ملاحظات: {{$Payment->note != '' ? $Payment->note : 'لا يوجد'}}</small>
                                        </td>
                                    </tr>
                                @empty
                                @endforelse

                                @forelse($ThisDayEntries as $entry)

                                        <tr>
                                            <td><?php echo $X; $X++; ?></td>
                                            <td>
                                                <a href="{{route('entries.edit',$entry->operation_id)}}">
                                                    <small>{{ $entry->operation_id ?? '' }}</small>
                                                </a>
                                            </td>
                                            <td>
                                                -
                                            </td>
                                            <td><small>{{ date('H:i',strtotime($entry->created_at)) }}</small></td>
                                            <td>
                                                <span class="btn btn-sm btn-info">
                                                    قيد محاسبي
                                                </span>
                                            </td>
                                            <td>
                                                -
                                            </td>
                                            <td>
                                                @if ($entry->credit != '')
                                                    <span class="btn btn-sm">
                                                        <i data-feather='arrow-up' style="color:red"></i>
                                                        {{$entry->credit}}
                                                        <?php $NetBefore += $entry->credit; ?>
                                                    </span>
                                                @endif
                                                @if ($entry->debit != '')
                                                    <span class="btn btn-sm">
                                                        <i data-feather='arrow-down' style="color:green"></i>
                                                        {{$entry->debit}}
                                                        <?php $NetBefore -= $entry->debit; ?>
                                                    </span>
                                                @endif
                                            </td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>
                                                {{number_format($NetBefore, 2, '.', ',')}}
                                            </td>
                                            <td>

                                                {{number_format($NetBefore, 2, '.', ',')}}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="11">
                                                <small>ملاحظات: {{$entry->operation->comment ?? ''}}</small>
                                            </td>
                                        </tr>
                                @empty
                                @endforelse
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Bordered table end -->
</div>
@stop

@section('page_buttons')
<span class="btn btn-sm btn-primary" onclick="printdiv('printIt')">طباعة</span>
<a class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#searchSupplierMoves">
    <i class="ficon" data-feather="search"></i>
    البحث
</a>
<div class="modal fade" id="searchSupplierMoves" tabindex="-1" aria-labelledby="searchSupplierMovesLabel" aria-hidden="true">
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
                                <label class="form-label" for="month">من تاريخ:</label>
                                {{Form::select('month',['all'=>'كل الشهور'] + monthArray(),$month,['class'=>'form-control form-control-md'])}}
                            </div>
                        </div>
                        <div class="col-md-6 text-md-left">
                            <div class="mb-1">
                                <label class="form-label" for="year">إلى تاريخ:</label>
                                {{Form::select('year',['all'=>'كل السنوات'] + yearArray(),$year,['class'=>'form-control form-control-md'])}}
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
@stop
