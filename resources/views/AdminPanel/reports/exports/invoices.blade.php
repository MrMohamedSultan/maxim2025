
<table class="table mb-0 text-center">
    <thead>
        <tr>
            <th scope="col" class="text-nowrap" style="width:30px;">#</th>
            <th scope="col" class="text-nowrap">التاريخ</th>
            <th scope="col" class="text-nowrap">العميل</th>
            <th scope="col" class="text-nowrap">الأصناف</th>
            <th scope="col" class="text-nowrap">الإجمالي/المدفوع</th>
            <th scope="col" class="text-nowrap">الموظف</th>
            <th scope="col" class="text-nowrap">حالة الفاتورة</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($invoices as $invoice)
            @include('AdminPanel.layouts.vouchersIncludes.dressVoucherTableElement',['invoiceType'=>$invoice->Status,'productType'=>$invoice->productType,'invoiceID'=>$invoice->id,'forDownload'=>'yes'])
        @endforeach
    </tbody>
</table>
