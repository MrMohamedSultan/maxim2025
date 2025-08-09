@extends('AdminPanel.layouts.master')
@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('accountTrees.update', $accountTree->id) }}" method="POST" class="form-validate">
                @method('PUT')
                @csrf
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-1">
                            <label class="form-label" for="account_name">إسم الحساب:</label>
                            <input type="text" class="form-control" placeholder="إسم الحساب" value="{{ $accountTree->account_name }}"  name="account_name" id="account_name" />
                            @error('account_name')
                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-1">
                            <label class="form-label" for="account_code">كود الحساب:</label>
                            <input type="text" class="form-control" placeholder="كود الحساب" value="{{ $accountTree->account_code }}"  name="account_code" id="account_code" />
                            @error('account_code')
                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-3 mb-1">
                        <label class="form-label" for="select2-ajax">الحساب الرئيسى:</label>
                        <div class="mb-1">
                            <select class="select2-data-ajax form-select" name="mainAcc_id" id="select2-ajax">
                                @if ($accountTree->mainAcc_id != '')
                                    <?php $the_main_account = App\Models\AccountTree::find($accountTree->mainAcc_id); ?>
                                    @if ($the_main_account != '')
                                        <option value="{{$accountTree->mainAcc_id}}" selected="selected">
                                            {{$the_main_account->account_name}}
                                        </option>
                                    @endif
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-1">
                            <label class="form-label" for="main_acc_status">رئيسي / فرعي</label>
                            <div class="form-line @if($errors->has('main_acc_status')) error @endif">
                                {!! Form::select('main_acc_status',[
                                    '0' => 'فرعي',
                                    '1' => 'رئيسي'
                                ], $accountTree->main_acc_status, ['class'=>'form-control selectpicker']) !!}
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
                                <option {{ $accountTree->accountType == 'Debit' ? "selected" : "" }} value="Debit">مدين</option>
                                <option {{ $accountTree->accountType == 'Credit' ? "selected" : "" }} value="Credit">دائن</option>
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
                            ],$accountTree->level, ['id'=>'level','class'=>'selectpicker']) !!}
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
                            ],$accountTree->income_general_statment, ['id'=>'income_general_statment','class'=>'selectpicker']) !!}
                            @if ($errors->has('income_general_statment'))
                                <strong class="alert alert-danger" role="alert">{{ $errors->first('income_general_statment') }}</strong>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-1">
                            <label class="form-label" for="income_general_statment_order">الترتيب</label>
                            {!! Form::number('income_general_statment_order',$accountTree->income_general_statment_order, ['placeholder'=>'اكتب ترتيب الحساب', 'id'=>'income_general_statment_order','class'=>'form-control']) !!}
                            @error('income_general_statment_order')
                                <small class="alert alert-danger px-1" role="alert">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-2 mt-2">
                        <button type="submit" class="btn btn-primary mb-1 mb-sm-0 me-0 me-sm-1">حفظ</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@stop
