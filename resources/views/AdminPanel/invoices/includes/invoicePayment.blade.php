@if (userCan(['Admin' ,'add_invoice_payments']))

    <?php
        if (isset($type)) {
            if ($type == 'purchase') {
                $purchase_id = $purchase->id ?? 0;
                $supplier_id = $purchase->supplier_id ?? $supplier->id;
                $submitUrl = isset($purchase) ? route('admin.purchases.store.payment') : route('admin.supplier.payment.store',$supplier_id);
                $hiddenInputs = '<input type="hidden" name="PurchaseID" value="'.$purchase_id.'">';
                $hiddenInputs .= '<input type="hidden" name="SupplierID" value="'.$supplier_id.'">';
            } elseif (in_array($type, ['sale','rent'])) {
                $submitUrl = route('admin.invoices.store.payment');
                $hiddenInputs = '<input type="hidden" name="InvoiceID" value="'.$invoice->id.'">';
                $hiddenInputs .= '<input type="hidden" name="ClientID" value="'.$invoice->ClientID.'">';
            } elseif (in_array($type, ['return_sale','return_rent'])) {
                $submitUrl = route('admin.invoices.store.payment');
                $hiddenInputs = '<input type="hidden" name="InvoiceID" value="'.$invoice->id.'">';
                $hiddenInputs .= '<input type="hidden" name="ClientID" value="'.$invoice->ClientID.'">';
            }
            $hiddenInputs .= '<input type="hidden" name="EmployeeID" value="'.auth()->user()->id.'">';
            $hiddenInputs .= '<input type="hidden" name="PaymentDate" value="'.date('Y-m-d').'">';
        }
    ?>
    @if(isset($invoice))
        @if ($invoice->paymentsTotals()['rest']>0)
            <div class="card bg-primary text-white px-2">
                <div class="divider divider-center m-1">
                    <div class="divider-text">
                        إضافة دفعة جديدة
                    </div>
                </div>
                <form action="{{ $submitUrl }}" method="POST">
                    @csrf
                    {!! $hiddenInputs !!}
                    <div class="p-1">
                        تاريخ الدفع: {!! getArabicDate(date('Y-m-d')) !!}
                    </div>
                    <div class="pt-0 pr-1 pb-0 pl-1">
                        <label for="amount" class="text-white"> المبلغ:</label>
                        {{Form::number('amount','',['class'=>'form-control form-control-sm','required'])}}
                        @if($errors->has('amount'))
                            <span class="text-danger" role="alert">
                                <b>{{ $errors->first('amount') }}</b>
                            </span>
                        @endif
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
                    </div>
                    @if($errors->has('safeID'))
                        <span class="text-danger" role="alert">
                            <b>{{ $errors->first('safeID') }}</b>
                        </span>
                    @endif
                    <div class="pt-1 pr-1 pb-0 pl-1" id="transaction_id_div">
                        <label for="transaction_id" class="text-white"> كود عملية التحويل:</label>
                        {{Form::number('transaction_id','',['class'=>'form-control form-control-sm'])}}
                    </div>
                    <div class="p-1">
                        <button type='submit' class="btn btn-sm bg-light btn-block">تسجيل الدفعة المالية</button>
                        @if (in_array($type, ['return_sale','return_rent']))
                            <a href="{{route('admin.invoices.return.paymentCancel',$invoice->id)}}" class="btn btn-sm bg-danger btn-block text-white">
                                إلغاء باقي الدفعات
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        @endif
    @endif
    @if ($type == 'purchase')
            <div class="card bg-primary text-white px-2">
                <div class="divider divider-center m-1">
                    <div class="divider-text">
                        إضافة دفعة جديدة
                    </div>
                </div>
                <form action="{{ $submitUrl }}" method="POST">
                    @csrf
                    {!! $hiddenInputs !!}
                    <div class="p-1">
                        تاريخ الدفع: {!! getArabicDate(date('Y-m-d')) !!}
                    </div>
                    <div class="pt-0 pr-1 pb-0 pl-1">
                        <label for="amount" class="text-white"> المبلغ:</label>
                        {{Form::number('amount','',['class'=>'form-control form-control-sm','required'])}}
                        @if($errors->has('amount'))
                            <span class="text-danger" role="alert">
                                <b>{{ $errors->first('amount') }}</b>
                            </span>
                        @endif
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
                    </div>
                    @if($errors->has('safeID'))
                        <span class="text-danger" role="alert">
                            <b>{{ $errors->first('safeID') }}</b>
                        </span>
                    @endif
                    <div class="pt-1 pr-1 pb-0 pl-1" id="transaction_id_div">
                        <label for="transaction_id" class="text-white"> كود عملية التحويل:</label>
                        {{Form::number('transaction_id','',['class'=>'form-control form-control-sm'])}}
                    </div>
                    <div class="p-1">
                        <button type='submit' class="btn btn-sm bg-light btn-block">تسجيل الدفعة المالية</button>
                        @if (in_array($type, ['return_sale','return_rent']))
                            <a href="{{route('admin.invoices.return.paymentCancel',$invoice->id)}}" class="btn btn-sm bg-danger btn-block text-white">
                                إلغاء باقي الدفعات
                            </a>
                        @endif
                    </div>
                </form>
            </div>
    @endif

@endif
