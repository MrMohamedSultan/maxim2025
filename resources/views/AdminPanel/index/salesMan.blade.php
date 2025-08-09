@if (userCan(['salesMan']))
    <div class="content-body">
        <div class="row">
            <a href="{{ route('invoices.create.sale') }}" class="btn btn-primary col-md-2 mr-1">إضافة فاتورة بيع</a>
            <a href="{{ route('invoices.create') }}" class="btn btn-info col-md-2 mr-1">إضافة فاتورة إيجار</a>
            <a href="{{ route('invoices.return.create') }}" class="btn btn-danger col-md-2 mr-1">إضافة فاتورة مرتجع</a>
        </div>
        <div class="row mt-2">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">فواتير البيع:</h4>
                    </div>
                    <table class="table mb-0">
                        <thead>
                        <tr>
                            <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                            <th scope="col" class="text-nowrap">التاريخ</th>
                            <th scope="col" class="text-nowrap">رقم الفاتورة</th>
                            <th scope="col" class="text-nowrap">العميل</th>
                            <th scope="col" class="text-nowrap">المكان</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $X = 1; ?>
                        @foreach ($salesManSaleInvoices as $invoice)
                            <tr>
                                <td class="text-nowrap"><?php echo $X; $X++; ?></td>
                                <td class="text-nowrap">{{$invoice->InvoiceDate}}</td>
                                <td class="text-nowrap">{{$invoice->id}}</td>
                                <td class="text-nowrap">
                                    <?php
                                    $client = App\Models\clients::where('id', $invoice->ClientID)->first();
                                    ?>
                                    @if($client)
                                        {{$client->Name}}
                                    @else
                                        <span class="text-danger">تم حذف العميل</span>
                                    @endif

                                </td>
                                <td class="text-nowrap">
                                    {{ $invoice->position }}
                                </td>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">فواتير التأجير:</h4>
                    </div>
                    <table class="table mb-0">
                        <thead>
                        <tr>
                            <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                            <th scope="col" class="text-nowrap">التاريخ</th>
                            <th scope="col" class="text-nowrap">رقم الفاتورة</th>
                            <th scope="col" class="text-nowrap">العميل</th>
                            <th scope="col" class="text-nowrap">المكان</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $X = 1; ?>
                        @foreach ($salesManRentInvoices as $invoice)
                            <tr>
                                <td class="text-nowrap"><?php echo $X; $X++; ?></td>
                                <td class="text-nowrap">{{$invoice->InvoiceDate}}</td>
                                <td class="text-nowrap">{{$invoice->id}}</td>
                                <td class="text-nowrap">
                                    <?php
                                    $client = App\Models\clients::where('id', $invoice->ClientID)->first();
                                    ?>
                                    @if($client)
                                        {{$client->Name}}
                                    @else
                                        <span class="text-danger">تم حذف العميل</span>
                                    @endif

                                </td>
                                <td class="text-nowrap">
                                    {{ $invoice->position }}
                                </td>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">فواتير المرتجعات:</h4>
                    </div>
                    <table class="table mb-0">
                        <thead>
                        <tr>
                            <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                            <th scope="col" class="text-nowrap">التاريخ</th>
                            <th scope="col" class="text-nowrap">رقم الفاتورة</th>
                            <th scope="col" class="text-nowrap">العميل</th>
                            <th scope="col" class="text-nowrap">المكان</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $X = 1; ?>
                        @foreach ($salesManReturnInvoices as $invoice)
                            <tr>
                                <td class="text-nowrap"><?php echo $X; $X++; ?></td>
                                <td class="text-nowrap">{{$invoice->InvoiceDate}}</td>
                                <td class="text-nowrap">{{$invoice->id}}</td>
                                <td class="text-nowrap">
                                    <?php
                                    $client = App\Models\clients::where('id', $invoice->ClientID)->first();
                                    ?>
                                    @if($client)
                                        {{$client->Name}}
                                    @else
                                        <span class="text-danger">تم حذف العميل</span>
                                    @endif

                                </td>
                                <td class="text-nowrap">
                                    {{ $invoice->position }}
                                </td>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endif
