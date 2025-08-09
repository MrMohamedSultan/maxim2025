@extends('AdminPanel.layouts.master')
@section('content')
<div id="printIt">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table mb-0 text-center">
                        <thead>
                            <tr>
                                <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                                <th scope="col" class="text-nowrap">التاريخ</th>
                                <th scope="col" class="text-nowrap">العميل</th>
                                <th scope="col" class="text-nowrap">الأصناف</th>
                                <th scope="col" class="text-nowrap">الإجمالي/المدفوع</th>
                                <th scope="col" class="text-nowrap">الموظف</th>
                                <th scope="col" class="text-nowrap">نوع الفاتورة</th>
                                @if (userCan(['Admin', 'deliver_products']))
                                    <th scope="col" class="text-nowrap">أدوات</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($invoices as $invoice)
                                @include('AdminPanel.layouts.vouchersIncludes.dressVoucherTableElement',['invoiceType'=>$invoice->Status,'productType'=>$invoice->productType,'invoiceID'=>$invoice->id])
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>




@stop

@section('page_buttons')
    <a href="{{route('admin.management.reports.productsDelivery.export',$_GET)}}" class="btn btn-sm btn-primary">تنزيل ملف Excel</a>
    <a class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#searchClientMoves">
        <i class="ficon" data-feather="search"></i>
        البحث
    </a>
    <div class="modal fade" id="searchClientMoves" tabindex="-1" aria-labelledby="searchClientMovesLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="searchLabel">مرشحات البحث</h5>
                </div>
                {{Form::open(['method'=>'GET'])}}
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 text-md-start">
                                <div class="mb-1">
                                    <label class="form-label text-start" for="from_date">من يوم:</label>
                                    {{Form::date('from_date',isset($_GET['from_date']) ? $_GET['from_date'] : '',['class'=>'form-control form-control-md'])}}
                                </div>
                            </div>
                            <div class="col-md-6 text-md-start">
                                <div class="mb-1">
                                    <label class="form-label" for="to_date">من يوم:</label>
                                    {{Form::date('to_date',isset($_GET['to_date']) ? $_GET['to_date'] : '',['class'=>'form-control form-control-md'])}}
                                </div>
                            </div>
                            <div class="col-12 mb-1"></div>
                            <div class="col-3 text-start">
                                <p>كود الفستان</p>
                                {{Form::text('productCode',isset($_GET['productCode']) ? $_GET['productCode'] : '',['id'=>'search_productCode','class'=>'form-control form-control-sm'])}}
                            </div>
                            <div class="col-3 text-start">
                                <p>اسم العميل</p>
                                {{Form::text('clientName',isset($_GET['clientName']) ? $_GET['clientName'] : '',['id'=>'search_clientName','class'=>'form-control form-control-sm'])}}
                            </div>
                            <div class="col-3 text-start">
                                <p>هاتف العميل</p>
                                {{Form::text('clientPhone',isset($_GET['clientPhone']) ? $_GET['clientPhone'] : '',['id'=>'search_clientPhone','class'=>'form-control form-control-sm'])}}
                            </div>
                            <div class="col-3 text-start">
                                <p>كود الفاتورة</p>
                                {{Form::text('invoiceId',isset($_GET['invoiceId']) ? $_GET['invoiceId'] : '',['id'=>'search_invoiceId','class'=>'form-control form-control-sm'])}}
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
