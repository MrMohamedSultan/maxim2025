@if (userCan(['casher']))
    <div class="content-body">
        <div class="row">
            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="avatar bg-light-success p-50 mb-1">
                            <div class="avatar-content">
                                <i data-feather="dollar-sign" class="avatar-icon"></i>
                            </div>
                        </div>
                        <h2 class="font-weight-bolder">{{ $UserTotalShiftSaleInvoices }}</h2>
                        <p class="card-text">فواتير المبيعات</p>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="avatar bg-light-success p-50 mb-1">
                            <div class="avatar-content">
                                <i data-feather="dollar-sign" class="avatar-icon"></i>
                            </div>
                        </div>
                        <h2 class="font-weight-bolder">{{ $UserTotalShiftRentInvoices }}</h2>
                        <p class="card-text">فواتير التأجير</p>
                    </div>
                </div>
            </div>


            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="avatar bg-light-success p-50 mb-1">
                            <div class="avatar-content">
                                <i data-feather="dollar-sign" class="avatar-icon"></i>
                            </div>
                        </div>
                        <h2 class="font-weight-bolder">{{ $UserTotalShiftPurchases }}</h2>
                        <p class="card-text">فواتير المشتريات</p>
                    </div>
                </div>
            </div>


            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="avatar bg-light-success p-50 mb-1">
                            <div class="avatar-content">
                                <i data-feather="minus-circle" class="avatar-icon"></i>
                            </div>
                        </div>
                        <h2 class="font-weight-bolder">{{ $UserTotalExpenses }}</h2>
                        <p class="card-text">المصروفات</p>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="avatar bg-light-success p-50 mb-1">
                            <div class="avatar-content">
                                <i data-feather="minus-circle" class="avatar-icon"></i>
                            </div>
                        </div>
                        <h2 class="font-weight-bolder">{{ $UserTotalAdvanceDeductions }}</h2>
                        <p class="card-text">السلف</p>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="avatar bg-light-success p-50 mb-1">
                            <div class="avatar-content">
                                <i data-feather="minus-circle" class="avatar-icon"></i>
                            </div>
                        </div>
                        <h2 class="font-weight-bolder">{{ $UserTotalShiftPurchasePaids }}</h2>
                        <p class="card-text">تسديدات الموردين </p>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="avatar bg-light-success p-50 mb-1">
                            <div class="avatar-content">
                                <i data-feather="plus-circle" class="avatar-icon"></i>
                            </div>
                        </div>
                        <h2 class="font-weight-bolder">{{ $UserTotalShiftSalePaids }}</h2>
                        <p class="card-text">تحصيلات المبيعات</p>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="avatar bg-light-success p-50 mb-1">
                            <div class="avatar-content">
                                <i data-feather="plus-circle" class="avatar-icon"></i>
                            </div>
                        </div>
                        <h2 class="font-weight-bolder">{{ $UserTotalShiftRentPaids }}</h2>
                        <p class="card-text">تحصيلات التأجير</p>
                    </div>
                </div>
            </div>


            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="avatar bg-light-success p-50 mb-1">
                            <div class="avatar-content">
                                <i data-feather="dollar-sign" class="avatar-icon"></i>
                            </div>
                        </div>
                        <h2 class="font-weight-bolder">{{ $TotalShiftSaleReturn }}</h2>
                        <p class="card-text">مردودات مبيعات</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="avatar bg-light-success p-50 mb-1">
                            <div class="avatar-content">
                                <i data-feather="dollar-sign" class="avatar-icon"></i>
                            </div>
                        </div>
                        <h2 class="font-weight-bolder">{{ $TotalShiftRentReturn }}</h2>
                        <p class="card-text">مردودات تأجير</p>
                    </div>
                </div>
            </div>

            @foreach(partenersDetails(date('m'), date('Y')) as $partener)
                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card text-center">
                        <div class="card-body">
                            <div class="avatar bg-light-success p-50 mb-1">
                                <div class="avatar-content">
                                    <i data-feather="dollar-sign" class="avatar-icon"></i>
                                </div>
                            </div>
                            <h2 class="font-weight-bolder">{{ $partener['accounts']['credit'] }}</h2>
                            <p class="card-text">إيداعات: {{$partener['name']}}</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card text-center">
                        <div class="card-body">
                            <div class="avatar bg-light-success p-50 mb-1">
                                <div class="avatar-content">
                                    <i data-feather="dollar-sign" class="avatar-icon"></i>
                                </div>
                            </div>
                            <h2 class="font-weight-bolder">{{ $partener['accounts']['debit'] }}</h2>
                            <p class="card-text">مسحوبات: {{$partener['name']}}</p>
                        </div>
                    </div>
                </div>
            @endforeach
            <?php $total = $UserTotalShiftCashPayments - ($UserTotalExpenses+$UserTotalAdvanceDeductions+$UserTotalShiftReturnPaids+$UserTotalShiftPurchasePaids); ?>

            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="avatar bg-light-success p-50 mb-1">
                            <div class="avatar-content">
                                <i data-feather="dollar-sign" class="avatar-icon"></i>
                            </div>
                        </div>
                        <h2 class="font-weight-bolder">{{ $total }}</h2>
                        <p class="card-text">رصيد العهدة</p>
                    </div>
                </div>
            </div>

            <?php /*
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header text-left">
                        <h4>
                            طلب تقفيل خزنة
                        </h4>
                        <small>اكتب عدد الأوراق أو القطع النقدية فقط وسيقوم النظام بحساب الإجمالي تلقائياً</small>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('EndShift') }}" method="post">
                            @csrf
                            <div class='row'>
                                <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                                <input type="hidden" name="totals['TotalSaleInvoices']" value="{{ $UserTotalShiftSaleInvoices }}">
                                <input type="hidden" name="totals['TotalRentInvoices']" value="{{ $UserTotalShiftRentInvoices }}">
                                <input type="hidden" name="totals['TotalShiftSaleReturn']" value="{{ $TotalShiftSaleReturn }}">
                                <input type="hidden" name="totals['TotalShiftRentReturn']" value="{{ $TotalShiftRentReturn }}">
                                <input type="hidden" name="totals['TotalPurchases']" value="{{ $UserTotalShiftPurchases }}">
                                <input type="hidden" name="totals['TotalReturnPurchases']" value="{{ $UserTotalShiftPurchaseReturns }}">
                                <input type="hidden" name="totals['TotalIncomeSale']" value="{{ $UserTotalShiftSalePaids }}">
                                <input type="hidden" name="totals['TotalIncomeRent']" value="{{ $UserTotalShiftRentPaids }}">
                                <input type="hidden" name="totals['TotalIncomeSupplier']" value="{{ $UserTotalShiftPurchaseReturnsPaids }}">
                                <input type="hidden" name="totals['TotalOutcomeClients']" value="{{ $UserTotalShiftReturnPaids }}">
                                <input type="hidden" name="totals['TotalOutcomeSupplier']" value="{{ $UserTotalShiftPurchasePaids }}">
                                <input type="hidden" name="totals['TotalOutcomeExpenses']" value="{{ $UserTotalExpenses }}">
                                <input type="hidden" name="totals['TotalOutcomeAdvise']" value="{{ $UserTotalAdvanceDeductions }}">
                                <input type="hidden" name="balance" value="{{ $total }}">
                                <div class="col-md-2">
                                    <label for="smallInput">رصيد ماتم تحصيله نقداً</label>
                                    <input name="balanceTotal" value="{{ $total }}" class="form-control form-control-sm" disabled type="number">
                                </div>
                                <div class="col-md-2">
                                    <label for="smallInput">200 جنية</label>
                                    <input name="_200" id="_200" class="form-control form-control-sm collect" onkeyup="totalshiftCollection()" type="number" value="0">
                                </div>
                                <div class="col-md-2">
                                    <label for="smallInput">100 جنية</label>
                                    <input name="_100" id="_100" class="form-control form-control-sm collect" onkeyup="totalshiftCollection()" type="number" value="0">
                                </div>
                                <div class="col-md-2">
                                    <label for="smallInput">50 جنية</label>
                                    <input name="_50" id="_50" class="form-control form-control-sm collect" onkeyup="totalshiftCollection()" type="number" value="0">
                                </div>
                                <div class="col-md-2">
                                    <label for="smallInput">20 جنية</label>
                                    <input name="_20" id="_20" class="form-control form-control-sm collect" onkeyup="totalshiftCollection()" type="number" value="0">
                                </div>
                                <div class="col-md-2">
                                    <label for="smallInput">10 جنية</label>
                                    <input name="_10" id="_10" class="form-control form-control-sm collect" onkeyup="totalshiftCollection()" type="number" value="0">
                                </div>
                                <div class="col-md-2">
                                    <label for="smallInput">5 جنية</label>
                                    <input name="_5" id="_5" class="form-control form-control-sm collect" onkeyup="totalshiftCollection()" type="number" value="0">
                                </div>
                                <div class="col-md-2">
                                    <label for="smallInput">1 جنية</label>
                                    <input name="_1" id="_1" class="form-control form-control-sm collect" onkeyup="totalshiftCollection()" type="number" value="0">
                                </div>
                                <div class="col-md-2">
                                    <label for="smallInput">50 قرش</label>
                                    <input name="half_pound" id="half_pound" class="form-control form-control-sm collect" onkeyup="totalshiftCollection()" type="number" value="0">
                                </div>
                                <div class="col-md-2">
                                    <label for="smallInput">25 قرش</label>
                                    <input name="quarter_pound" id="quarter_pound" class="form-control form-control-sm collect" onkeyup="totalshiftCollection()" type="number" value="0">
                                </div>
                                <div class="col-md-2">
                                    <label for="smallInput">الإجمالي</label>
                                    <h6><span id="totalCredit"></span></h6>
                                </div>
                                <div class="col-md-2 mt-2">
                                    <button type="submit" class="form-control btn-primary form-control-sm finalButton" disabled>حفظ</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <section id="nav-filled">
                            <div class="row match-height">
                                <!-- Filled Tabs starts -->
                                <div class="col-xl-12 col-lg-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4 class="card-title">التفاصيل</h4>
                                        </div>
                                        <div class="card-body">
                                            <!-- Nav tabs -->
                                            <ul class="nav nav-tabs nav-fill" id="myTab" role="tablist">
                                                <li class="nav-item">
                                                    <a class="nav-link active" id="UserShiftSaleInvoices-tab-fill" data-toggle="tab" href="#UserShiftSaleInvoices-fill" role="tab" aria-controls="UserShiftSaleInvoices-fill" aria-selected="true">تحصيلات مبيعات وإيجار</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" id="UserShiftReturnInvoices-tab-fill" data-toggle="tab" href="#UserShiftReturnInvoices-fill" role="tab" aria-controls="UserShiftReturnInvoices-fill" aria-selected="false">المرتجعات</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" id="UserShiftPurchases-tab-fill" data-toggle="tab" href="#UserShiftPurchases-fill" role="tab" aria-controls="UserShiftPurchases-fill" aria-selected="false">المشتريات</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" id="UserShiftPurchaseReturns-tab-fill" data-toggle="tab" href="#UserShiftPurchaseReturns-fill" role="tab" aria-controls="UserShiftPurchaseReturns-fill" aria-selected="false">مرتجعات المشتريات</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" id="UserAdvanceDeductions-tab-fill" data-toggle="tab" href="#UserAdvanceDeductions-fill" role="tab" aria-controls="UserAdvanceDeductions-fill" aria-selected="false">المصروفات</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" id="UserExpenses-tab-fill" data-toggle="tab" href="#UserExpenses-fill" role="tab" aria-controls="UserExpenses-fill" aria-selected="false">السلف</a>
                                                </li>
                                            </ul>

                                            <!-- Tab panes -->
                                            <div class="tab-content pt-1">
                                                <div class="tab-pane active" id="UserShiftSaleInvoices-fill" role="tabpanel" aria-labelledby="UserShiftSaleInvoices-tab-fill">
                                                    test1111111
                                                </div>
                                                <div class="tab-pane" id="UserShiftRentInvoices-fill" role="tabpanel" aria-labelledby="UserShiftRentInvoices-tab-fill">
                                                    test2222222
                                                </div>
                                                <div class="tab-pane" id="UserShiftReturnInvoices-fill" role="tabpanel" aria-labelledby="UserShiftReturnInvoices-tab-fill">
                                                    test3333333
                                                </div>
                                                <div class="tab-pane" id="UserShiftPurchases-fill" role="tabpanel" aria-labelledby="UserShiftPurchases-tab-fill">
                                                    test4444444
                                                </div>
                                                <div class="tab-pane" id="UserShiftPurchaseReturns-fill" role="tabpanel" aria-labelledby="UserShiftPurchaseReturns-tab-fill">
                                                    test5555555
                                                </div>
                                                <div class="tab-pane" id="UserAdvanceDeductions-fill" role="tabpanel" aria-labelledby="UserAdvanceDeductions-tab-fill">
                                                    test666666
                                                </div>
                                                <div class="tab-pane" id="UserExpenses-fill" role="tabpanel" aria-labelledby="UserExpenses-tab-fill">
                                                    test777777
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Filled Tabs ends -->

                            </div>
                        </section>
                    </div>
                </section>
                <!-- Basic Tabs end -->
                    </div>
                </div>
            </div>
            */ ?>
        </div>
    </div>
@endif
