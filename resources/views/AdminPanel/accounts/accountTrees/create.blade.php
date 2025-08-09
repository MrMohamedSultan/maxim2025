@extends('AdminPanel.layouts.master')
@section('content')
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('accountTrees.store') }}" method="POST" class="form-validate">
                            @csrf
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="account_name">إسم الحساب:</label>
                                        {!! Form::text('account_name','', ['placeholder'=>'إسم الحساب', 'id'=>'account_name','class'=>'form-control']) !!}
                                        @error('account_name')
                                            <small class="alert alert-danger" role="alert">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="mb-1">
                                        <label class="form-label" for="account_code">كود الحساب:</label>
                                        {!! Form::text('account_code','', ['placeholder'=>'كود الحساب', 'id'=>'account_code','class'=>'form-control']) !!}
                                        @error('account_code')
                                            <small class="alert alert-danger px-1" role="alert">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                @if (isset($_GET['mainAcc_id']))
                                    <?php $the_main_account = App\Models\AccountTree::find($_GET['mainAcc_id']); ?>
                                    <div class="col-md-3 mb-1">
                                        <label class="form-label" for="select2-ajax">الحساب الرئيسى:</label>
                                        <div class="mb-1">
                                            <select class="select2-data-ajax form-select" name="mainAcc_id" id="select2-ajax" readonly>
                                                @if ($the_main_account != '')
                                                    <option value="{{$the_main_account->id}}" selected="selected">
                                                        {{$the_main_account->account_name}}
                                                    </option>
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                @else
                                    <div class="col-md-3 mb-1">
                                        <label class="form-label" for="select2-ajax">الحساب الرئيسى:</label>
                                        <div class="mb-1">
                                            <select class="select2-data-ajax form-select" name="mainAcc_id" id="select2-ajax"></select>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-md-2">
                                    <div class="mb-1">
                                        <label class="form-label" for="main_acc_status">رئيسي / فرعي</label>
                                        <div class="form-line @if($errors->has('main_acc_status')) error @endif">
                                            <select name="main_acc_status" class="form-control selectpicker">
                                                <option value="0">فرعي</option>
                                                <option value="1">رئيسي</option>
                                            </select>
                                        </div>
                                        @if ($errors->has('main_acc_status'))
                                            <label id="main_acc_status-error" class="error" for="main_acc_status">{{ $errors->first('main_acc_status') }}</label>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="mb-1">
                                        <label class="form-label" for="accountType">طبيعة الحساب</label>
                                        <select class="form-control selectpicker" id="accountType" name="accountType" value="{{ old('accountType') }}">
                                            <option value="">أختر</option>
                                            <option {{ old('accountType') == 'Debit' ? "selected" : "" }} value="Debit">مدين</option>
                                            <option {{ old('accountType') == 'Credit' ? "selected" : "" }} value="Credit">دائن</option>
                                        </select>
                                        @if ($errors->has('accountType'))
                                            <strong class="alert alert-danger" role="alert">{{ $errors->first('accountType') }}</strong>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="mb-1">
                                        <label class="form-label" for="level">مستوى الحساب</label>
                                        {!! Form::select('level',[
                                            '1' => '1',
                                            '2' => '2',
                                            '3' => '3',
                                            '4' => '4',
                                            '5' => '5',
                                        ],'', ['id'=>'level','class'=>'selectpicker']) !!}
                                        @if ($errors->has('level'))
                                            <strong class="alert alert-danger" role="alert">{{ $errors->first('level') }}</strong>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12"></div>


                                <div class="divider">
                                    <div class="divider-text">إعدادات قائمة الدخل / الميزانية</div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-1">
                                        <label class="form-label" for="income_general_statment">قائمة الدخل / الميزانية العمومية</label>
                                        {!! Form::select('income_general_statment',[
                                            'income' => 'قائمة دخل',
                                            'general' => 'ميزانية عمومية',
                                            'none' => 'لا يظهر في أي منهما'
                                        ],'', ['id'=>'income_general_statment','class'=>'selectpicker']) !!}
                                        @if ($errors->has('income_general_statment'))
                                            <strong class="alert alert-danger" role="alert">{{ $errors->first('income_general_statment') }}</strong>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-1">
                                        <label class="form-label" for="income_general_statment_order">الترتيب</label>
                                        {!! Form::number('income_general_statment_order','', ['placeholder'=>'اكتب ترتيب الحساب', 'id'=>'income_general_statment_order','class'=>'form-control']) !!}
                                        @error('income_general_statment_order')
                                            <small class="alert alert-danger px-1" role="alert">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>


                                {{-- <div class="divider">
                                    <div class="divider-text">إعدادات الميزانية العمومية</div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-1">
                                        <label class="form-label" for="general_statment_status">إضافة إلى الميزانية العمومية</label>
                                        {!! Form::select('general_statment_status',yesNoSelectOptions(),'', ['id'=>'general_statment_status','class'=>'selectpicker']) !!}
                                        @if ($errors->has('general_statment_status'))
                                            <strong class="alert alert-danger" role="alert">{{ $errors->first('general_statment_status') }}</strong>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-1">
                                        <label class="form-label" for="general_statment_equation">حالة الجمع / الطرح</label>
                                        {!! Form::select('general_statment_equation',plusMinusSelectOptions(),'', ['id'=>'general_statment_equation','class'=>'selectpicker']) !!}
                                        @if ($errors->has('general_statment_equation'))
                                            <strong class="alert alert-danger" role="alert">{{ $errors->first('general_statment_equation') }}</strong>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-1">
                                        <label class="form-label" for="general_statment_order">الترتيب في الميزانية العمومية</label>
                                        {!! Form::number('general_statment_order','', ['placeholder'=>'كود الحساب', 'id'=>'general_statment_order','class'=>'form-control']) !!}
                                        @error('general_statment_order')
                                            <small class="alert alert-danger px-1" role="alert">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div> --}}

                                <div class="col-12"></div>
                                <div class="col-md-1 mt-2">
                                    <button type="submit" class="btn btn-primary mb-1 mb-sm-0 me-0 me-sm-1">حفظ</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
@stop
