@extends('AdminPanel.layouts.master')
@section('content')
<section id="statistics-card">
    <!-- Miscellaneous Charts -->
    <div class="row match-height">
        <div class="col-md-2 col-sm-6 col-12 mb-1 pr-0 pl-0">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-row">
                        <div class="my-auto">
                            <h4 class="fw-bolder mb-0">{{$netAmounts}}</h4>
                            <p class="card-text font-small-3 mb-0">إجمالي الكمية</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-sm-6 col-12 mb-1 pr-0 pl-0">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-row">
                        <div class="my-auto">
                            <h4 class="fw-bolder mb-0">{{$totalLineNetPriceWithTax}}</h4>
                            <p class="card-text font-small-3 mb-0">إجمالي القيمة</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-sm-6 col-12 mb-1 pr-0 pl-0">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-row">
                        <div class="my-auto">
                            <h4 class="fw-bolder mb-0">{{$totalLineNetPriceWithTax > 0 && $netAmounts > 0 ? $totalLineNetPriceWithTax/$netAmounts : '0'}}</h4>
                            <p class="card-text font-small-3 mb-0">متوسط القيمة</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ Miscellaneous Charts -->
</section>


    <!-- Bordered table start -->
    <div class="row" id="table-bordered">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{$title}}</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                            <tr class="text-center">
                                <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                                <th scope="col" class="text-nowrap">التاريخ</th>
                                <th scope="col" class="text-nowrap">بيان الحركه </th>
                                <th scope="col" class="text-nowrap">الكميه</th>
                                <th scope="col" class="text-nowrap">القيمه</th>
                                <th scope="col" class="text-nowrap">متوسط التكلفه</th>
                                <th scope="col" class="text-nowrap">اسم الصنف</th>
                                <th scope="col" class="text-nowrap">الكود</th>
                                <th scope="col" class="text-nowrap">القسم</th>
                                <th scope="col" class="text-nowrap">الفرع</th>
                            </tr>
                            </thead>
                            <tbody>
                                <?php $X = 1; ?>
                                @foreach ($movements as $movement)
                                    <tr class="text-center">
                                        <td>{{$movement['id']}}</td>
                                        <td class="text-wrap">
                                            {{getArabicDate($movement->created_at)}}
                                        </td>
                                        <td class="text-nowrap">
                                            {!!$movement->movementTxt()!!}
                                        </td>
                                        <td class="text-wrap">
                                            {{$movement->amount}}
                                        </td>
                                        <td class="text-wrap">
                                            <?php
                                                if (isset($movement->invoiceItem()->Price)) {
                                                    echo $movement->invoiceItem()->Price * $movement->amount;
                                                }
                                                if (isset($movement->invoiceItem()->price)) {
                                                    echo round(($movement->invoiceItem()->product->averageCost() * $movement->amount),2);
                                                }
                                            ?>
                                        </td>
                                        <td class="text-wrap">
                                            <?php
                                                if (isset($movement->invoiceItem()->Price)) {
                                                    echo $movement->invoiceItem()->Price;
                                                }
                                                if (isset($movement->invoiceItem()->price)) {
                                                    echo $movement->invoiceItem()->product->averageCost();
                                                }
                                            ?>
                                        </td>
                                        <td class="text-wrap">
                                            {{$movement->product->title}}
                                        </td>
                                        <td class="text-wrap">
                                            {{$movement->product->code}}
                                        </td>
                                        <td class="text-wrap">
                                            {{$movement->product->category->name ?? '-'}}
                                        </td>
                                        <td class="text-wrap">
                                            {{$movement->branch->name ?? '-'}}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>


                    {{ $movements->links('vendor.pagination.default') }}
                </div>
            </div>
        </div>
    </div>

@stop

@section('page_buttons')
<a href="javascript:;" data-bs-target="#searchMovements" data-bs-toggle="modal" class="btn btn-primary btn-sm">
    {{trans('common.search')}}
</a>

<div class="modal fade text-md-start" id="searchMovements" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-edit-expense">
        <div class="modal-content">
            <div class="modal-header bg-transparent">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-5 px-sm-5 pt-50">
                {{Form::open(['files'=>'true','id'=>'searchMevementsForm', 'class'=>'row gy-1 pt-75', 'method'=>'GET'])}}
                <div class="row justify-content-center">
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="branch_id">{{trans('common.branch')}}</label>
                        <?php $branchesList = App\Models\Branches::orderBy('name','asc')->pluck('name','id')->all(); ?>
                        {{Form::select('branch_id',[''=>'الجميع'] + $branchesList,isset($_GET['branch_id']) ? $_GET['branch_id'] : '',['id'=>'branch_id', 'class'=>'form-select'])}}
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="movement_type">نوع الفاتورة</label>
                        {{Form::select('movement_type',[
                            ''=>'الجميع',
                            'purchase_new' => 'فاتورة شراء',
                            'purchase_return' => 'فاتورة مرتجع مشتريات',
                            'sale' => 'فاتورة بيع',
                            'rent' => 'فاتورة تأجير',
                            'return_sale' => 'فاتورة مردود بيع',
                            'return_rent' => 'فاتورة مردود تأجير'
                            ],isset($_GET['movement_type']) ? $_GET['movement_type'] : '',['id'=>'movement_type', 'class'=>'form-select'])}}
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="client_supplier"> عميل / مورد:</label>
                        {{Form::select('client_supplier',[
                                                            '' => 'كل العملاء والموردين',
                                                            'supplier' => 'مورد',
                                                            'client' => 'عميل'
                                                        ],isset($_GET['client_supplier']) ? $_GET['client_supplier'] : '',['class'=>'form-control','id'=>'paymentMethod'])}}
                        @if($errors->has('client_supplier'))
                            <span class="text-danger" role="alert">
                                <b>{{ $errors->first('client_supplier') }}</b>
                            </span>
                        @endif
                    </div>
                    <div class="col-12 col-md-3" id="safe_id_div">
                        <label for="safeID" id="safe_id_label"> اختر:</label>
                        {{ Form::select('client_supplier_id',[
                                                '' => 'الجميع'
                                                ],isset($_GET['client_supplier_id']) ? $_GET['client_supplier_id'] : '',['class'=>'form-control','id'=>'safe_id_select']) }}
                    </div>
                    <div class="col-12 text-center mt-2 pt-50">
                        <button type="submit" class="btn btn-primary me-1">{{trans('common.search')}}</button>
                        <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal" aria-label="Close">
                            {{trans('common.Cancel')}}
                        </button>
                    </div>
                </div>
                {{Form::close()}}
            </div>
        </div>
    </div>
</div>

@stop
