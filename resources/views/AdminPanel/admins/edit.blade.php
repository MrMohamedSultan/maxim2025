@extends('AdminPanel.layouts.master')

@section('content')
    <div class="row">
        <div class="col-12">
            <!-- profile -->
            <div class="card">
                <div class="card-body py-2 my-25">
                    {{Form::open(['files'=>'true','class'=>'validate-form'])}}
                        <input autocomplete="false" name="hidden" type="text" style="display:none;">

                        <div class="divider">
                            <div class="divider-text">{{trans('common.MainProfileData')}}</div>
                        </div>
                        <div class="row pt-3">
                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="name">{{trans('common.name')}}</label>
                                {{Form::text('name',$user->name,['id'=>'name','class'=>'form-control','required'])}}
                                @if($errors->has('name'))
                                    <span class="text-danger" role="alert">
                                        <b>{{ $errors->first('name') }}</b>
                                    </span>
                                @endif
                            </div>
                            <?php /*
                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="title">{{trans('common.job')}}</label>
                                {{Form::select('title',jobTitles(),$user->title,['id'=>'title','class'=>'form-select','required'])}}
                            </div>
                            */ ?>
                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="leader">{{trans('common.TeamWork')}}</label>
                                {{Form::select('leader',[
                                                        ''=>'عضو فريق عمل',
                                                        '1' => 'قائد فريق عمل'
                                                        ],$user->leader,['id'=>'leader','class'=>'form-select'])}}
                            </div>
                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="leader_id">قائد فريق العمل</label>
                                {{Form::select('leader_id',[''=>'بدون قائد'] + leadersList(),$user->leader_id,['id'=>'leader_id','class'=>'form-select'])}}
                            </div>
                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="another_phone">{{trans('common.phone')}}</label>
                                {{Form::text('another_phone',$user->another_phone,['id'=>'another_phone','class'=>'form-control'])}}
                                @if($errors->has('another_phone'))
                                    <span class="text-danger" role="alert">
                                        <b>{{ $errors->first('another_phone') }}</b>
                                    </span>
                                @endif
                            </div>
                            <div class="col-12 col-sm-12 mb-1">
                                <label class="form-label" for="address">{{trans('common.address')}}</label>
                                {{Form::text('address',$user->address,['id'=>'address','class'=>'form-control'])}}
                            </div>


                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="jobs">{{trans('common.jobs')}}</label>
                                {{Form::select(
                                'jobs',
                                [''=>$user->jobs]+$jobs,
                                $user->jobs,
                                ['id'=>'jobs',
                                'class'=>'selectpicker',
                                'data-live-search'=>'true'
                                ])}}
                            </div>

                            {{-- <div class="col-12 col-sm-2 mb-1">
                                <label class="form-label" for="jobs">{{trans('common.branches')}}</label>
                                {{Form::select(
                                'branches',
                                [''=>'']+$branches,
                                $user->branches,
                                ['id'=>'branches',
                                'class'=>'form-select selectpicker',
                                'data-live-search'=>'true'
                                ])}}
                            </div> --}}

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="sections">{{trans('common.sections')}}</label>
                                {{Form::select(
                                'sections',
                                [''=>'']+$sections,
                                $user->sections,
                                ['id'=>'sections',
                                'class'=>'selectpicker',
                                'data-live-search'=>'true'
                                ])}}
                            </div>

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="identity">{{trans('common.identity')}}</label>
                                {{Form::text('identity',$user->identity,['id'=>'identity','class'=>'form-control'])}}
                                @if($errors->has('identity'))
                                <span class="text-danger" role="alert">
                                    <b>{{ $errors->first('identity') }}</b>
                                </span>
                                @endif
                            </div>


                        </div>

                        <div class="divider">
                            <div class="divider-text">{{trans('common.loginData')}}</div>
                        </div>

                        <div class="row pt-3">
                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="username">{{trans('common.username')}}</label>
                                {{Form::text('username',$user->username,['id'=>'username','class'=>'form-control'])}}
                            </div>
                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="email">{{trans('common.email')}}</label>
                                {{Form::email('email',$user->email,['id'=>'email','class'=>'form-control'])}}
                                @if($errors->has('email'))
                                    <span class="text-danger" role="alert">
                                        <b>{{ $errors->first('email') }}</b>
                                    </span>
                                @endif
                            </div>


                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="phone">{{trans('common.personalPhone')}}</label>
                                {{Form::text('phone',$user->phone,['id'=>'phone','class'=>'form-control'])}}
                                @if($errors->has('phone'))
                                    <span class="text-danger" role="alert">
                                        <b>{{ $errors->first('phone') }}</b>
                                    </span>
                                @endif
                            </div>



                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="phone">{{trans('common.password')}}</label>
                                {{Form::password('password',['id'=>'phone','class'=>'form-control','autoComplete'=>'new-password'])}}
                            </div>

                            <div class="col-12 col-sm-3 mb-1">
                                <label class="form-label" for="role">{{trans('common.role')}}</label>
                                {{Form::select('role',getRolesList(session()->get('Lang'),'id','admin'),$user->role,['id'=>'role','class'=>'selectpicker','data-live-search'=>'true'])}}
                            </div>


                            <div class="divider">
                                <div class="divider-text">{{trans('common.employmentDetails')}}</div>
                            </div>

                            <div class="row pt-3">
                                <div class="col-12 col-sm-2 mb-1">
                                    <label class="form-label" for="sallary">{{trans('common.sallary')}}</label>
                                    {{Form::number('sallary',$user->sallary,['id'=>'sallary','class'=>'form-control','required'])}}
                                </div>
                                <div class="col-12 col-sm-2 mb-1">
                                    <label class="form-label" for="commission">{{trans('common.commission')}}</label>
                                    {{Form::number('commission',$user->commission,['id'=>'commission','class'=>'form-control','step'=>'.01','required'])}}
                                </div>
                                <div class="col-12 col-sm-2 mb-1">
                                    <label class="form-label" for="branch_id">{{trans('common.branch')}}</label>
                                    {{Form::select('branch_id',branchesList(),$user->branch_id,['id'=>'branch_id','class'=>'form-select','required'])}}
                                </div>
                                <div class="col-12 col-sm-3 mb-1">
                                    <label class="form-label" for="employment_date">{{trans('common.employmentDate')}}</label>
                                    {{Form::date('employment_date',$user->employment_date,['id'=>'employment_date','class'=>'form-control','required'])}}
                                </div>
                                <div class="col-12 col-sm-3 mb-1">
                                    <label class="form-label" for="unemployment_date">تاريخ إنهاء الخدمة</label>
                                    {{Form::date('unemployment_date',$user->unemployment_date,['id'=>'unemployment_date','class'=>'form-control'])}}
                                </div>
                                <div class="col-12 col-sm-2 mb-1">
                                    <label class="form-label" for="zk_id">{{trans('common.zk_id')}}</label>
                                    {{Form::number('zk_id',$user->zk_id,['id'=>'zk_id','class'=>'form-control','required'])}}
                                </div>
                                <div class="col-12 col-sm-2 mb-1">
                                    <label class="form-label" for="WorkFrom">{{trans('common.WorkFrom')}}</label>
                                    {{Form::time('WorkFrom',$user->WorkFrom,['id'=>'WorkFrom','class'=>'form-control','required'])}}
                                </div>
                                <div class="col-12 col-sm-2 mb-1">
                                    <label class="form-label" for="WorkTo">{{trans('common.WorkTo')}}</label>
                                    {{Form::time('WorkTo',$user->WorkTo,['id'=>'WorkTo','class'=>'form-control','required'])}}
                                </div>
                                <div class="col-12 col-md-3">
                                    <label class="form-label" for="countLateAttendance">{{trans('common.countLateAttendance')}}</label>
                                    <div class="form-check form-check-success form-switch">
                                        {{Form::checkbox('countLateAttendance','1',$user->countLateAttendance == 1 ? true : false,['id'=>'countLateAttendance', 'class'=>'form-check-input'])}}
                                        <label class="form-check-label" for="countLateAttendance"></label>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <label class="form-label" for="countOverTime">{{trans('common.countOverTime')}}</label>
                                    <div class="form-check form-check-success form-switch">
                                        {{Form::checkbox('countOverTime','1',$user->countOverTime == 1 ? true : false,['id'=>'countOverTime', 'class'=>'form-check-input'])}}
                                        <label class="form-check-label" for="countOverTime"></label>
                                    </div>
                                </div>
                            </div>

                            <div class="divider">
                                <div class="divider-text">بيانات التارجت </div>
                            </div>

                            <div class="row pt-3 pb-3">

                                <div class="col-12 col-sm-3 mb-1">
                                    <label class="form-label" for="target_monthly"> التارجت المطلوب</label>
                                    {{Form::number ('target_monthly',$user->target_monthly,['id'=>'target_monthly','class'=>'form-control','step'=>'.01'])}}
                                </div>
                                <div class="col-12 col-sm-3 mb-1">
                                    <label class="form-label" for="target_yearly"> التارجت المطلوب سنوياً</label>
                                    {{Form::number ('target_yearly',$user->target_yearly,['id'=>'target_yearly','class'=>'form-control','step'=>'.01'])}}
                                </div>

                                <div class="col-12 col-sm-3 mb-1">
                                    <label class="form-label" for="less_target"> اقل من التارجت %</label>
                                    {{Form::number ('less_target',$user->less_target,['id'=>'less_target','class'=>'form-control','step'=>'.01'])}}
                                </div>

                                <div class="col-12 col-sm-3 mb-1">
                                    <label class="form-label" for="equal_target"> يساوي التارجت %</label>
                                    {{Form::number ('equal_target',$user->equal_target,['id'=>'equal_target','class'=>'form-control','step'=>'.01'])}}
                                </div>

                                <div class="col-12 col-sm-3 mb-1">
                                    <label class="form-label" for="more_target_10">اكبر من التارجت =10%</label>
                                    {{Form::number ('more_target_10',$user->more_target_10,['id'=>'more_target_10','class'=>'form-control','step'=>'.01'])}}
                                </div>


                                <div class="col-12 col-sm-3 mb-1">
                                    <label class="form-label" for="more_target_20">اكبر من التارجت =20%</label>
                                    {{Form::number ('more_target_20',$user->more_target_20,['id'=>'more_target_20','class'=>'form-control','step'=>'.01'])}}
                                </div>


                                <div class="col-12 col-sm-3 mb-1">
                                    <label class="form-label" for="more_target_30">اكبر من التارجت =30%</label>
                                    {{Form::number ('more_target_30',$user->more_target_30,['id'=>'more_target_30','class'=>'form-control','step'=>'.01'])}}
                                </div>



                                <div class="col-12 col-sm-3 mb-1">
                                    <label class="form-label" for="more_target_40">اكبر من التارجت =40%</label>
                                    {{Form::number ('more_target_40',$user->more_target_40,['id'=>'more_target_40','class'=>'form-control','step'=>'.01'])}}
                                </div>


                                <div class="col-12 col-sm-3 mb-1">
                                    <label class="form-label" for="more_target_50">اكبر من التارجت =50%</label>
                                    {{Form::number ('more_target_50',$user->more_target_50,['id'=>'more_target_50','class'=>'form-control','step'=>'.01'])}}
                                </div>

                            </div>



                            <div class="divider">
                                <div class="divider-text">بيانات مدير الفرع </div>
                            </div>

                            <div class="row pt-3 pb-3">

                                <div class="col-12 col-sm-3 mb-1">
                                    <label class="form-label" for="target_branch_monthly"> التارجت المطلوب</label>
                                    {{Form::number ('target_branch_monthly',$user->target_branch_monthly,['id'=>'target_branch_monthly','class'=>'form-control','step'=>'.01'])}}
                                </div>
                                <div class="col-12 col-sm-3 mb-1">
                                    <label class="form-label" for="target_branch_yearly"> التارجت المطلوب سنوياً</label>
                                    {{Form::number ('target_branch_yearly',$user->target_branch_yearly,['id'=>'target_branch_yearly','class'=>'form-control','step'=>'.01'])}}
                                </div>
                                <div class="col-12 col-sm-2 mb-1">
                                    <label class="form-label" for="target_branch_80_85"> من 80% حتي اقل من 85%</label>
                                    {{Form::number('target_branch_80_85',$user->target_branch_80_85,['id'=>'target_branch_80_85','class'=>'form-control','step'=>'.01'])}}
                                </div>

                                <div class="col-12 col-sm-2 mb-1">
                                    <label class="form-label" for="target_branch_85_90"> من 85% حتي اقل من 90%</label>
                                    {{Form::number('target_branch_85_90',$user->target_branch_85_90,['id'=>'target_branch_85_90','class'=>'form-control','step'=>'.01'])}}
                                </div>

                                <div class="col-12 col-sm-2 mb-1">
                                    <label class="form-label" for="target_branch_90_95">من 90% حتي اقل من 95%</label>
                                    {{Form::number('target_branch_90_95',$user->target_branch_90_95,['id'=>'target_branch_90_95','class'=>'form-control','step'=>'.01'])}}
                                </div>


                                <div class="col-12 col-sm-2 mb-1">
                                    <label class="form-label" for="target_branch_95_100">من 95% حتي اقل من 100%</label>
                                    {{Form::number('target_branch_95_100',$user->target_branch_95_100,['id'=>'target_branch_95_100','class'=>'form-control','step'=>'.01'])}}
                                </div>


                                <div class="col-12 col-sm-2 mb-1">
                                    <label class="form-label" for="target_branch_100"> 100% </label>
                                    {{Form::number('target_branch_100',$user->target_branch_100,['id'=>'target_branch_100','class'=>'form-control','step'=>'.01'])}}
                                </div>


                            </div>



                            <div class="divider">
                                <div class="divider-text">بيانات مدير مبيعات الفروع </div>
                            </div>

                            <div class="row pt-3 pb-3">

                                <div class="col-12 col-sm-3 mb-1">
                                    <label class="form-label" for="target_all_sales_monthly"> التارجت المطلوب</label>
                                    {{Form::number ('target_all_sales_monthly',$user->target_all_sales_monthly,['id'=>'target_all_sales_monthly','class'=>'form-control','step'=>'.01'])}}
                                </div>
                                <div class="col-12 col-sm-3 mb-1">
                                    <label class="form-label" for="target_all_sales_yearly"> التارجت المطلوب سنوياً</label>
                                    {{Form::number ('target_all_sales_yearly',$user->target_all_sales_yearly,['id'=>'target_all_sales_yearly','class'=>'form-control','step'=>'.01'])}}
                                </div>
                                <div class="col-12 col-sm-2 mb-1">
                                    <label class="form-label" for="target_80_85"> من 80% حتي اقل من 85%</label>
                                    {{Form::number('target_80_85',$user->target_80_85,['id'=>'target_80_85','class'=>'form-control','step'=>'.01'])}}
                                </div>

                                <div class="col-12 col-sm-2 mb-1">
                                    <label class="form-label" for="target_85_90"> من 85% حتي اقل من 90%</label>
                                    {{Form::number('target_85_90',$user->target_85_90,['id'=>'target_85_90','class'=>'form-control','step'=>'.01'])}}
                                </div>

                                <div class="col-12 col-sm-2 mb-1">
                                    <label class="form-label" for="target_90_95">من 90% حتي اقل من 95%</label>
                                    {{Form::number('target_90_95',$user->target_90_95,['id'=>'target_90_95','class'=>'form-control','step'=>'.01'])}}
                                </div>


                                <div class="col-12 col-sm-2 mb-1">
                                    <label class="form-label" for="target_95_100">من 95% حتي اقل من 100%</label>
                                    {{Form::number('target_95_100',$user->target_95_100,['id'=>'target_95_100','class'=>'form-control','step'=>'.01'])}}
                                </div>


                                <div class="col-12 col-sm-2 mb-1">
                                    <label class="form-label" for="target_100"> 100% </label>
                                    {{Form::number('target_100',$user->target_100,['id'=>'target_100','class'=>'form-control','step'=>'.01'])}}
                                </div>


                            </div>

                            <div class="divider">
                                <div class="divider-text">{{trans('common.files')}}</div>
                            </div>

                            <div class="row d-flex justify-content-center">
                                <div class="col-md-3 text-center">
                                    <label class="form-label" for="profile_photo">{{trans('common.profilePhoto')}}</label>
                                    <span class="avatar mb-2">
                                        <img class="round" src="{{$user->photoLink()}}" alt="avatar" height="150" width="150">
                                    </span>
                                    <div class="file-loading">
                                        <input class="files" name="profile_photo" type="file">
                                    </div>
                                </div>
                                <div class="col-md-3 text-center">
                                    <label class="form-label" for="identity">{{trans('common.identity')}}</label>
                                    <span class="avatar mb-2">
                                        <img class="round" src="{{$user->identityLink()}}" alt="avatar" height="150" width="150">
                                    </span>
                                    <div class="file-loading">
                                        <input class="files" name="identity" type="file">
                                    </div>
                                </div>
                                <div class="col-md-12 text-center mt-2">
                                    <label class="form-label" for="files">{{trans('common.files')}}</label>
                                    @if($user->files != '')
                                        <div class="row mb-2">
                                            {!!$user->filesHtml()!!}
                                        </div>
                                    @endif
                                    <div class="file-loading">
                                        <input class="files" name="attachments[]" type="file" multiple>
                                    </div>
                                </div>
                            </div>

                            <!-- form -->
                            <div class="row pt-3">

                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary mt-1 me-1">{{trans('common.Save changes')}}</button>
                                </div>
                            </div>
                            <!--/ form -->
                    {{Form::close()}}
                </div>
            </div>
        </div>
    </div>
@stop
