<div class="modal fade text-md-start" id="editclient{{$client->id}}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-edit-user">
        <div class="modal-content">
            <div class="modal-header bg-transparent">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-5 px-sm-5 pt-50">
                <div class="text-center mb-2">
                    <h1 class="mb-1">بيانات العميل: {{$client['Name']}}</h1>
                </div>
                {{Form::open(['url'=>route('admin.clients.update',$client->id), 'id'=>'editclientForm'.$client->id, 'class'=>'row gy-1 pt-75'])}}
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="Name">{{trans('common.name')}}</label>
                        {{Form::text('Name',$client->Name,['id'=>'Name', 'class'=>'form-control','required'])}}
                        @if($errors->has('Name'))
                            <span class="text-danger" role="alert">
                                <b>{{ $errors->first('Name') }}</b>
                            </span>
                        @endif
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="Company">{{trans('common.company')}}</label>
                        {{Form::text('Company',$client->Company,['id'=>'Company', 'class'=>'form-control'])}}
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="Job">{{trans('common.job')}}</label>
                        {{Form::text('Job',$client->Job,['id'=>'Job', 'class'=>'form-control'])}}
                    </div>
                    <div class="col-12"></div>
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="phone">{{trans('common.phone')}}</label>
                        {{Form::text('phone',$client->phone,['id'=>'phone', 'class'=>'form-control'])}}
                        @if($errors->has('phone'))
                            <span class="text-danger" role="alert">
                                <b>{{ $errors->first('phone') }}</b>
                            </span>
                        @endif
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="cellphone">{{trans('common.mobile')}}</label>
                        {{Form::text('cellphone',$client->cellphone,['id'=>'cellphone', 'class'=>'form-control','required'])}}
                        @if($errors->has('cellphone'))
                            <span class="text-danger" role="alert">
                                <b>{{ $errors->first('cellphone') }}</b>
                            </span>
                        @endif
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="whatsapp">{{trans('common.whatsapp')}}</label>
                        {{Form::text('whatsapp',$client->whatsapp,['id'=>'whatsapp', 'class'=>'form-control'])}}
                        @if($errors->has('whatsapp'))
                            <span class="text-danger" role="alert">
                                <b>{{ $errors->first('whatsapp') }}</b>
                            </span>
                        @endif
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="email">{{trans('common.email')}}</label>
                        {{Form::text('email',$client->email,['id'=>'email', 'class'=>'form-control'])}}
                        @if($errors->has('email'))
                            <span class="text-danger" role="alert">
                                <b>{{ $errors->first('email') }}</b>
                            </span>
                        @endif
                    </div>
                    <div class="col-12 col-md-12">
                        <label class="form-label" for="address">{{trans('common.address')}}</label>
                        {{Form::text('address',$client->address,['id'=>'address', 'class'=>'form-control'])}}
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="referral">{{trans('common.refferal')}}</label>
                        {{Form::select('referral',clientSourceList(),$client->referral,['id'=>'referral', 'class'=>'form-control'])}}
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="clientClass">{{trans('common.class')}}</label>
                        {{Form::select('clientClass',clientClassArray(),$client->clientClass,['id'=>'clientClass', 'class'=>'form-control'])}}
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="status">{{trans('common.status')}}</label>
                        {{Form::select('status',clientStatusArray(session()->get('Lang')),$client->status,['id'=>'status', 'class'=>'form-control'])}}
                    </div>

                    <div class="col-12 text-center mt-2 pt-50">
                        <button type="submit" class="btn btn-primary me-1">{{trans('common.Save changes')}}</button>
                        <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal" aria-label="Close">
                            {{trans('common.Cancel')}}
                        </button>
                    </div>
                {{Form::close()}}
            </div>
        </div>
    </div>
</div>
