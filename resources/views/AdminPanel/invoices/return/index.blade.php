@extends('AdminPanel.layouts.master')
@section('content')


    <!-- Bordered table start -->
    <div class="row" id="table-bordered">
        <div class="col-12">
            <div class="card">
                <div class="card-body p-2">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                                <th scope="col" class="text-nowrap">التاريخ</th>
                                <th scope="col" class="text-nowrap">رقم/قيمة فاتورة المرتجع</th>
                                <th scope="col" class="text-nowrap">رقم/قيمة فاتورة البيع</th>
                                <th scope="col" class="text-nowrap">النوع</th>
                                <th scope="col" class="text-nowrap">العميل</th>
                                <th scope="col" class="text-nowrap">الموظف</th>
                                @if (userCan(['Admin', 'view_invoice_details' ,'edit_invoice', 'delete_invoice']))
                                    <th scope="col" class="text-nowrap">أدوات</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            <?php $X = 1; $total =0; ?>
                            @foreach ($invoices as $invoice)
                                <tr>
                                    <td class="text-nowrap"><?php echo $X; $X++; ?></td>
                                    <td class="text-nowrap">{{$invoice->InvoiceDate}}</td>
                                    <td class="text-nowrap">{{$invoice->id}} / {{$invoice->Total}} ج.م</td>
                                    <?php $total+=$invoice->Total;?>
                                    <td class="text-nowrap">{{$invoice->referenceID}} / {{$invoice->originalInvoice->Total}} ج.م</td>
                                    <td class="text-nowrap">
                                        @if($invoice->Type == 'return_sale')
                                            بيع
                                        @else
                                            إيجار
                                        @endif
                                    </td>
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
                                        <?php
                                            $emoloyee = App\Models\User::find($invoice->EmployeeID);
                                        ?>
                                        {{$emoloyee->name ?? '-'}}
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
                                                    @if (userCan(['Admin','edit_invoice']))
                                                        <a class="dropdown-item" href="{{ route('admin.invoices.return.edit', $invoice->id) }}">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 me-50"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path></svg>
                                                            <span>تعديل</span>
                                                        </a>
                                                    @endif
                                                    @if (userCan(['Admin','delete_invoice']))
                                                        <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#exampleModal{{$invoice->id}}">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash me-50"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                                            <span>حذف</span>
                                                        </a>
                                                    @endif
                                                </div>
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
                                                            <form action="{{ route('admin.invoices.return.destroy', $invoice->id) }}" method="post">
                                                                @method('DELETE')
                                                                @csrf
                                                                <button type="submit" class="btn btn-primary">تأكيد الحذف</button>
                                                            </form>
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                                                        </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                            <tr class="bg-dark text-white">
                                <td colspan="2">إجمالي مرتجعات</td>
                                <td colspan="6">{{$total}}</td>
                            </tr>
                        </tbody>
                    </table>
                    {{ $invoices->links('vendor.pagination.default') }}

                </div>
            </div>
        </div>
    </div>
@stop


