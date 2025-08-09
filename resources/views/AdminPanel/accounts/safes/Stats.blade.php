@extends('AdminPanel.layouts.master')
@section('content')
    <div class="row" id="printIt" >
        <div class="col-12">
            <div class="card">
                <table class="table">
                    <thead style="position: sticky;top: 83px" class="bg-dark">
                        <tr>
                            <th scope="col" class="text-nowrap"> التاريخ</th>
                            <th scope="col" class="text-nowrap"> رقم القيد</th>
                            <?php /*
                            <th scope="col" class="text-nowrap"> اسم الحساب</th>
                            */ ?>
                            <th scope="col" class="text-nowrap"> البيان</th>
                            <th scope="col" class="text-nowrap"> مدين</th>
                            <th scope="col" class="text-nowrap"> دائن</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $X = 1; $debitTotal = $creditTotal = 0 ?>
                        @foreach ($entries as $entry)
                            <tr>
                                <td class="text-nowrap">{{$entry->operation->date}}</td>
                                <td class="text-nowrap">
                                    <a href="{{route('entries.edit',$entry->operation->id)}}">
                                        {{$entry->operation->id ?? ''}}
                                    </a>
                                </td>
                                <?php /*
                                <td class="text-nowrap">
                                    {{ $entry->account->account_name ?? '' }}
                                </td>
                                */ ?>
                                <td class="text-nowrap">
                                    {{ $entry->account->account_name ?? '' }}
                                    <br>
                                    {{$entry->operation->comment ?? ''}}
                                </td>
                                <td class="text-nowrap">{{$entry->debit}}</td>
                                <td class="text-nowrap">{{$entry->credit}}</td>
                                <?php
                                    $debitTotal += $entry->debit;
                                    $creditTotal += $entry->credit;
                                ?>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="3">الإجمالي</td>
                            <td>{{$debitTotal}}</td>
                            <td>{{$creditTotal}}</td>
                        </tr>
                        <tr>
                            <td colspan="2"></td>
                            <td>رصيد</td>
                            <td>
                                @if($creditTotal > $debitTotal)
                                    <b>{{ $creditTotal - $debitTotal }}</b>
                                @endif
                            </td>
                            <td>
                                @if($debitTotal > $creditTotal)
                                    <b>{{ $debitTotal - $creditTotal }}</b>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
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
                            <div class="col-md-6 text-md-left">
                                <div class="mb-1">
                                    <label class="form-label" for="fromDate">من يوم:</label>
                                    {{Form::date('fromDate',isset($_GET['fromDate']) ? $_GET['fromDate'] : thisMonthDays()[0],['class'=>'form-control form-control-md'])}}
                                </div>
                            </div>
                            <div class="col-md-6 text-md-left">
                                <div class="mb-1">
                                    <label class="form-label" for="toDate">السنة:</label>
                                    {{Form::date('toDate',isset($_GET['toDate']) ? $_GET['toDate'] : thisMonthDays()[count(thisMonthDays())-1],['class'=>'form-control form-control-md'])}}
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
