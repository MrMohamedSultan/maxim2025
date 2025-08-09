
<div class="row">
    <div class="col-md-3">
        رقم الفاتورة: #{{currentInvoiceId()}}
    </div>
    <div class="col-md-3">
        تاريخ الفاتورة:
        {!! Form::date('InvoiceDate', date('Y-m-d'), ['class'=>'form-control']) !!}
        {{-- {!! getArabicDate(date('Y-m-d')) !!} --}}
    </div>
    <div class="col-md-3">
        توقيت الفاتورة:
        {!! Form::time('InvoiceTime', old('InvoiceTime', date('H:i')), ['class' => 'form-control']) !!}
         {{-- {{date('H:m')}}
        {{date('a') == 'am' ? 'ص' : 'م'}} --}}
    </div>
        @include('AdminPanel.invoices.includes.chooseBranch')
</div>
@include('AdminPanel.invoices.includes.chooseEmployee')