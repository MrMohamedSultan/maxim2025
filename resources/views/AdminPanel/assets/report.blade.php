@extends('AdminPanel.layouts.master')
@section('content')

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr class="text-center">
                        {{-- <th scope="col" class="text-wrap" style="width:30px;">#</th> --}}
                        {{-- <th scope="col" class="text-wrap">اسم الحساب الرئيسي</th> --}}
                        <th scope="col" class="text-wrap">اسم الأصل</th>
                        <th scope="col" class="text-wrap">رقم الأصل</th>
                        <th scope="col" class="text-wrap">الشراء / الاستخدام</th>
                        <th scope="col" class="text-wrap">التكاليف</th>
                        <th scope="col" class="text-wrap">العمر الاقتصادي</th>
                        <th scope="col" class="text-wrap">الاستهلاك السنوي</th>
                        <th scope="col" class="text-wrap">الاستهلاك الشهري</th>
                        <th scope="col" class="text-wrap">نسبه الاهلاك</th>
                        <th scope="col" class="text-wrap">اسم الفرع</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($accountTrees as $index => $accountTree)
                        <tr class="bg-light">
                            <td colspan="9" class="text-nowrap"><b>{{ $accountTree->account_name }}</b></td>
                        </tr>
                        @foreach($accountTree->assets as $assetIndex => $asset)
                            <tr>
                                {{-- <td>{{ $index + 1 }}.{{ $assetIndex + 1 }}</td> --}}
                                {{-- @if($assetIndex === 0)
                                    <td rowspan="{{ $accountTree->assets->count() }}" class="text-wrap">{{ $accountTree->account_name }}</td>
                                @endif --}}
                                <td class="text-wrap">
                                    {{ $asset->name }}
                                    -
                                    <a href="{{route('admin.assets.details',$asset->id)}}">
                                        تفاصيل
                                    </a>
                                </td>
                                <td class="text-wrap">{{ $asset->number }}</td>
                                <td class="text-wrap">
                                    <b>تاريخ الشراء</b>:
                                    <small>{{ $asset->buying_date }}</small>
                                    <br>
                                    <b>تاريخ الاستخدام:</b>
                                    <small>{{ $asset->ready_to_use_date }}</small>
                                </td>
                                <td class="text-nowrap">
                                    <b>التكلفه التاريخيه:</b>
                                    <small>{{ $asset->historical_value }}</small>
                                    <br>
                                    <b>قيمه النفايه:</b>
                                    <small>{{ $asset->waste_value }}</small>
                                    <br>
                                    <b>القيمه القابله للاستهلاك:</b>
                                    <small>{{ $asset->consumable_value }}</small>
                                </td>
                                <td class="text-center">{{ $asset->consumption_years }}</td>
                                <td class="text-center">{{ $asset->depreciation_value_yearly }}</td>
                                <td class="text-center">{{ $asset->depreciation_value_monthly }}</td>
                                <td class="text-center">{{ $asset->depreciation_value }}%</td>
                                <td class="text-center">{{ $asset->branch->name }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@stop


@section('page_buttons')
    <a href="{{route('admin.assets.registerDepreciations')}}" class="btn btn-primary btn-sm">
        تسجيل إهلاكات الشهر
    </a>
    <a href="{{route('admin.assets.settleUpDepreciations')}}" class="btn btn-primary btn-sm">
        تسوية إهلاكات السنة
    </a>
@stop
