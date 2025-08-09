
@extends('AdminPanel.layouts.master')
@section('content')


<!-- Bordered table start -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                {{Form::open(['url'=>route('admin.invoices.return.store',$invoice->id),'class'=>'form-validate'])}}
                    <div class="row invoice-preview">
                        <div class="col-lg-12">
                            <div class="card">
                                <!-- بيانات الفاتورة الأولية -->
                                <div class="row pt-3 m-0">
                                    <input type="hidden" name="Type" value="return">
                                    <input type="hidden" name="InvoiceDate" value="{{date('Y-m-d')}}">
                                    <input type="hidden" name="EmployeeID" value="{{auth()->user()->id}}">
                                    <div class="col-md-8">
                                        <h5>
                                            رقم فاتورة المرتجع: #{{currentInvoiceId()}} | من فاتورة رقم: #{{$invoice->id}}
                                        </h5>
                                        <h5>
                                            تاريخ الفاتورة:
                                            {!! getArabicDate(date('Y-m-d')) !!}
                                        </h5>
                                        <h5>
                                            توقيت الفاتورة: {{date('H:m')}}
                                            {{date('a') == 'am' ? 'ص' : 'م'}}
                                            <input type="hidden" name="voucherType" id="voucherType" value="return">
                                        </h5>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        @if (getSettingImageLink('logo') != '')
                                            <img src="{{getSettingImageLink('logo')}}" height="90" alt="">
                                        @endif
                                    </div>
                                </div>

                                <!-- بيانات الفاتورة الأساسية -->

                                <div class="row p-2">
                                    <!-- المنتجات -->
                                    <div class="col-md-9" id="repeatableAddProduct">
                                        <div class="alert alert-danger p-2">
                                            <p>برجاء العلم بأن البيانات التالية هي البيانات المقروءة من فاتورة العميل الأصلية للبيع / التأجير وأن تعديل البيانات مقتصر فقط على سعر وعدد القطع وخصم الخاص بالمنتج لإجراء العملية المحاسبية بشكل صحيح</p>
                                        </div>
                                        <div class="divider divider-left mb-1">
                                            <div class="divider-text">
                                                المنتجات بالفاتورة
                                            </div>
                                        </div>

                                        @foreach($invoice->invoiceProducts as $item)
                                            <div class="row productRow">
                                                <div class="col-md-4">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="product"> أختر المنتج:</label>
                                                        <select class="select2-products-ajax form-control form-control-sm" name="product[]" style="pointer-events: none; background-color: #e9ecef;" readonly>
                                                            @if ($item->product != '')
                                                                <option value="{{$item->ProductID}}" selected="selected">
                                                                    {{$item->product->title}}
                                                                </option>
                                                            @endif
                                                        </select>
                                                        {{-- <select class="selectpicker form-control productSelect" data-select2-id="3" data-live-search="true" id="role" name="product[]" onchange="getProductDetails(this,'sale')" required>
                                                            <option value="" selected>أختر من المنتجات</option>
                                                            @foreach (getProductsList($_GET['cate']) as $key => $product)
                                                                <option {{ old('product') == $key ? 'selected' : '' }} value="{{$key}}">{{$product}}</option>
                                                            @endforeach
                                                        </select> --}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="Amount"> عدد القطع:</label>
                                                        <input type="number" class="form-control form-control-sm" placeholder="0" value="0" max="{{$item->amount}}" onkeyup="updateInvoiceTotals(this)" name="Amount[]" id="amount" required/>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="Price">سعر القطعة:</label>
                                                        <input type="number" class="form-control form-control-sm" placeholder="0" value="{{$item->price}}" onkeyup="updateInvoiceTotals(this)" name="Price[]" id="SinglePrice" readonly/>
                                                    </div>
                                                </div>

                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="lineTotalPrice">إجمالي</label>
                                                        {{Form::number('lineTotalPrice[]',$item->lineTotalPrice,['class'=>'form-control form-control-sm lineTotalPrice','id'=>'lineTotalPrice','readonly'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="lineDiscountPrice">خصم الصنف:</label>
                                                        {{Form::number('lineDiscountPrice[]',$item->lineDiscountPrice,['class'=>'form-control form-control-sm lineDiscountPrice', 'onkeyup'=>'updateInvoiceTotals(this)','id'=>'lineDiscountPrice'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label text-nowrap" for="lineDiscountPriceForUnit">خصم الصنف للوحدة:</label>
                                                        {{Form::number('lineDiscountPriceForUnit[]',$item->lineDiscountPriceForUnit,['class'=>'form-control form-control-sm lineDiscountPriceForUnit','id'=>'lineDiscountPriceForUnit','readonly'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="lineNetPrice">إجمالي بعد الخصم</label>
                                                        <input type="hidden" id="lineTotalDiscount" value="0">
                                                        {{Form::number('lineNetPrice[]',$item->lineNetPrice,['class'=>'form-control form-control-sm lineNetPrice','id'=>'lineNetPrice','readonly'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label text-nowrap" for="lineAllowdDiscountPrice">خصم مسموح به للصنف:</label>
                                                        {{Form::number('lineAllowdDiscountPrice[]',$item->lineAllowdDiscountPrice,['class'=>'form-control form-control-sm lineAllowdDiscountPrice', 'onkeyup'=>'updateInvoiceTotals(this)','id'=>'lineAllowdDiscountPrice'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label text-nowrap" for="lineAllowdDiscountForUnit">خصم مسموح به للوحدة:</label>
                                                        {{Form::number('lineAllowdDiscountForUnit[]',$item->lineAllowdDiscountForUnit,['class'=>'form-control form-control-sm lineAllowdDiscountForUnit','id'=>'lineAllowdDiscountForUnit','readonly'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label text-nowrap" for="lineTotalAfterAllDiscounts">الإجمالي بعد الخصومات:</label>
                                                        {{Form::number('lineTotalAfterAllDiscounts[]',$item->lineTotalAfterAllDiscounts,['class'=>'form-control form-control-sm lineTotalAfterAllDiscounts','id'=>'lineTotalAfterAllDiscounts','readonly'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="linePieceNetPrice">سعر القطعة بعد الخصم</label>
                                                        <input type="hidden" class="originalLineTotalWithTax" value="{{$item->lineNetPriceWithTax}}">
                                                        <input type="hidden" class="originalLineAmount" value="{{$item->amount}}">
                                                        {{Form::number('linePieceNetPrice[]',$item->lineNetPrice/$item->amount,['class'=>'form-control form-control-sm linePieceNetPrice','id'=>'linePieceNetPrice','readonly'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="lineTaxType">نوع الضريبة</label>
                                                        {{Form::select('lineTaxType[]',[
                                                            'taxable' => 'خاضع للضريبة',
                                                            'noneTaxable' => 'غير خاضع للضريبة',
                                                            'withTaxes' => 'ضريبة'
                                                        ],$item->lineTaxType,['class'=>'form-select form-control-sm lineTaxType','id'=>'lineTaxType','style'=>'pointer-events: none; background-color: #e9ecef;'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="lineTax">ضريبة الصنف (%)</label>
                                                        {{Form::select('lineTax[]',getTaxesTypesList(),$item->lineTax,['class'=>'form-select form-control-sm lineTax','id'=>'lineTax','style'=>'pointer-events: none; background-color: #e9ecef;'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="lineTaxes">قيمة الضريبة:</label>
                                                        {{Form::number('lineTaxesAmount[]',$item->lineTaxesAmount,['class'=>'form-control form-control-sm lineTaxes','id'=>'lineTaxes','readonly'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="lineNetPriceWithTax">صافي بعد الضريبة</label>
                                                        {{Form::number('lineNetPriceWithTax[]',$item->lineNetPriceWithTax,['class'=>'form-control form-control-sm lineNetPriceWithTax','id'=>'lineNetPriceWithTax','readonly'])}}
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach


                                        <div id="totalCounts">
                                            <div class="card-body invoice-padding pb-0">

                                                <div class="divider divider-left mb-1">
                                                    <div class="divider-text">
                                                        إجماليات الفاتورة الأصليه
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <input type="hidden" class="originalInvoiceTotalWithTax" value="{{($invoice->Total - ($invoice->linesDiscount + $invoice->voucherDiscount)) + $invoice->lines_taxes}}">
                                                    <div class="my-1 col-md-2">
                                                        <b>الإجمالي:</b>
                                                        <span>{{$invoice->Total}}</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-4">
                                                        <div class="input-group">
                                                            <span class="input-group-text"><b>الخصم المسموح:</b></span>
                                                            <input type="text" class="form-control" id="voucherDiscount" name="voucherDiscount" value="{{$invoice->voucherDiscount}}" readonly>
                                                            <span class="input-group-text" id="basic-addon2">ج.م</span>
                                                        </div>
                                                    </div>
                                                    <div class="my-1 col-md-4">
                                                        <b>الخصم المسموح به:</b>
                                                        <span id="originalInvoiceDiscount">{{$invoice->voucherDiscount}}</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>إجمالي الخصومات:</b>
                                                        <span>{{$invoice->linesDiscount + $invoice->voucherDiscount}}</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>إجمالي بعد الخصومات:</b>
                                                        <span>{{$invoice->Total - ($invoice->linesDiscount + $invoice->voucherDiscount)}}</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-5">
                                                        <div class="input-group">
                                                            <span class="input-group-text"><b>ضريبة الفاتورة:</b></span>
                                                            {{Form::select('voucherTax',getTaxesTypesList(),$invoice->voucherTax,['class'=>'form-select form-control-sm voucherTax','id'=>'voucherTax','readonly'])}}
                                                        </div>
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>إجمالي الضرائب:</b>
                                                        {!! Form::hidden('total_taxes', $invoice->voucherTax + $invoice->lines_taxes, ['id'=>'invoice_taxes']) !!}
                                                        <span>{{$invoice->voucherTax + $invoice->lines_taxes}}</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-3 btn btn-info">
                                                        <b>الصافي:</b>
                                                        <span>{{($invoice->Total - ($invoice->linesDiscount + $invoice->voucherDiscount)) + $invoice->voucherTax + $invoice->lines_taxes}}</span> ج.م
                                                    </div>
                                                </div>

                                                <div class="divider divider-left mb-1">
                                                    <div class="divider-text">
                                                        إجماليات فاتورة المرتجع
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="my-1 col-md-2">
                                                        <b>الإجمالي:</b>
                                                        {{Form::text('total',0,['class'=>'form-control form-control-sm','id'=>'voucherTotal','readonly'])}}
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>إجمالي الخصومات:</b>
                                                        <span id="voucherTotalDiscount">0</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>إجمالي بعد الخصومات:</b>
                                                        <span id="voucherTotalAfterDiscounts">0</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-4">
                                                        <div class="input-group">
                                                            <span class="input-group-text"><b>ضريبة الفاتورة:</b></span>
                                                            {{Form::select('voucherTaxType',getTaxesTypesList(),'',['class'=>'form-select form-control-sm voucherTaxType','id'=>'voucherTaxType','onkeyup'=>'updateInvoiceTotals(this)'])}}
                                                        </div>
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>إجمالي الضرائب:</b>
                                                        <span id="voucherTotalTax">0</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-3 btn btn-info">
                                                        <b>الصافي:</b>
                                                        <span id="voucherNetTotal">0</span> ج.م
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-1">
                                            <label class="form-label" for="Notes">ملحوظات:</label>
                                            {{Form::textarea('Notes','',['class'=>'form-control','rows'=>'3'])}}
                                            @error('Notes')
                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                            @enderror
                                        </div>

                                        <div class="row">
                                            <div class="col-12 d-flex flex-sm-row flex-column mt-2">
                                                <button type="submit" class="btn btn-primary mb-1 mb-sm-0 me-0 me-sm-1">حفظ</button>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- الباركود والإجمالي والخصم وبيانات العميل -->
                                    <div class="col-md-3 text-left">

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-1">
                                                    <label class="form-label" for="ClientID"> أختر عميل:</label>
                                                    <?php
                                                        $clients = App\Models\Clients::orderBy('id','asc')->pluck('name','id')->all();
                                                    ?>
                                                    {!! Form::select('ClientID', $clients, $invoice->ClientID, ['class'=>'selectpicker form-control form-control-lg','data-live-search'=>'true','disabled']) !!}
                                                    @error('ClientID')
                                                        <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                {{Form::close()}}
            </div>
        </div>
    </div>
@stop

@section('scripts')
    <script>
        function updateInvoiceTotals(element) {
            let voucherSubTotal = 0;
            let voucherTotalDiscountForLines = 0;
            let totalLineTax = 0;
            let totalAfterAllDiscounts = 0;
            let invoice_taxes = 0;

            const productRows = document.querySelectorAll('#repeatableAddProduct .productRow');


            productRows.forEach(row => {
                const amount = parseFloat(row.querySelector('[name="Amount[]"]').value) || 0;
                const price = parseFloat(row.querySelector('[name="Price[]"]').value) || 0;
                const lineTotalPrice = amount * price;

                const lineDiscount = parseFloat(row.querySelector('[name="lineDiscountPrice[]"]').value) || 0;
                const lineAllowedDiscount = parseFloat(row.querySelector('[name="lineAllowdDiscountPrice[]"]').value) || 0;
                const netPrice = lineTotalPrice - lineDiscount;

                const taxType = row.querySelector('[name="lineTaxType[]"]').value;
                const taxSelect = row.querySelector('[name="lineTax[]"]');
                let netPriceWithTax = netPrice;
                let lineTaxAmount = 0;

                // Calculate lineAllowdDiscountPrice
                const lineAllowdDiscountPrice = parseFloat(row.querySelector('[name="lineAllowdDiscountPrice[]"]').value) || 0;
                voucherTotalDiscountForLines += lineDiscount;
                voucherTotalDiscountForLines += lineAllowedDiscount;

                // Calculate lineTotalAfterAllDiscounts
                const lineTotalAfterAllDiscounts = lineTotalPrice - lineDiscount - lineAllowdDiscountPrice;
                row.querySelector('[name="lineTotalAfterAllDiscounts[]"]').value = lineTotalAfterAllDiscounts.toFixed(2);

                // Add to total after all discounts
                totalAfterAllDiscounts += lineTotalAfterAllDiscounts;

                if (taxType === 'taxable' || taxType === 'withTaxes') {
                    const tax = parseFloat(taxSelect.value) || 0;
                    // Calculate tax based on lineTotalAfterAllDiscounts
                    lineTaxAmount = (lineTotalAfterAllDiscounts * tax) / 100;
                    netPriceWithTax = lineTotalAfterAllDiscounts + lineTaxAmount;
                    taxSelect.disabled = false;
                } else if (taxType === 'noneTaxable') {
                    taxSelect.disabled = true;
                }

                // Update lineTaxesAmount
                row.querySelector('[name="lineTaxesAmount[]"]').value = lineTaxAmount.toFixed(2);

                totalLineTax += lineTaxAmount;
                invoice_taxes += lineTaxAmount;

                row.querySelector('[name="lineTotalPrice[]"]').value = lineTotalPrice.toFixed(2);
                row.querySelector('[name="lineNetPrice[]"]').value = netPrice.toFixed(2);
                row.querySelector('[name="lineNetPriceWithTax[]"]').value = netPriceWithTax.toFixed(2);

                voucherSubTotal += lineTotalPrice;
            });


            // const voucherDiscount = parseFloat(document.getElementById('voucherDiscount').value) || 0;
            const voucherTotalDiscount = voucherTotalDiscountForLines;

            const voucherTaxElement = document.getElementById('voucherTax');
            const voucherTax = parseFloat(voucherTaxElement.options[voucherTaxElement.selectedIndex].value) || 0;
            const voucherTotalTax = (totalAfterAllDiscounts * voucherTax) / 100 + totalLineTax;
            const totalWithTax = totalAfterAllDiscounts + voucherTotalTax;

            document.getElementById('voucherTotal').value = voucherSubTotal.toFixed(2);
            document.getElementById('voucherTotalDiscount').innerText = voucherTotalDiscount.toFixed(2);
            document.getElementById('voucherTotalAfterDiscounts').innerText = totalAfterAllDiscounts.toFixed(2);
            document.getElementById('voucherTotalTax').innerText = voucherTotalTax.toFixed(2);
            document.getElementById('voucherNetTotal').innerText = totalWithTax.toFixed(2);
            // document.getElementById('voucherTotalDiscountForLines').innerText = voucherTotalDiscountForLines.toFixed(2);
            document.getElementById('invoice_taxes').value = invoice_taxes.toFixed(2);

            productRows.forEach(row => {
                const amount = parseFloat(row.querySelector('[name="Amount[]"]').value) || 0;
                const lineTotalPrice = parseFloat(row.querySelector('[name="lineTotalPrice[]"]').value) || 0;

                // const allowedDiscountPercentage = (lineTotalPrice / voucherSubTotal) * voucherDiscount;
                // const allowedDiscountForUnit = allowedDiscountPercentage / amount;
                // const discountPriceForUnit = (parseFloat(row.querySelector('[name="lineDiscountPrice[]"]').value) || 0) / amount;

                // Set allowed discount and discount per unit
                // row.querySelector('[name="lineAllowdDiscountPrice[]"]').value = allowedDiscountPercentage.toFixed(2);
                // row.querySelector('[name="lineAllowdDiscountForUnit[]"]').value = allowedDiscountForUnit.toFixed(2);
                // row.querySelector('[name="lineDiscountPriceForUnit[]"]').value = discountPriceForUnit.toFixed(2);
            });
        }

        // Attach the function to input fields for live updates
        document.querySelectorAll('[name="Amount[]"], [name="Price[]"], #voucherTaxType').forEach(input => {
            input.addEventListener('input', function () {
                updateInvoiceTotals(this);
            });
        });

        // Attach the function to the select elements for lineTaxType and lineTax
        document.querySelectorAll('[name="lineTaxType[]"], [name="lineTax[]"], #voucherTaxType').forEach(select => {
            select.addEventListener('change', function () {
                updateInvoiceTotals(this);
            });
        });
    </script>
@stop
