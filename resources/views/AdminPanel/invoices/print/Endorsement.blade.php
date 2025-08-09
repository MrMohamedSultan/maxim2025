
<html>
    <head>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
        <style>
            body {
                direction: rtl;
                font-family: 'Cairo', 'Tahoma', sans-serif;
                font-size: 16px;
                line-height: 1.6;
                background: #fff;
                color: #000;
                padding: 10px;
            }

            .print-header {
                display: flex;
                flex-wrap: wrap;
                align-items: flex-start;
                margin-bottom: 10px;
                border-bottom: 1px solid #ccc;
                padding-bottom: 15px;
            }

            .col-logo {
                flex: 0 0 110px;
                padding: 10px;
            }

            .col-logo img {
                max-width: 100%;
                height: auto;
            }

            .col-data {
                flex: 1;
                display: flex;
                flex-direction: column;
                gap: 4px;
                padding: 10px;
                font-size: 12px;
                text-align: left;
            }

            .col {
                font-weight: normal;
            }

            b {
                font-weight: bold;
            }

            h4 {
                font-size: 18px;
                font-weight: bold;
            }

            hr {
                border-top: 1px solid #000;
                margin-top: 10px;
                margin-bottom: 10px;
            }

            .clearfix::after {
                content: "";
                display: table;
                clear: both;
            }

            .row {
                display: flex;
                flex-wrap: wrap;
                margin-top: 15px;
            }

            .col-sm-12 {
                width: 100%;
                padding: 10px 0;
            }

            @media print {
                body {
                    padding: 0;
                }

                .print-header,
                .row,
                .col-sm-12 {
                    page-break-inside: avoid;
                }

                h4 {
                    margin-top: 0;
                }
            }
        </style>

    </head>
    <body>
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
                        {{$invoice->id}}
                    </div>
                    <div class="col">
                        اصدار:
                        <small>
                            {!! $invoice->arabicDate() !!} - {{$invoice->time()}}
                        </small>

                    </div>
                    <div class="col">
                        تسليم:
                        {!! getArabicDate($invoice->DeliverDate) !!}
                    </div>
                    <div class="col">
                        الفرح:
                        {!! getArabicDate($invoice->WeddingDate) !!}
                    </div>
                    @if ($invoice->Type == 'rent')
                        <div class="col">
                            ميعاد الإسترداد:
                            {!! $invoice->BackDate != '' ? getArabicDate($invoice->BackDate) : 'لم تقم بإدخال تاريخ الاسترداد' !!}
                        </div>
                    @endif
                    <div class="col">
                        الموظف:
                        @if($invoice->salesMan != '')
                            <?php $lastElem = end($invoice->salesMan); ?>
                            @foreach($invoice->salesMan as $employee)
                                {{$employee->name}}
                                @if($lastElem != $employee) , @endif
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>


            <b>استلمت أنا:</b> {{$invoice->client->Name}} | <b>هاتف:</b> {{$invoice->client->phone}}
            <br>
            <b>الرقم القومى:</b> .....................................................................
            <br>
            <b>المقيم فى:</b> {{ $invoice->client->address == '' ? '-' : $invoice->client->address }}
            <br>
            <b>ماهو فستان:</b> ................................. <b>| موديل الفستان:</b> .............................
            <br>
            <b>وذلك لتأجيره المده من يوم:</b> {{ getArabicDate($invoice->DeliverDate) }}
            @if($invoice->BackDate != '')
                <b>حتى يوم:</b> {{ getArabicDate($invoice->BackDate)}}
            @endif
            {!! getSettingValue('DeleverPrinting') !!}
            <!--
            <b>ويكون قيمة الفستان:</b> ........................................... <b>التى تم دفعها عند استلام الفستان</b>
            <br><br>
            <b>فى حالة تلف الفستان أو تأخيره عن الموعد المتفق عليه يتم إحتساب إيجار جديد</b> ........................
            -->
            <br>
            <h4 style="text-align:center;margin-top:10px;margin-bottom:10px;">وهذا إقرار منى بالإستلام</h4>
            <div style="text-align:left;margin-top:10px;">
                <b>المستلم:</b> ..............................................
                <br>
                <b>التوقيع:</b> ..............................................
            </div>
        </div>
        <hr style="margin-bottom:0px;border: 0;border-top: 1px solid #000;">
        <div class="clearfix"></div>
        <div>
            {!! $invoice->branch->print_details ?? '-' !!}
        </div>
        <hr style="margin-bottom:0px;border: 0;border-top: 1px solid #000;">
        <div class="clearfix"></div>
        <div class="row clearfix">
            <div class="col-sm-12">
                {!!$invoice->branch->print_details ?? '-'!!}
            </div>
        </div>
        <script src="{{asset('AdminAssets/app-assets/vendors/js/vendors.min.js')}}"></script>
        <script>
            $(function () {
                'use strict';

                window.print();
            });
        </script>
    </body>
</html>