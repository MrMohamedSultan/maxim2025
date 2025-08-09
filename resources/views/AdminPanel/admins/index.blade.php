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
                            <th>{{trans('common.name')}}</th>
                            <th>{{trans('common.contacts')}}</th>
                            <th>{{trans('common.role')}}</th>
                            <th class="text-center">{{trans('common.actions')}}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr id="row_{{$user->id}}">
                            <td>
                                {{$user->name}}
                            </td>
                            <td>
                                {{$user->email}}
                                <br>
                                {{$user->phone}}
                            </td>
                            <td class="text-center text-nowrap">
                                {{$user->hisRole['name_'.Session::get('Lang')] ?? ''}}
                            </td>
                            <td class="text-center text-nowrap">
                                @if($user->id != 1)
                                @if($user->status == 'Active')
                                <a href="javascript:;" class="btn btn-icon btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#basicModal{{$user->id}}" data-bs-toggle="tooltip"
                                    data-bs-placement="top" data-bs-original-title="{{trans('common.block')}}">
                                    <i data-feather='shield-off'></i>
                                </a>
                                @else
                                {{-- <a href="{{route('admin.adminUsers.block',['id'=>$user->id,'action'=>'1'])}}"
                                    href="javascript:;" class="btn btn-icon btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#basicModal" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-original-title="{{trans('common.block')}}">
                                    <i data-feather='file'></i>
                                </a> --}}
                                <a href="javascript:;" class="btn btn-icon btn-success" data-bs-toggle="modal"
                                    data-bs-target="#basicModal{{$user->id}}" data-bs-toggle="tooltip"
                                    data-bs-placement="top" data-bs-original-title="{{trans('common.unblock')}}">
                                    <i data-feather='shield'></i>
                                </a>
                                @endif


                                <a href="{{route('admin.adminUsers.hrProfile',['id'=>$user->id])}}"
                                    class="btn btn-icon btn-primary" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-original-title="{{trans('common.hrProfile')}}">
                                    <i data-feather='briefcase'></i>
                                </a>
                                <a href="{{route('admin.evaluations.index',['user_id'=>$user->id])}}"
                                    class="btn btn-icon btn-success" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-original-title="تقييمات الموظف">
                                    <i data-feather='list'></i>
                                </a>
                                @if(userCan('users_edit'))
                                <a href="{{route('admin.adminUsers.edit',['id'=>$user->id])}}"
                                    class="btn btn-icon btn-info" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-original-title="{{trans('common.edit')}}">
                                    <i data-feather='edit'></i>
                                </a>
                                @endif
                                <?php $delete = route('admin.adminUsers.delete',['id'=>$user->id]); ?>
                                <button type="button" class="btn btn-icon btn-danger"
                                    onclick="confirmDelete('{{$delete}}','{{$user->id}}')" data-bs-toggle="tooltip"
                                    data-bs-placement="top" data-bs-original-title="{{trans('common.delete')}}">
                                    <i data-feather='trash-2'></i>
                                </button>
                                <?php /*
                                        <a href="" class="btn btn-icon btn-danger">

                                        </a>
                                        */ ?>
                                @else
                                @if(auth()->user()->id == 1)
                                <a href="{{route('admin.adminUsers.edit',['id'=>$user->id])}}"
                                    class="btn btn-icon btn-info" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-original-title="{{trans('common.edit')}}">
                                    <i data-feather='edit'></i>
                                </a>
                                @endif
                                @endif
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

            {{ $users->links('vendor.pagination.default') }}

            @foreach ($users as $user)
            <div class="modal fade" id="basicModal{{$user->id}}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-transparent">
                        </div>
                        <div class="modal-body pb-5 px-sm-5 pt-50">
                            <div class="text-center mb-2">
                                <h1 class="mb-1">اسباب الحظر</h1>
                            </div>

                            @if ($user->status == 'Archive')
                            {{Form::open(['url'=>route('admin.adminUsers.block',['id'=>$user->id,'action'=>'0']),
                            'id'=>'createbranchForm',
                            'class'=>'row gy-1 pt-75'])}}
                            <div class="modal-body  pt-50">
                                <div class="row g-2">
                                    <div class="col mb-0">
                                        <div class="col-12 col-3 mb-1">
                                            <label class="form-label"
                                                for="block_type">{{trans('common.block_type')}}</label>
                                            {{Form::select(
                                            'block_type',
                                            [ ''=>'أختر',
                                            'Dismissal'=>'رفد',
                                            'resignation'=>'استقالة'],
                                            $user->block_type,
                                            ['id'=>'block_type',
                                            'class'=>'form-select selectpicker',
                                            'data-live-search'=>'true'
                                            ])}}
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col mb-3">
                                        <label class="form-label"
                                            for="block_reason">{{trans('common.block_reason')}}</label>
                                        {{Form::textarea('block_reason',$user->block_reason,['id'=>'block_reason','class'=>'form-control','rows'=>'3'])}}
                                        @if($errors->has('block_reason'))
                                        <span class="text-danger" role="alert">
                                            <b>{{ $errors->first('block_reason') }}</b>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="col-12 text-center mt-2 pt-50">
                                    <button type="submit" class="btn btn-primary me-1">الغاء الحظر</button>
                                    <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal"
                                        aria-label="Close">
                                        {{trans('common.Cancel')}}
                                    </button>
                                </div>
                            </div>
                            {{Form::close()}}

                            @elseif($user->status == 'Active')
                            {{Form::open(['url'=>route('admin.adminUsers.block',['id'=>$user->id,'action'=>'1']),
                            'id'=>'createbranchForm',
                            'class'=>'row gy-1 pt-75'])}}
                            <div class="modal-body  pt-50">
                                <div class="row g-2">
                                    <div class="col mb-0">
                                        <div class="col-12 col-3 mb-1">
                                            <label class="form-label" for="block_type">{{trans('common.block_type')}}</label>
                                            {{Form::select(
                                            'block_type',
                                            [ ''=>'أختر',
                                            'Dismissal'=>'رفد',
                                            'resignation'=>'استقالة'],
                                            $user->block_type,
                                            ['id'=>'block_type',
                                            'class'=>'form-select selectpicker',
                                            'data-live-search'=>'true'
                                            ])}}
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col mb-3">
                                        <label class="form-label" for="block_reason">{{trans('common.block_reason')}}</label>
                                        {{Form::textarea('block_reason',$user->block_reason,['id'=>'block_reason','class'=>'form-control','rows'=>'3'])}}
                                        @if($errors->has('block_reason'))
                                        <span class="text-danger" role="alert">
                                            <b>{{ $errors->first('block_reason') }}</b>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="col-12 text-center mt-2 pt-50">
                                    <button type="submit" class="btn btn-primary me-1">{{trans('common.Save changes')}}</button>
                                    <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal" aria-label="Close">
                                        {{trans('common.Cancel')}}
                                    </button>
                                </div>
                            </div>
                            {{Form::close()}}

                            @endif

                        </div>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>
</div>
<!-- Bordered table end -->





<!-- Defalut Modal -->
{{-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#basicModal">
    Default
</button> --}}

<!-- Modal -->



@stop

@section('page_buttons')
@if(!isset($_GET['status']) || (isset($_GET['status']) && $_GET['status'] != 'Archive'))
<a href="{{route('admin.adminUsers',['status'=>'Archive'])}}" class="btn btn-danger">
    {{trans('common.Archive')}}
</a>
@endif
@if(isset($_GET['status']) && $_GET['status'] != 'Active')
<a href="{{route('admin.adminUsers',['status'=>'Active'])}}" class="btn btn-success">
    {{trans('common.ActiveUsers')}}
</a>
@endif
@if(userCan('users_create'))
<a href="{{route('admin.adminUsers.create')}}" class="btn btn-primary">
    {{trans('common.CreateNew')}}
</a>
@endif
@stop
