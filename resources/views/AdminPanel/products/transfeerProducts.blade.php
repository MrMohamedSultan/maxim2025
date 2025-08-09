@extends('AdminPanel.layouts.master')
@section('content')


    <!-- Bordered table start -->
    <div class="row" id="table-bordered">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{$title}}</h4>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered mb-2">
                        <thead>
                            <tr>
                                <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                                <th scope="col" class="text-nowrap">الأصناف</th>
                                <th scope="col" class="text-nowrap">تاريخ الطلب</th>
                                <th scope="col" class="text-nowrap">المسؤل عن الطلب</th>
                                <th scope="col" class="text-nowrap">من فرع</th>
                                <th scope="col" class="text-nowrap">إلى فرع</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $X = 1; ?>
                            @foreach ($transfeer_vouchers as $voucher)
                            <tr>
                                <td class="text-nowrap"><?php echo $X; $X++; ?></td>
                                <td class="text-nowrap">
                                    {!!$voucher->productsListHtml()!!}
                                </td>
                                <td class="text-nowrap">{{$voucher->date}}</td>
                                <td class="text-nowrap">{{$voucher->user->name ?? ''}}</td>
                                <td class="text-nowrap">{{$voucher->fromBranch->name ?? ''}}</td>
                                <td class="text-nowrap">{{$voucher->toBranch->name ?? ''}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $transfeer_vouchers->links('vendor.pagination.default') }}
            </div>
        </div>
    </div>
    <!-- Bordered table end -->

@stop

@section('page_buttons')

<?php /*
<a href="{{route('products.create')}}" class="btn btn-sm btn-primary pull-left mr-1">
    إضافة منتج جديد
</a>
*/ ?>
<a class="btn btn-danger btn-sm mr-1" data-bs-toggle="modal" data-bs-target="#productsSearch">
    <span>بحث</span>
</a>
<!-- Modal -->
<div class="modal fade" id="productsSearch" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        {{Form::open(['method'=>'GET'])}}
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">ابحث عن المنتجات</h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-3 text-start">
                            <label class="text-start col" for="name">اسم المنتج</label>
                            {{Form::text('name','',['id'=>'name','class'=>'form-control'])}}
                        </div>
                        <div class="col-3 text-start">
                            <label class="text-start col" for="dress_code">كود المنتج</label>
                            {{Form::text('dress_code','',['id'=>'dress_code','class'=>'form-control'])}}
                        </div>
                        <div class="col-3 text-start">
                            <label class="text-start col" for="branch_id">الفرع</label>
                            {{Form::select('branch_id',branchesList(),'',['id'=>'branch_id','class'=>'form-control'])}}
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
<a class="btn btn-danger btn-sm mr-1" href="{{route('products.transfeerProducts.newRequest')}}">
    <span>طلب نقل أصناف</span>
</a>
<!-- Modal -->
<div class="modal fade" id="requestProductTransfeer" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        {{Form::open(['url'=>route('products.transfeerProducts.newRequest.submit'),'files'=>'true'])}}
            <div class="modal-content">
                <div class="modal-body text-start">
                    <div class="row">
                        <div class="col-3 text-start">
                            <p class="text-start col" for="transfeer_type">الفرع الخاص بك</p>
                            @if (userCan(['Admin']))
                                {!! Form::select('request_branch', branchesList(),'', ['class'=>'form-control form-control-sm','id'=>'request_branch']) !!}
                            @else
                                @if (auth()->user()->branch != '')
                                    {!!auth()->user()->branch->name !!}
                                @else
                                    {!! Form::hidden('request_branch', auth()->user()->branch_id) !!}
                                    <span class="alert alert-danger">يجب تحديد الفرع الخاص بك لإستخدام هذه الخاصيه</span>
                                @endif
                            @endif
                        </div>
                        <div class="col-3 text-start">
                            <p class="text-start col" for="transfeer_type">نوع الطلب</p>
                            {{Form::select('transfeer_type',[
                                                    'from' => 'طلب من',
                                                    'to' => 'نقل إلى'
                                                ],'',['id'=>'transfeer_type','class'=>'form-select'])}}
                        </div>
                        <div class="col-3 text-start">
                            <p class="text-start col" for="branch_id">الفرع</p>
                            {{Form::select('branch_id',branchesList(),'',['id'=>'branch_id','class'=>'form-select'])}}
                        </div>
                        <div class="col-12"></div>
                        <div class="divider divider-left mb-1">
                            <div class="divider-text">
                                المنتجات بالفاتورة
                            </div>
                        </div>
                        <div id="repeatableAddProduct">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-1">
                                        <label class="form-label" for="product"> أختر المنتج:</label>
                                        {{Form::select('product[]',[],'',['class'=>'select2-products-ajax form-control form-control-sm','data-live-search'=>'true','required'])}}
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-1">
                                        <label class="form-label" for="Amount"> عدد القطع:</label>
                                        <input type="number" class="form-control form-control-sm" placeholder="0" value="" name="Amount[]" id="amount" required/>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <div class="mb-1">
                                    <span class="add_new_product btn btn-success btn-sm" style="margin-top:25px;">صنف أخر</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" {{auth()->user()->branch == '' ? 'disabled' : ''}}>نقل</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                </div>
            </div>
        {{Form::close()}}
    </div>
</div>
@stop



@section('scripts')
@stop
