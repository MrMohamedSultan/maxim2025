@extends('AdminPanel.layouts.master')
@section('content')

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
                                <th class="text-center" style="width:30px;">#</th>
                                <th class="text-center">نوع الضريبة</th>
                                <th class="text-center">القيمة (%)</th>
                                <th class="text-center">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($taxTypes as $taxType)
                            <tr class="row_{{$taxType->id}}">
                                <td class="text-center">{{$taxType->id}}</td>
                                <td class="text-center">{{$taxType->name}}</td>
                                <td class="text-center">{{$taxType->value}}%</td>
                                <td class="text-center">
                                    <a href="javascript:;" data-bs-target="#editTaxType{{$taxType->id}}" data-bs-toggle="modal" class="btn btn-icon btn-info">
                                        <i data-feather='edit'></i>
                                    </a>
                                    <button type="button" class="btn btn-icon btn-danger" onclick="confirmDelete('{{route('admin.tax_types.delete',['id'=>$taxType->id])}}','{{$taxType->id}}')">
                                        <i data-feather='trash-2'></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-3 text-center">
                                        <h2>لا يوجد بيانات لعرضها</h2>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $taxTypes->links('vendor.pagination.default') }}
            </div>
        </div>
    </div>

    @foreach($taxTypes as $taxType)
        <div class="modal fade" id="editTaxType{{$taxType->id}}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-transparent">
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="text-center mb-2">
                            <h1 class="mb-1">Edit: {{$taxType->name}}</h1>
                        </div>
                        {{Form::open(['url'=>route('admin.tax_types.update',$taxType->id), 'class'=>'row'])}}
                            @method('PUT')
                            <div class="col-12">
                                <label class="form-label" for="name">الضريبة</label>
                                {{Form::text('name',$taxType->name,['class'=>'form-control'])}}
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="value">القيمة (%)</label>
                                {{Form::number('value',$taxType->value,['class'=>'form-control', 'step'=>'0.01'])}}
                            </div>
                            <div class="col-12 text-center mt-2">
                                <button type="submit" class="btn btn-primary">حفظ البيانات</button>
                                <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal">إلغاء</button>
                            </div>
                        {{Form::close()}}
                    </div>
                </div>
            </div>
        </div>
    @endforeach

@stop

@section('page_buttons')
    <a href="javascript:;" data-bs-target="#createTaxType" data-bs-toggle="modal" class="btn btn-primary">
        {{trans('common.CreateNew')}}
    </a>
    <div class="modal fade" id="createTaxType" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-transparent">
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-2">
                        <h1 class="mb-1">إنشاء نوع الضريبة</h1>
                    </div>
                    {{Form::open(['url'=>route('admin.tax_types.store'), 'class'=>'row'])}}
                        <div class="col-12 text-start">
                            <label class="form-label" for="name">نوع الضريبة</label>
                            {{Form::text('name','',['class'=>'form-control'])}}
                        </div>
                        <div class="col-12 text-start">
                            <label class="form-label" for="value">القيمة (%)</label>
                            {{Form::number('value','',['class'=>'form-control', 'step'=>'0.01'])}}
                        </div>
                        <div class="col-12 text-center mt-2">
                            <button type="submit" class="btn btn-primary">حفظ البيانات</button>
                            <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal">إلغاء</button>
                        </div>
                    {{Form::close()}}
                </div>
            </div>
        </div>
    </div>
@stop
