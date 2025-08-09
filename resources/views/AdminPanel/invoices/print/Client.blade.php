<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>فاتورة</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Cairo', 'Tahoma', sans-serif;
            font-size: 16px;
            line-height: 1.6;
            background: #fff;
            color: #000;
            padding: 10px;
        }

        h2, h4 {
            font-weight: bold;
        }

        .print-header {
            border-bottom: 1px solid #ccc;
            padding-bottom: 15px;
            margin-bottom: 10px;
        }

        .print-header img {
            max-width: 100px;
            height: auto;
        }

        .table th, .table td {
            vertical-align: middle !important;
        }

        .invoice-meta small {
            display: block;
            font-size: 12px;
            color: #999;
            line-height: 1.5;
        }

        .section-title {
            font-size: 16px;
            margin-top: 20px;
            text-align: center;
        }

        @media print {
            body {
                padding: 0;
            }

            .print-header,
            .row,
            .col-sm-12 {
                /* page-break-inside: avoid; */
            }

            h4 {
                margin-top: 0;
            }
        }
        table.table {
            /* border: solid 1px #000; */
            border-spacing: 0;
            margin-bottom: 15px;
        }
        table tr td {
            padding: 5px 2px;
            font-size: 12px;
            font-weight: bold;
            font-family: arial;
            border-spacing: 0;
        }
        .section-title {
            margin-bottom: 5px;
            font-weight: normal;
            font-size: 16px;
        }
        p {
            font-size: 12px;
        }
    </style>
</head>
<body>

<div id="managment_print" class="container-fluid">

    <table width="100%" border="0">
        <tbody>
            <tr>
                <td>

                    @if (getSettingImageLink('logo') != '')
                        <img src="{{getSettingImageLink('logo')}}" alt="Logo" width="80px">
                    @endif

                    {{-- <br>
                    Maxim Center
                    <br>
                    <small>لتأجير فساتين الزفاف - الخطوبة - السوارية</small> --}}
                </td>
                <td style="text-align: left">

                    فاتورة
                    @if ($invoice->Type == 'rent') تأجير
                    @elseif ($invoice->Type == 'sale') بيع
                    @endif
                    : {{$invoice->id}}
                    <br>
                    <small>{!! $invoice->arabicDate() !!} {{$invoice->time()}}</small><br>
                    <small>
                        @if($invoice->salesMan != '')
                            <?php $lastElem = end($invoice->salesMan); ?>
                            @foreach($invoice->salesMan as $employee)
                                {{$employee->name}}@if($lastElem != $employee), @endif
                            @endforeach
                        @endif
                    </small>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Client Info -->
    <table width="100%" border="1" class="table">
        <tbody>
            <tr><td width="20%">اسم العميل:</td><td>{{$invoice->client->Name ?? '-'}}</td></tr>
            <tr><td>هاتف العروسة:</td><td>{{$invoice->client->phone ?? '-'}}</td></tr>
            <tr><td>هاتف إضافى:</td><td>{{$invoice->client->cellphone ?? '-'}}</td></tr>
            <tr><td>العنوان:</td><td>{{$invoice->client->address ?? '-'}}</td></tr>
            <tr><td>ميعاد الإستلام:</td><td>{{ getArabicDate($invoice->DeliverDate) }}</td></tr>
            <tr><td>ميعاد الفرح:</td><td>{!! getArabicDate($invoice->WeddingDate) !!}</td></tr>
            @if ($invoice->Type == 'rent')
                <tr><td>ميعاد الاسترداد:</td><td>{!!$invoice->BackDate != '' ? getArabicDate($invoice->BackDate) : 'لم تقم بإدخال تاريخ الإسترداد' !!}</td></tr>
            @endif
        </tbody>
    </table>

    <!-- Products -->
    <table width="100%" border="1" class="table">
        <tbody>
            <tr>
                <td>#</td>
                <td>المنتج/الكود</td>
                <td>العدد</td>
                <td>القيمة</td>
                <td>إجمالي</td>
            </tr>
            <?php $X = 1; ?>
            @foreach ($invoice->invoiceProducts as $item)
                <tr>
                    <td>{{ $X++ }}</td>
                    <td>{{$item->product->title}}<br><b>كود:</b> {{$item->product->code}}</td>
                    <td>{{$item->amount}}</td>
                    <td>{{$item->price}}</td>
                    <td>{{$item->price * $item->amount}}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Notes -->
    <div class="mb-3">
        <h4 class="section-title">ملاحظات</h4>
        <div class="border p-2">
            {{ $invoice->Notes == '' ? 'لا يوجد ملاحظات' : $invoice->Notes }}
        </div>
    </div>

    <hr>
    <!-- Measurements -->
    <h4 class="section-title">المقاسات</h4>
    <table width="100%" border="1" class="table">
        <tbody>
            <tr>
                @if($invoice->SleeveLength)<td>طول الكم</td><td>{{$invoice->SleeveLength}}</td>@endif
                @if($invoice->AlZand)<td>الزند</td><td>{{$invoice->AlZand}}</td>@endif
                @if($invoice->ShoulderWidth)<td>عرض الكتف</td><td>{{$invoice->ShoulderWidth}}</td>@endif
            </tr>
            <tr>
                @if($invoice->Chest)<td>الصدر</td><td>{{$invoice->Chest}}</td>@endif
                @if($invoice->Bracelets)<td>الإساور</td><td>{{$invoice->Bracelets}}</td>@endif
                @if($invoice->Central)<td>الوسط</td><td>{{$invoice->Central}}</td>@endif
            </tr>
            <tr>
                @if($invoice->ChestLength)<td>طول الصدر</td><td>{{$invoice->ChestLength}}</td>@endif
                @if($invoice->Corsage)<td>الكورساج</td><td>{{$invoice->Corsage}}</td>@endif
                @if($invoice->TotalLength)<td>الطول الكلى</td><td>{{$invoice->TotalLength}}</td>@endif
            </tr>
            <tr>
                @if($invoice->Back)<td>الهنش</td><td>{{$invoice->Back}}</td>@endif
                @if($invoice->DressSize)<td>مقاس الفستان</td><td>{{$invoice->DressSize}}</td>@endif
            </tr>
        </tbody>
    </table>

    <!-- Additional Notes -->
    <hr>
    <p><strong>ملحوظات:</strong> {{ $invoice->Notes }}</p>
    <hr>
    <p><strong>مبلغ التأمين:</strong> {{ $invoice->insurance_amount ?? '0' }}</p>
    <hr>

    <!-- Footer -->
    <div class="mt-4">
        {!! $invoice->branch->print_details ?? '-' !!}
    </div>
</div>


<!-- Optional JS (for Bootstrap only if needed) -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Invoice Print Script -->
<script src="{{asset('AdminAssets/app-assets/js/scripts/pages/app-invoice-print.js')}}"></script>
</body>
</html>
