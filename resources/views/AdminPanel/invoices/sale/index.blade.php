@extends('AdminPanel.layouts.master')
@section('content')


    <!-- Bordered table start -->
    <div class="row" id="table-bordered">
        <div class="col-12">
            {{Form::open(['url'=>route('admin.invoices.position')])}}
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <?php
                                    $actionsList = [
                                        '' => 'اختر الإجراء',
                                        'delete' => 'حذف',
                                        'warshaPinding' => 'نقل إلى الورشة',
                                        'toRent' => 'نقل إلى الإيجار'
                                    ];
                                ?>
                                {{Form::select('position',$actionsList,'',['class'=>'form-control m-1','required'])}}
                            </div>
                            <div class="col-3">
                                <button type="submit" class="btn btn-md btn-warning m-1">
                                    تنفيذ
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="text-nowrap text-center">#</th>
                                            <th scope="col" class="text-wrap text-center">
                                                تاريخ
                                                <br>
                                                <input type="checkbox" id="checkAll">
                                                رقم الفاتورة
                                            </th>
                                            <th scope="col" class="text-nowrap">العميل</th>
                                            <th scope="col" class="text-nowrap">مكان الفاتورة الحالي</th>
                                            <th scope="col" class="text-nowrap">البائع</th>
                                            <th scope="col" class="text-nowrap">المنتجات</th>
                                            <th scope="col" class="text-nowrap">إجماليات</th>
                                            @if (userCan(['Admin', 'view_invoice_details' ,'edit_invoice', 'delete_invoice']))
                                                <th scope="col" class="text-nowrap">أدوات</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $X = 1; $allTotals = 0; ?>
                                        @foreach ($invoices as $invoice)
                                        <?php $allTotals += $invoice->paymentsTotals()['net']; ?>
                                        <tr>
                                            <td class="text-nowrap text-center"><?php echo $X; $X++; ?></td>
                                            <td class="text-nowrap text-center">
                                                <small>{!!$invoice->arabicDate()!!}</small>
                                                <br>
                                                {{Form::checkbox('invoiceID[]',$invoice->id)}}
                                                {{$invoice->id}}
                                            </td>
                                            <td class="text-nowrap">
                                                <small>{{$invoice->client != '' ? $invoice->client->Name : '-'}}</small>
                                            </td>
                                            <td class="text-wrap">
                                                <small>{!! $invoice->arabicPosition() !!}</small>
                                            </td>
                                            <td class="text-wrap">
                                                <small>
                                                    @if($invoice->salesMan != '')
                                                        <ul>
                                                            @foreach($invoice->salesMan as $employee)
                                                                <li>{{$employee->name}}</li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </small>
                                            </td>
                                            <td class="text-nowrap">
                                                {!! $invoice->productsListHtml() !!}
                                            </td>
                                            <td class="text-nowrap">
                                                <small>
                                                    <b>إجمالي بالضريبة: </b>{{ $invoice->Total + $invoice->taxes + $invoice->lines_taxes }}<br>
                                                    <b>خصم مسموح به: </b>{{ $invoice->voucherDiscount + $invoice->linesDiscount }}<br>
                                                    <b>صافي بالضريبة: </b>{{ $invoice->totalAfterTaxes }}<br>
                                                    <b>الضريبة: </b>{{ $invoice->voucherTax + $invoice->lines_taxes }}<br>
                                                    <b>مدفوع: </b>{{ $invoice->paymentsTotals()['total_paid'] }}<br>
                                                    <b>باقي: </b>{{ $invoice->totalAfterTaxes - $invoice->paymentsTotals()['total_paid'] }}
                                                </small>
                                            </td>
                                            @if (userCan(['Admin', 'view_invoice_details' ,'edit_invoice', 'delete_invoice']))
                                                <td>
                                                    <div class="dropdown">
                                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow waves-effect waves-float waves-light" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                                                        </button>
                                                        <div class="dropdown-menu" style="">
                                                            @if (userCan(['Admin', 'view_invoice_details']))
                                                                <a class="dropdown-item" href="{{route('admin.invoices.show', $invoice->id)}}">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-activity"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                                                    <span>عرض تفاصيل الفاتورة</span>
                                                                </a>
                                                            @endif
                                                            @if (userCan(['Admin', 'view_invoice_details']))
                                                                @if ($invoice->hasReturnInvoice != '')
                                                                    <a class="dropdown-item" href="{{route('admin.invoices.show', $invoice->hasReturnInvoice->id)}}">
                                                                        <i data-feather="list"></i>
                                                                        <span>فاتورة مرتجع</span>
                                                                    </a>
                                                                @else
                                                                    <a class="dropdown-item" href="{{route('admin.invoices.return.create', $invoice->id)}}">
                                                                        <i data-feather="list"></i>
                                                                        <span>فاتورة مرتجع</span>
                                                                    </a>
                                                                @endif
                                                            @endif
                                                            @if (userCan(['Admin','edit_invoice']))
                                                                <a class="dropdown-item" href="{{route('admin.invoices.edit.sale', $invoice->id)}}">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 me-50"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path></svg>
                                                                    <span>تعديل</span>
                                                                </a>
                                                            @endif
                                                            @if (userCan(['Admin','delete_invoice']))
                                                                <?php /*
                                                                    <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#exampleModal{{$invoice->id}}">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash me-50"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                                                        <span>حذف</span>
                                                                    </a>
                                                                */ ?>
                                                            @endif
                                                        </div>
                                                        <?php /*
                                                        <!-- Modal -->
                                                        <div class="modal fade" id="exampleModal{{$invoice->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="exampleModalLabel">تأكيد الحذف</h5>
                                                                </div>
                                                                <div class="modal-body">
                                                                    هل أنت متأكد من حذف الفاتورة
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <form action="{{route('admin.invoices.destroy.sale', $invoice->id)}}" method="post">
                                                                        @method('DELETE')
                                                                        @csrf
                                                                        <button type="submit" class="btn btn-primary">تأكيد الحذف</button>
                                                                    </form>
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                                                                </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        */ ?>
                                                    </div>
                                                </td>
                                            @endif
                                        </tr>
                                        @endforeach
                                        <tr style="background-color:#333; color: #fff;">
                                            <td>إجمالي</td>
                                            <td class="text-center">{{$allTotals}}</td>
                                            <td colspan="4"></td>
                                        </tr>
                                    </tbody>
                                </table>
                                {{ $invoices->links('vendor.pagination.default') }}
                            </div>
                        </div>
                    </div>
                </div>
            {{Form::close()}}
        </div>
    </div>
@stop

@section('page_buttons')
    <a class="btn btn-sm btn-info mr-1" data-bs-toggle="modal" data-bs-target="#search">
        <i data-feather="search"></i>
        <span>البحث</span>
    </a>
    @include('AdminPanel.invoices.includes.searchFilters',['type'=>'sale','status'=>'new'])
    @if(isset($_GET['technomasr']))
        <a class="btn btn-danger btn-sm mr-1" data-bs-toggle="modal" data-bs-target="#uploadInvoices">
            <span>رفع ملف فواتير</span>
        </a>
        <!-- Modal -->
        <div class="modal fade" id="uploadInvoices" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                {{Form::open(['url'=>route('uploadInvoices'),'files'=>'true'])}}
                    <div class="modal-content">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <label class="text-left col" for="excel">اختر الملف</label>
                                    {{Form::file('excel',['id'=>'excel','class'=>'form-control'])}}
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">رفع</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                        </div>
                    </div>
                {{Form::close()}}
            </div>
        </div>
    @endif
@stop


@section('script')
    <script type="text/javascript">
        $(document).ready(function (){
            $("#checkAll").click(function(){
                $('input:checkbox').not(this).prop('checked', this.checked);
            });
        });
    </script>
@stop

