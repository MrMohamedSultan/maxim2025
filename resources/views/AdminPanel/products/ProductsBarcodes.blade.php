@extends('AdminPanel.layouts.master')
@section('content')


    <section id="multiple-column-form">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">بحث عن طريق:</h4>
                    </div>
                    <div class="card-body">
                        {{Form::open(['method'=>'GET','class'=>'form'])}}
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="first-name-column"> قسم المنتج:</label>
                                        {{Form::select('category_id',['' => 'كل الأقسام'] + $sectionsList,isset($_GET['category_id']) ? $_GET['category_id'] : '',['class'=>'select2 form-control form-control-lg'])}}
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="first-name-column"> المنتج:</label>
                                        {{Form::select('product_id',
                                                                    ['all' => 'جميع المنتجات'] + getProductsList(isset($_GET['category_id']) ? $_GET['category_id'] : ''),
                                                                    isset($_GET['product_id']) ? $_GET['product_id'] : '',
                                                                    ['class'=>'select2 form-control form-control-lg'])}}
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="first-name-column"> رقم فاتورة المشتريات:</label>
                                        {{Form::number('purchase_id',isset($_GET['purchase_id']) ? $_GET['purchase_id'] : '',['class'=>'form-control form-control-md'])}}
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <label for="city-column">:بحث</label>
                                    <button type="submit" class="form-control btn btn-primary mr-1">بحث</button>
                                </div>
                            </div>
                        {{Form::close()}}
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Bordered table start -->
    <div class="row" id="table-bordered">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">باركود المنتجات</h4>
                    <button type="button" class="btn btn-primary pull-left" onClick="printQRCode();">طباعة</button>
                </div>
                <div class="card-body">
                    <div class="row" id="printableBarcodes">
                        @foreach ($products as $product)
                            <div class="col-lg-4 offset-lg-4 col-md-6 col-sm-12 text-center mb-3 mt-2">
                                <small>{{$product['title']}}</small>
                                <small>كود: {{$product['code']}} @if($product->price != '') | السعر: {{ $product->price }} @endif</small>
                                <?php if($product->offer != '') {$offer = ' | الخصم: '.$product->offer;}else{$offer = '';}  ?>
                                <img src="<?php $CodePrint = 'data:image/png;base64,'.DNS1D::getBarcodePNG($product->id, 'C39',2,30); echo $CodePrint; ?>"
                                    alt="{{str_pad($product->id, 5, '0', STR_PAD_LEFT)}}"
                                    onclick="printQRCode(this,'{{ $product->title }}','{{ $product->id }}','السعر: {{ $product->price }}','{{$offer}}')" width="200" height="31">
                            </div>
                        @endforeach
                    </div>
                </div>
                {{ $products->links('vendor.pagination.default') }}
            </div>
        </div>
    </div>
    <!-- Bordered table end -->

@stop


@section('script')
    <style>
        small {
            display: block;
            color: #000;
            font-weight: 800;
            margin-bottom: 5px;
        }
    </style>
    <script id="hello" type="text/template">
        @foreach ($products as $product)
            <div dir="rtl" style="width:130px;
                                    height:1in;
                                    display:block;
                                    font-size:9px;
                                    font-family:tahoma;
                                    margin:0 auto;">
                <!-- <span style="text-align:right;
                                width:70%;
                                float:right;
                                margin:0px 2px 5px 2px;">
                                {{$product['title']}}
                </span> -->
                <span style="text-align:left;
                                width:20%;
                                float:left;
                                margin:0px 2px 5px 2px;">
                                {{$product['id']}}
                </span>
                <span style="clear:both;"></span>
                <br>
                <img src="<?php $CodePrint = 'data:image/png;base64,'.DNS1D::getBarcodePNG(str_pad($product->id, 5, '0', STR_PAD_LEFT), 'C39',2,30); echo $CodePrint; ?>"
                                                alt="{{str_pad($product->id, 5, '0', STR_PAD_LEFT)}}" width="130" height="28">
                <div style="clear:both;"></div>
                <p style="font-family:tahoma;
                            font-size:8px;
                            text-align:center;
                            margin:0px;
                            padding:10px 0px 0px 0px;
                            width:100%;
                            float:left;">
                            السعر: {{ $product->price }}
                </p>
            </div>
        @endforeach
    </script>
    <script>
        function printQRCode() {
            popup = window.open("", "MsgWindow", "width=500,height=60"); // display popup
            popup.document.writeln($('#hello').html()); // This is where the image url goes which will just open up the image
            popup.print(); // then print the image
        }
    </script>
@stop



