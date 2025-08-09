@extends('AdminPanel.layouts.master')
@section('content')
<div class="card">
    <div class="card-body">
        {{Form::open(['url'=>route('admin.assets.update', $asset->id), 'method'=>'PUT',  'class'=>'form-validate'])}}
            <div class="row">
                <div class="col-md-3 mb-2">
                    <label class="form-label" for="name">الاسم</label>
                    {{Form::text('name', $asset->name, ['id'=>'name', 'class'=>'form-control'])}}
                </div>

                <div class="col-md-3 mb-2">
                    <label class="form-label" for="main_acc_id">اسم الحساب الرئيسي في دليل الحسابات</label>
                    <select class="select2-data-ajax form-select" name="main_acc_id" id="select2-ajax" required>
                        @if ($asset->main_acc_id != '')
                            <?php $the_main_account = App\Models\AccountTree::find($asset->main_acc_id); ?>
                            @if ($the_main_account != '')
                                <option value="{{$asset->main_acc_id}}" selected="selected">
                                    {{$the_main_account->account_name}}
                                </option>
                            @endif
                        @endif
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="form-label" for="depreciation_expense_acc_id">حساب مصروف الإهلاك</label>
                    <select class="select2-data-ajax form-select" name="depreciation_expense_acc_id" required>
                        @if ($asset->depreciation_expense_acc_id != '')
                            <?php $the_main_account = App\Models\AccountTree::find($asset->depreciation_expense_acc_id); ?>
                            @if ($the_main_account != '')
                                <option value="{{$asset->depreciation_expense_acc_id}}" selected="selected">
                                    {{$the_main_account->account_name}}
                                </option>
                            @endif
                        @endif
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="form-label" for="depreciation_complex_acc_id">حساب مجمع الإهلاكات</label>
                    <select class="select2-data-ajax form-select" name="depreciation_complex_acc_id" required>
                        @if ($asset->depreciation_complex_acc_id != '')
                            <?php $the_main_account = App\Models\AccountTree::find($asset->depreciation_complex_acc_id); ?>
                            @if ($the_main_account != '')
                                <option value="{{$asset->depreciation_complex_acc_id}}" selected="selected">
                                    {{$the_main_account->account_name}}
                                </option>
                            @endif
                        @endif
                    </select>
                </div>

                <div class="col-md-3 mb-2">
                    <label class="form-label" for="number">رقم الحساب</label>
                    {{Form::text('number', $asset->number, ['id'=>'number', 'class'=>'form-control'])}}
                </div>

                <div class="col-md-3 mb-2">
                    <label class="form-label" for="buying_date">تاريخ الشراء</label>
                    {{Form::date('buying_date', $asset->buying_date, ['id'=>'buying_date', 'class'=>'form-control'])}}
                </div>

                <div class="col-md-3 mb-2">
                    <label class="form-label" for="ready_to_use_date">تاريخ جاهز للاستخدام</label>
                    {{Form::date('ready_to_use_date', $asset->ready_to_use_date, ['id'=>'ready_to_use_date', 'class'=>'form-control'])}}
                </div>

                <div class="col-md-3 mb-2">
                    <label class="form-label" for="historical_value">التكلفه التاريخيه للاصل</label>
                    {{Form::text('historical_value', $asset->historical_value, ['id'=>'historical_value', 'class'=>'form-control','onkeyup'=>'calculateDepreciation()'])}}
                </div>

                <div class="col-md-3 mb-2">
                    <label class="form-label" for="consumption_years">العمر الإنتاجي للاصل</label>
                    {{Form::text('consumption_years', $asset->consumption_years, ['id'=>'consumption_years', 'class'=>'form-control','onkeyup'=>'calculateDepreciation()','min'=>'1'])}}
                </div>

                <div class="col-md-3 mb-2">
                    <label class="form-label" for="waste_value">القيمه البيعيه المقدره للنفايه</label>
                    {{Form::text('waste_value', $asset->waste_value, ['id'=>'waste_value', 'class'=>'form-control','onkeyup'=>'calculateDepreciation()','required'])}}
                </div>

                <div class="col-md-3 mb-2">
                    <label class="form-label" for="consumable_value">قيمه الأصل القابله للاستهلاك</label>
                    {{Form::text('consumable_value', $asset->consumable_value, ['id'=>'consumable_value', 'class'=>'form-control','readonly'])}}
                </div>

                <div class="col-md-3 mb-2">
                    <label class="form-label" for="depreciation_value">نسبه الاهلاك</label>
                    {{Form::text('depreciation_value', $asset->depreciation_value, ['id'=>'depreciation_value', 'class'=>'form-control','readonly'])}}
                </div>

                <div class="col-md-3 mb-2">
                    <label class="form-label" for="depreciation_value_yearly">القسط السنوي للاهلاك</label>
                    {{Form::text('depreciation_value_yearly', $asset->depreciation_value_yearly, ['id'=>'depreciation_value_yearly', 'class'=>'form-control','readonly'])}}
                </div>

                <div class="col-md-3 mb-2">
                    <label class="form-label" for="depreciation_value_monthly">القسط الشهري للاهلاك</label>
                    {{Form::text('depreciation_value_monthly', $asset->depreciation_value_monthly, ['id'=>'depreciation_value_monthly', 'class'=>'form-control','readonly'])}}
                </div>

                <div class="col-md-3 mb-2">
                    <label class="form-label" for="branch_id">اسم الفرع</label>
                    {{Form::select('branch_id',branchesList(),$asset->branch_id,['class'=>'form-control'])}}
                </div>

                <div class="col-md-12">
                    <label class="form-label" for="notes">ملحوظات</label>
                    {{Form::textarea('notes', $asset->notes, ['id'=>'notes', 'class'=>'form-control','rows'=>'3'])}}
                </div>

                <div class="col-12 text-center mt-2 pt-50">
                    <button type="submit" class="btn btn-primary me-1">{{trans('common.Save changes')}}</button>
                    <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal" aria-label="Close">
                        {{trans('common.Cancel')}}
                    </button>
                </div>
            </div>
        {{Form::close()}}
    </div>
</div>


@stop

@section('scripts')
    <script>
        function calculateDepreciation() {
            // Get values from the form fields
            let historicalValue = document.getElementById('historical_value').value || 0;
            let consumptionYears = document.getElementById('consumption_years').value || 0;
            let wasteValue = document.getElementById('waste_value').value || 0;

            // Calculate consumable value: Historical value - Waste value
            let consumableValue = historicalValue - wasteValue;
            document.getElementById('consumable_value').value = consumableValue;

            if (consumptionYears > 0) {
                // Calculate depreciation value: Historical value / Consumption years
                let depreciationValue = historicalValue / consumptionYears;
                depreciationValue = (depreciationValue / historicalValue) * 100;
                console.log(historicalValue);

                document.getElementById('depreciation_value').value = depreciationValue;

                // Calculate yearly depreciation: Consumable value / Consumption years
                let depreciationValueYearly = consumableValue / consumptionYears;
                document.getElementById('depreciation_value_yearly').value = depreciationValueYearly;

                // Calculate monthly depreciation: Yearly depreciation / 12
                let depreciationValueMonthly = depreciationValueYearly / 12;
                document.getElementById('depreciation_value_monthly').value = depreciationValueMonthly;
            } else {
                // Reset fields if consumption years is zero or invalid
                document.getElementById('depreciation_value').value = '';
                document.getElementById('depreciation_value_yearly').value = '';
                document.getElementById('depreciation_value_monthly').value = '';
            }
        }
    </script>
@stop
