
@extends('AdminPanel.layouts.master')
@section('content')

<div class="invoice-print">
    <div class="d-flex justify-content-between flex-md-row flex-column pb-2">
        <div>
            <div class="print-header">
                <div class="col-logo">
                    @if (getSettingImageLink('logo') != '')
                        <img src="{{getSettingImageLink('logo')}}" height="90" alt="">
                    @endif
                </div>
                <div class="col-data">
                    <div class="col">
                        م: #
                        {{$purchase->id}}
                    </div>
                    <div class="col">
                        التاريخ:
                        {!! $purchase->arabicDate() !!}
                    </div>
                    <div class="col">
                        الوقت: {{$purchase->time()}}
                    </div>
                    <div class="col">
                        النوع:
                        {{ $purchase->type == 'new' ? 'مشتريات' : 'مردود مشتريات' }}
                    </div>
                    <div class="col">
                        الموظف:
                        @if($purchase->user != '')
                            {{$purchase->user->name}}
                        @endif
                    </div>
                </div>
            </div>
            <div class="row p-2">
                <!-- المنتجات -->
                <div class="col-md-12" id="printIt">
                    <!-- بيانات الفاتورة الأولية -->
                    <div class="row pt-0 pr-2 pl-2 pb-0">
                        <!-- بيانات الفاتورة الأساسية -->
                        <div class="col-12">
                            <div class="divider divider-center mb-1">
                                <div class="divider-text">
                                    بيانات المورد
                                </div>
                            </div>
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <td class="text-center"><b>اسم المورد</b></td>
                                        <td class="text-center"><b>اسم المسؤل</b></td>
                                        <td class="text-center"><b>هاتف #1</b></td>
                                        <td class="text-center"><b>هاتف #2</b></td>
                                        <td class="text-center"><b>العنوان</b></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-right">{{$purchase->supplier->CompanyName ?? '-'}}</td>
                                        <td class="text-center">{{$purchase->supplier->OwnerName ?? '-'}}</td>
                                        <td class="text-center">{{$purchase->supplier->phone ?? '-'}}</td>
                                        <td class="text-center">{{$purchase->supplier->cellphone ?? '-'}}</td>
                                        <td class="text-center">{{$purchase->supplier->address ?? '-'}}</td>
                                    </tr>
                                </tbody>
                            </table>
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
                                    <th scope="col" class="text-wrap">خصم</th>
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
                                        <td class="text-wrap">{{$item->lineNetPrice}}</td>
                                        <td class="text-wrap">{{$item->lineTax}} %</td>
                                        <td class="text-wrap">{{$item->lineNetPriceWithTax}}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="col-12 p-2">
                        <b>{{trans('common.attachment')}}</b>
                        @if($purchase->Attachments != '')
                            <div class="row mb-2">
                                {!!$purchase->attachmentsHtml()!!}
                            </div>
                        @else
                        لا يوجد مرفقات
                        @endif
                    </div>
                    <div id="totalCounts">
                        <div class="col-12">
                            <div class="divider divider-center mb-1">
                                <div class="divider-text">
                                    ملخص المدفوعات
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table mb-0">
                                        <tbody>
                                            <tr>
                                                <td><b>إجمالي:</b> {{$purchase->total}} ج.م</td>
                                                <td><b>اجمالي خصومات:</b> {{$purchase->linesDiscount + $purchase->voucherDiscount}} ج.م </td>
                                                <td><b>إجمالي الضرائب:</b> {{$purchase->taxes + $purchase->lines_taxes}} ج.م</td>
                                                <td><b>إجمالي المدفوع:</b> {{$purchase->purchasePayments()->sum('amount')}} ج.م</td>
                                                <td><b>المتبقي:</b> {{($purchase->total - ($purchase->linesDiscount + $purchase->voucherDiscount)) + $purchase->taxes + $purchase->lines_taxes}} ج.م</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 mt-2">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="py-1">التاريخ</th>
                                        <th class="py-1">إسم الموظف</th>
                                        <th class="py-1">المبلغ</th>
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
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3">
                                                <div class="text-center">
                                                    لا يوجد دفعات مسجلة لهذه الفاتورة بعد
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </div>
        </div>
        <hr style="margin-bottom:0px;border: 0;border-top: 1px solid #000;">
        <div class="clearfix"></div>
        <div>
            {!!getSettingValue('BillingNotes')!!}
        </div>
        <hr style="margin-bottom:0px;border: 0;border-top: 1px solid #000;">
        <div class="clearfix"></div>
        <div class="row clearfix">
            <div class="col-sm-9">
                {!!getSettingValue('Address')!!}
            </div>
            <div class="col-sm-3">
                {{ getSettingValue('Phone') }}
            </div>
        </div>
    </div>

</div>



@stop

@section('scripts')
    <style>
        .header-navbar,.content-header,.header-navbar-shadow  {
            display: none !important;
        }
        @media (max-width: 767.98px){
            html body .app-content {
                padding-top: 10px !important;
            }
        }
        .col {
            width:30%;
            display:inline-block;
        }
        .col-logo {
            width:15%;
            display:inline-block;
        }
        .col-data {
            width:83%;
            display:inline-block;
        }
        .print-header {
            padding: 15px 0px;
            border-bottom: solid 1px #999;
            margin-bottom: 20px;
        }
    </style>
    <script src="{{asset('AdminAssets/app-assets/js/scripts/pages/app-invoice-print.js')}}"></script>
@stop
