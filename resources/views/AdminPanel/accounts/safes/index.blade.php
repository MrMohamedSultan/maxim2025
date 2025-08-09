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
                                <th class="text-center">إجمالي الإيرادات</th>
                                <th class="text-center">إجمالى الصادر</th>
                                <th class="text-center">إجمالى الوارد</th>
                                <th class="text-center">إجمالى المصروفات</th>
                                <th class="text-center">الرصيد</th>
                                <th class="text-center">{{trans('common.actions')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $total = $totalRevenues = $totalTransfeersIn = $totalTransfeersOut = $totalExpenses = $totalSalaries = $totalBalance = 0; ?>
                            @forelse($safes as $safe)
                                <tr id="row_{{$safe->id}}">
                                    <td class="text-nowrap">
                                        <small>{{$safe['Title']}}</small>
                                        <br><small><b>النوع: </b> {{$safe->TypeText()}}</small>
                                        <br><small><b>الفرع: </b> {{$safe->branch->name ?? '-'}}</small>
                                    </td>
                                    <td>
                                        {{number_format($safe->totals()['revenues'])}}
                                        <?php $totalRevenues += $safe->totals()['revenues']; $total += $safe->totals()['revenues']; ?>
                                    </td>
                                    <td class="text-center">
                                        {{number_format($safe->totals()['outcome'])}}
                                        <?php $totalTransfeersOut += ($safe->totals()['outcome']); $total -= ($safe->totals()['outcome']); ?>
                                    </td>
                                    <td class="text-center">
                                        {{number_format($safe->totals()['transfeersIn'])}}
                                        <?php $totalTransfeersIn += $safe->totals()['transfeersIn']; $total += $safe->totals()['transfeersIn']; ?>
                                    </td>
                                    <td class="text-center">
                                        {{number_format($safe->totals()['expenses'] + $safe->totals()['salaries'])}}
                                        <?php $totalExpenses += ($safe->totals()['expenses'] + $safe->totals()['purchases'] + $safe->totals()['salaries']); $total -= ($safe->totals()['expenses']+ $safe->totals()['purchases'] + $safe->totals()['salaries']); ?>
                                    </td>
                                    {{-- <td class="text-center">
                                        {{number_format($safe->totals()['salaries'])}}
                                        <?php $totalSalaries += $safe->totals()['salaries']; $total -= $safe->totals()['salaries']; ?>
                                    </td> --}}
                                    <td class="text-center">
                                        {{number_format($safe->totals()['balance'])}}
                                        <?php $totalBalance += $safe->totals()['balance']; ?>
                                    </td>
                                    <td class="text-center text-nowrap">
                                        <a href="{{route('admin.safes.report', $safe->id)}}" class="btn btn-sm btn-info">
                                            تقرير الخزينة
                                        </a>
                                        <a href="{{route('admin.safes.Stats',$safe->id)}}" class="btn  btn-sm btn-icon btn-primary" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="كشف الحساب">
                                            <i data-feather='list'></i>
                                        </a>
                                        @if (userCan('safes_edit'))
                                            <a href="javascript:;" data-bs-target="#editSafe{{$safe->id}}" data-bs-toggle="modal" class="btn  btn-sm btn-icon btn-info" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="{{trans('common.edit')}}">
                                                <i data-feather='edit'></i>
                                            </a>
                                        @endif
                                        {{-- <?php $delete = route('admin.safes.delete',['id'=>$safe->id]); ?>
                                        <button type="button" class="btn  btn-sm btn-icon btn-danger" onclick="confirmDelete('{{$delete}}','{{$safe->id}}')">
                                            <i data-feather='trash-2'></i>
                                        </button> --}}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="p-3 text-center ">
                                        <h2>{{trans('common.nothingToView')}}</h2>
                                    </td>
                                </tr>
                            @endforelse

                            @if(count($safes) > 0)
                                <tr>
                                    <td>
                                        {{trans('common.totals')}}
                                    </td>
                                    <td class="text-center">
                                        {{number_format($totalRevenues)}}
                                    </td>
                                    <td class="text-center">
                                        {{number_format($totalTransfeersOut)}}
                                    </td>
                                    <td class="text-center">
                                        {{number_format($totalTransfeersIn)}}
                                    </td>
                                    <td class="text-center">
                                    </td>
                                    {{-- <td class="text-center">
                                        {{number_format($totalSalaries)}}
                                    </td> --}}
                                    <td class="text-center">
                                        {{number_format($totalBalance)}}
                                    </td>
                                    <td class="text-center">
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                {{ $safes->links('vendor.pagination.default') }}


            </div>
        </div>
    </div>
    <!-- Bordered table end -->

@foreach($safes as $safe)

    <div class="modal fade text-md-start" id="editSafe{{$safe->id}}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-edit-user">
            <div class="modal-content">
                <div class="modal-header bg-transparent">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-5 px-sm-5 pt-50">
                    <div class="text-center mb-2">
                        <h1 class="mb-1">{{trans('common.edit')}}: {{$safe['name_'.session()->get('Lang')]}}</h1>
                    </div>
                    {{Form::open(['url'=>route('admin.safes.update',$safe->id), 'id'=>'editSafeForm'.$safe->id, 'class'=>'row gy-1 pt-75'])}}
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="Title">{{trans('common.name')}}</label>
                            {{Form::text('Title',$safe->Title,['id'=>'Title', 'class'=>'form-control'])}}
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="Type">{{trans('common.type')}}</label>
                            {{Form::select('Type',safeTypes(session()->get('Lang'),'no'),$safe->Type,['id'=>'Type', 'class'=>'form-select'])}}
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="branch_id">{{trans('common.branch')}}</label>
                            {{Form::select('branch_id',branchesList(),$safe->branch_id,['id'=>'branch_id', 'class'=>'form-select'])}}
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
    <a href="javascript:;" data-bs-target="#createsafe" data-bs-toggle="modal" class="btn btn-primary">
        {{trans('common.CreateNew')}}
    </a>

    <div class="modal fade text-md-start" id="createsafe" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-edit-user">
            <div class="modal-content">
                <div class="modal-header bg-transparent">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-5 px-sm-5 pt-50">
                    <div class="text-center mb-2">
                        <h1 class="mb-1">{{trans('common.CreateNew')}}</h1>
                    </div>
                    {{Form::open(['url'=>route('admin.safes.store'), 'id'=>'createsafeForm', 'class'=>'row gy-1 pt-75'])}}
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="Title">{{trans('common.name')}}</label>
                            {{Form::text('Title','',['id'=>'Title', 'class'=>'form-control','required'])}}
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="Type">{{trans('common.type')}}</label>
                            {{Form::select('Type',safeTypes(session()->get('Lang') ,'no'),'',['id'=>'Type', 'class'=>'form-select','required'])}}
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="branch_id">{{trans('common.branch')}}</label>
                            {{Form::select('branch_id',branchesList(),'',['id'=>'branch_id', 'class'=>'form-select','required'])}}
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

@section('scripts')
<script src="{{asset('AdminAssets/app-assets/js/scripts/pages/modal-add-safe.js')}}"></script>
@stop
