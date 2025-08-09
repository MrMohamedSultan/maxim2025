<?php
    $InvoiceData = App\Models\Invoice::find($invoiceID);
?>

@if($InvoiceData != '')
<tr>
    <td class="text-nowrap"><?php echo $InvoiceData->id; ?></td>
    <td class="text-nowrap">
        تاريخ الإصدار:
        {{ $InvoiceData->InvoiceDate }}
        <br>
        تاريخ التسليم:
        {{ $InvoiceData->DeliverDate }}
        <br>
        تاريخ الفرح:
        {{ $InvoiceData->WeddingDate }}
        @if(isset($rental_day))
        <br>
        تاريخ الإسترداد:
        {{ $rental_day->BackDate }}
        @endif
    </td>
    <td class="text-nowrap">
        <?php $client = \App\Models\Clients::where('id', $invoice->ClientID)->first(); ?>
        @if($client != '')
            الإسم: {{ $client->Name }}
            <br>
            هاتف: {{ $client->phone }}
            <br>
            هاتف آخر: {{ $client->cellphone }}
            <br>
            عنوان: {{ $client->address }}
        @else
            تم حذف العميل
        @endif
    </td>
    <td class="text-nowrap">
        {!! $invoice->productsListHtml() !!}
    </td>
    <td class="text-nowrap">
        <small>
            <b>إجمالي بالضريبة: </b>{{ $invoice->Total + $invoice->taxes + $invoice->lines_taxes }}<br>
            <b>خصم مسموح به: </b>{{ $invoice->voucherDiscount + $invoice->linesDiscount }}<br>
            <b>صافي بالضريبة: </b>{{ $invoice->totalAfterTaxes }}<br>
            <b>الضريبة: </b>{{ $invoice->taxes + $invoice->lines_taxes }}<br>
            <b>مدفوع: </b>{{ $invoice->paymentsTotals()['total_paid'] }}<br>
            <b>باقي: </b>{{ $invoice->totalAfterTaxes - $invoice->paymentsTotals()['total_paid'] }}
        </small>
    </td>
    <td>
        @if($invoice->salesMan != '')
            <ul>
                @foreach($invoice->salesMan as $employee)
                    <li>{{$employee->name}}</li>
                @endforeach
            </ul>
        @endif
    </td>
    <td>
        @if($InvoiceData->Type == 'sale')
            بيع
        @elseif($InvoiceData->Type == 'rent')
            تأجير
        @endif
    </td>
    @if (!isset($forDownload))
        <td>
            <a href="{{route('admin.invoices.show',$InvoiceData->id)}}" class="btn btn-info btn-sm">
                تفاصيل الفاتورة
            </a>
        </td>
    @endif
</tr>
@endif

<style>
    td {
        font-size: 12px !important;
    }
</style>
