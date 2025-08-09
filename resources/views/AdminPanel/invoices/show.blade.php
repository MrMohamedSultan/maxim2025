
@extends('AdminPanel.layouts.master')
@section('content')


<!-- Bordered table start -->
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="row p-2">
                    <!-- المنتجات -->
                    <div class="col-md-9" id="printIt">
                        <!-- بيانات الفاتورة الأولية -->
                        <div class="row pt-2 pr-2 pl-2 pb-0">
                            <input type="hidden" name="Type" value="new">
                            <input type="hidden" name="Status" value="sale">
                            <input type="hidden" name="productType" value="barcode">
                            <input type="hidden" name="InvoiceDate" value="{{date('Y-m-d')}}">
                            <input type="hidden" name="productType" value="barcode">
                            <div class="col-md-4">
                                <h5>
                                    م: #
                                    {{$invoice->id}}

                                    @if ($invoice->Type == 'rent') (تأجير)
                                    @elseif ($invoice->Type == 'sale') (بيع)
                                    @endif
                                </h5>
                                <h5>
                                    التاريخ:
                                    {!! $invoice->arabicDate() !!}
                                </h5>
                                <h5>
                                    الوقت: {{$invoice->time()}}
                                </h5>
                                @if ($invoice->Type == 'rent')
                                    <h5>
                                        استرداد:
                                        {!! getArabicDate($invoice->BackDate) !!}
                                    </h5>
                                @endif
                            </div>
                            <div class="col-md-4">
                                @if (!in_array($invoice->Type,['return_rent','return_sale']))
                                    <h5>
                                        الموظف:

                                        @if($invoice->salesMan != '')
                                            <?php $lastElem = end($invoice->salesMan); ?>
                                            @foreach($invoice->salesMan as $employee)
                                                {{$employee->name}}
                                                @if($lastElem != $employee) , @endif
                                            @endforeach
                                        @endif
                                    </h5>
                                    <h5>
                                        تسليم:
                                        {!! getArabicDate($invoice->DeliverDate) !!}
                                    </h5>
                                    <h5>
                                        الفرح:
                                        {!! getArabicDate($invoice->WeddingDate) !!}
                                    </h5>
                                @endif
                            </div>
                            <div class="col-md-4 text-center">
                                @if (getSettingImageLink('logo') != '')
                                <img src="{{getSettingImageLink('logo')}}" height="90" alt="">
                            @endif
                            </div>
                            <!-- بيانات الفاتورة الأساسية -->
                            <div class="col-12">
                                <div class="divider divider-center mb-1">
                                    <div class="divider-text">
                                        بيانات العميل
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-1">
                                    <b>اسم العميل:</b> {{$invoice->client != '' ? $invoice->client->Name : '-'}}
                                    {{$invoice->client != '' ? $invoice->client->personality : '-'}}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-1">
                                    <b>هاتف #1:</b> {{$invoice->client != '' ? $invoice->client->phone : '-'}}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-1">
                                    <b>هاتف #2:</b> {{$invoice->client->cellphone}}
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-1">
                                    <b>العنوان:</b> {{$invoice->client->address}}
                                </div>
                            </div>
                            <!-- بيانات الفاتورة الأساسية -->
                            <div class="col-12">
                                <div class="divider divider-center mb-1">
                                    <div class="divider-text">
                                        المنتجات بالفاتورة
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="repeatableProducts">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-wrap p-1" style="width:30px;">#</th>
                                        <th class="text-wrap p-1">المنتج/الكود</th>
                                        <th class="text-wrap p-1">العدد</th>
                                        @if (!userCan(['warsha']) || auth()->user()->id == 1)
                                            <th class="text-wrap p-1">سعر الوحده</th>
                                            <th class="text-wrap p-1">إجمالى</th>
                                            <th class="text-wrap p-1">خصم</th>
                                            <th class="text-wrap p-1">خصم مكتسب</th>
                                            <th class="text-wrap p-1">إجمالى بعد الخصم</th>
                                            <th class="text-wrap p-1">ضريبة</th>
                                            <th class="text-wrap p-1">إجمالى بعد الضريبة</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $X = 1; ?>
                                    @foreach ($invoice->invoiceProducts as $item)
                                        <tr>
                                            <td class="text-wrap p-1"><?php echo $X; $X++; ?></td>
                                            <td class="text-wrap p-1">{{$item->product->title}}<br><b>كود:</b> {{$item->product->code}}</td>
                                            <td class="text-wrap p-1">{{$item->amount}}</td>
                                            @if (!userCan(['warsha']) || auth()->user()->id == 1)
                                                <td class="text-wrap p-1">{{$item->price}}</td>
                                                <td class="text-wrap p-1">{{$item->lineTotalPrice}}</td>
                                                <td class="text-wrap p-1">{{$item->lineDiscountPrice}}</td>
                                                <td class="text-wrap p-1">{{$item->lineAllowdDiscountPrice}}</td>
                                                <td class="text-wrap p-1">{{$item->lineTotalPrice - $item->lineDiscountPrice - $item->lineAllowdDiscountPrice}}</td>
                                                <td class="text-wrap p-1">{{$item->lineTax}} %</td>
                                                <td class="text-wrap p-1">{{$item->lineNetPriceWithTax}}</td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="col-12 p-2">
                            <b>ملحوظات: </b>
                            {{ $invoice->Notes }}
                        </div>
                        <div class="col-12 p-2">
                            <b>مبلغ التأمين:</b>
                            {{ $invoice->insurance_amount }}
                        </div>
                        @if (userCan(['Admin','view_invoice_payments']))
                            <div id="totalCounts">
                                <div class="col-12">
                                    <div class="divider divider-center mb-1">
                                        <div class="divider-text">
                                            ملخص المدفوعات
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body invoice-padding p-0">
                                    <div class="row">
                                        <div class="my-1 col-md-3">
                                            <b>الإجمالي:</b>
                                            <span>{{$invoice->Total}}</span> ج.م
                                        </div>
                                        <div class="my-1 col-md-3">
                                            <b>الخصم المسموح به:</b>
                                            <span>{{$invoice->voucherDiscount}}</span> ج.م
                                        </div>
                                        <div class="my-1 col-md-3">
                                            <b>إجمالي الخصومات:</b>
                                            <span>{{$invoice->linesDiscount + $invoice->voucherDiscount}}</span> ج.م
                                        </div>
                                        <div class="my-1 col-md-3">
                                            <b>إجمالي بعد الخصومات:</b>
                                            <span>{{$invoice->Total - ($invoice->linesDiscount + $invoice->voucherDiscount)}}</span> ج.م
                                        </div>
                                        <div class="my-1 col-md-3">
                                            <b>ضرائب الأصناف:</b>
                                            <span>{{$invoice->lines_taxes}}</span> ج.م
                                        </div>
                                        <div class="my-1 col-md-3">
                                            <b>ضريبة الفاتورة:</b>
                                            <span>{{$invoice->voucherTax}}</span> ج.م
                                        </div>
                                        <div class="my-1 col-md-3">
                                            <b>الصافي:</b>
                                            <span>{{($invoice->Total - ($invoice->linesDiscount + $invoice->voucherDiscount)) + $invoice->voucherTax + $invoice->lines_taxes}}</span> ج.م
                                        </div>
                                        <div class="my-1 col-md-3">
                                            <b>المدفوع:</b>
                                            <span>{{$invoice->paymentsTotals()['total_paid']}}</span> ج.م
                                        </div>
                                        <div class="my-1 col-md-3">
                                            <b>المتبقي:</b>
                                            <span>{{(($invoice->Total - ($invoice->linesDiscount + $invoice->voucherDiscount)) + $invoice->voucherTax + $invoice->lines_taxes) - $invoice->paymentsTotals()['total_paid']}}</span> ج.م
                                        </div>
                                    </div>

                                    {{-- <div class="row invoice-sales-total-wrapper">
                                        <div class="col-md-3 d-flex justify-content-start order-md-2 order-1">
                                            <div class="invoice-total-wrapper">
                                                <div class="invoice-total-item">
                                                    <p class="invoice-total-title">الإجمالي:</p>
                                                    <p class="invoice-total-amount"><span id="TotalSum">{{$invoice->Total}}</span> ج.م</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 d-flex justify-content-start order-md-2 order-1">
                                            <div class="invoice-total-wrapper">
                                                <div class="invoice-total-item">
                                                    <p class="invoice-total-title">خصم:</p>
                                                    <p class="invoice-total-amount"><span id="TotalSum">{{$invoice->Discount}}</span> ج.م</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 d-flex justify-content-start order-md-2 order-1">
                                            <div class="invoice-total-wrapper">
                                                <div class="invoice-total-item">
                                                    <p class="invoice-total-title">مدفوع:</p>
                                                    <p class="invoice-total-amount"><span id="TotalSum">{{$invoice->paymentsTotals()['total_paid']}}</span> ج.م</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 d-flex justify-content-start order-md-2 order-1">
                                            <div class="invoice-total-wrapper">
                                                <div class="invoice-total-item">
                                                    <p class="invoice-total-title">صافي:</p>
                                                    <p class="invoice-total-amount"><span id="restSum">{{$invoice->paymentsTotals()['rest']}}</span> ج.م</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div> --}}
                                </div>
                                @if (userCan(['Admin','view_invoice_payments']))
                                    <div class="col-md-12 mt-2">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th class="py-1">التاريخ</th>
                                                    <th class="py-1">إسم الموظف</th>
                                                    <th class="py-1">المبلغ</th>
                                                    <th class="py-1">الخزينة</th>
                                                    @if (userCan(['Admin','transfeer_invoice_payments','delete_invoice_payments']))
                                                        <th class="py-1">أدوات</th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($invoice->invoicePayments as $invoicePayment)
                                                    <tr>
                                                        <td class="py-1">{!! getArabicDate($invoicePayment->PaymentDate) !!}</td>
                                                        <td class="py-1">
                                                            <?php
                                                                $emoloyee = App\Models\User::where('id', $invoicePayment->EmployeeID)->first();
                                                            ?>
                                                            <span class="font-weight-bold">{{ $emoloyee->name }}</span>
                                                        </td>
                                                        <td class="py-1">
                                                            <span class="font-weight-bold">{{ $invoicePayment->amount }}</span>
                                                        </td>
                                                        <td class="py-1">
                                                            <span class="font-weight-bold">
                                                                @if ($invoicePayment->Status == 'cancel')
                                                                    إيرادات إرجاع
                                                                @else
                                                                    @if ($invoicePayment->paymentMethod == 'partener')
                                                                        جاري الشريك: {{ $invoicePayment->partener->account_name ?? '' }}
                                                                    @else
                                                                        {{ $invoicePayment->safe->Title ?? '' }}
                                                                    @endif
                                                                @endif

                                                            </span>
                                                        </td>
                                                        @if (userCan(['Admin','delete_invoice_payments']))
                                                            <td class="py-1">
                                                                @if (userCan(['Admin','delete_invoice_payments']))
                                                                    @if ($invoicePayment->Type != 'return_rent' && $invoicePayment->Type != 'return_sale')
                                                                        <a class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#transfeerPaymentModal{{$invoicePayment->id}}">
                                                                            <span>نقل</span>
                                                                        </a>
                                                                    @endif
                                                                    <a class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deletePaymentModal{{$invoicePayment->id}}">
                                                                        <span>حذف</span>
                                                                    </a>
                                                                    <!-- Modal -->
                                                                    <div class="modal fade" id="deletePaymentModal{{$invoicePayment->id}}" tabindex="-1" aria-labelledby="deletePaymentModalLabel" aria-hidden="true">
                                                                        <div class="modal-dialog">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <h5 class="modal-title" id="deletePaymentModalLabel">تأكيد الحذف</h5>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    هل أنت متأكد من حذف الدفعة
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <form action="{{route('invoicePayments.destroy', $invoicePayment->id)}}" method="post">
                                                                                        @method('DELETE')
                                                                                        @csrf
                                                                                        <button type="submit" class="btn btn-primary">تأكيد الحذف</button>
                                                                                    </form>
                                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    @if ($invoicePayment->Type == 'return_rent' || $invoicePayment->Type == 'return_sale')
                                                                        <div class="modal fade" id="transfeerPaymentModal{{$invoicePayment->id}}" tabindex="-1" aria-labelledby="transfeerPaymentModalLabel" aria-hidden="true">
                                                                            <div class="modal-dialog">
                                                                                <div class="modal-content">
                                                                                    <div class="modal-header">
                                                                                        <h5 class="modal-title" id="transfeerPaymentModalLabel">تأكيد النقل</h5>
                                                                                    </div>
                                                                                    <form action="{{route('invoicePayments.transfeer', $invoicePayment->id)}}" method="POST">
                                                                                        @csrf
                                                                                        <div class="modal-body">
                                                                                            هذه العملية لا يمكن التراجع عنها ولكن يمكن النقل مرة أخرى من حيث تم النقل إليه
                                                                                            <div class="row">
                                                                                                <div class="col-md-12">
                                                                                                    <div class="mb-1">
                                                                                                        <label class="form-label" for="Price">رقم الفاتورة المنقول إليها</label>
                                                                                                        {{Form::number('invoiceID','',['class'=>'form-control'])}}
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="modal-footer">
                                                                                            <button type="submit" class="btn btn-primary">تأكيد النقل</button>
                                                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                                                                                        </div>
                                                                                    </form>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                @endif
                                                            </td>
                                                        @endif
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="4">
                                                            <div class="text-center">
                                                                لا يوجد دفعات مسجلة لهذه الفاتورة بعد
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if (userCan(['Admin']))
                            <div class="row">
                                <div class="col-12">
                                    <div class="divider divider-center mb-1">
                                        <div class="divider-text">
                                            تاريخ تغييرات الفاتورة
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 mt-2">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th><small>التاريخ</small></th>
                                                <th><small>إسم الموظف</small></th>
                                                <th><small>ما تم تغييره</small></th>
                                                <th><small>القيمة السابقة</small></th>
                                                <th><small>القيمة الحديثة</small></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($invoice->invoiceFilterLogs as $invoiceLog)
                                                <tr>
                                                    <td><small>{!! getArabicDate($invoiceLog->created_at) !!}</small></td>
                                                    <td>
                                                        <small>{{ $invoiceLog->user != '' ? $invoiceLog->user->name : 'غير معروف' }}</small>
                                                    </td>
                                                    <td>
                                                        <small>{{ columnArabicName($invoiceLog->column_affected) }}</small>
                                                    </td>
                                                    <td>
                                                        <small>{{ $invoiceLog->prev_value }}</small>
                                                    </td>
                                                    <td>
                                                        <small>{{ $invoiceLog->new_value }}</small>
                                                    </td>
                                                </tr>
                                                @if($invoiceLog->notes != '')
                                                    <tr>
                                                        <td colspan="5">{{ $invoiceLog->notes }}</td>
                                                    </tr>
                                                @endif
                                            @empty
                                                <tr>
                                                    <td colspan="5">
                                                        <div class="text-center">
                                                            لا يوجد أي تغييرات مسجلة لهذه الفاتورة بعد
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                        @if ($invoice['productType'] == 'dress')
                            @include('AdminPanel.invoices.includes.dressMesures',['invoice'=>$invoice,'type'=>'view'])
                        @endif
                    </div>
                    <!-- إجراءات أخرى -->
                    <div class="col-md-3 text-left">
                        <div class="row">
                            <div class="col-12">
                                    <div class="mb-1">
                                        <button type="button" class="btn btn-md btn-info w-100" onclick="printPage('{{url("/AdminPanel/invoices/Client/".$invoice->id."/print")}}')">
                                            طباعة فاتورة العميل
                                        </button>
                                    </div>
                                    <div class="mb-1">
                                        <button type="button" class="btn btn-md btn-warning w-100" onclick="printPage('{{url("/AdminPanel/invoices/Endorsement/".$invoice->id."/print")}}')">
                                            طباعة إقرار الإستلام
                                        </button>
                                    </div>
                                    <div class="mb-1">
                                        <button type="button" class="btn btn-md btn-success w-100" onclick="printPage('{{url("/AdminPanel/invoices/Managment/".$invoice->id."/print")}}')">
                                            طباعة الفاتورة الإدارية
                                        </button>
                                    </div>
                                @if (userCan(['warsha']))
                                    @if ($invoice->Status != 'done')
                                        <div class="mb-1">
                                            <?php $params = '?dress=yes&cate='.$invoice->cate; ?>
                                            @if ($invoice->Type == 'rent')
                                                <a href="{{url('AdminPanel/invoices/'.$invoice->id.'/edit'.$params)}}" class="btn btn-md btn-primary w-100">
                                                    تعديل الفاتورة
                                                </a>
                                            @else
                                                <a href="{{url('AdminPanel/invoices/'.$invoice->id.'/editSale'.$params)}}" class="btn btn-md btn-primary w-100">
                                                    تعديل الفاتورة
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                @endif

                                @include('AdminPanel.invoices.includes.invoicePosition')

                                @include('AdminPanel.invoices.includes.invoicePayment',['type'=>$invoice->Type])

                            </div>
                        </div>
                    </div>

                </div>
            </div>


        </div>
    </div>
@stop

@section('scripts')
    <style>
        @media print {
            .col-md-4 {
                -webkit-box-flex: 0;
                -webkit-flex: 0 0 33.33333%;
                -ms-flex: 0 0 33.33333%;
                flex: 0 0 33.33333%;
                max-width: 33.33333%;
            }
        }
        .invoice-preview .invoice-total-wrapper .invoice-total-item, .invoice-edit .invoice-total-wrapper .invoice-total-item, .invoice-add .invoice-total-wrapper .invoice-total-item {
            justify-content: space-around !important;
        }
    </style>
@endsection
