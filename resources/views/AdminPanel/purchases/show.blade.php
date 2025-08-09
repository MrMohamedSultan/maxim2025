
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
                            <div class="col-md-4">
                                <h5>
                                    م: #
                                    {{$purchase->id}}
                                </h5>
                                <h5>
                                    التاريخ:
                                    {!! $purchase->arabicDate() !!}
                                </h5>
                                <h5>
                                    الوقت: {{$purchase->time()}}
                                </h5>
                                <h5>
                                    النوع:
                                    {{ $purchase->type == 'new' ? 'مشتريات' : 'مردود مشتريات' }}
                                </h5>
                            </div>
                            <div class="col-md-4">
                                <h5>
                                    الموظف:
                                    @if($purchase->user != '')
                                        {{$purchase->user->name}}
                                    @endif
                                </h5>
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
                                        بيانات المورد
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-1">
                                    <b>اسم المورد:</b> {{$purchase->supplier != '' ? $purchase->supplier->CompanyName : '-'}}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-1">
                                    <b>اسم المسؤل:</b> {{$purchase->supplier != '' ? $purchase->supplier->OwnerName : '-'}}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-1">
                                    <b>هاتف #1:</b> {{$purchase->supplier != '' ? $purchase->supplier->phone : '-'}}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-1">
                                    <b>هاتف #2:</b> {{$purchase->supplier->cellphone}}
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-1">
                                    <b>العنوان:</b> {{$purchase->supplier->address}}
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
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col" class="text-wrap" style="width:30px;">#</th>
                                        <th scope="col" class="text-wrap">المنتج/الكود</th>
                                        <th scope="col" class="text-wrap">العدد</th>
                                        <th scope="col" class="text-wrap">سعر الوحده</th>
                                        <th scope="col" class="text-wrap">إجمالى</th>
                                        <th scope="col" class="text-wrap">خصم الصنف</th>
                                        <th scope="col" class="text-wrap">خصم مكتسب</th>
                                        <th scope="col" class="text-wrap">إجمالى بعد الخصم</th>
                                        <th scope="col" class="text-wrap">ضريبة</th>
                                        <th scope="col" class="text-wrap">إجمالى بعد الضريبة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $X = 1; ?>
                                    @foreach ($purchase->purchaseProducts as $item)
                                        <tr>
                                            <td class="text-wrap"><?php echo $X; $X++; ?></td>
                                            <td class="text-wrap">{{$item->product->title}}<br><b>كود:</b> {{$item->product->code}}</td>
                                            <td class="text-wrap">{{$item->Amount}}</td>
                                            <td class="text-wrap">{{$item->Price}}</td>
                                            <td class="text-wrap">{{$item->lineTotalPrice}}</td>
                                            <td class="text-wrap">{{$item->lineDiscountPrice}}</td>
                                            <td class="text-wrap">{{$item->lineAllowdDiscountPrice}}</td>
                                            <td class="text-wrap">{{$item->lineTotalAfterAllDiscounts}}</td>
                                            <td class="text-wrap">
                                                {{$item->lineTax}} %
                                                <br>
                                                {{$item->lineTaxesAmount}} ج.م
                                            </td>
                                            <td class="text-wrap">{{$item->lineTotalAfterAllDiscounts+$item->lineTaxesAmount}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="divider">
                            <div class="divider-text">{{trans('common.files')}}</div>
                        </div>

                        <div class="row d-flex justify-content-center">
                            <div class="col-md-12 text-center">
                                <label class="form-label" for="Attachments">{{trans('common.attachment')}}</label>
                                @if($purchase->Attachments != '')
                                    <div class="row mb-2">
                                        {!!$purchase->attachmentsHtml()!!}
                                    </div>
                                @endif
                            </div>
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
                                <hr>
                                <div class="card-body invoice-padding pb-0">
                                    <div class="row">
                                        <div class="my-1 col-md-2">
                                            <b>الإجمالي:</b>
                                            <span>{{$purchase->total}}</span> ج.م
                                        </div>
                                        <div class="my-1 col-md-4">
                                            <b>خصم الأخصناف:</b>
                                            <span>{{$purchase->linesDiscount}}</span> ج.م
                                        </div>
                                        <div class="my-1 col-md-4">
                                            <b>الخصم المكتسب:</b>
                                            <span>{{$purchase->voucherDiscount}}</span> ج.م
                                        </div>
                                        <div class="my-1 col-md-3">
                                            <b>إجمالي الخصومات:</b>
                                            <span>{{$purchase->linesDiscount + $purchase->voucherDiscount}}</span> ج.م
                                        </div>
                                        <div class="my-1 col-md-3">
                                            <b>إجمالي بعد الخصومات:</b>
                                            <span>{{$purchase->total - ($purchase->linesDiscount + $purchase->voucherDiscount)}}</span> ج.م
                                        </div>
                                        <div class="my-1 col-md-3">
                                            <b>إجمالي الضرائب:</b>
                                            <span>{{$purchase->type == 'new' ? ($purchase->taxes + $purchase->lines_taxes) : $purchase->lines_taxes}}</span> ج.م
                                        </div>
                                        <div class="my-1 col-md-3 btn btn-info">
                                            <b>الصافي:</b>
                                            <span>{{($purchase->total - ($purchase->linesDiscount + $purchase->voucherDiscount)) + $purchase->taxes + $purchase->lines_taxes}}</span> ج.م
                                        </div>
                                        <div class="my-1 col-md-3">
                                            <b>المدفوع:</b>
                                            <span>{{ $purchase->totals()['total_paid'] }}</span> ج.م
                                        </div>
                                        <div class="my-1 col-md-3">
                                            <b>المتبقي:</b>
                                            <span>{{ $purchase->totals()['netWithTax'] - $purchase->totals()['total_paid'] }}</span> ج.م
                                        </div>
                                    </div>
                                </div>
                                @if (userCan(['Admin','view_invoice_payments']))
                                    <div class="col-md-12 mt-2">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th class="py-1">التاريخ</th>
                                                    <th class="py-1">إسم الموظف</th>
                                                    <th class="py-1">المبلغ</th>
                                                    @if (userCan(['Admin','transfeer_invoice_payments','delete_invoice_payments']))
                                                        <th class="py-1">أدوات</th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($purchase->purchasePayments as $purchasePayment)
                                                    <tr>
                                                        <td class="py-1">{!! getArabicDate($purchasePayment->PaymentDate) !!}</td>
                                                        <td class="py-1">
                                                            <span class="font-weight-bold">{{ $purchasePayment->user != '' ? $purchasePayment->user->name : '-' }}</span>
                                                        </td>
                                                        <td class="py-1">
                                                            <span class="font-weight-bold">{{ $purchasePayment->amount }}</span>
                                                        </td>
                                                        @if (userCan(['Admin','delete_invoice_payments']))
                                                            <td class="py-1">
                                                                @if (userCan(['Admin','delete_invoice_payments']))
                                                                    <a class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deletePaymentModal{{$purchasePayment->id}}">
                                                                        <span>حذف</span>
                                                                    </a>
                                                                    <!-- Modal -->
                                                                    <div class="modal fade" id="deletePaymentModal{{$purchasePayment->id}}" tabindex="-1" aria-labelledby="deletePaymentModalLabel" aria-hidden="true">
                                                                        <div class="modal-dialog">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <h5 class="modal-title" id="deletePaymentModalLabel">تأكيد الحذف</h5>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    هل أنت متأكد من حذف الدفعة
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <form action="{{route('purchasePayments.destroy', $purchasePayment->id)}}" method="post">
                                                                                        @method('DELETE')
                                                                                        @csrf
                                                                                        <button type="submit" class="btn btn-primary">تأكيد الحذف</button>
                                                                                    </form>
                                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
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

                    </div>
                    <!-- إجراءات أخرى -->
                    <div class="col-md-3 text-left">
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-1">
                                    <input type="button" onclick="printPage('{{url("/AdminPanel/purchases/".$purchase->id."/print")}}')" value="طباعة" class="btn btn-md btn-info btn-block">
                                </div>

                                @include('AdminPanel.invoices.includes.invoicePayment',['type'=>'purchase'])

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

@stop


@section('scripts')
    <script>
        function printContent(){
        var printcontent = document.getElementById('printContent').innerHTML;
        document.body.innerHTML = printcontent;
        window.print();
        }
    </script>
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
    <style>
        @page { size: auto;  margin: 0mm; }
        @media print
        {
            #no-print{
                display: none !important;
            }
        }
    </style>
@endsection

