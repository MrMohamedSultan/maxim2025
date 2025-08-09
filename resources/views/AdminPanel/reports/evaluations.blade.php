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
                                    <a href="{{route('admin.evaluations.index',['user_id'=>$user->id])}}" class="btn btn-icon btn-success" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="تقييمات الموظف">
                                        <i data-feather='list'></i>
                                    </a>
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


            </div>
        </div>
    </div>
    <!-- Bordered table end -->



@stop

@section('page_buttons')
@stop