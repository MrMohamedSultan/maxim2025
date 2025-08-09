@extends('AdminPanel.layouts.master')
@section('content')

    <!--/ Line Chart -->
    <div class="col-lg-12 col-12">
        <div class="card card-statistics">
            <div class="card-body statistics-body">
                <div class="row justify-content-center">
                    <div class="col-md-2 col-sm-6 col-12 mb-2 mb-md-0">
                        <div class="d-flex flex-row">
                            <div class="avatar bg-light-primary me-1">
                                <div class="avatar-content">
                                    <i data-feather="user" class="avatar-icon"></i>
                                </div>
                            </div>
                            <div class="my-auto">
                                <h4 class="fw-bolder mb-0">
                                    <a href="{{route('admin.possibleClients',['time'=>'today'])}}">
                                        {{homeStates()['todayClients']}}
                                    </a>
                                </h4>
                                <p class="card-text font-small-3 mb-0">عملاء اليوم</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6 col-12 mb-2 mb-md-0">
                        <div class="d-flex flex-row">
                            <div class="avatar bg-light-primary me-1">
                                <div class="avatar-content">
                                    <i data-feather="user" class="avatar-icon"></i>
                                </div>
                            </div>
                            <div class="my-auto">
                                <h4 class="fw-bolder mb-0">{{homeStates()['monthClients']}}</h4>
                                <p class="card-text font-small-3 mb-0">{{trans('common.newClients')}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6 col-12 mb-2 mb-md-0">
                        <div class="d-flex flex-row">
                            <div class="avatar bg-light-warning me-1">
                                <div class="avatar-content">
                                    <i data-feather="user" class="avatar-icon"></i>
                                </div>
                            </div>
                            <div class="my-auto">
                                <h4 class="fw-bolder mb-0">{{homeStates()['monthDisqualifiedClients']}}</h4>
                                <p class="card-text font-small-3 mb-0">غير مؤهل</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6 col-12 mb-2 mb-md-0">
                        <div class="d-flex flex-row">
                            <div class="avatar bg-light-danger me-1">
                                <div class="avatar-content">
                                    <i data-feather="user" class="avatar-icon"></i>
                                </div>
                            </div>
                            <div class="my-auto">
                                <h4 class="fw-bolder mb-0">{{homeStates()['monthLostClients']}}</h4>
                                <p class="card-text font-small-3 mb-0">تم خسارته</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6 col-12 mb-2 mb-md-0">
                        <div class="d-flex flex-row">
                            <div class="avatar bg-light-success me-1">
                                <div class="avatar-content">
                                    <i data-feather="user" class="avatar-icon"></i>
                                </div>
                            </div>
                            <div class="my-auto">
                                <h4 class="fw-bolder mb-0">{{homeStates()['monthCurrentClients']}}</h4>
                                <p class="card-text font-small-3 mb-0">عميل حالي</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{Form::open(['url'=>route('admin.noAgentClients.asignAgent'),'id'=>'assignClientsForm'])}}
        <!-- Bordered table start -->
        <div class="row" id="table-bordered">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">
                            {{$title}}
                            <br>
                            <small>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAll" />
                                    <label class="form-check-label" for="selectAll"> {{trans('common.Select All')}} </label>
                                </div>
                            </small>
                        </h4>
                        @if(userCan('clients_view') || userCan('clients_view_branch') || userCan('clients_view_team'))
                            <a href="javascript:;" data-bs-target="#transferClients" data-bs-toggle="modal" class="btn btn-primary btn-sm">
                                {{trans('common.transferClients')}}
                            </a>

                            <div class="modal fade text-md-start" id="transferClients" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-md modal-dialog-centered modal-edit-user">
                                    <div class="modal-content">
                                        <div class="modal-header bg-transparent">
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body pb-5 px-sm-5 pt-50">
                                            <div class="col-12 col-md-12">
                                                <label class="form-label" for="AgentID">{{trans('common.agent')}}</label>
                                                {{Form::select('AgentID',agentsListForSearch(getSettingValue('sales_agent_role_id')),isset($_GET['AgentID']) ? $_GET['AgentID'] : '',['id'=>'AgentID', 'class'=>'selectpicker','data-live-search'=>'true'])}}
                                            </div>
                                            <div class="col-12 text-center mt-2 pt-50">
                                                <button type="submit" class="btn btn-primary me-1">{{trans('common.Save Changes')}}</button>
                                                <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal" aria-label="Close">
                                                    {{trans('common.Cancel')}}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered mb-2">
                            <thead>
                                <tr>
                                    <th>
                                        {{trans('common.name')}}
                                    </th>
                                    <th>{{trans('common.contacts')}}</th>
                                    <th>{{trans('common.refferal')}}</th>
                                    <th width="20%">{{trans('common.lastContactDetails')}}</th>
                                    <th class="text-center">{{trans('common.actions')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($clients as $client)
                                <tr id="row_{{$client->id}}">
                                    <td>
                                        <div class="form-check me-3 me-lg-1">
                                            @if(userCan('clients_view') || userCan('clients_view_branch') || userCan('clients_view_team'))
                                                <input class="form-check-input" type="checkbox" id="client{{$client->id}}" name="clients[]" value="{{$client->id}}" />
                                            @endif
                                            <label class="form-check-label" for="client{{$client->id}}">
                                                {{$client->Name}}
                                            </label>
                                        </div>
                                    </td>
                                    <td class="text-wrap">
                                        @if($client->cellphone != '')
                                            <span class="btn btn-sm btn-primary mb-1">
                                                <b><i data-feather='phone'></i></b>
                                                <a href="call:{{$client->cellphone}}" class="text-white">
                                                    {{$client->cellphone ?? '-'}}
                                                </a>
                                            </span>
                                        @endif
                                        @if($client->whatsapp != '')
                                            <span class="btn btn-sm btn-danger">
                                                <b><i data-feather='message-square'></i></b>
                                                <a href="https://wa.me/{{$client->whatsapp}}" target="_blank" class="text-white">
                                                    {{$client->whatsapp ?? '-'}}
                                                </a>
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        {{$client->sourceText()}}
                                    </td>
                                    <td>
                                        @if($client->lastFollowUp() != '')
                                            {{$client->lastFollowUp()->contactingDateTime}}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-nowrap text-center">
                                        <a href="javascript:;" data-bs-target="#createFollowUp{{$client->id}}" data-bs-toggle="modal" class="btn btn-sm btn-primary mb-1">
                                            {{trans('common.CreateNewFollowUp')}}
                                        </a>
                                        <div class="col-12"></div>
                                        <a href="javascript:;" data-bs-target="#createContract" data-bs-toggle="modal" class="btn btn-sm btn-primary mb-1">
                                            {{trans('common.CreateNewContract')}}
                                        </a>
                                        <div class="col-12"></div>

                                        @if ($client->account != '')
                                            <a href="{{route('accountTrees.show',$client->account->id)}}" class="btn btn-icon btn-sm btn-warning" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="كشف الحساب">
                                                <i data-feather='list'></i>
                                            </a>
                                        @endif

                                        <a href="{{route('admin.followups',['client_id'=>$client->id])}}" class="btn btn-icon btn-sm btn-success" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="{{trans('common.followups')}}">
                                            <i data-feather='list'></i>
                                        </a>

                                        <a href="javascript:;" data-bs-target="#editclient{{$client->id}}" data-bs-toggle="modal" class="btn btn-icon btn-sm btn-info">
                                            <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="{{trans('common.edit')}}">
                                                <i data-feather='edit'></i>
                                            </span>
                                        </a>
                                        <?php $delete = route('admin.clients.delete',['id'=>$client->id]); ?>
                                        <button type="button" class="btn btn-icon btn-sm btn-danger" onclick="confirmDelete('{{$delete}}','{{$client->id}}')">
                                            <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="{{trans('common.edit')}}">
                                                <i data-feather='trash-2'></i>
                                            </span>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="p-3 text-center ">
                                            <h2>{{trans('common.nothingToView')}}</h2>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $clients->links('vendor.pagination.default') }}


                </div>
            </div>
        </div>
        <!-- Bordered table end -->
    {{Form::close()}}



    @foreach($clients as $client)
        @include('AdminPanel.clients.edit',['client'=>$client])
        @include('AdminPanel.clients.createFollowUp',['client'=>$client])
        @include('AdminPanel.contracts.create',['clientData'=>$client])
    @endforeach


@stop

@section('page_buttons')
    @if(userCan('clients_create_excel'))
        @include('AdminPanel.clients.createExcel')
    @endif
    @if(userCan('clients_create'))
        @include('AdminPanel.clients.create')
    @endif

    <a href="javascript:;" data-bs-target="#searchClients" data-bs-toggle="modal" class="btn btn-primary btn-sm">
        {{trans('common.search')}}
    </a>

    <div class="modal fade text-md-start" id="searchClients" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-edit-user">
            <div class="modal-content">
                <div class="modal-header bg-transparent">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-5 px-sm-5 pt-50">
                    {{Form::open(['id'=>'searchClientsForm', 'class'=>'row gy-1 pt-75', 'method'=>'GET'])}}
                        @if(userCan('clients_view'))
                            <div class="col-12 col-md-3">
                                <label class="form-label" for="branch_id">{{trans('common.branch')}}</label>
                                <?php $branchesList = App\Models\Branches::orderBy('name','asc')->pluck('name','id')->all(); ?>
                                {{Form::select('branch_id',['all'=>'الجميع'] + $branchesList,isset($_GET['branch_id']) ? $_GET['branch_id'] : '',['id'=>'branch_id', 'class'=>'form-select'])}}
                            </div>
                        @endif
                        @if(userCan('clients_view') || userCan('clients_view_branch') || userCan('clients_view_team'))
                            <div class="col-12 col-md-3">
                                <label class="form-label" for="AgentID">{{trans('common.agent')}}</label>
                                {{Form::select('AgentID',['all' => 'الجميع'] + agentsListForSearch(getSettingValue('sales_agent_role_id')),isset($_GET['AgentID']) ? $_GET['AgentID'] : '',['id'=>'AgentID', 'class'=>'selectpicker','data-live-search'=>'true'])}}
                            </div>
                        @endif
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="status">{{trans('common.status')}}</label>
                            {{Form::select('status',['all'=>'الجميع'] + clientStatusArray(session()->get('Lang')),isset($_GET['status']) ? $_GET['status'] : '',['id'=>'status', 'class'=>'form-select'])}}
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="month">{{trans('common.month')}}</label>
                            {{Form::select('month',['all' => 'كل الشهور'] + monthArray(session()->get('Lang')),isset($_GET['month']) ? $_GET['month'] : date('m'),['id'=>'month', 'class'=>'form-select'])}}
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="year">{{trans('common.year')}}</label>
                            {{Form::select('year',['all' => 'كل السنين'] + yearArray(),isset($_GET['year']) ? $_GET['year'] : date('Y'),['id'=>'year', 'class'=>'form-select'])}}
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="Name">{{trans('common.name')}}</label>
                            {{Form::text('Name', isset($_GET['Name']) ? $_GET['Name'] : '',['id'=>'Name', 'class'=>'form-control'])}}
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="cellphone">{{trans('common.mobile')}}</label>
                            {{Form::text('cellphone', isset($_GET['cellphone']) ? $_GET['cellphone'] : '',['id'=>'cellphone', 'class'=>'form-control'])}}
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="service_id">{{trans('common.service')}}</label>
                            {{Form::select('service_id',[''=>'بدون خدمة محددة'] + servicesList(),'',['id'=>'UnitVisitUID', 'class'=>'selectpicker'])}}
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="source_id">{{trans('common.refferal')}}</label>
                            {{Form::select('source_id',[''=>'الجميع'] + clientSourceList(),'',['id'=>'UnitVisitUID', 'class'=>'selectpicker'])}}
                        </div>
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
