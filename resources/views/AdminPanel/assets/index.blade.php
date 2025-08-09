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
                            <th>مسلسل</th>
                            <th>الإسم</th>
                            <th>التاريخ الشراء</th>
                            <th>القيمة التاريخية</th>
                            <th>الأدوات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($assets as $asset)
                            <tr id="row_{{$asset->id}}">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $asset->name }}</td>
                                <td>{{ $asset->buying_date }}</td>
                                <td>{{ $asset->historical_value }}</td>
                                <td>
                                    <a href="{{route('admin.assets.edit',$asset->id)}}" class="btn btn-info">تعديل</a>
                                    <button type="button" class="btn btn-danger" onclick="confirmDelete('{{route('admin.assets.delete', ['id' => $asset->id])}}', '{{$asset->id}}')">حذف</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $assets->links('vendor.pagination.default') }}
            </div>
        </div>
    </div>
</div>

@stop

@section('page_buttons')
    <a href="{{route('admin.assets.create')}}" class="btn btn-primary">
        {{trans('common.CreateNew')}}
    </a>
    <a href="{{route('admin.assets.report')}}" class="btn btn-info">
        تقرير الإهلاكات
    </a>
@stop
