@extends('AdminPanel.layouts.master')

@section('content')


@if(userCan(['Admin','TodayStatistics']))
<section id="divider-text-position">
    <div class="divider mb-1">
    <div class="divider-text">
        إحصائيات اليوم
    </div>
    </div>
</section>
<?php $adminStatistics = getAdminStatistics(); ?>
<!-- Statistics card section -->
<section id="statistics-card">
    <!-- Miscellaneous Charts -->
    <div class="row match-height">
        <div class="col-lg-12 col-12">
            <div class="card card-statistics mb-1">
                <div class="card-body statistics-body">
                    <div class="row">
                        <div class="col-md-2 col-sm-6 col-12 mb-1 pr-0 pl-0">
                            <div class="d-flex flex-row">
                                <div class="avatar bg-light-success me-2">
                                    <div class="avatar-content">
                                        <i data-feather="dollar-sign" class="avatar-icon"></i>
                                    </div>
                                </div>
                                <div class="my-auto">
                                    <h4 class="fw-bolder mb-0">{{number_format($adminStatistics['TotalShiftSaleInvoices'])}}</h4>
                                    <p class="card-text font-small-3 mb-0">إجمالي مبيعات</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6 col-12 mb-1 pr-0 pl-0">
                            <div class="d-flex flex-row">
                                <div class="avatar bg-light-success me-2">
                                    <div class="avatar-content">
                                        <i data-feather="dollar-sign" class="avatar-icon"></i>
                                    </div>
                                </div>
                                <div class="my-auto">
                                    <h4 class="fw-bolder mb-0">{{number_format($adminStatistics['TotalShiftSaleReturn'])}}</h4>
                                    <p class="card-text font-small-3 mb-0">مردودات مبيعات</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6 col-12 mb-1 pr-0 pl-0">
                            <div class="d-flex flex-row">
                                <div class="avatar bg-light-success me-2">
                                    <div class="avatar-content">
                                        <i data-feather="dollar-sign" class="avatar-icon"></i>
                                    </div>
                                </div>
                                <div class="media-body my-auto">
                                    <h4 class="font-weight-bolder mb-0">{{number_format($adminStatistics['TotalShiftRentInvoices'])}}</h4>
                                    <p class="card-text font-small-3 mb-0">إجمالي إيجار</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6 col-12 mb-1 pr-0 pl-0">
                            <div class="d-flex flex-row">
                                <div class="avatar bg-light-success me-2">
                                    <div class="avatar-content">
                                        <i data-feather="dollar-sign" class="avatar-icon"></i>
                                    </div>
                                </div>
                                <div class="my-auto">
                                    <h4 class="fw-bolder mb-0">{{number_format($adminStatistics['TotalShiftRentReturn'])}}</h4>
                                    <p class="card-text font-small-3 mb-0">مردودات إيجار</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6 col-12 mb-1 pr-0 pl-0">
                            <div class="d-flex flex-row">
                                <div class="avatar bg-success me-2">
                                    <div class="avatar-content">
                                        <i data-feather="dollar-sign" class="avatar-icon"></i>
                                    </div>
                                </div>
                                <div class="media-body my-auto">
                                    <h4 class="font-weight-bolder mb-0">{{number_format($adminStatistics['TotalShiftSalePaids'])}}</h4>
                                    <p class="card-text font-small-3 mb-0">تحصيلات المبيعات</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6 col-12 mb-1 pr-0 pl-0">
                            <div class="d-flex flex-row">
                                <div class="avatar bg-success me-2">
                                    <div class="avatar-content">
                                        <i data-feather="dollar-sign" class="avatar-icon"></i>
                                    </div>
                                </div>
                                <div class="media-body my-auto">
                                    <h4 class="font-weight-bolder mb-0">{{number_format($adminStatistics['TotalShiftRentPaids'])}}</h4>
                                    <p class="card-text font-small-3 mb-0">تحصيلات الإيجار</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6 col-12 mb-1 pr-0 pl-0">
                            <div class="d-flex flex-row">
                                <div class="avatar bg-light-success me-2">
                                    <div class="avatar-content">
                                        <i data-feather="dollar-sign" class="avatar-icon"></i>
                                    </div>
                                </div>
                                <div class="media-body my-auto">
                                    <h4 class="font-weight-bolder mb-0">{{number_format($adminStatistics['TotalShiftSaleReturn'] + $adminStatistics['TotalShiftRentReturn'])}}</h4>
                                    <p class="card-text font-small-3 mb-0">إجمالي المردودات</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6 col-12 mb-1 pr-0 pl-0">
                            <div class="d-flex flex-row">
                                <div class="avatar bg-success me-2">
                                    <div class="avatar-content">
                                        <i data-feather="dollar-sign" class="avatar-icon"></i>
                                    </div>
                                </div>
                                <div class="media-body my-auto">
                                    <h4 class="font-weight-bolder mb-0">{{number_format($adminStatistics['netTotal'])}}</h4>
                                    <p class="card-text font-small-3 mb-0">خزينة الكاشير</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2 col-sm-6 col-12 mb-1 pr-0 pl-0">
                            <div class="d-flex flex-row">
                                <div class="avatar bg-light-danger me-2">
                                    <div class="avatar-content">
                                        <i data-feather="dollar-sign" class="avatar-icon"></i>
                                    </div>
                                </div>
                                <div class="media-body my-auto">
                                    <h4 class="font-weight-bolder mb-0">{{number_format(checkSafeCredit('all','all'))}}</h4>
                                    <p class="card-text font-small-3 mb-0">الخزينة الرئيسية</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6 col-12 mb-1 pr-0 pl-0">
                            <div class="d-flex flex-row">
                                <div class="avatar bg-light-danger me-2">
                                    <div class="avatar-content">
                                        <i data-feather="dollar-sign" class="avatar-icon"></i>
                                    </div>
                                </div>
                                <div class="media-body my-auto">
                                    <h4 class="font-weight-bolder mb-0">{{number_format(supplierCredit('all'))}}</h4>
                                    <p class="card-text font-small-3 mb-0">الموردين</p>
                                </div>
                            </div>
                        </div>
                        {{-- @foreach(partenersList() as $partener)
                            <div class="col-md-2 col-sm-6 col-12 mb-1 pr-0 pl-0">
                                <div class="d-flex flex-row">
                                    <div class="avatar bg-danger me-2">
                                        <div class="avatar-content">
                                            <i data-feather="dollar-sign" class="avatar-icon"></i>
                                        </div>
                                    </div>
                                    <div class="media-body my-auto">
                                        <h4 class="font-weight-bolder mb-0">{{number_format($partener->account() != '' ? $partener->account()->totalCredit() : 0)}}</h4>
                                        <p class="card-text font-small-3 mb-0">جاري: {{$partener->name}}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ Miscellaneous Charts -->
</section>
@endif

@if (userCan(['Admin',
                            'add_invoice']))
    <section id="divider-text-position">
        <div class="divider mb-1">
            <div class="divider-text">
                ماذا تريد أن تفعل؟!
            </div>
        </div>
    </section>
    <!-- Statistics card section -->
    <section id="statistics-card">
        <!-- Miscellaneous Charts -->
        <div class="row match-height">
            <div class="col-lg-12 col-12">
                <div class="card card-statistics mb-1">
                    <div class="card-body statistics-body">
                        <div class="row">

                            <div class="col-md-3">
                                <a href="{{route('admin.expenses')}}" class="btn btn-outline-secondary round waves-effect btn-block mb-1">

                                    المصروفات
                                </a>
                            </div>

                            <div class="col-md-3">
                                <a href="{{route('admin.invoices.create.sale',['barcode'=>'yes'])}}" class="btn btn-outline-secondary round waves-effect btn-block mb-1">

                                    بيع باركود
                                </a>
                            </div>

                            <?php $categories = App\Models\Category::orderBy('id', 'asc')->get(); ?>

                            @foreach( $categories as $category )
                                @if($category->isSale == 'yes')
                                    <div class="col-md-3">
                                        <a href="{{route('admin.invoices.create.sale',['dress'=>$category->isSize,'cate'=>$category->id])}}" class="btn btn-outline-secondary round waves-effect btn-block mb-1">

                                            بيع {{$category->name}}
                                        </a>
                                    </div>
                                @endif
                                @if($category->isRent == 'yes')
                                    <div class="col-md-3">
                                        <a href="{{route('admin.invoices.create',['dress'=>$category->isSize,'cate'=>$category->id])}}" class="btn btn-outline-secondary round waves-effect btn-block mb-1">

                                            إيجار {{$category->name}}
                                        </a>
                                    </div>
                                @endif
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--/ Miscellaneous Charts -->
    </section>
@endif

@if (userCan(['Admin',
                            'unpaid_invoices',
                            'late_retrieve_products',
                            'today_delivered_products',
                            'late_deliver_products',
                            'today_retrieved_products']))
<section id="divider-text-position">
    <div class="divider mb-1">
        <div class="divider-text">
            فواتير اليوم
        </div>
    </div>
</section>
<!-- Statistics card section -->
<section id="statistics-card">
    <!-- Miscellaneous Charts -->
    <div class="row match-height">
        @if (userCan(['Admin',
                                        'unpaid_invoices',
                                        'late_retrieve_products',
                                        'today_delivered_products',
                                        'late_deliver_products']))
            <div class="col-lg-7 col-12">
                <div class="card card-statistics mb-1">
                    <div class="card-header">
                        <h4 class="card-title">تسليم فواتير</h4>
                        <!-- <div class="d-flex align-items-center">
                            <p class="card-text mr-25 mb-0">Updated 1 month ago</p>
                        </div> -->
                    </div>
                    <div class="card-body statistics-body">
                        <div class="row">
                            <?php
                            /**
                             *
                             * فواتير تم إنشائها ولم يتم دفع أي مبالغ مالية فيها
                             *
                             */
                            ?>
                            @if (userCan(['Admin', 'unpaid_invoices']))
                                <?php
                                    $invoices = App\Models\Invoice::doesntHave('invoicePayments');
                                    if (!userCan(['invoices_view_all'])) {
                                        $invoices = $invoices->where('branch_id',auth()->user()->branch_id);
                                    }
                                    $invoices = $invoices->get();
                                ?>
                                <div class="col-md-4 col-sm-6 col-12 mb-1 pr-0 pl-0">
                                    <div class="d-flex flex-row" data-bs-toggle="modal" data-bs-target="#vouchersPayment">
                                        <div class="avatar bg-light-info me-1">
                                            <div class="avatar-content">
                                                <i data-feather="dollar-sign" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto">
                                            <h4 class="font-weight-bolder mb-0">{{count($invoices)}}</h4>
                                            <p class="card-text font-small-3 mb-0">فواتير للتحصيل</p>
                                        </div>
                                    </div>
                                    <!-- Modal -->
                                    <div class="modal fade" id="vouchersPayment" tabindex="-1" aria-labelledby="vouchersPaymentLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-xl">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="vouchersPaymentLabel">فواتير للتحصيل</h5>
                                                </div>
                                                <div class="modal-body">
                                                    <table class="table mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                                                                <th scope="col" class="text-nowrap">التاريخ</th>
                                                                <th scope="col" class="text-nowrap">العميل</th>
                                                                <th scope="col" class="text-nowrap">الأصناف</th>
                                                                <th scope="col" class="text-nowrap">الإجمالي/المدفوع</th>
                                                                <th scope="col" class="text-nowrap">الموظف</th>
                                                                <th scope="col" class="text-nowrap">حالة الفاتورة</th>
                                                                @if (userCan(['Admin', 'view_invoice_details' ,'edit_invoice', 'delete_invoice']))
                                                                    <th scope="col" class="text-nowrap">أدوات</th>
                                                                @endif
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $X = 1; ?>
                                                            @foreach ($invoices as $invoice)
                                                                @include('AdminPanel.layouts.vouchersIncludes.dressVoucherTableElement',['invoiceType'=>$invoice->Status,'productType'=>$invoice->productType,'invoiceID'=>$invoice->id])
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">إغلاق</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (userCan(['Admin', 'today_delivered_products']))
                                <?php
                                    /**
                                     *
                                     * فواتير الفساتين التي يتم تسليمها اليوم
                                     *
                                     */
                                    $X = 1;
                                    $today = date('Y-m-d');
                                    $invoices = App\Models\Invoice::where('DeliverDate', $today)->where( 'position','!=','client');
                                    if (!userCan(['invoices_view_all'])) {
                                        $invoices = $invoices->where('branch_id',auth()->user()->branch_id);
                                    }
                                    $invoices = $invoices->get();
                                ?>
                                <div class="col-md-4 col-sm-6 col-12 mb-1 pr-0 pl-0">
                                    <div class="d-flex flex-row" data-bs-toggle="modal" data-bs-target="#vouchersToDeleverToday">
                                        <div class="avatar bg-light-warning me-1">
                                            <div class="avatar-content">
                                                <i data-feather="shopping-cart" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto">
                                            <h4 class="font-weight-bolder mb-0">{{count($invoices)}}</h4>
                                            <p class="card-text font-small-3 mb-0">تسليم فساتين اليوم</p>
                                        </div>
                                    </div>
                                    <!-- Modal -->
                                    <div class="modal fade" id="vouchersToDeleverToday" tabindex="-1" aria-labelledby="vouchersToDeleverTodayLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-xl">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="vouchersToDeleverTodayLabel">فواتير فساتين يتم تسليمها اليوم {{$today}} للعميل</h5>
                                                </div>
                                                <div class="modal-body">
                                                    <table class="table mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                                                                <th scope="col" class="text-nowrap">التاريخ</th>
                                                                <th scope="col" class="text-nowrap">العميل</th>
                                                                <th scope="col" class="text-nowrap">الأصناف</th>
                                                                <th scope="col" class="text-nowrap">الإجمالي/المدفوع</th>
                                                                <th scope="col" class="text-nowrap">الموظف</th>
                                                                <th scope="col" class="text-nowrap">حالة الفاتورة</th>
                                                                @if (userCan(['Admin', 'deliver_products']))
                                                                    <th scope="col" class="text-nowrap">أدوات</th>
                                                                @endif
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($invoices as $invoice)
                                                                @include('AdminPanel.layouts.vouchersIncludes.dressVoucherTableElement',['invoiceType'=>$invoice->Status,'productType'=>$invoice->productType,'invoiceID'=>$invoice->id])
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">إغلاق</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (userCan(['Admin', 'late_deliver_products']))
                                    <?php
                                        $X = 1;
                                        $today = date('Y-m-d');
                                        $invoices = App\Models\Invoice::where('DeliverDate','<', $today)
                                                                        ->where( 'position','!=','client');
                                        if (!userCan(['invoices_view_all'])) {
                                            $invoices = $invoices->where('branch_id',auth()->user()->branch_id);
                                        }
                                        $invoices = $invoices->get();
                                    ?>
                                <div class="col-md-4 col-sm-6 col-12 mb-1 pr-0 pl-0">
                                    <div class="d-flex flex-row" data-bs-toggle="modal" data-bs-target="#vouchersLateToDelever">
                                        <div class="avatar bg-light-danger me-1">
                                            <div class="avatar-content">
                                                <i data-feather="shopping-cart" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto">
                                            <h4 class="font-weight-bolder mb-0">{{count($invoices)}}</h4>
                                            <p class="card-text font-small-3 mb-0">تسليم فساتين متأخره</p>
                                        </div>
                                    </div>
                                    <!-- Modal -->
                                    <div class="modal fade" id="vouchersLateToDelever" tabindex="-1" aria-labelledby="vouchersLateToDeleverLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-xl">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="vouchersLateToDeleverLabel">فواتير فساتين تم التأخر عن ميعاد تسليمها للعميل</h5>
                                                </div>
                                                <div class="modal-body">
                                                    <table class="table mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                                                                <th scope="col" class="text-nowrap">التاريخ</th>
                                                                <th scope="col" class="text-nowrap">العميل</th>
                                                                <th scope="col" class="text-nowrap">الأصناف</th>
                                                                <th scope="col" class="text-nowrap">الإجمالي/المدفوع</th>
                                                                <th scope="col" class="text-nowrap">الموظف</th>
                                                                <th scope="col" class="text-nowrap">حالة الفاتورة</th>
                                                                @if (userCan(['Admin', 'deliver_products']))
                                                                    <th scope="col" class="text-nowrap">أدوات</th>
                                                                @endif
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php //$X = 1;?>
                                                            @foreach ($invoices as $invoice)
                                                                @include('AdminPanel.layouts.vouchersIncludes.dressVoucherTableElement',['invoiceType'=>$invoice->Status,'productType'=>$invoice->productType,'invoiceID'=>$invoice->id])
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">إغلاق</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (userCan(['Admin',
                                        'today_retrieved_products',
                                        'late_retrieve_products']))
            <div class="col-lg-5 col-12">
                <div class="card card-statistics mb-1">
                    <div class="card-header">
                        <h4 class="card-title">استرداد الفساتين</h4>
                        <!-- <div class="d-flex align-items-center">
                            <p class="card-text mr-25 mb-0">Updated 1 month ago</p>
                        </div> -->
                    </div>
                    <div class="card-body statistics-body">
                        <div class="row">
                            @if (userCan(['Admin', 'today_retrieved_products']))

                                <?php
                                    $X = 1;
                                    $today = date('Y-m-d');
                                    $rental_days = App\Models\RentalDay::where('BackDate', $today );
                                        if (!userCan(['invoices_view_all'])) {
                                            $rental_days = $rental_days->where('branch_id',auth()->user()->branch_id);
                                        }
                                        $rental_days = $rental_days->get();
                                ?>
                                <div class="col-md-6 col-sm-6 col-12 mb-1 pr-0 pl-0">
                                    <div class="d-flex flex-row" data-bs-toggle="modal" data-bs-target="#vouchersToReturnToday">
                                        <div class="avatar bg-info me-1">
                                            <div class="avatar-content">
                                                <i data-feather="shopping-cart" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto">
                                            <h4 class="font-weight-bolder mb-0">{{count($rental_days)}}</h4>
                                            <p class="card-text font-small-3 mb-0">استرداد فساتين اليوم</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Modal -->
                                <div class="modal fade" id="vouchersToReturnToday" tabindex="-1" aria-labelledby="vouchersToReturnTodayLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-xl">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="vouchersToReturnTodayLabel">فواتير فساتين يتم استردادها من العميل اليوم</h5>
                                            </div>
                                            <div class="modal-body">
                                                <table class="table mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                                                            <th scope="col" class="text-nowrap">التاريخ</th>
                                                            <th scope="col" class="text-nowrap">العميل</th>
                                                            <th scope="col" class="text-nowrap">الأصناف</th>
                                                            <th scope="col" class="text-nowrap">الإجمالي/المدفوع</th>
                                                            <th scope="col" class="text-nowrap">الموظف</th>
                                                            <th scope="col" class="text-nowrap">حالة الفاتورة</th>
                                                            @if (userCan(['Admin', 'restore_products']))
                                                                <th scope="col" class="text-nowrap">أدوات</th>
                                                            @endif
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php //$X = 1;?>
                                                        @foreach ($rental_days as $rental_day)
                                                            @include('AdminPanel.layouts.vouchersIncludes.dressVoucherTableElement',['invoiceType'=>'rent','productType'=>'dress','invoiceID'=>$rental_day->InvoiceID,'rental_day'=>$rental_day])
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">إغلاق</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if (userCan(['Admin', 'late_retrieve_products']))
                                <?php
                                    $X = 1;
                                    $today = date('Y-m-d');
                                    // $rental_days = App\Models\RentalDay::where(['BackDate'=> $today, 'isBack'=>'no')->get();
                                    $rental_days = App\Models\RentalDay::where('BackDate','<', $today);
                                        if (!userCan(['invoices_view_all'])) {
                                            $rental_days = $rental_days->where('branch_id',auth()->user()->branch_id);
                                        }
                                        $rental_days = $rental_days->get();
                                ?>
                                <div class="col-md-6 col-sm-6 col-12 mb-1 pr-0 pl-0">
                                    <div class="d-flex flex-row" data-bs-toggle="modal" data-bs-target="#vouchersLateToReturn">
                                        <div class="avatar bg-danger me-1">
                                            <div class="avatar-content">
                                                <i data-feather="shopping-cart" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto">
                                            <h4 class="font-weight-bolder mb-0">{{count($rental_days)}}</h4>
                                            <p class="card-text font-small-3 mb-0">استرداد فساتين متأخره</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Modal -->
                                <div class="modal fade" id="vouchersLateToReturn" tabindex="-1" aria-labelledby="vouchersLateToReturnLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-xl">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="vouchersLateToReturnLabel">فواتير فساتين يتم استردادها من العميل متأخره عن اليوم</h5>
                                            </div>
                                            <div class="modal-body">
                                                <table class="table mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                                                            <th scope="col" class="text-nowrap">التاريخ</th>
                                                            <th scope="col" class="text-nowrap">العميل</th>
                                                            <th scope="col" class="text-nowrap">الأصناف</th>
                                                            <th scope="col" class="text-nowrap">الإجمالي/المدفوع</th>
                                                            <th scope="col" class="text-nowrap">الموظف</th>
                                                            <th scope="col" class="text-nowrap">حالة الفاتورة</th>
                                                            @if (userCan(['Admin', 'restore_products']))
                                                                <th scope="col" class="text-nowrap">أدوات</th>
                                                            @endif
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($rental_days as $rental_day)
                                                            @include('AdminPanel.layouts.vouchersIncludes.dressVoucherTableElement',['invoiceType'=>'rent','productType'=>'dress','invoiceID'=>$rental_day->InvoiceID, 'rental_day'=>$rental_day])
                                                        @endforeach
                                                    </tbody>
                                                </table>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">إغلاق</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
    <!--/ Miscellaneous Charts -->
</section>
@endif

@include('AdminPanel.index.warsha')


@stop


@section('scripts')
    <script src="{{asset('public/assets/app-assets/vendors/js/extensions/swiper.min.js')}}"></script>
    <script src="{{asset('public/assets/app-assets/js/scripts/extensions/ext-component-swiper.js')}}"></script>

    <link rel="stylesheet" type="text/css" href="{{asset('public/assets/app-assets/vendors/css/extensions/swiper.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('public/assets/app-assets/css-rtl/plugins/extensions/ext-component-swiper.css')}}">
    <style>
        .hoverHand {
            cursor: pointer;
        }
        td {
            font-size:12px !important;
        }
    </style>
@stop
