
@extends('AdminPanel.layouts.master')
@section('content')

    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">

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

                {{ $invoices->links('vendor.pagination.default') }}
            </div>
        </div>
    </div>
@endsection


