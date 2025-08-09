
@extends('AdminPanel.layouts.master')
@section('content')


<!-- Bordered table start -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{$title}}</h4>
                </div>
                <div class="" id="printIt">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                                <th scope="col" class="text-nowrap">التاريخ/المورد</th>
                                <th scope="col" class="text-nowrap">رقم الفاتورة</th>
                                <th scope="col" class="text-nowrap">المنتجات</th>
                                <th scope="col" class="text-nowrap">إجماليات</th>
                                <th scope="col" class="text-nowrap">أدوات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $X = 1;?>
                            @foreach ($purchases as $purchase)
                            <tr>
                                <td class="text-nowrap"><?php echo $X; $X++; ?></td>
                                <td class="text-nowrap">
                                    <b>{{$purchase->recieve_date}}</b><br>
                                    {{$purchase->supplier->CompanyName}}
                                    <br>
                                    {{$purchase->branch->name ?? ''}}
                                </td>
                                <td class="text-nowrap">{{$purchase->id}}</td>
                                <td class="text-nowrap">
                                    {!! $purchase->productsListHtml() !!}
                                </td>
                                <td class="text-nowrap">
                                    <small>
                                        <b>إجمالي بالضريبة: </b>{{ $purchase->total + $purchase->taxes + $purchase->lines_taxes }}<br>
                                        <b>خصم مكتسب: </b>{{ $purchase->voucherDiscount + $purchase->linesDiscount }}<br>
                                        <b>صافي بالضريبة: </b>{{ $purchase->totals()['netWithTax'] }}<br>
                                        <b>الضريبة: </b>{{ $purchase->taxes + $purchase->lines_taxes }}<br>
                                        <b>تكلفة المخزون: </b>{{ $purchase['total'] }}<br>
                                        <b>مدفوع: </b>{{ $purchase->totals()['total_paid'] }}
                                        @php
                                            $netTotalReturns = 0;
                                        @endphp
                                        @if ($purchase->returnInvoice()->count() > 0)
                                         |
                                         <b>مرتجعات: </b>
                                            @php
                                                $returnInvoices = $purchase->returnInvoice();

                                                $total = $returnInvoices->sum('total');
                                                $linesDiscount = $returnInvoices->sum('linesDiscount');
                                                $voucherDiscount = $returnInvoices->sum('voucherDiscount');
                                                $linesTaxes = $returnInvoices->sum('lines_taxes');

                                                $netTotalReturns = ($total - ($linesDiscount + $voucherDiscount)) + ( $linesTaxes);
                                            @endphp

                                            {{ $netTotalReturns }}

                                        @endif
                                        <br>
                                        <b>باقي: </b>{{ $purchase->totals()['netWithTax'] - $purchase->totals()['total_paid'] - $netTotalReturns }}
                                    </small>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow waves-effect waves-float waves-light" data-bs-toggle="dropdown" aria-expanded="false">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                                        </button>
                                        <div class="dropdown-menu" style="">
                                            <a class="dropdown-item" href="{{route('admin.purchases.show', $purchase->id)}}">
                                                <i data-feather="eye"></i>
                                                <span>عرض تفاصيل الفاتورة</span>
                                            </a>
                                            <a class="dropdown-item" href="{{route('admin.purchases.return.create', $purchase->id)}}">
                                                <i data-feather="list"></i>
                                                <span>إنشاء فاتورة مرتجع</span>
                                            </a>
                                            {{-- @if (userCan('Admin','delete_purchase'))
                                                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#deleteModal{{$purchase->id}}">
                                                    <i data-feather="trash-2"></i>
                                                    <span>حذف</span>
                                                </a>
                                            @endif --}}
                                        </div>
                                        {{-- @if (userCan('Admin','delete_purchase'))
                                            <!-- Modal -->
                                            <div class="modal fade" id="deleteModal{{$purchase->id}}" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="deleteModalLabel">تأكيد الحذف</h5>
                                                    </div>
                                                    <div class="modal-body">
                                                        هل أنت متأكد من حذف الفاتورة
                                                    </div>
                                                    <div class="modal-footer">
                                                        <form action="{{route('admin.purchases.destroy', $purchase->id)}}" method="post">
                                                            @method('DELETE')
                                                            @csrf
                                                            <button type="submit" class="btn btn-primary">تأكيد الحذف</button>
                                                        </form>
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                                                    </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif --}}
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $purchases->links('vendor.pagination.default') }}
                </div>
            </div>
        </div>
        <!-- Bordered table end -->
    </div>

@stop


@section('page_buttons')
    @if (userCan(['Admin','add_purchase']))
        <a href="{{route('admin.purchases.create')}}" class="btn btn-sm btn-primary pull-left mr-1"> إضافة فاتورة مشتريات </a>
    @endif
    <span class="btn btn-sm btn-primary" onclick="printdiv('printIt')">طباعة</span>
    <a class="btn btn-sm btn-info mr-1" data-bs-toggle="modal" data-bs-target="#search">
        <i data-feather="search"></i>
        <span>البحث</span>
    </a>
    @include('AdminPanel.invoices.includes.searchFilters',['type'=>'sale','status'=>'new'])

@stop
