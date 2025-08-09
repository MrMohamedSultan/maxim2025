@extends('AdminPanel.layouts.master')
@section('content')
<?php
    $parameters = '?';
    $month = date('m');
    $year = date('Y');
    $branch = 'all';
    if (isset($_GET['month'])) {
        if ($_GET['month'] != '') {
            $month = $_GET['month'];
            $parameters .= 'month='.$month;
        }
    }
    if (isset($_GET['year'])) {
        if ($_GET['year'] != '') {
            $year = $_GET['year'];
            $parameters .= '&year='.$year;
        }
    }
    if (isset($_GET['branch_id'])) {
        if ($_GET['branch_id'] != '') {
            $branch = $_GET['branch_id'];
        }
    }

    $totalSalaries = salariesStats($branch, $month, $year);
?>


    <section id="statistics-card">
        <div class="divider">
            <div class="divider-text">{{trans('common.totals')}}</div>
        </div>
        <!-- Stats Vertical Card -->
        <div class="row justify-content-center">
            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <h2 class="fw-bolder">{{number_format(round($totalSalaries['basic']))}}</h2>
                        <p class="card-text">{{trans('common.sallary')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <h2 class="fw-bolder">{{number_format(round($totalSalaries['plus']))}}</h2>
                        <p class="card-text">{{trans('common.addons')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <h2 class="fw-bolder">{{number_format(round($totalSalaries['minus']))}}</h2>
                        <p class="card-text">{{trans('common.deductions')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <h2 class="fw-bolder">{{number_format(round($totalSalaries['delivered']))}}</h2>
                        <p class="card-text">{{trans('common.receviedSalary')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <h2 class="fw-bolder">{{number_format(round($totalSalaries['net']))}}</h2>
                        <p class="card-text">{{trans('common.net')}}</p>
                    </div>
                </div>
            </div>
        </div>
        <!--/ Stats Vertical Card -->
    </section>

    {!! Form::open(['url'=>route('admin.payOutSalaryMass')]) !!}
        <div class="divider">
            <div class="divider-text">
                {{trans('common.salariesTable')}}
                <a href="javascript:;" data-bs-target="#paySalaries" data-bs-toggle="modal" class="btn btn-primary btn-sm">
                    صرف رواتب المحدد
                </a>

                <div class="modal fade text-md-start" id="paySalaries" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-centered modal-edit-user">
                        <div class="modal-content">
                            <div class="modal-header bg-transparent">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body pb-5 px-sm-5 pt-50">
                                {!! Form::hidden('forMonth', $month) !!}
                                {!! Form::hidden('forYear', $year) !!}
                                    <div class="pt-1 pr-1 pl-1">
                                        <label for="Date" class="text-white"> تاريخ الدفع:</label>
                                        {!! Form::date('Date', date('Y-m-d'), ['class'=>'form-control']) !!}
                                    </div>
                                    <div class="pt-1 pr-1 pl-1">
                                        <label for="paymentMethod" class="text-white"> الخزينة:</label>
                                        {{Form::select('paymentMethod',[
                                                                            '' => 'اختر طريقة الدفع',
                                                                        ] + safeTypes(),'',['class'=>'form-control','id'=>'paymentMethod','required'])}}
                                        @if($errors->has('paymentMethod'))
                                            <span class="text-danger" role="alert">
                                                <b>{{ $errors->first('paymentMethod') }}</b>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="pt-1 pr-1 pl-1" id="safe_id_div">
                                        <label for="safeID" class="text-white" id="safe_id_label"> اختر الحساب / الخزينة:</label>
                                        {{ Form::select('safeID',[
                                                                '' => 'اختر من القائمة'
                                                                ],'',['class'=>'form-control','id'=>'safe_id_select','required']) }}
                                        @if($errors->has('safeID'))
                                            <span class="text-danger" role="alert">
                                                <b>{{ $errors->first('safeID') }}</b>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="col-12 text-center mt-2 pt-50">
                                        <button type="submit" class="btn btn-primary me-1">دفع</button>
                                        <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal" aria-label="Close">
                                            {{trans('common.Cancel')}}
                                        </button>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Bordered table start -->
        <div class="row" id="table-bordered">
            <div class="col-12">
                <div class="card">

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="selectAll" />
                                            <label class="form-check-label" for="selectAll"> {{trans('common.name')}} </label>
                                        </div>
                                    </th>
                                    <th class="text-center">{{trans('common.sallary')}}</th>
                                    <th class="text-center">{{trans('common.addons')}}</th>
                                    <th class="text-center">{{trans('common.deductions')}}</th>
                                    <th class="text-center">{{trans('common.receviedSalary')}}</th>
                                    <th class="text-center">{{trans('common.alternative')}}</th>
                                    <th class="text-center">{{trans('common.net')}}</th>
                                    <th class="text-center">{{trans('common.actions')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $total_basic = $total_plus = $total_minus = $total_delivered = $total_net = 0;
                                ?>
                                @forelse($users as $user)
                                    <tr id="row_{{$user->id}}">
                                        <td>
                                            <div class="form-check me-3 me-lg-1">
                                                <input class="form-check-input" type="checkbox" id="user{{$user['id']}}" name="users[]" value="{{$user['id']}}" />
                                                <label class="form-check-label" for="user{{$user['id']}}">
                                                    {{$user['name']}}
                                                </label>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            {{$user->monthSalary($month,$year)['basic']}}
                                            <?php $total_basic += $user->monthSalary($month,$year)['basic']; ?>
                                        </td>
                                        <td class="text-center">
                                            {{$user->monthSalary($month,$year)['plus']}}
                                            <?php $total_plus += $user->monthSalary($month,$year)['plus']; ?>
                                        </td>
                                        <td class="text-center">
                                            {{$user->monthSalary($month,$year)['minus']}}
                                            <?php $total_minus += $user->monthSalary($month,$year)['minus']; ?>
                                        </td>

                                        <td class="text-center">
                                            {{$user->monthSalary($month,$year)['delivered']}}
                                            <?php $total_delivered += $user->monthSalary($month,$year)['delivered']; ?>
                                        </td>
                                        <td></td>
                                        <td class="text-center">
                                            {{$user->monthSalary($month,$year)['net']}}
                                            <?php $total_net += $user->monthSalary($month,$year)['net']; ?>
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <button type="button" class="btn btn-icon dropdown-toggle hide-arrow btn-danger" data-bs-toggle="dropdown">
                                                <i data-feather="more-vertical"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a href="javascript:;" data-bs-target="#vacationPermission{{$user->id}}" data-bs-toggle="modal" class="dropdown-item">
                                                    <span>{{trans('common.vacationPermission')}}</span>
                                                </a>
                                                <a href="javascript:;" data-bs-target="#attendancePermission{{$user->id}}" data-bs-toggle="modal" class="dropdown-item">
                                                    <span>{{trans('common.attendancePermission')}}</span>
                                                </a>

                                                <a href="javascript:;" data-bs-target="#alternative{{$user->id}}" data-bs-toggle="modal" class="dropdown-item">
                                                    <span>{{trans('common.alternative')}}</span>
                                                </a>
                                            </div>

                                            <a href="{{route('admin.EmployeeSalary',$user->id)}}{{$parameters}}" class="btn btn-icon btn-info" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="{{trans('common.view')}}">
                                                <i data-feather='eye'></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="p-3 text-center ">
                                            <h2>{{trans('common.nothingToView')}}</h2>
                                        </td>
                                    </tr>
                                @endforelse
                                <tr class="bg-dark text-light text-center">
                                    <td>الإجماليات</td>
                                    <td>{{$total_basic}}</td>
                                    <td>{{$total_plus}}</td>
                                    <td>{{$total_minus}}</td>
                                    <td>{{$total_delivered}}</td>
                                    <td></td>
                                    <td>{{$total_net}}</td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    {!!Form::close()!!}
    <!-- Bordered table end -->
    @foreach($users as $user)
        @if(userCan('attendance_vacation_create'))
            @include('AdminPanel.hr.salaries.CreateVacation',['user'=>$user])
        @endif
        @if(userCan('attendance_permission_create'))
            @include('AdminPanel.hr.salaries.CreatePermission',['user'=>$user])
        @endif
        @if(userCan('attendance_permission_create'))
            @include('AdminPanel.hr.salaries.CreateAlternatives',['user'=>$user])
        @endif
    @endforeach
@stop

@section('scripts')
<script src="{{asset('AdminAssets/app-assets/js/scripts/pages/modal-add-role.js')}}"></script>
@stop
@section('page_buttons')
    @if(userCan('employees_account_add_deduction'))
        @include('AdminPanel.hr.salaries.CreateDeduction')
    @endif
    <a href="javascript:;" data-bs-target="#searchSalaries" data-bs-toggle="modal" class="btn btn-primary btn-sm">
        {{trans('common.search')}}
    </a>

    <div class="modal fade text-md-start" id="searchSalaries" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-edit-user">
            <div class="modal-content">
                <div class="modal-header bg-transparent">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-5 px-sm-5 pt-50">
                    {{Form::open(['id'=>'createRoleForm', 'class'=>'row gy-1 pt-75', 'method'=>'GET'])}}
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="month">{{trans('common.month')}}</label>
                            {{Form::select('month',monthArray(session()->get('Lang')),isset($_GET['month']) ? $_GET['month'] : date('m'),['id'=>'month', 'class'=>'form-select'])}}
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="year">{{trans('common.year')}}</label>
                            {{Form::select('year',yearArray(),isset($_GET['year']) ? $_GET['year'] : date('Y'),['id'=>'year', 'class'=>'form-select'])}}
                        </div>
                        <?php /*
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="status">{{trans('common.status')}}</label>
                            {{Form::select('status',['all'=>'الجميع'] + employeeStatusArray('ar'),isset($_GET['status']) ? $_GET['status'] : date('Y'),['id'=>'status', 'class'=>'form-select'])}}
                        </div>
                        */ ?>
                        @if(userCan('employees_account_view'))
                            <div class="col-12 col-md-3">
                                <label class="form-label" for="branch_id">{{trans('common.branch')}}</label>
                                <?php $branchesList = App\Models\Branches::orderBy('name','asc')->pluck('name','id')->all(); ?>
                                {{Form::select('branch_id',['all'=>'الجميع'] + $branchesList,isset($_GET['branch_id']) ? $_GET['branch_id'] : '',['id'=>'branch_id', 'class'=>'form-select'])}}
                            </div>
                        @endif
                        <div class="col-12 text-center mt-2 pt-50">
                            <button type="submit" class="btn btn-primary me-1">{{trans('common.search')}}</button>
                            <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal" aria-label="Close">
                                {{trans('common.Cancel')}}
                            </button>
                        </div>
                    {{Form::close()}}
                </div>
            </div>
        </div>
    </div>
@stop

