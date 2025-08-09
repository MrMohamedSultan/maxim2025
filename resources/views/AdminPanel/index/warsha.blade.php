@if (userCan(['reports_warsha_all','reports_warsha_branch']))
    <?php
        $warshaInvoices = App\Models\Invoice::orderBy('id','asc')->where('position', 'warsha');
        if (userCan(['reports_warsha_branch']) && !userCan(['reports_warsha_all'])) {
            $warshaInvoices = $warshaInvoices->where('branch_id',auth()->user()->branch_id);
        } elseif (userCan(['reports_warsha_self']) && !userCan(['reports_warsha_all'])  && !userCan(['reports_warsha_branch'])) {
            $warshaInvoices = $warshaInvoices->where('branch_id',auth()->user()->branch_id);
        }
        $warshaInvoices = $warshaInvoices->get();

    ?>
    <section id="divider-text-position">
        <div class="divider mb-1">
            <div class="divider-text">
                فواتير خاصة بك
            </div>
        </div>
    </section>

    <div class="content-body">
        <div class="row"  >
            <div class="col-12">
                <div class="card card-statistics mb-1">
                    <table class="table mb-0">
                        <thead>
                        <tr>
                            <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                            <th scope="col" class="text-nowrap">التاريخ</th>
                            <th scope="col" class="text-nowrap">رقم الفاتورة</th>
                            <th scope="col" class="text-nowrap">العميل</th>
                            <th scope="col" class="text-nowrap">المكان</th>
                            <th scope="col" class="text-nowrap">موظف البيع</th>
                            <th scope="col" class="text-nowrap">موظف الورشة</th>
                            <th scope="col" class="text-nowrap">أدوات</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $X = 1; ?>
                        @foreach ($warshaInvoices as $invoice)
                            <tr>
                                <td class="text-nowrap"><?php echo $X; $X++; ?></td>
                                <td class="text-nowrap">{{$invoice->InvoiceDate}}</td>
                                <td class="text-nowrap">{{$invoice->id}}</td>
                                <td class="text-nowrap">

                                {{$invoice->client != '' ? $invoice->client->name : '-'}}

                                </td>
                                <td class="text-nowrap">
                                    {{ $invoice->position }}
                                </td>
                                <td class="text-nowrap">
                                    <?php
                                        if ($invoice->salesMan()->where('user_position','sales')->count() > 0) {
                                            $salesman_html = '<ul>';
                                            foreach ($invoice->salesMan()->where('user_position','sales')->get() as $man_k => $man_v) {
                                                $salesman_html .= '<li>'.$man_v['name'].'</li>';
                                            }
                                            $salesman_html .= '</ul>';
                                        } else {
                                            echo '-';
                                        }
                                    ?>
                                </td>
                                <td class="text-nowrap">
                                    <?php
                                        if ($invoice->salesMan()->where('user_position','warsha')->count() > 0) {
                                            $warshaMan_html = '';
                                            foreach ($invoice->salesMan()->where('user_position','warsha')->get() as $man_k => $man_v) {
                                                $warshaMan_html .= $man_v['name'];
                                                if (($man_k+1) < $invoice->salesMan()->where('user_position','warsha')->count()) {
                                                    $warshaMan_html .= ', ';
                                                }
                                            }
                                        } else {
                                            $warshaMan_html = '-';
                                        }
                                        echo $warshaMan_html;
                                    ?>
                                </td>
                                <td>
                                    <a class="btn btn-sm btn-primary" href="{{route('admin.invoices.show', $invoice->id)}}">
                                        تفاصيل الفاتورة والمقاسات
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php
        $warshaInvoices = App\Models\Invoice::where('position', 'warshaPinding')->orderBy('id', 'desc')->get();
    ?>
    <section id="divider-text-position">
        <div class="divider mb-1">
            <div class="divider-text">
                فواتير الورشة
            </div>
        </div>
    </section>

    <div class="content-body">
        <div class="row"  >
            <div class="col-12">
                <div class="card card-statistics mb-1">
                    <table class="table mb-0">
                        <thead>
                        <tr>
                            <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                            <th scope="col" class="text-nowrap">التاريخ</th>
                            <th scope="col" class="text-nowrap">رقم الفاتورة</th>
                            <th scope="col" class="text-nowrap">العميل</th>
                            <th scope="col" class="text-nowrap">المكان</th>
                            <th scope="col" class="text-nowrap">موظف البيع</th>
                            <th scope="col" class="text-nowrap">موظف الورشة</th>
                            <th scope="col" class="text-nowrap">أدوات</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $X = 1; ?>
                        @foreach ($warshaInvoices as $invoice)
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
                                <td class="text-wrap">
                                    <small>{!! $invoice->arabicPosition() !!}</small>
                                </td>
                                <td class="text-nowrap">
                                    <?php
                                        if ($invoice->salesMan()->where('user_position','sales')->count() > 0) {
                                            $salesman_html = '<ul>';
                                            foreach ($invoice->salesMan()->where('user_position','sales')->get() as $man_k => $man_v) {
                                                $salesman_html .= '<li>'.$man_v['name'].'</li>';
                                            }
                                            $salesman_html .= '</ul>';
                                        } else {
                                            echo '-';
                                        }
                                    ?>
                                </td>
                                <td class="text-nowrap">
                                    <?php
                                        if ($invoice->salesMan()->where('user_position','warsha')->count() > 0) {
                                            $warshaMan_html = '';
                                            foreach ($invoice->salesMan()->where('user_position','warsha')->get() as $man_k => $man_v) {
                                                $warshaMan_html .= $man_v['name'];
                                                if (($man_k+1) < $invoice->salesMan()->where('user_position','warsha')->count()) {
                                                    $warshaMan_html .= ', ';
                                                }
                                            }
                                        } else {
                                            $warshaMan_html = '-';
                                        }
                                        echo $warshaMan_html;
                                    ?>
                                </td>
                                <td>
                                    <a class="btn btn-sm btn-primary" href="{{route('admin.invoices.show', $invoice->id)}}">
                                        تفاصيل الفاتورة والمقاسات
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endif
