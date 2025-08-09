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
                                <th class="text-center">{{trans('common.users')}}</th>
                                <th class="text-center">{{trans('common.actions')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $totalUsers = $totalExpenses = $totalRevenues = $totalNet = 0; ?>
                            @forelse($jobs as $job)
                                <tr id="row_{{$job->id}}">
                                    <td>
                                        {{$job['name']}}
                                    </td>
                                    <td class="text-center">
                                        <a href="{{route('admin.adminUsers',['branch'=>$job->id])}}" class="btn btn-sm btn-success">
                                            {{$job->users()->where('status','Active')->count()}}
                                        </a>
                                        <?php $totalUsers += $job->users()->where('status','Active')->count(); ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{route('admin.evaluations.sections.index',$job->id)}}" class="btn btn-icon btn-primary" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="نموذج التقييم">
                                            <i data-feather='list'></i>
                                        </a>
                                        <a href="javascript:;" data-bs-target="#editbranch{{$job->id}}" data-bs-toggle="modal" class="btn btn-icon btn-info" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="{{trans('common.edit')}}">
                                            <i data-feather='edit'></i>
                                        </a>
                                        <?php $delete = route('admin.jobs.delete',['id'=>$job->id]); ?>
                                        <button type="button" class="btn btn-icon btn-danger" onclick="confirmDelete('{{$delete}}','{{$job->id}}')">
                                            <i data-feather='trash-2'></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="p-3 text-center ">
                                        <h2>{{trans('common.nothingToView')}}</h2>
                                    </td>
                                </tr>
                            @endforelse
                            @if(count($jobs) > 0)
                                <tr>
                                    <td>
                                        {{trans('common.totals')}}
                                    </td>
                                    <td class="text-center">
                                        {{$totalUsers}}
                                    </td>
                                    <td class="text-center">
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                {{ $jobs->links('vendor.pagination.default') }}


            </div>
        </div>
    </div>
    <!-- Bordered table end -->

@foreach($jobs as $job)

    <div class="modal fade text-md-start" id="editbranch{{$job->id}}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered modal-edit-user">
            <div class="modal-content">
                <div class="modal-header bg-transparent">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-5 px-sm-5 pt-50">
                    <div class="text-center mb-2">
                        <h1 class="mb-1">{{trans('common.edit')}}: {{$job['name_'.session()->get('Lang')]}}</h1>
                    </div>
                    {{Form::open(['url'=>route('admin.jobs.update',$job->id), 'id'=>'editbranchForm'.$job->id, 'class'=>'row gy-1 pt-75'])}}
                        <div class="col-12 col-md-7">
                            <label class="form-label" for="name">{{trans('common.name')}}</label>
                            {{Form::text('name',$job->name,['id'=>'name', 'class'=>'form-control'])}}
                        </div>

                        <div class="col-12 col-md-5">
                            <label class="form-label" for="management_id">{{trans('common.management')}}</label>
                            {{Form::select('management_id',managementsList(),$job->management_id,['id'=>'management_id', 'class'=>'form-select'])}}
                        </div>


                        <div class="divider">
                            <div class="divider-text">بيانات التارجت </div>
                        </div>

                        <div class="row pt-3 pb-3">

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="less_target"> اقل من التارجت %</label>
                                {{Form::number ('less_target',$job->less_target,['id'=>'less_target','class'=>'form-control'])}}
                            </div>

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="equal_target"> يساوي التارجت %</label>
                                {{Form::number ('equal_target',$job->equal_target,['id'=>'equal_target','class'=>'form-control'])}}
                            </div>

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="more_target_10">اكبر من التارجت =10%</label>
                                {{Form::number ('more_target_10',$job->more_target_10,['id'=>'more_target_10','class'=>'form-control'])}}
                            </div>

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="more_target_20">اكبر من التارجت =20%</label>
                                {{Form::number ('more_target_20',$job->more_target_20,['id'=>'more_target_20','class'=>'form-control'])}}
                            </div>

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="more_target_30">اكبر من التارجت =30%</label>
                                {{Form::number ('more_target_30',$job->more_target_30,['id'=>'more_target_30','class'=>'form-control'])}}
                            </div>

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="more_target_40">اكبر من التارجت =40%</label>
                                {{Form::number ('more_target_40',$job->more_target_40,['id'=>'more_target_40','class'=>'form-control'])}}
                            </div>


                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="more_target_50">اكبر من التارجت =50%</label>
                                {{Form::number ('more_target_50',$job->more_target_50,['id'=>'more_target_50','class'=>'form-control'])}}
                            </div>

                        </div>


                        <div class="divider">
                            <div class="divider-text">بيانات مدير مبيعات الفروع </div>
                        </div>

                        <div class="row pt-3 pb-3">

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="target_80_85"> من 80% حتي اقل من 85%</label>
                                {{Form::number('target_80_85',$job->target_80_85,['id'=>'target_80_85','class'=>'form-control'])}}
                            </div>

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="target_85_90"> من 85% حتي اقل من 90%</label>
                                {{Form::number('target_85_90',$job->target_85_90,['id'=>'target_85_90','class'=>'form-control'])}}
                            </div>

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="target_90_95">من 90% حتي اقل من 95%</label>
                                {{Form::number('target_90_95',$job->target_90_95,['id'=>'target_90_95','class'=>'form-control'])}}
                            </div>

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="target_95_100">من 95% حتي اقل من 100%</label>
                                {{Form::number('target_95_100',$job->target_95_100,['id'=>'target_95_100','class'=>'form-control'])}}
                            </div>

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="target_100"> 100% </label>
                                {{Form::number('target_100',$job->target_100,['id'=>'target_100','class'=>'form-control'])}}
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
    <a href="javascript:;" data-bs-target="#createbranch" data-bs-toggle="modal" class="btn btn-primary">
        {{trans('common.CreateNew')}}
    </a>

    <div class="modal fade text-md-start" id="createbranch" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered modal-edit-user">
            <div class="modal-content">
                <div class="modal-header bg-transparent">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-5 px-sm-5 pt-50">
                    <div class="text-center mb-2">
                        <h1 class="mb-1">{{trans('common.CreateNew')}}</h1>
                    </div>
                    {{Form::open(['url'=>route('admin.jobs.store'), 'id'=>'createbranchForm', 'class'=>'row gy-1 pt-75'])}}
                        <div class="col-12 col-md-7">
                            <label class="form-label" for="name">{{trans('common.name')}}</label>
                            {{Form::text('name','',['id'=>'name', 'class'=>'form-control'])}}
                        </div>


                        <div class="col-12 col-md-5">
                            <label class="form-label" for="management_id">{{trans('common.management')}}</label>
                            {{Form::select('management_id',managementsList(),'',['id'=>'management_id', 'class'=>'form-select'])}}
                        </div>

                        <div class="divider">
                            <div class="divider-text">بيانات التارجت </div>
                        </div>

                        <div class="row pt-3 pb-3">

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="less_target"> اقل من التارجت %</label>
                                {{Form::number ('less_target','',['id'=>'less_target','class'=>'form-control'])}}
                            </div>

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="equal_target"> يساوي التارجت %</label>
                                {{Form::number ('equal_target','',['id'=>'equal_target','class'=>'form-control'])}}
                            </div>

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="more_target_10">اكبر من التارجت =10%</label>
                                {{Form::number ('more_target_10','',['id'=>'more_target_10','class'=>'form-control'])}}
                            </div>


                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="more_target_20">اكبر من التارجت =20%</label>
                                {{Form::number ('more_target_20','',['id'=>'more_target_20','class'=>'form-control'])}}
                            </div>


                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="more_target_30">اكبر من التارجت =30%</label>
                                {{Form::number ('more_target_30','',['id'=>'more_target_30','class'=>'form-control'])}}
                            </div>



                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="more_target_40">اكبر من التارجت =40%</label>
                                {{Form::number ('more_target_40','',['id'=>'more_target_40','class'=>'form-control'])}}
                            </div>


                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="more_target_50">اكبر من التارجت =50%</label>
                                {{Form::number ('more_target_50','',['id'=>'more_target_50','class'=>'form-control'])}}
                            </div>

                        </div>




                        <div class="divider">
                            <div class="divider-text">بيانات مدير مبيعات الفروع </div>
                        </div>

                        <div class="row pt-3 pb-3">

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="target_80_85"> من 80% حتي اقل من 85%</label>
                                {{Form::number('target_80_85','',['id'=>'target_80_85','class'=>'form-control'])}}
                            </div>

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="target_85_90"> من 85% حتي اقل من 90%</label>
                                {{Form::number('target_85_90','',['id'=>'target_85_90','class'=>'form-control'])}}
                            </div>

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="target_90_95">من 90% حتي اقل من 95%</label>
                                {{Form::number('target_90_95','',['id'=>'target_90_95','class'=>'form-control'])}}
                            </div>


                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="target_95_100">من 95% حتي اقل من 100%</label>
                                {{Form::number('target_95_100','',['id'=>'target_95_100','class'=>'form-control'])}}
                            </div>


                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="target_100"> 100% </label>
                                {{Form::number('target_100','',['id'=>'target_100','class'=>'form-control'])}}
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

@section('scripts')
<script src="{{asset('AdminAssets/app-assets/js/scripts/pages/modal-add-branch.js')}}"></script>
@stop
