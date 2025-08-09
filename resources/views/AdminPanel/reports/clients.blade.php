@extends('AdminPanel.layouts.master')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                            <th scope="col" class="text-nowrap">إسم العميل</th>
                            <th scope="col" class="text-nowrap">بيانات التواصل</th>
                            <th scope="col" class="text-nowrap">إجماليات</th>
                            <th scope="col" class="text-nowrap">أرصدة</th>
                            <th scope="col" class="text-nowrap">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $X = 1; ?>
                        @foreach ($clients as $client)
                            <tr>
                                <td class="text-nowrap"><?php echo $X; $X++; ?></td>
                                <td class="text-nowrap">
                                    <small>
                                        <b>{{$client->Name}}</b>
                                    </small>
                                </td>
                                <td class="text-nowrap">
                                    <small>
                                        @if($client->phone != '') <b>هاتف: </b> {{$client->phone}} <br> @endif
                                        @if($client->cellphone != '') <b>موبايل: </b> {{$client->cellphone}} <br> @endif
                                        @if($client->address != '') <b>العنوان: </b> {{$client->address}} @endif
                                    </small>
                                </td>
                                <td class="text-wrap">
                                    <small>
                                        <b>مبيعات: </b> {{$client->salesTotals()['totalSalesAfterDiscount']}} <br>
                                        <b>مرتجعات: </b> {{$client->salesTotals()['totalReturns']}} <br>
                                        <b>صافي مبيعات: </b> {{$client->salesTotals()['netSales']}} <br>
                                    </small>
                                </td>
                                <td class="text-wrap">
                                    <small>
                                        <b>مدفوعات: </b> {{$client->paymentsTotal()['salesPayments']}} <br>
                                        <b>رصيد: </b> {{$client->paymentsTotal()['net']}}
                                    </small>
                                </td>
                                <td>
                                    <a href="{{route('admin.management.reports.clients.details',$client->id)}}" class="btn btn-info btn-sm">
                                        تفاصيل
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{ $clients->links() }}
            </div>
        </div>
    </div>
</div>

@stop

@section('page_buttons')

<a class="btn btn-sm btn-success float-right" href="{{route('admin.management.reports.export.clients')}}" target="_blank">
    <i class="ficon" data-feather="list"></i>
    تنزيل ملف excel
</a>

<a class="btn btn-danger btn-sm mr-1" data-bs-toggle="modal" data-bs-target="#productsSearch">
    <span>بحث</span>
</a>
<!-- Modal -->
<div class="modal fade" id="productsSearch" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        {{Form::open(['method'=>'GET'])}}
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">ابحث عن العملاء</h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-3">
                            <label for="name">اسم العميل</label>
                            {{Form::text('name',isset($_GET['name']) ? $_GET['name'] : '',['id'=>'name','class'=>'form-control'])}}
                        </div>
                        <div class="col-md-3">
                            <label for="phone">رقم الهاتف</label>
                            {{Form::text('phone',isset($_GET['phone']) ? $_GET['phone'] : '',['id'=>'phone','class'=>'form-control'])}}
                        </div>
                        <div class="col-md-3">
                            <label for="birth_date">تاريخ الميلاد</label>
                            {{Form::text('birth_date',isset($_GET['birth_date']) ? $_GET['birth_date'] : '',['id'=>'birth_date','class'=>'form-control'])}}
                        </div>
                        <div class="col-md-3">
                            <label for="wedding_date">تاريخ الزواج</label>
                            {{Form::text('wedding_date',isset($_GET['wedding_date']) ? $_GET['wedding_date'] : '',['id'=>'wedding_date','class'=>'form-control'])}}
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">بحث</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                </div>
            </div>
        {{Form::close()}}
    </div>
</div>
@stop
