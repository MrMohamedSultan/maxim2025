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
                                <th>شهر/سنة</th>
                                <th>نتيجة التقييم</th>
                                <th class="text-center">{{trans('common.actions')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($evaluations as $evaluation)
                                <tr id="row_{{$evaluation->id}}" class="row_{{$evaluation->id}}">
                                    <td>
                                        {{$evaluation['for_month']}}-{{$evaluation['for_year']}}
                                    </td>
                                    <td>
                                        {{$evaluation->finalResult()}}
                                    </td>
                                    <td class="text-center">
                                        <a href="javascript:;" data-bs-target="#editEvaluation{{$evaluation->id}}" data-bs-toggle="modal" class="btn btn-icon btn-info" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="{{trans('common.edit')}}">
                                            <i data-feather='edit'></i>
                                        </a>
                                        <?php $delete = route('admin.evaluations.delete',['user_id'=>$user->id,'id'=>$evaluation->id]); ?>
                                        <button type="button" class="btn btn-icon btn-danger" onclick="confirmDelete('{{$delete}}','{{$evaluation->id}}')">
                                            <i data-feather='trash-2'></i>
                                        </button>
                                    </td>
                                </tr>
                                @if($evaluation['notes'] != '')
                                <tr id="row_{{$evaluation->id}}" class="row_{{$evaluation->id}}">
                                    <td colspan="3">
                                        {{$evaluation['notes']}}
                                    </td>
                                </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="3" class="p-3 text-center ">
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

@foreach($evaluations as $evaluation)

    <div class="modal fade text-md-start" id="editEvaluation{{$evaluation->id}}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-edit-user">
            <div class="modal-content">
                <div class="modal-header bg-transparent">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-5 px-sm-5 pt-50">
                    <div class="text-center mb-2">
                        <h1 class="mb-1">{{trans('common.edit')}}: {{$evaluation['for_month']}}-{{$evaluation['for_year']}}</h1>
                    </div>
                    {{Form::open(['url'=>route('admin.evaluations.update',['user_id'=>$user->id,'id'=>$evaluation->id]), 'id'=>'editEvaluationForm'.$evaluation->id, 'class'=>'row gy-1 pt-75'])}}
                        <div class="row">
                            <div class="col-3">
                                <p><b>تقييم شهر:</b></p>
                                {{Form::select('for_month',getEmployeeMonths($user->id),date('m'),['id'=>'for_month', 'class'=>'form-select'])}}
                            </div>
                        </div>
                        <?php $x = 1; ?>
                        @foreach ($user->employmentProfile->job->evaluationFormSections as $section)
                            <div class="row">
                                <div class="divider">
                                    <div class="divider-text">{{$section->title}}</div>
                                </div>
                                @foreach ($section->items as $item)
                                    <div class="col-1 text-center" style="padding-top: 4px !important;"><?php echo $x; $x++; ?></div>
                                    <div class="col-7 p-0" style="padding-top: 4px !important;">
                                        <div class="divider divider-start m-0">
                                            <div class="divider-text">{{$item->title}}</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        {{Form::select('items['.$item->id.']',getEvaluationItemValues(),$item->result($evaluation->id),['id'=>'items['.$item->id.']', 'class'=>'selectpicker form-control-sm col-12'])}}                                
                                    </div>
                                @endforeach
                            </div>  
                        @endforeach  
                        <div class="row">
                            <div class="divider">
                                <div class="divider-text">ملاحظات</div>
                            </div>
                            <div class="col-12">
                                {{Form::textarea('notes',$evaluation->notes,['id'=>'notes','rows'=>'4', 'class'=>'form-control'])}}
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
    <a href="javascript:;" data-bs-target="#createEvaluation" data-bs-toggle="modal" class="btn btn-primary">
        {{trans('common.CreateNew')}}
    </a>

    <div class="modal fade text-md-start" id="createEvaluation" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-edit-user">
            <div class="modal-content">
                <div class="modal-header bg-transparent">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-5 px-sm-5 pt-50">
                    <div class="text-center mb-2">
                        <h1 class="mb-1">{{trans('common.CreateNew')}}</h1>
                    </div>
                    {{Form::open(['url'=>route('admin.evaluations.store',['user_id'=>$user->id]), 'id'=>'createEvaluationForm', 'class'=>'row gy-1 pt-75'])}}
                        <div class="row">
                            <div class="col-3">
                                <p><b>تقييم شهر:</b></p>
                                {{Form::select('for_month',getEmployeeMonths($user->id),date('m'),['id'=>'for_month', 'class'=>'form-select'])}}
                            </div>
                        </div>
                        <?php $x = 1; ?>
                        @foreach ($user->employmentProfile->job->evaluationFormSections as $section)
                            <div class="row">
                                <div class="divider">
                                    <div class="divider-text">{{$section->title}}</div>
                                </div>
                                @foreach ($section->items as $item)
                                    <div class="col-1 text-center" style="padding-top: 4px !important;"><?php echo $x; $x++; ?></div>
                                    <div class="col-7 p-0" style="padding-top: 4px !important;">
                                        <div class="divider divider-start m-0">
                                            <div class="divider-text">{{$item->title}}</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        {{Form::select('items['.$item->id.']',getEvaluationItemValues(),'',['id'=>'items['.$item->id.']', 'class'=>'selectpicker form-control-sm col-12'])}}                                
                                    </div>
                                @endforeach
                            </div>  
                        @endforeach  
                        <div class="row">
                            <div class="divider">
                                <div class="divider-text">ملاحظات</div>
                            </div>
                            <div class="col-12">
                                {{Form::textarea('notes','',['id'=>'notes','rows'=>'4', 'class'=>'form-control'])}}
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