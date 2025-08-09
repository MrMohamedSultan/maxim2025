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
                                <th scope="col" class="text-nowrap">إسم الصنف</th>
                                <th scope="col" class="text-nowrap">كود الصنف</th>
                                <th scope="col" class="text-nowrap">سعر البيع</th>
                                <th scope="col" class="text-nowrap">المتاح بالمخزن</th>
                                <th scope="col" class="text-nowrap">القسم</th>
                                <th scope="col" class="text-nowrap">أدوات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $X = 1; ?>
                            @foreach ($products as $product)
                            <tr>
                                <td class="text-nowrap"><?php echo $X; $X++; ?></td>
                                <td class="text-nowrap">{{$product->title}}</td>
                                <td class="text-nowrap">{{$product->code}}</td>
                                <td class="text-nowrap">{{$product->price}}</td>
                                <td class="text-nowrap">
                                    {!!$product->totals()['amountsHtml']!!}
                                </td>
                                <td class="text-nowrap">{{$product->category->name ?? '-'}}</td>
                                <td>
                                    <div class="dropdown">
                                        <a href="{{route('admin.products.show', $product->id)}}" class="btn btn-sm btn-info">
                                            بيانات المنتج
                                        </a>
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow waves-effect waves-float waves-light" data-bs-toggle="dropdown" aria-expanded="false">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                                        </button>
                                        <div class="dropdown-menu" style="">
                                            @if (userCan('Admin','edit_product'))
                                                <a class="dropdown-item" href="{{route('admin.products.edit', $product->id)}}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 me-50"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path></svg>
                                                    <span>تعديل</span>
                                                </a>
                                            @endif
                                            @if (userCan('Admin','delete_product'))
                                                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#exampleModal{{$product->id}}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash me-50"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                                    <span>حذف</span>
                                                </a>
                                            @endif
                                        </div>
                                        <!-- Modal -->
                                        <div class="modal fade" id="exampleModal{{$product->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">تأكيد الحذف</h5>
                                                </div>
                                                <div class="modal-body">
                                                    هل أنت متأكد من حذف المنتج
                                                </div>
                                                <div class="modal-footer">
                                                    <form action="{{route('admin.products.destroy', $product->id)}}" method="post">
                                                        @method('DELETE')
                                                        @csrf
                                                        <button type="submit" class="btn btn-primary">تأكيد الحذف</button>
                                                    </form>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $products->links('vendor.pagination.default') }}
            </div>
        </div>
    </div>
    <!-- Bordered table end -->

    @foreach($products as $branch)

        <div class="modal fade text-md-start" id="editbranch{{$branch->id}}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-md modal-dialog-centered modal-edit-user">
                <div class="modal-content">
                    <div class="modal-header bg-transparent">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pb-5 px-sm-5 pt-50">
                        <div class="text-center mb-2">
                            <h1 class="mb-1">{{trans('common.edit')}}: {{$branch['name_'.session()->get('Lang')]}}</h1>
                        </div>
                        {{Form::open(['url'=>route('admin.branches.update',$branch->id), 'id'=>'editbranchForm'.$branch->id, 'class'=>'row gy-1 pt-75'])}}
                            <div class="col-12 col-md-12">
                                <label class="form-label" for="name">{{trans('common.name')}}</label>
                                {{Form::text('name',$branch->name,['id'=>'name', 'class'=>'form-control'])}}
                            </div>

                            <div class="col-12 text-center mt-2 pt-50">
                                <button type="submit" class="btn btn-primary me-1">{{trans('common.Save changes')}}</button>
                                <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal" aria-label="Close">
                                    {{trans('common.Cancel')}}
                                </button>
                            </div>
                        {{Form::close()}}
                    </div>
                </div>
            </div>
        </div>

    @endforeach

@stop

@section('page_buttons')

<a class="btn btn-sm btn-primary pull-left mr-1" data-bs-toggle="modal" data-bs-target="#productscreate">
    <span>إضافة منتج جديد</span>
</a>
<!-- Modal -->
<div class="modal fade" id="productscreate" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        {{Form::open(['url'=>route('admin.products.store')])}}
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">ابحث عن المنتجات</h5>
                </div>
                <div class="modal-body text-start">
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
                                <input type="number" class="form-control" placeholder="سعر البيع" value="{{ old('price') }}"  name="price" id="price" />
                                @error('price')
                                    <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                @enderror
                            </div>
                        </div>


                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="rental">سعر التأجير:</label>
                                <input type="number" class="form-control" placeholder="سعر التأجير" value="{{ old('rental') }}"  name="rental" id="rental" />
                                @error('rental')
                                    <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="offer">سعر البيع بعد الخصم:</label>
                                <input type="number" class="form-control" placeholder="سعر البيع بعد الخصم" value="{{ old('offer') }}"  name="offer" id="offer" />
                                @error('offer')
                                    <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="rental1_price">سعر أول لبسه:</label>
                                <input type="number" class="form-control" value="{{ old('rental1_price') }}"  name="rental1_price" id="rental1_price" />
                                @error('rental1_price')
                                    <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="rental2_price">سعر تاني لبسه:</label>
                                <input type="number" class="form-control" value="{{ old('rental2_price') }}"  name="rental2_price" id="rental2_price" />
                                @error('rental2_price')
                                    <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="max_discount">الخصم المسموح به:</label>
                                <input type="number" class="form-control" value="{{ old('max_discount') }}"  name="max_discount" id="max_discount" />
                                @error('max_discount')
                                    <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">اضافة المنتج</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                </div>
            </div>
        {{Form::close()}}
    </div>
</div>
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
                <div class="modal-body text-start">
                    <div class="row">
                        <div class="col-3">
                            <p class="text-start col" for="name">اسم المنتج</p>
                            {{Form::text('name',isset($_GET['name']) ? $_GET['name'] : '',['id'=>'name','class'=>'form-control'])}}
                        </div>
                        <div class="col-3">
                            <p class="text-start col" for="dress_code">كود المنتج</p>
                            {{Form::text('dress_code',isset($_GET['dress_code']) ? $_GET['dress_code'] : '',['id'=>'dress_code','class'=>'form-control'])}}
                        </div>
                        <div class="col-3 text-start">
                            <p class="text-start col" for="branch_id">الفرع</p>
                            {{Form::select('branch_id',[''=>'كل الفروع'] + branchesList(),isset($_GET['branch_id']) ? $_GET['branch_id'] : '',['id'=>'branch_id','class'=>'form-select'])}}
                        </div>
                        <div class="col-3 text-start">
                            <p class="text-start col" for="cate">الفرع</p>
                            {{Form::select('cate',[''=>'كل الأقسام'] + categoriesList(),isset($_GET['cate']) ? $_GET['cate'] : '',['id'=>'cate','class'=>'form-select'])}}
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
<a class="btn btn-danger btn-sm mr-1" data-bs-toggle="modal" data-bs-target="#uploadProducts">
    <span>رفع ملف منتجات</span>
</a>
<!-- Modal -->
<div class="modal fade" id="uploadProducts" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        {{Form::open(['url'=>route('uploadProducts'),'files'=>'true'])}}
            <div class="modal-content">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <label class="text-left col" for="excel">اختر الملف</label>
                            {{Form::file('excel',['id'=>'excel','class'=>'form-control'])}}
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">رفع</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                </div>
            </div>
        {{Form::close()}}
    </div>
</div>
@endsection


