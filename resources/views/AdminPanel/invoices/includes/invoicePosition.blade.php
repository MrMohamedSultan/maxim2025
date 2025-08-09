@if(in_array($invoice->position, ['warshaPinding']))
    <div class="divider divider-center mb-1">
        <div class="divider-text">
            مكان المنتجات الحالي
        </div>
    </div>
    <p class="mb-1 text-center">
        {!!$invoice->arabicPosition()!!}
    </p>
    <div class="divider divider-center mb-1">
        <div class="divider-text">
            المسؤل بالورشة
        </div>
    </div>
    <p class="mb-1 text-center">لا يوجد مسؤل محدد بالورشة عن هذه الفاتورة</p>
    <div class="mb-1">
        <form action="{{ route('admin.invoices.getInOutWarsha') }}" method="POST">
            @csrf
            <input type="hidden" value="{{$invoice->id}}" name="invoiceID">
            <input type="hidden" value="warsha" name="position">
            <div class="row">
                <div class="col-12">
                    <button type="submit" class="btn btn-sm btn-primary btn-block mr-1">ربط الفاتورة بحسابك وبدء العمل</button>
                </div>
            </div>
        </form>
    </div>
@elseif($invoice->position == 'warsha')

    @if(userCan(['warsha']))
        @if($invoice->warshaResposible() == '')
            <div class="divider divider-center mb-1">
                <div class="divider-text">
                    المسؤل بالورشة
                </div>
            </div>
            <p class="mb-1 text-center">لا يوجد مسؤل محدد بالورشة عن هذه الفاتورة</p>
            <div class="mb-1">
                <form action="{{ route('admin.invoices.getInOutWarsha') }}" method="POST">
                    @csrf
                    <input type="hidden" value="{{$invoice->id}}" name="invoiceID">
                    <input type="hidden" value="warsha" name="position">
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-sm btn-primary btn-block mr-1">ربط الفاتورة بحسابك وبدء العمل</button>
                        </div>
                    </div>
                </form>
            </div>
        @else
            <div class="divider divider-center mb-1">
                <div class="divider-text">
                    مكان المنتجات الحالي
                </div>
            </div>
            <p class="mb-1 text-center">
                {!!$invoice->arabicPosition()!!}
            </p>
            @if($invoice->salesMan()->where('user_position','warsha')->count() > 0)
                @if(in_array(auth()->user()->id,$invoice->salesMan()->where('user_position','warsha')->pluck('users.id')->toArray()))
                    <div class="mb-1">
                        <form action="{{ route('admin.invoices.position') }}" method="POST">
                            @csrf
                            <input type="hidden" value="{{$invoice->id}}" name="invoiceID">
                            <input type="hidden" value="warshaDone" name="position">
                            <div class="row">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-sm btn-primary btn-block mr-1">
                                        تغيير الحالة إلى تم الإنتهاء
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                @endif
            @endif
        @endif
    @elseif(userCan(['Admin', 'change_invoice_position']))
        <div class="divider divider-center mb-1">
            <div class="divider-text">
                مكان المنتجات الحالي
            </div>
        </div>
        <p class="mb-1 text-center">
            {!!$invoice->arabicPosition()!!}
        </p>
        <div class="mb-1">
            <form action="{{ route('admin.invoices.position') }}" method="POST">
                @csrf
                <input type="hidden" value="{{$invoice->id}}" name="invoiceID">
                <div class="row">
                    <div class="col-8">
                        {{Form::select('position',positionSelectOptions($invoice->id),$invoice->position,['class'=>'form-control form-control-sm','id'=>'position'])}}
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-sm btn-primary pull-left mr-1">تحديث</button>
                    </div>
                </div>
            </form>
        </div>
    @endif
@elseif($invoice->position == 'warshaDone')

    @if(userCan(['Admin', 'change_invoice_position']))
        <div class="divider divider-center mb-1">
            <div class="divider-text">
                مكان المنتجات الحالي
            </div>
        </div>
        <p class="mb-1 text-center">
            {!!$invoice->arabicPosition()!!}
        </p>
        <div class="mb-1">
            <form action="{{ route('admin.invoices.getInOutWarsha') }}" method="POST">
                @csrf
                <input type="hidden" value="{{$invoice->id}}" name="invoiceID">
                <input type="hidden" value="warshaOut" name="position">
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-sm btn-primary btn-block mr-1">استلام من الورشة</button>
                    </div>
                </div>
            </form>
        </div>
    @else
        <div class="divider divider-center mb-1">
            <div class="divider-text">
                مكان المنتجات الحالي
            </div>
        </div>
        <p class="mb-1 text-center">
            {!!$invoice->arabicPosition()!!}
        </p>
    @endif

@else
        <div class="divider divider-center mb-1">
            <div class="divider-text">
                مكان المنتجات الحالي
            </div>
        </div>
        <div class="mb-1">
            {!!$invoice->arabicPosition()!!}
        </div>
        @if (userCan(['Admin', 'change_invoice_position']))
            <div class="mb-1">
                <form action="{{ route('admin.invoices.position') }}" method="POST">
                    @csrf
                    <input type="hidden" value="{{$invoice->id}}" name="invoiceID">
                    <div class="row">
                        <div class="col-8">
                            {{Form::select('position',positionSelectOptions($invoice->id),$invoice->position,['class'=>'form-control form-control-sm','id'=>'position'])}}
                        </div>
                        <div class="col-4">
                            <button type="submit" class="btn btn-sm btn-primary pull-left mr-1">تحديث</button>
                        </div>
                    </div>
                </form>
            </div>
        @endif

@endif
