@extends('Layouts.master')

@section('title')
    لوحة التحكم | إضافة منتج جديد
@endsection


@section('content')
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <!-- BreadCrumb -->
            <div class="content-header row">
                @include('Layouts.breadcrumb')
            </div>

            <div class="content-header row">
            </div>
            <div class="content-body">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('products.store') }}" method="POST" class="form-validate">
                            @csrf
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-1">
                                        <label class="form-label" for="title">إسم الصنف:</label>
                                        {{Form::text('title','',['class'=>'form-control','required'])}}
                                        @error('title')
                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-1">
                                        <label class="form-label" for="code">كود الصنف:</label>
                                        {{Form::text('code','',['class'=>'form-control'])}}
                                        @error('code')
                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                        @enderror
                                    </div>
                                </div>

                                <div class="clearfix"></div>

                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="rental"> القسم:</label>
                                        <?php
                                            $categories = App\Models\Category::orderBy('id','asc')->pluck('name','id');
                                        ?>
                                        {{Form::select('category',$categories,'',['class'=>'selectpicker form-control','data-live-search'=>'true'])}}

                                        @error('category')
                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="price">سعر البيع:</label>
                                        <input type="text" class="form-control" placeholder="سعر البيع" value="{{ old('price') }}"  name="price" id="price" />
                                        @error('price')
                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="offer">سعر البيع بعد الخصم:</label>
                                        <input type="text" class="form-control" placeholder="سعر البيع بعد الخصم" value="{{ old('offer') }}"  name="offer" id="offer" />
                                        @error('offer')
                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="rental">سعر التأجير:</label>
                                        <input type="text" class="form-control" placeholder="سعر التأجير" value="{{ old('rental') }}"  name="rental" id="rental" />
                                        @error('rental')
                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="stock">الكمية:</label>
                                        <input type="number" class="form-control" placeholder="بالأرقام فقط" value="{{ old('stock') }}"  name="stock" id="stock" />
                                        @error('stock')
                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="type">نوع الصنف:</label>
                                        {!! Form::select('type', [
                                            'store' => 'مادة مستودعية',
                                            'service' => 'مادة خدمية'
                                        ], '', ['class'=>'selectpicker form-control']) !!}
                                        @error('type')
                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-12 d-flex flex-sm-row flex-column mt-2">
                                    <button type="submit" class="btn btn-primary mb-1 mb-sm-0 me-0 me-sm-1">حفظ</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
