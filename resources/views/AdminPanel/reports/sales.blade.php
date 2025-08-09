@extends('AdminPanel.layouts.master')
@section('content')
<?php
    $months = monthArray();
    $year = date('Y');
    if (isset($_GET['year'])) {
        $year = $_GET['year'];
    }
?>

    @foreach (getCategoriesList() as $cate)
        <div class="row">
            <div class="col-12">
                <div class="card p-1">
                    <p class="text-center">
                        <b>{{$cate->name}}</b>
                        <a class="btn btn-sm btn-success float-right" href="{{route('admin.management.reports.export.sales',['cate_id'=>$cate->id,'year'=>$year])}}">
                            <i class="ficon" data-feather="list"></i>
                            تنزيل ملف excel
                        </a>
                    </p>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td>
                                    الشهر
                                </td>
                                @foreach ($months as $key => $month)
                                    <td>{{$month}}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td>
                                    اجمالى الايجارات
                                </td>
                                @foreach ($months as $key => $month)
                                    <td>{{$cate->totals($key,$year)['total_rentals_money']}}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td>
                                    عدد الفساتين المستاجره
                                </td>
                                @foreach ($months as $key => $month)
                                    <td>{{$cate->totals($key,$year)['total_rentals_quantity']}}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td>
                                    اجمالى المبيعات
                                </td>
                                @foreach ($months as $key => $month)
                                    <td>{{$cate->totals($key,$year)['total_sales_money']}}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td>
                                    عدد الفساتين المباعه
                                </td>
                                @foreach ($months as $key => $month)
                                    <td>{{$cate->totals($key,$year)['total_sales_quantity']}}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td>
                                    اجمالى مبلغ ايجارات وبيع
                                </td>
                                @foreach ($months as $key => $month)
                                    <td>{{$cate->totals($key,$year)['total_rentals_sales_money']}}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td>
                                    كميه المباع والمستاجر
                                </td>
                                @foreach ($months as $key => $month)
                                    <td>{{$cate->totals($key,$year)['total_rentals_sales_quantity']}}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td>
                                    متوسط سعر الايجار
                                </td>
                                @foreach ($months as $key => $month)
                                    <td>{{$cate->totals($key,$year)['average_rentals_price']}}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td>
                                    متوسط سعر البيع
                                </td>
                                @foreach ($months as $key => $month)
                                    <td>{{$cate->totals($key,$year)['average_sales_price']}}</td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach


@stop


@section('page_buttons')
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
                                <label class="form-label" for="year">السنة:</label>
                                {{Form::select('year',yearArray(),$year,['class'=>'form-control form-control-md'])}}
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
