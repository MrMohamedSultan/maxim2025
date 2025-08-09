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
                                <th scope="col" class="text-nowrap">إسم الشريك</th>
                                <th scope="col" class="text-nowrap">النسبة</th>
                                <th scope="col" class="text-nowrap text-center">أدوات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $X = 1; ?>
                            @forelse ($partners as $partner)
                                <tr>
                                    <td class="text-nowrap"><?php echo $X; $X++; ?></td>
                                    <td class="text-nowrap">{{$partner->name}}</td>
                                    <td class="text-nowrap text-center">{{$partner->value}}</td>
                                    <td class="text-nowrap text-center">
                                        @if($partner->account() != '')
                                            <a class="btn btn-sm btn-warning" href="{{ route('partners.entry', ['id'=>$partner->account()->id,'action'=>'debit']) }}">
                                                <i data-feather='list'></i>
                                                <span>قيد مدين</span>
                                            </a>
                                            <a class="btn btn-sm btn-success" href="{{ route('partners.entry', ['id'=>$partner->account()->id,'action'=>'credit']) }}">
                                                <i data-feather='list'></i>
                                                <span>قيد دائن</span>
                                            </a>
                                            <a class="btn btn-sm btn-info" href="{{ route('accountTrees.show', $partner->account()->id) }}">
                                                <i data-feather='list'></i>
                                                <span>سجل الحسابات</span>
                                            </a>
                                        @endif
                                        <a href="javascript:;" data-bs-target="#editpartner{{$partner->id}}" data-bs-toggle="modal" class="btn btn-icon btn-info" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="{{trans('common.edit')}}">
                                            <i data-feather='edit'></i>
                                        </a>
                                        <?php $delete = route('partners.delete',['id'=>$partner->id]); ?>
                                        <button type="button" class="btn btn-icon btn-danger" onclick="confirmDelete('{{$delete}}','{{$partner->id}}')">
                                            <i data-feather='trash-2'></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-3 text-center ">
                                        <h2>{{trans('common.nothingToView')}}</h2>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $partners->links('vendor.pagination.default') }}


            </div>
        </div>
    </div>
    <!-- Bordered table end -->

    @foreach($partners as $partner)

        <div class="modal fade text-md-start" id="editpartner{{$partner->id}}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-md modal-dialog-centered modal-edit-user">
                <div class="modal-content">
                    <div class="modal-header bg-transparent">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pb-5 px-sm-5 pt-50">
                        <div class="text-center mb-2">
                            <h1 class="mb-1">{{trans('common.edit')}}: {{$partner['name_'.session()->get('Lang')]}}</h1>
                        </div>
                        {{Form::open(['url'=>route('partners.update',$partner->id), 'method'=>'put', 'id'=>'editpartnerForm'.$partner->id, 'class'=>'row gy-1 pt-75'])}}
                            <div class="col-12 col-md-12">
                                <label class="form-label" for="name">{{trans('common.name')}}</label>
                                {{Form::text('name',$partner->name,['id'=>'name', 'class'=>'form-control'])}}
                            </div>
                            <div class="col-12 col-md-12">
                                <label class="form-label" for="value">الحصة</label>
                                {{Form::number('value',$partner->value,['id'=>'value', 'class'=>'form-control','step'=>'.01'])}}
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
    <a href="javascript:;" data-bs-target="#createpartner" data-bs-toggle="modal" class="btn btn-primary">
        {{trans('common.CreateNew')}}
    </a>

    <div class="modal fade text-md-start" id="createpartner" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered modal-edit-user">
            <div class="modal-content">
                <div class="modal-header bg-transparent">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-5 px-sm-5 pt-50">
                    <div class="text-center mb-2">
                        <h1 class="mb-1">{{trans('common.CreateNew')}}</h1>
                    </div>
                    {{Form::open(['url'=>route('partners.store'), 'id'=>'createpartnerForm', 'class'=>'row gy-1 pt-75'])}}
                        <div class="col-12 col-md-12">
                            <label class="form-label" for="name">{{trans('common.name')}}</label>
                            {{Form::text('name','',['id'=>'name', 'class'=>'form-control'])}}
                        </div>
                        <div class="col-12 col-md-12">
                            <label class="form-label" for="value">الحصة</label>
                            {{Form::number('value','',['id'=>'value', 'class'=>'form-control','step'=>'.01'])}}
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
