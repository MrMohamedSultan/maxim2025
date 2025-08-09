@extends('AdminPanel.layouts.master')
@section('content')
    <div class="row"  >
        <div class="col-12">
            <div class="card" id="printIt">
                <table class="table">
                    <thead style="position: sticky;top: 83px" class="bg-dark">
                        <tr>
                            <th scope="col" class="text-wrap"> التاريخ</th>
                            <th scope="col" class="text-wrap"> رقم القيد</th>
                            <?php /*
                            <th scope="col" class="text-wrap"> اسم الحساب</th>
                            */ ?>
                            <th scope="col" class="text-wrap"> البيان</th>
                            <th scope="col" class="text-wrap"> مدين</th>
                            <th scope="col" class="text-wrap"> دائن</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $X = 1; $debitTotal = $creditTotal = 0 ?>
                        @foreach ($entries as $entry)
                            <tr>
                                <td class="text-wrap">{{$entry->operation->date}}</td>
                                <td class="text-wrap">
                                    <a href="{{route('entries.edit',$entry->operation->id)}}">
                                        {{$entry->operation->id ?? ''}}
                                    </a>
                                </td>
                                <?php /*
                                <td class="text-wrap">
                                    {{ $entry->account->account_name ?? '' }}
                                </td>
                                */ ?>
                                <td class="text-wrap">
                                    {{ $entry->account->account_name ?? '' }}
                                    <br>
                                    {{$entry->operation->comment ?? ''}}
                                </td>
                                <td class="text-wrap">{{$entry->debit}}</td>
                                <td class="text-wrap">{{$entry->credit}}</td>
                                <?php
                                    $debitTotal += $entry->credit;
                                    $creditTotal += $entry->debit;
                                ?>
                            </tr>
                        @endforeach
                        <tr class="bg-dark text-white">
                            <td colspan="3">الإجمالي</td>
                            <td>{{$creditTotal}}</td>
                            <td>{{$debitTotal}}</td>
                        </tr>
                        <tr>
                            <td colspan="2"></td>
                            <td>رصيد</td>
                            <td>
                                @if($creditTotal > $debitTotal)
                                    <b>{{ $creditTotal - $debitTotal }}</b>
                                @endif
                            </td>
                            <td>
                                @if($debitTotal > $creditTotal)
                                    <b>{{ $debitTotal - $creditTotal }}</b>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop


@section('page_buttons')
    <span class="btn btn-sm btn-primary" onclick="printdiv('printIt')">طباعة</span>

@stop
