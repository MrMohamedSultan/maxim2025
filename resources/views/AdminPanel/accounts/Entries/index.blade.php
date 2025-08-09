@extends('AdminPanel.layouts.master')
@section('content')
    <?php
        $fromDate = thisMonthDays()[0];
        if (isset($_GET['fromDate'])) {
            if ($_GET['fromDate'] != '') {
                $fromDate = $_GET['fromDate'];
            }
        }
        $toDate = thisMonthDays()[count(thisMonthDays())-1];
        if (isset($_GET['toDate'])) {
            if ($_GET['toDate'] != '') {
                $toDate = $_GET['toDate'];
            }
        }
    ?>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    {{Form::open(['method'=>'GET'])}}
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-0">
                                    <label class="form-label" for="clientName"> اختر بداية الفترة:</label>
                                    {{Form::date('fromDate',$fromDate,['class'=>'form-control'])}}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-0">
                                    <label class="form-label" for="clientName"> اختر نهاية الفترة:</label>
                                    {{Form::date('toDate',$toDate,['class'=>'form-control'])}}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mt-2">
                                    <button type="submit" class="form-control btn btn-primary mr-1">بحث</button>
                                </div>
                            </div>
                        </div>
                    {{Form::close()}}
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div >
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                                <th scope="col" class="text-nowrap"> العملية</th>
                                <th scope="col" class="text-nowrap"> التاريخ</th>
                                <th scope="col" class="text-wrap"> اسم الحساب</th>
                                <th scope="col" class="text-wrap"> البيان</th>
                                <th scope="col" class="text-nowrap" width="10%"> مدين</th>
                                <th scope="col" class="text-nowrap" width="10%"> دائن</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $X = 1; $total_debit = $total_credit = 0; $thisOperationId = ''; ?>
                            @foreach ($operations as $index => $operation)
                                @if($operation->entries()->count() > 0)
                                    @foreach($operation->entries as $entryIndex => $entry)
                                        <tr class="@if($index % 2 == 0) rowEven @else rowOdd @endif row_{{$entry->operation->id}}">
                                            <td class="text-nowrap"><?php echo $X; $X++; ?></td>
                                            <td class="text-nowrap p-1">
                                                @if($entry->operation->id != $thisOperationId)
                                                    <a href="{{url('/AdminPanel/entries/'.$entry->operation->id.'/edit')}}">
                                                        عملية رقم: #{{$entry->operation->id}}
                                                    </a>
                                                    <br>
                                                    <?php $delete = route('entries.delete',['id'=>$entry->operation->id]); ?>
                                                    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{$delete}}','{{$entry->operation->id}}')">
                                                        حذف
                                                    </button>

                                                @endif
                                                <?php $thisOperationId = $entry->operation->id; ?>
                                            </td>
                                            <td class="text-nowrap p-1">
                                                <small>{{$entry->operation->date}}</small>
                                            </td>
                                            <td class="text-wrap p-1">
                                                <small>{{ $entry->account->account_name ?? '-' }}</small>
                                            </td>
                                            <td class="text-wrap p-1"><small>{{$entry->notes}}</small></td>
                                            <td class="text-nowrap">
                                                {{$entry->debit}}
                                                <?php $total_debit += $entry->debit; ?>
                                            </td>
                                            <td class="text-nowrap">
                                                {{$entry->credit}}
                                                <?php $total_credit += $entry->credit; ?>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            @endforeach
                            <tr class="bg-dark text-white">
                                <td colspan="5"class="text-center">ميزان العمليات</td>
                                <td>{{$total_debit}}</td>
                                <td>{{$total_credit}}</td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>


@stop


@section('page_buttons')
    <a href="{{ route('entries.create') }}" class="btn btn-sm btn-primary pull-left mr-1"> إضافة قيد جديد </a>
@stop

@section('scripts')
    <style>
        .rowEven {
            background-color: #fff;
        }
        .rowOdd {
            background-color: #f9f9f9;
        }
    </style>
@stop
