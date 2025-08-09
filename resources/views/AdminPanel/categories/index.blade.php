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
                                <th scope="col" class="text-center" style="width:30px;">مسلسل</th>
                                <th scope="col" class="text-center">كود / إسم القسم</th>
                                <th scope="col" class="text-center"> متاح للإيجار</th>
                                <th scope="col" class="text-center"> متاح للبيع</th>
                                <th scope="col" class="text-center"> مقاسات فى الفاتورة</th>
                                <th scope="col" class="text-center">أدوات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $X = 1; ?>
                            @forelse ($categories as $category)
                            <tr class="row_{{$category->id}}">
                                <td class="text-center"><?php echo $X; $X++; ?></td>
                                <td class="text-center">#{{$category->id}} - {{$category->name}}</td>
                                <td class="text-center">{{$category->isRent == 'yes' ? 'نعم' : 'لا'}}</td>
                                <td class="text-center">{{$category->isSale == 'yes' ? 'نعم' : 'لا'}}</td>
                                <td class="text-center">{{$category->isSize == 'yes' ? 'نعم' : 'لا'}}</td>
                                <td>
                                    <a href="{{route('admin.products.index',['cate'=>$category->id])}}" class="btn btn-icon btn-primary" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="الأصناف">
                                        <i data-feather='list'></i>
                                    </a>
                                    <a href="javascript:;" data-bs-target="#editcategory{{$category->id}}" data-bs-toggle="modal" class="btn btn-icon btn-info" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="{{trans('common.edit')}}">
                                        <i data-feather='edit'></i>
                                    </a>
                                    <?php $delete = route('admin.categories.delete',['id'=>$category->id]); ?>
                                    <button type="button" class="btn btn-icon btn-danger" onclick="confirmDelete('{{$delete}}','{{$category->id}}')">
                                        <i data-feather='trash-2'></i>
                                    </button>
                                </td>
                                @empty
                                    <tr>
                                        <td colspan="6" class="p-3 text-center ">
                                            <h2>{{trans('common.nothingToView')}}</h2>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $categories->links('vendor.pagination.default') }}


                </div>
            </div>
        </div>
        <!-- Bordered table end -->

        @foreach($categories as $category)

            <div class="modal fade text-md-start" id="editcategory{{$category->id}}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered modal-edit-user">
                    <div class="modal-content">
                        <div class="modal-header bg-transparent">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body pb-5 px-sm-5 pt-50">
                            <div class="text-center mb-2">
                                <h1 class="mb-1">{{trans('common.edit')}}: {{$category['name']}}</h1>
                            </div>
                            {{Form::open(['url'=>route('admin.categories.update',$category->id), 'id'=>'editcategoryForm'.$category->id, 'class'=>'row gy-1 pt-75'])}}
                                @method('PUT')
                                <div class="col-12 col-md-12">
                                    <label class="form-label" for="name">{{trans('common.name')}}</label>
                                    {{Form::text('name',$category->name,['id'=>'name', 'class'=>'form-control'])}}
                                </div>

                                <div class="col-12 col-md-3">
                                    <label class="form-label" for="isRent">متاح للإيجار</label>
                                    <div class="form-check form-check-success form-switch">
                                        {{Form::checkbox('isRent','1',$category->isRent == 'yes' ? true : false,['id'=>'isRent', 'class'=>'form-check-input'])}}
                                        <label class="form-check-label" for="isRent"></label>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <label class="form-label" for="isSale">متاح للبيع</label>
                                    <div class="form-check form-check-success form-switch">
                                        {{Form::checkbox('isSale','1',$category->isSale == 'yes' ? true : false,['id'=>'isSale', 'class'=>'form-check-input'])}}
                                        <label class="form-check-label" for="isSale"></label>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <label class="form-label" for="isSize">متاح مقاسات</label>
                                    <div class="form-check form-check-success form-switch">
                                        {{Form::checkbox('isSize','1',$category->isSize == 'yes' ? true : false,['id'=>'isSize', 'class'=>'form-check-input'])}}
                                        <label class="form-check-label" for="isSize"></label>
                                    </div>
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
        <a href="javascript:;" data-bs-target="#createcategory" data-bs-toggle="modal" class="btn btn-primary">
            {{trans('common.CreateNew')}}
        </a>

        <div class="modal fade text-md-start" id="createcategory" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-md modal-dialog-centered modal-edit-user">
                <div class="modal-content">
                    <div class="modal-header bg-transparent">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pb-5 px-sm-5 pt-50">
                        <div class="text-center mb-2">
                            <h1 class="mb-1">{{trans('common.CreateNew')}}</h1>
                        </div>
                        {{Form::open(['url'=>route('admin.categories.store'), 'id'=>'createcategoryForm', 'class'=>'row gy-1 pt-75'])}}
                            <div class="col-12 col-md-12">
                                <label class="form-label" for="name">{{trans('common.name')}}</label>
                                {{Form::text('name','',['id'=>'name', 'class'=>'form-control'])}}
                            </div>
                            <div class="col-12 col-md-3">
                                <label class="form-label" for="isRent">متاح للإيجار</label>
                                <div class="form-check form-check-success form-switch">
                                    {{Form::checkbox('isRent','1','',['id'=>'isRent', 'class'=>'form-check-input'])}}
                                    <label class="form-check-label" for="isRent"></label>
                                </div>
                            </div>
                            <div class="col-12 col-md-3">
                                <label class="form-label" for="isSale">متاح للبيع</label>
                                <div class="form-check form-check-success form-switch">
                                    {{Form::checkbox('isSale','1','',['id'=>'isSale', 'class'=>'form-check-input'])}}
                                    <label class="form-check-label" for="isSale"></label>
                                </div>
                            </div>
                            <div class="col-12 col-md-3">
                                <label class="form-label" for="isSize">متاح مقاسات</label>
                                <div class="form-check form-check-success form-switch">
                                    {{Form::checkbox('isSize','1','',['id'=>'isSize', 'class'=>'form-check-input'])}}
                                    <label class="form-check-label" for="isSize"></label>
                                </div>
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
    @stop
