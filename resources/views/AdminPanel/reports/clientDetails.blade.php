@extends('AdminPanel.layouts.master')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr class="text-center">
                                    <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                                    <th scope="col" class="text-nowrap">التاريخ</th>
                                    <th scope="col" class="text-nowrap">بيان الحركه </th>
                                    <th scope="col" class="text-nowrap">إجمالي الفاتورة</th>
                                    <th scope="col" class="text-nowrap">الخصم </th>
                                    <th scope="col" class="text-nowrap">الضريبة </th>
                                    <th scope="col" class="text-nowrap">حركة إضافة</th>
                                    <th scope="col" class="text-nowrap">حركة خصم</th>
                                    <th scope="col" class="text-nowrap">رصيد</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $X = 1; $total = 0; $allTotals = $allDescounts = $allTaxes = $allPlus = $allMinus = 0; ?>
                                @foreach ($rows as $row)
                                    <tr class="text-center">
                                        <td>{{$X++}}</td>
                                        <td class="text-nowrap">
                                            {{ getArabicDate($row->created_at) }}
                                        </td>
                                        <td class="text-nowrap">
                                            @if ($row->type_identifier === 'invoice')
                                                @if (in_array($row->Type, ['sale', 'rent']))
                                                    {{ $row->Type == 'sale' ? 'فاتورة بيع' : 'فاتورة تأجير' }}
                                                @elseif (in_array($row->Type, ['return_sale', 'return_rent']))
                                                    {{ $row->Type == 'return_sale' ? 'فاتورة مردود بيع' : 'فاتورة مردود تأجير' }}
                                                @else
                                                    {{ 'غير معروف' }}
                                                @endif
                                                رقم:  {{$row->id}}
                                            @elseif ($row->type_identifier === 'payment')
                                                <!-- Handle InvoicePayments if needed -->
                                                @if (in_array($row->Type, ['sale', 'rent']))
                                                    <!-- Handle InvoicePayments if needed -->
                                                    دفع من {{ $row->Type == 'sale' ? 'فاتورة بيع' : 'فاتورة تأجير' }} رقم:  {{$row->InvoiceID}}
                                                @endif
                                                @if (!in_array($row->Type, ['sale', 'rent']))
                                                    <!-- Handle InvoicePayments if needed -->
                                                    دفع من {{ $row->Type == 'return_sale' ? 'فاتورة مردود بيع' : 'فاتورة مردود تأجير' }} رقم:  {{$row->InvoiceID}}
                                                @endif
                                            @endif
                                        </td>
                                        <td class="text-nowrap">
                                            @if ($row->type_identifier === 'invoice')
                                                {{ $row->Total }}
                                                <?php
                                                    if (in_array($row->Type, ['sale','rent'])) {
                                                        $allTotals += $row->Total;
                                                    } else {
                                                        $allTotals -= $row->Total;
                                                    }
                                                ?>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-nowrap">
                                            @if ($row->type_identifier === 'invoice')
                                                {{ $row->linesDiscount + $row->voucherDiscount }}
                                                <?php
                                                    if (in_array($row->Type, ['sale','rent'])) {
                                                        $allDescounts += ($row->linesDiscount + $row->voucherDiscount);
                                                    } else {
                                                        $allDescounts -= ($row->linesDiscount + $row->voucherDiscount);
                                                    }
                                                ?>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-nowrap">
                                            @if ($row->type_identifier === 'invoice')
                                                @php
                                                    if (in_array($row->Type, ['sale','rent'])) {
                                                        echo ($row->voucherTax + $row->lines_taxes);
                                                        $allTaxes += ($row->voucherTax + $row->lines_taxes);
                                                    } else {
                                                        echo $row->lines_taxes;
                                                        $allTaxes += $row->lines_taxes;
                                                    }
                                                @endphp
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-nowrap">
                                            @if ($row->type_identifier === 'invoice' && in_array($row->Type, ['sale', 'rent']))
                                                {{ $row->totalAfterTaxes }}
                                                <?php $total += $row->totalAfterTaxes; $allPlus += $row->totalAfterTaxes; ?>
                                            @endif
                                            @if ($row->type_identifier === 'payment' && !in_array($row->Type, ['sale', 'rent']))
                                                <!-- Handle InvoicePayments if needed -->
                                                {{ $row->amount }} <!-- Replace with appropriate field -->
                                                <?php $total += $row->amount; $allPlus += $row->amount; ?>
                                            @endif
                                        </td>
                                        <td class="text-nowrap">
                                            @if ($row->type_identifier === 'invoice' && !in_array($row->Type, ['sale', 'rent']))
                                                {{ ($row->Total - ($row->linesDiscount + $row->voucherDiscount)) + $row->lines_taxes }}
                                                <?php
                                                    $total -= ($row->Total - ($row->linesDiscount + $row->voucherDiscount)) + $row->lines_taxes;
                                                    $allMinus += ($row->Total - ($row->linesDiscount + $row->voucherDiscount)) + $row->lines_taxes;
                                                ?>
                                            @endif
                                            @if ($row->type_identifier === 'payment' && in_array($row->Type, ['sale', 'rent']))
                                                <!-- Handle InvoicePayments if needed -->
                                                {{ $row->amount }} <!-- Replace with appropriate field -->
                                                <?php $total -= $row->amount; $allMinus += $row->amount; ?>
                                            @endif
                                        </td>
                                        <td class="text-nowrap">
                                            <!-- Additional content if needed -->
                                            {{$total}}
                                        </td>
                                    </tr>
                                @endforeach
                                <tr class="bg-dark text-white">
                                    <td colspan="3" class="text-end">إجماليات</td>
                                    <td class="text-center">{{$allTotals}}</td>
                                    <td class="text-center">{{$allDescounts}}</td>
                                    <td class="text-center">{{$allTaxes}}</td>
                                    <td class="text-center">{{$allPlus}}</td>
                                    <td class="text-center">{{$allMinus}}</td>
                                    <td class="text-center">{{$total}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
            </div>
        </div>
    </div>
</div>

@stop
