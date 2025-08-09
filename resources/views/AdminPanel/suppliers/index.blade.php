@extends('AdminPanel.layouts.master')
@section('content')


<!-- Bordered table start -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">{{$title}}</h4>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                            <th scope="col" class="text-nowrap">إسم الشركة</th>
                            <th scope="col" class="text-nowrap">بيانات التواصل</th>
                            <th scope="col" class="text-nowrap">إجماليات</th>
                            <th scope="col" class="text-nowrap">أرصدة</th>
                            <th scope="col" class="text-nowrap">أدوات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $X = 1; ?>
                        @foreach ($suppliers as $supplier)
                        <tr id="row_{{$supplier->id}}">
                            <td class="text-nowrap"><?php echo $X; $X++; ?></td>
                            <td class="text-nowrap">
                                @if($supplier->account() != '')
                                    ( {{$supplier->account()->id}} )
                                @endif
                                <b>{{$supplier->CompanyName}}</b><br>
                                <small>{{$supplier->OwnerName}}</small>
                            </td>
                            <td class="text-wrap">
                                <small>
                                    @if($supplier->phone != '') <b>هاتف: </b> {{$supplier->phone}} <br> @endif
                                    @if($supplier->cellphone != '') <b>موبايل: </b> {{$supplier->cellphone}} <br> @endif
                                    @if($supplier->address != '') <b>العنوان: </b> {{$supplier->address}} @endif
                                </small>
                            </td>
                            <td class="text-wrap">
                                <small>
                                    <b>مشتريات: </b> {{$supplier->purchasesTotals()['totalPurchasesAfterDiscount']}} <br>
                                    <b>مرتجعات: </b> {{$supplier->purchasesTotals()['totalReturns']}} <br>
                                    <b>صافي مشتريات: </b> {{$supplier->purchasesTotals()['netPurchases']}} <br>
                                </small>
                            </td>
                            <td class="text-wrap">
                                <small>
                                    <b>مدفوعات: </b> {{$supplier->paymentsTotal()['purchasesPayments']}} <br>
                                    <b>رصيد: </b> {{$supplier->paymentsTotal()['net']}}
                                </small>
                            </td>
                            <td>
                                @if (userCan(['Admin','view_purchases']))
                                    <a class="btn btn-icon btn-info" href="{{route('admin.purchases.index')}}?supplier={{$supplier->id}}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="فواتير المشتريات">
                                        <i data-feather="list"></i>
                                    </a>
                                    <a class="btn btn-icon btn-info" href="{{route('admin.purchases.return.index')}}?supplier={{$supplier->id}}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="فواتير مردودات المشتريات">
                                        <i data-feather="list"></i>
                                    </a>
                                @endif
                                @if (userCan(['Admin','pay_supplier']))
                                    <a href="javascript:;" data-bs-target="#paysupplier{{$supplier->id}}" data-bs-toggle="modal" class="btn btn-icon btn-info">
                                        <i data-feather='dollar-sign' data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="{{trans('common.edit')}}"></i>
                                    </a>
                                @endif
                                @if (userCan(['Admin','view_entries']))
                                    @if($supplier->account() != '')
                                        <a class="btn btn-icon btn-info" href="{{ route('accountTrees.show', $supplier->account()->id) }}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="عرض الاستاذ المساعد">
                                            <i data-feather="list"></i>
                                        </a>
                                        {{-- <a class="btn btn-icon btn-info" href="{{ route('suppliers.transactions', $supplier->id) }}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="حركة المورد">
                                            <i data-feather="list"></i>
                                        </a> --}}
                                    @endif
                                @endif
                                @if (userCan(['Admin','edit_supplier']))
                                    <a href="javascript:;" data-bs-target="#editsupplier{{$supplier->id}}" data-bs-toggle="modal" class="btn btn-icon btn-info">
                                        <i data-feather='edit' data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="{{trans('common.edit')}}"></i>
                                    </a>
                                @endif
                                @if (userCan(['Admin','delete_supplier']))
                                    <?php $delete = route('admin.suppliers.delete',['id'=>$supplier->id]); ?>
                                    <button type="button" class="btn btn-icon btn-danger" onclick="confirmDelete('{{$delete}}','{{$supplier->id}}')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="{{trans('common.delete')}}">
                                        <i data-feather='trash-2'></i>
                                    </button>
                                @endif

                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $suppliers->links('vendor.pagination.default') }}
            </div>
        </div>
    </div>
    <!-- Bordered table end -->
</div>

    @foreach($suppliers as $supplier)

        <div class="modal fade text-md-start" id="editsupplier{{$supplier->id}}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-md modal-dialog-centered modal-edit-user">
                <div class="modal-content">
                    <div class="modal-header bg-transparent">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pb-5 px-sm-5 pt-50">
                        <div class="text-center mb-2">
                            <h1 class="mb-1">{{trans('common.edit')}}: {{$supplier['name_'.session()->get('Lang')]}}</h1>
                        </div>
                        {{Form::open(['url'=>route('admin.suppliers.update',$supplier->id), 'id'=>'editsupplierForm'.$supplier->id, 'class'=>'row gy-1 pt-75'])}}
                            @method('PUT')
                            <div class="col-md-6">
                                <div class="mb-1">
                                    <label class="form-label" for="CompanyName">إسم الشركة:</label>
                                    <input type="text" class="form-control" placeholder="إسم الشركة" value="{{ $supplier->CompanyName }}"  name="CompanyName" id="CompanyName" />
                                    @error('CompanyName')
                                        <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-1">
                                    <label class="form-label" for="OwnerName">إسم المسئول:</label>
                                    <input type="text" class="form-control" placeholder="إسم المسئول" value="{{ $supplier->OwnerName }}"  name="OwnerName" id="OwnerName" required />
                                    @error('OwnerName')
                                        <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                    @enderror
                                </div>
                            </div>
                            {{-- <div class="clearfix"></div> phone --}}
                            <div class="col-md-6">
                                <div class="mb-1">
                                    <label class="form-label" for="phone"> الهاتف:</label>
                                    <input type="text" class="form-control" placeholder="الهاتف" value="{{ $supplier->phone }}"  name="phone" id="phone" />
                                    @error('phone')
                                        <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-1">
                                    <label class="form-label" for="cellphone"> المحمول:</label>
                                    <input type="text" class="form-control" placeholder="المحمول" value="{{ $supplier->cellphone }}"  name="cellphone" id="cellphone" required />
                                    @error('cellphone')
                                        <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="mb-1">
                                    <label class="form-label" for="address"> العنوان:</label>
                                    <input type="text" class="form-control" placeholder="العنوان" value="{{ $supplier->address }}"  name="address" id="address" />
                                    @error('address')
                                        <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                    @enderror
                                </div>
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

        <div class="modal fade text-md-start" id="paysupplier{{$supplier->id}}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-md modal-dialog-centered modal-edit-user">
                <div class="modal-content">
                    <div class="modal-header bg-transparent">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pb-5 px-sm-5 pt-50">
                        @include('AdminPanel.invoices.includes.invoicePayment',['type'=>'purchase'])
                    </div>
                </div>
            </div>
        </div>
    @endforeach

@stop

@section('page_buttons')
    <a href="javascript:;" data-bs-target="#createsupplier" data-bs-toggle="modal" class="btn btn-primary">
        {{trans('common.CreateNew')}}
    </a>

    <div class="modal fade text-md-start" id="createsupplier" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered modal-edit-user">
            <div class="modal-content">
                <div class="modal-header bg-transparent">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-5 px-sm-5 pt-50">
                    <div class="text-center mb-2">
                        <h1 class="mb-1">{{trans('common.CreateNew')}}</h1>
                    </div>
                    {{Form::open(['url'=>route('admin.suppliers.store'), 'id'=>'createsupplierForm', 'class'=>'row gy-1 pt-75'])}}
                                <div class="col-md-6">
                                    <div class="mb-1">
                                        <label class="form-label" for="CompanyName">إسم الشركة:</label>
                                        <input type="text" class="form-control" placeholder="إسم الشركة" value="{{ old('CompanyName') }}"  name="CompanyName" id="CompanyName" />
                                        @error('CompanyName')
                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-1">
                                        <label class="form-label" for="OwnerName">إسم المسئول:</label>
                                        <input type="text" class="form-control" placeholder="إسم المسئول" value="{{ old('OwnerName') }}"  name="OwnerName" id="OwnerName" required />
                                        @error('OwnerName')
                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                        @enderror
                                    </div>
                                </div>
                                {{-- <div class="clearfix"></div> phone --}}
                                <div class="col-md-6">
                                    <div class="mb-1">
                                        <label class="form-label" for="phone"> الهاتف:</label>
                                        <input type="text" class="form-control" placeholder="الهاتف" value="{{ old('phone') }}"  name="phone" id="phone" />
                                        @error('phone')
                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-1">
                                        <label class="form-label" for="cellphone"> المحمول:</label>
                                        <input type="text" class="form-control" placeholder="المحمول" value="{{ old('cellphone') }}"  name="cellphone" id="cellphone" required />
                                        @error('cellphone')
                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-1">
                                        <label class="form-label" for="address"> العنوان:</label>
                                        <input type="text" class="form-control" placeholder="العنوان" value="{{ old('address') }}"  name="address" id="address" />
                                        @error('address')
                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                        @enderror
                                    </div>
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
@stop
