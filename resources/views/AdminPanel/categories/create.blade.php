@extends('Layouts.master')

@section('title')
    لوحة التحكم | إنشاء قسم جديد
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
                        <form action="{{ route('categories.store') }}" method="POST" class="form-validate">
                            @csrf
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-1">
                                        <label class="form-label" for="name">إسم القسم</label>
                                        <input type="text" class="form-control" placeholder="الإسم" value="{{ old('name') }}"  name="name" id="name" />
                                        @error('name')
                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-2 mt-2">
                                    <div class="mb-1">
                                        <label class="form-label" for="isRent">متاح للإيجار</label>
                                        <input type="checkbox" name="isRent" value="yes" checked class="" id="customCheck1">
                                    </div>
                                </div>

                                <div class="col-md-2 mt-2">
                                    <div class="mb-1">
                                        <label class="form-label" for="isRent">متاح للبيع</label>
                                        <input type="checkbox" name="isSale" value="yes" class="" id="customCheck1">
                                    </div>
                                </div>

                                <div class="col-md-2 mt-2">
                                    <div class="mb-1">
                                        <label class="form-label" for="isRent">مقاسات  في الفاتورة</label>
                                        <input type="checkbox" name="isSize" value="yes" class="" id="customCheck1">
                                    </div>
                                </div>
                                
                                <div class="col-md-2 mt-2">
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
