
@extends('AdminPanel.layouts.master')
@section('content')


<!-- Bordered table start -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <form action="{{ route('admin.invoices.return.update', $invoice->id) }}" method="POST" class="form-validate">
                    @method('PUT')
                    @csrf
                    <div class="row invoice-preview">
                        <div class="col-lg-12">
                            <div class="card">
                                <!-- بيانات الفاتورة الأولية -->
                                <div class="row pt-1 px-2">
                                    <div class="col-md-8">
                                        <h5>
                                            رقم الفاتورة: #{{$invoice->id}}
                                        </h5>
                                        <h5>
                                            رقم الفاتورة الأصل: #{{$invoice->referenceID}}
                                        </h5>
                                        <h5>
                                            تاريخ الفاتورة:
                                            {!! getArabicDate($invoice->InvoiceDate) !!}
                                        </h5>
                                        <h5>
                                            توقيت الفاتورة: {{date('H:m')}}
                                            {{date('a') == 'am' ? 'ص' : 'م'}}
                                        </h5>
                                    </div>
                                    <div class="col-md-4 text-right">
                                        @if (getSettingImageLink('logo') != '')
                                            <img src="{{getSettingImageLink('logo')}}" height="90" alt="">
                                        @endif
                                    </div>
                                </div>

                                <!-- بيانات الفاتورة الأساسية -->

                                <div class="row p-2">
                                    <!-- المنتجات -->
                                    <div class="col-md-8" id="">
                                        <div class="divider divider-left mb-1">
                                            <div class="divider-text">
                                                المنتجات بالفاتورة
                                            </div>
                                        </div>
                                        <div class="repeatableAddProduct">
                                            @foreach ( $invoice->invoiceProducts as $index => $invoiceProduct )
                                                <div class="More row">
                                                    <div class="col-md-4">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="product"> أختر المنتج:</label>
                                                            {{Form::select('product[]',getProductsList(),$invoiceProduct->product->id,['class'=>'selectpicker form-control productSelect','onchange'=>'getProductDetails(this,"sale")','required'])}}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="Price">سعر القطعة:</label>
                                                            <input type="number" class="form-control form-control-sm" value="{{$invoiceProduct->price}}" onkeyup="updateTotals(this)" name="Price[]" id="SinglePrice" required/>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="Amount"> عدد القطع:</label>
                                                            <input type="number" class="form-control form-control-sm" value="{{$invoiceProduct->amount}}" onkeyup="updateTotals(this)" name="Amount[]" id="amount" required/>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="mb-1">
                                                            <label class="form-label" for="SingleTotal"> إجمالي:</label>
                                                            <input type="number" class="form-control form-control-sm SingleTotal" value="{{$invoiceProduct->price*$invoiceProduct->amount}}"  name="SingleTotal[]" id="SingleTotal" required/>
                                                        </div>
                                                    </div>
                                                    @if($index > 0)
                                                        <div class="col-md-3">
                                                            <div class="mb-1">
                                                                <span class="delete btn btn-danger" class="form-control" style="margin-top:25px;">
                                                                    حذف
                                                                </span>
                                                            </div>
                                                        </div>
                                                    @endif

                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="mb-1">
                                                    <span class="add_new_product btn btn-success btn-sm" style="margin-top:25px;">صنف أخر</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-1">
                                            <label class="form-label" for="Notes">ملحوظات:</label>
                                            {{Form::textarea('Notes',$invoice->Notes,['class'=>'form-control','rows'=>'3'])}}
                                            @error('Notes')
                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                            @enderror
                                        </div>

                                        <div id="totalCounts">
                                            <hr>
                                            <div class="card-body invoice-padding pb-0">
                                                <div class="row invoice-sales-total-wrapper">
                                                    <div class="col-md-4 d-flex justify-content-start order-md-2 order-1">
                                                        <div class="invoice-total-wrapper">
                                                            <div class="invoice-total-item">
                                                                <p class="invoice-total-title">الإجمالي:</p>
                                                                <p class="invoice-total-amount"><span id="TotalSum">{{$invoice->Total}}</span> ج.م</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @if(userCan(['Admin','edit_discount']))
                                                        <div class="col-md-4 d-flex justify-content-start order-md-2 order-1">
                                                            <div class="invoice-total-wrapper">
                                                                <div class="invoice-total-item">
                                                                    <p class="invoice-total-title">خصم:</p>
                                                                    <p class="invoice-total-amount">
                                                                        <div class="input-group">
                                                                            {{ Form::text('Discount',$invoice->Discount,array('id'=>'Discount','class'=>'form-control','onkeyup'=>'calculateTotals("sale")')) }}
                                                                            <div class="input-group-append">
                                                                                <span class="input-group-text" id="basic-addon2">ج.م</span>
                                                                            </div>
                                                                        </div>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div class="col-md-4 d-flex justify-content-start order-md-2 order-1">
                                                        <div class="invoice-total-wrapper">
                                                            <div class="invoice-total-item">
                                                                <p class="invoice-total-title">صافي:</p>
                                                                <p class="invoice-total-amount"><span id="restSum">{{$invoice->Total - $invoice->Discount}}</span> ج.م</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @if (isset($_GET['dress']))
                                            @if ($_GET['dress'] == 'yes')
                                                @include('AdminPanel.invoices.includes.dressMesures')
                                            @endif
                                        @endif
                                        <div class="row">
                                            <div class="col-12 d-flex flex-sm-row flex-column mt-2">
                                                <button type="submit" class="btn btn-primary mb-1 mb-sm-0 me-0 me-sm-1">حفظ</button>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- الباركود والإجمالي والخصم وبيانات العميل -->
                                    <div class="col-md-4 text-left">
                                        {{-- <div class="form-group">
                                            <label for="a_choose_for_her">ميعاد التسليم:</label>
                                            {{Form::date('DeliverDate',$invoice->DeliverDate,['class'=>'form-control'])}}
                                        </div>

                                        <div class="form-group">
                                            <label for="a_choose_for_her">ميعاد الفرح:</label>
                                            {{Form::date('WeddingDate',$invoice->WeddingDate,['class'=>'form-control'])}}
                                        </div> --}}

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-1">
                                                    <label class="form-label" for="ClientID">صادرة بإسم العميل:</label>
                                                    @if($invoice->client != '')
                                                        <div class="mb-1">
                                                            <a href="javascript:;" data-bs-target="#editclient{{$invoice->client->id}}" data-bs-toggle="modal">
                                                                {{ $invoice->client->Name }}
                                                            </a>
                                                        </div>
                                                        <div class="mb-1">
                                                            <b>رقم الهاتف #1: </b>{{ $invoice->client->phone }}
                                                        </div>
                                                        <div class="mb-1">
                                                            <b>رقم الهاتف #2: </b>{{ $invoice->client->cellphone }}
                                                        </div>
                                                        <div class="mb-1">
                                                            <b>العنوان: </b>{{ $invoice->client->address }}
                                                        </div>
                                                    @else
                                                        غير معروف
                                                    @endif
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
