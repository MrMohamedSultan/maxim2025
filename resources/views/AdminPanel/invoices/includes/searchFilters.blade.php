<!-- Modal -->
<div class="modal fade" id="search" tabindex="-1" aria-labelledby="searchLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="searchLabel">مرشحات البحث</h5>
            </div>
            {{Form::open(['method'=>'GET','url'=>route('admin.invoices.search')])}}
                <div class="modal-body">
                    <div class="row">
                        <div class="col-3">
                            <p>كود الفستان</p>
                            {{Form::text('productCode',isset($_GET['productCode']) ? $_GET['productCode'] : '',['id'=>'search_productCode','class'=>'form-control form-control-sm'])}}
                        </div>
                        <div class="col-3">
                            <p>اسم العميل</p>
                            {{Form::text('clientName',isset($_GET['clientName']) ? $_GET['clientName'] : '',['id'=>'search_clientName','class'=>'form-control form-control-sm'])}}
                        </div>
                        <div class="col-3">
                            <p>هاتف العميل</p>
                            {{Form::text('clientPhone',isset($_GET['clientPhone']) ? $_GET['clientPhone'] : '',['id'=>'search_clientPhone','class'=>'form-control form-control-sm'])}}
                        </div>
                        <div class="col-3">
                            <p>كود الفاتورة</p>
                            {{Form::text('invoiceId',isset($_GET['invoiceId']) ? $_GET['invoiceId'] : '',['id'=>'search_invoiceId','class'=>'form-control form-control-sm'])}}
                        </div>
                        <div class="col-12 mb-1"></div>
                        <div class="col-md-3 text-md-start">
                            <div class="mb-1">
                                <label class="form-label" for="search_fromDate">من تاريخ:</label>
                                {{Form::date('fromDate',isset($_GET['fromDate']) ? $_GET['fromDate'] : '',['id'=>'search_fromDate','class'=>'form-control form-control-sm'])}}
                            </div>
                        </div>
                        <div class="col-md-3 text-md-start">
                            <div class="mb-1">
                                <label class="form-label" for="search_toDate">إلى تاريخ:</label>
                                {{Form::date('toDate',isset($_GET['toDate']) ? $_GET['toDate'] : '',['id'=>'search_toDate','class'=>'form-control form-control-sm'])}}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">بحث</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                </div>
            {{Form::close()}}
        </div>
    </div>
</div>
