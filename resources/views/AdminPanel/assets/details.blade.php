@extends('AdminPanel.layouts.master')
@section('content')
<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <div class="divider">
                    <div class="divider-text">
                        بيانات الأصل
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <label class="form-label" for="name">الاسم</label>
                        {{Form::text('name', $asset->name, ['id'=>'name', 'class'=>'form-control','readonly'])}}
                    </div>

                    <div class="col-md-3 mb-2">
                        <label class="form-label" for="number">رقم الحساب</label>
                        {{Form::text('number', $asset->number, ['id'=>'number', 'class'=>'form-control','readonly'])}}
                    </div>

                    <div class="col-md-3 mb-2">
                        <label class="form-label" for="historical_value">التكلفه التاريخيه للاصل</label>
                        {{Form::text('historical_value', $asset->historical_value, ['id'=>'historical_value', 'class'=>'form-control','readonly'])}}
                    </div>

                    <div class="col-md-3 mb-2">
                        <label class="form-label" for="consumption_years">العمر الإنتاجي للاصل</label>
                        {{Form::text('consumption_years', $asset->consumption_years, ['id'=>'consumption_years', 'class'=>'form-control','readonly'])}}
                    </div>

                    <div class="col-md-3 mb-2">
                        <label class="form-label" for="waste_value">القيمه البيعيه المقدره للنفايه</label>
                        {{Form::text('waste_value', $asset->waste_value, ['id'=>'waste_value', 'class'=>'form-control','readonly'])}}
                    </div>

                    <div class="col-md-3 mb-2">
                        <label class="form-label" for="consumable_value">قيمه الأصل القابله للاستهلاك</label>
                        {{Form::text('consumable_value', $asset->consumable_value, ['id'=>'consumable_value', 'class'=>'form-control','readonly'])}}
                    </div>

                    <div class="col-md-3 mb-2">
                        <label class="form-label" for="consumable_value">نسبة النفاية من قيمة الأصل</label>
                        {{Form::text('consumable_value', ($asset->waste_value/$asset->historical_value).' %', ['id'=>'consumable_value', 'class'=>'form-control','readonly'])}}
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card">
            <div class="card-body">
                <div class="divider">
                    <div class="divider-text">
                        طريقة القسط الثابت
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <label class="form-label" for="historical_value">التكلفه التاريخيه للاصل</label>
                        {{Form::text('historical_value', $asset->historical_value, ['id'=>'historical_value', 'class'=>'form-control','readonly'])}}
                    </div>

                    <div class="col-md-4 mb-2">
                        <label class="form-label" for="waste_value">القيمه البيعيه المقدره للنفايه</label>
                        {{Form::text('waste_value', $asset->waste_value, ['id'=>'waste_value', 'class'=>'form-control','readonly'])}}
                    </div>

                    <div class="col-md-4 mb-2">
                        <label class="form-label" for="consumable_value">قيمه الأصل القابله للاستهلاك</label>
                        {{Form::text('consumable_value', $asset->consumable_value, ['id'=>'consumable_value', 'class'=>'form-control','readonly'])}}
                    </div>


                    <div class="col-md-4 mb-2">
                        <label class="form-label" for="consumption_years">العمر الإنتاجي للاصل</label>
                        {{Form::text('consumption_years', $asset->consumption_years, ['id'=>'consumption_years', 'class'=>'form-control','readonly'])}}
                    </div>

                    <div class="col-md-4 mb-2">
                        <label class="form-label" for="depreciation_value_yearly">القسط السنوي للاهلاك</label>
                        {{Form::text('depreciation_value_yearly', $asset->depreciation_value_yearly, ['id'=>'depreciation_value_yearly', 'class'=>'form-control','readonly'])}}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="divider">
                    <div class="divider-text">
                        تقرير الإهلاك
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">

                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr class="text-center">
                                        <th scope="col" class="text-wrap" style="width:30px;">السنة</th>
                                        <th scope="col" class="text-wrap">قسط الاستهلاك</th>
                                        <th scope="col" class="text-wrap">قيمة الأصل بعد الاستهلاك</th>
                                        <th scope="col" class="text-wrap">الرصيد المتراكم للأقساط</th>
                                        <th scope="col" class="text-wrap">القسط الشهري</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        use Carbon\Carbon;

                                        $remainingValue = $asset->historical_value; // Initial value of the asset
                                        $totalDepreciation = 0;
                                        $yearlyDepreciation = ($asset->historical_value - $asset->waste_value) / $asset->consumption_years;

                                        $startDate = Carbon::parse($asset->ready_to_use_date); // e.g., 2024-10-01
                                        $startYear = $startDate->year;

                                        // Calculate months in the first year
                                        $monthsInFirstYear = 12 - $startDate->month + 1; // Remaining months in the first year

                                        // Determine the number of years to show
                                        $yearsToShow = ($monthsInFirstYear < 12) ? $asset->consumption_years + 1 : $asset->consumption_years;
                                    @endphp

                                    @for ($i = 1; $i <= $yearsToShow; $i++)
                                        @php
                                            // Calculate the year for each row
                                            $currentYear = $startYear + ($i - 1);

                                            // Initialize yearDepreciation variable
                                            $yearDepreciation = 0;

                                            // Depreciation logic for each year
                                            if ($i == 1) {
                                                // First year: Calculate depreciation for partial months
                                                if (($monthsInFirstYear < 12)) {
                                                    $yearDepreciation = $asset->depreciation_value_monthly * $monthsInFirstYear;
                                                } else {
                                                    $yearDepreciation = $asset->depreciation_value_monthly * 12;
                                                }
                                            } elseif ($i == $yearsToShow) {
                                                // Last year: Assume a full year depreciation minus the months we don't count
                                                if (($monthsInFirstYear < 12)) {
                                                    $yearDepreciation = $asset->depreciation_value_monthly * (12-$monthsInFirstYear);
                                                } else {
                                                    $yearDepreciation = $asset->depreciation_value_monthly * 12;
                                                }
                                                // $currentYear++; // Extend the year to the next for the last period
                                            } else {
                                                // Full depreciation for middle years
                                                $yearDepreciation = $yearlyDepreciation;
                                            }

                                            // Accumulate depreciation
                                            $totalDepreciation += $yearDepreciation;
                                            $remainingValue -= $yearDepreciation;
                                            $monthlyDepreciation = $yearDepreciation / 12;
                                        @endphp

                                        <tr class="text-center">
                                            <td>{{ $i }} ({{ $currentYear }})</td> <!-- Show the correct year -->
                                            <td>{{ number_format($yearDepreciation, 2) }}</td> <!-- Depreciation for the year -->
                                            <td>{{ number_format($remainingValue, 2) }}</td> <!-- Remaining value after depreciation -->
                                            <td>{{ number_format($totalDepreciation, 2) }}</td> <!-- Cumulative depreciation -->
                                            <td>{{ number_format($monthlyDepreciation, 2) }}</td> <!-- Monthly depreciation -->
                                        </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
