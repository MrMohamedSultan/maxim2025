@extends('AdminPanel.layouts.master')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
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
                                    {!! Form::hidden('voucherType', 'transfeer',['id'=>'voucherType']) !!}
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
                            <button type="submit" class="btn btn-primary" {{auth()->user()->branch == '' && !userCan('admin') ? 'disabled' : ''}}>نقل</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                        </div>
                    </div>
                {{Form::close()}}
            </div>
        </div>
    </div>
</div>

@stop