
@extends('AdminPanel.layouts.master')
@section('content')


<!-- Bordered table start -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                {{Form::open(['url'=>route('admin.purchases.return.store',$invoice->id),'class'=>'form-validate'])}}
                    <div class="row invoice-preview">
                        {{-- @if ($errors->any())
                            <div class="col-lg-12">
                                <div class="card p-3">
                                    <div class="alert alert-danger p-2">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif --}}
                        <div class="col-lg-12">
                            <div class="card">
                                <!-- بيانات الفاتورة الأولية -->
                                <div class="row pt-3 m-0">
                                    <input type="hidden" name="type" value="return">
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-6">
                                                <h5>
                                                    رقم فاتورة المرتجع: #{{currentInvoiceId()}}
                                                </h5>
                                                <h5>
                                                    تاريخ اليوم:
                                                    {!! getArabicDate(date('Y-m-d')) !!}
                                                </h5>
                                                <h5>
                                                    توقيت اليوم: {{date('H:m')}}
                                                    {{date('a') == 'am' ? 'ص' : 'م'}}
                                                </h5>
                                            </div>
                                            <div class="col-6">
                                                <h5>
                                                    رقم فاتورة الشراء: #{{$invoice->id}}
                                                </h5>
                                                <h5>
                                                    تاريخ فاتورة الشراء:
                                                    {!! getArabicDate($invoice->invoice_date) !!}
                                                </h5>
                                                <h5>
                                                    موظف الشراء: {{$invoice->user->name ?? ''}}
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <h5>
                                                    الموظف:
                                                    @if(!userCan(['Admin']))
                                                        <input type="hidden" name="EmployeeID" value="{{auth()->user()->id}}">
                                                        {{auth()->user()->name}}
                                                    @else
                                                        <div class="mb-1">
                                                            <?php
                                                                $users = App\Models\User::orderBy('id','asc')->get();
                                                            ?>
                                                            <select class="select2 form-control form-control-lg" data-select2-id="6" data-live-search="true" id="role" name="EmployeeID" value="{{auth()->user()->id}}" required>
                                                                @foreach ($users as $user)
                                                                    <option {{ old('EmployeeID') == $user->id ? 'selected' : '' }} value="{{$user->id}}">{{$user->name}}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('user')
                                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                                            @enderror
                                                        </div>
                                                    @endif
                                                </h5>
                                            </div>
                                            <div class="col-md-3">
                                                <h5>
                                                    الفرع:
                                                    @if(!userCan(['Admin']))
                                                        <input type="hidden" name="branch_id" value="{{$invoice->branch_id}}">
                                                        {{$invoice->branch->name}}
                                                    @else
                                                        {!! Form::select('branch_id', branchesList(),$invoice->branch_id, ['class'=>'form-select','id'=>'branch_id']) !!}
                                                    @endif
                                                </h5>
                                            </div>
                                        </div>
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
                                    <div class="col-md-9" id="">
                                        <div class="alert alert-danger p-2">
                                            <p>برجاء العلم بأن البيانات التالية هي البيانات المقروءة من فاتورة المشتريات وأن تعديل البيانات مقتصر فقط على سعر وعدد القطع الخاص بالمنتج لإجراء العملية المحاسبية بشكل صحيح</p>
                                        </div>
                                        <div class="divider divider-left mb-1">
                                            <div class="divider-text">
                                                المنتجات بالفاتورة
                                            </div>
                                        </div>
                                        @foreach($invoice->purchaseProducts as $item)
                                            <div class="row productRow">
                                                <div class="col-md-3">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="product"> اسم الصنف</label>
                                                        {{Form::text('productName[]',$item->product != '' ? $item->product->title : 'منتج محذوف',['class'=>'form-control','readonly'])}}
                                                        {{Form::hidden('productId[]',$item->product_id)}}
                                                    </div>
                                                </div>
                                                <div class="col-md-1 p-0">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="product"> كود الصنف</label>
                                                        {{Form::text('productCode[]',$item->product != '' ? $item->product->code : 'منتج محذوف',['class'=>'form-control','readonly'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="amount">عدد القطع:</label>
                                                        {{Form::number('Amount[]',$item->Amount,['class'=>'form-control form-control-sm','id'=>'amount','onkeyup'=>'updateInvoiceTotals(this)','required'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="linePrice">سعر القطعة:</label>
                                                        {{Form::number('Price[]',$item->Price,['class'=>'form-control form-control-sm','id'=>'linePrice','onkeyup'=>'updateInvoiceTotals(this)','required'])}}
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
                                                        <label class="form-label" for="lineDiscountPriceForUnit">خصم الوحدة:</label>
                                                        {{Form::number('lineDiscountPriceForUnit[]',$item->lineDiscountPriceForUnit,['class'=>'form-control form-control-sm lineDiscountPriceForUnit','id'=>'lineDiscountPriceForUnit','onkeyup'=>'updateInvoiceTotals(this)','required'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label" for="lineDiscountPrice">خصم الصنف:</label>
                                                        {{Form::number('lineDiscountPrice[]',$item->lineDiscountPrice,['class'=>'form-control form-control-sm lineDiscountPrice','id'=>'lineDiscountPrice','readonly','required'])}}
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
                                                        <label class="form-label text-nowrap" for="lineAllowdDiscountForUnit">خصم مكتسب للوحدة:</label>
                                                        {{Form::number('lineAllowdDiscountForUnit[]',$item->lineAllowdDiscountForUnit,['class'=>'form-control form-control-sm lineAllowdDiscountForUnit','onkeyup'=>'updateInvoiceTotals(this)','id'=>'lineAllowdDiscountForUnit'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label text-nowrap" for="lineAllowdDiscountPrice">خصم مكتسب للصنف:</label>
                                                        {{Form::number('lineAllowdDiscountPrice[]',$item->lineAllowdDiscountPrice,['class'=>'form-control form-control-sm lineAllowdDiscountPrice','id'=>'lineAllowdDiscountPrice','readonly'])}}
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-1">
                                                        <label class="form-label text-nowrap" for="lineTotalAfterAllDiscounts">الإجمالي بعد الخصومات:</label>
                                                        {{Form::number('lineTotalAfterAllDiscounts[]',$item->lineTotalAfterAllDiscounts,['class'=>'form-control form-control-sm lineTotalAfterAllDiscounts','id'=>'lineTotalAfterAllDiscounts','readonly'])}}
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
                                                        {{Form::select('lineTax[]',getTaxesTypesList(),number_format($item->lineTax,2),['class'=>'form-select form-control-sm lineTax','id'=>'lineTax','style'=>'pointer-events: none; background-color: #e9ecef;'])}}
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
                                                        <label class="form-label" for="lineNetPriceWithTax">الإجمالي بعد الضريبة</label>
                                                        {{Form::number('lineNetPriceWithTax[]',$item->lineNetPriceWithTax,['class'=>'form-control form-control-sm lineNetPriceWithTax','id'=>'lineNetPriceWithTax','readonly'])}}
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach

                                        <div class="mb-1">
                                            <label class="form-label" for="Notes">ملحوظات:</label>
                                            {{Form::textarea('Notes','',['class'=>'form-control','rows'=>'3'])}}
                                            @error('Notes')
                                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                            @enderror
                                        </div>

                                        <div id="totalCounts">
                                            <div class="card-body invoice-padding pb-0">

                                                <div class="divider divider-left mb-1">
                                                    <div class="divider-text">
                                                        إجماليات فاتورة الشراء
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="my-1 col-md-2">
                                                        <b>الإجمالي:</b>
                                                        <span>{{$invoice->total}}</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-4">
                                                        <b>الخصم المكتسب:</b>
                                                        <span>{{$invoice->voucherDiscount}}</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>إجمالي الخصومات:</b>
                                                        <span>{{$invoice->linesDiscount + $invoice->voucherDiscount}}</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>إجمالي بعد الخصومات:</b>
                                                        <span>{{$invoice->total - ($invoice->linesDiscount + $invoice->voucherDiscount)}}</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>إجمالي الضرائب:</b>
                                                        {!! Form::hidden('purchase_taxes', $invoice->taxes, ['id'=>'purchase_taxes']) !!}
                                                        <span>{{$invoice->taxes + $invoice->lines_taxes}}</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-3 btn btn-info">
                                                        <b>الصافي:</b>
                                                        <span>{{($invoice->total - ($invoice->linesDiscount + $invoice->voucherDiscount)) + $invoice->taxes + $invoice->lines_taxes}}</span> ج.م
                                                    </div>
                                                </div>

                                                <div class="divider divider-left mb-1">
                                                    <div class="divider-text">
                                                        إجماليات فاتورة مرتجع المشتريات
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="my-1 col-md-2">
                                                        <b>الإجمالي:</b>
                                                        {{Form::text('total',0,['class'=>'form-control form-control-sm','id'=>'voucherTotal','readonly'])}}
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>خصم الأصناف:</b>
                                                        <span id="voucherTotalDiscountForLines">0</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-4">
                                                        <b>الخصم المكتسب:</b>
                                                        <span id="voucherDiscount">0</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>إجمالي الخصومات:</b>
                                                        <span id="voucherTotalDiscount">0</span> ج.م
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>إجمالي بعد الخصومات:</b>
                                                        <span id="voucherTotalAfterDiscounts">0</span> ج.م
                                                    </div>
                                                    {{Form::hidden('voucherTaxType',0)}}
                                                    <div class="my-1 col-md-3">
                                                        <b>إجمالي الضرائب:</b>
                                                        {{Form::text('voucherTax',0,['class'=>'form-control form-control-sm','id'=>'voucherTax','readonly'])}}
                                                    </div>
                                                    <div class="my-1 col-md-3">
                                                        <b>الصافي:</b>
                                                        {{Form::text('voucherTotalWithTax',0,['class'=>'form-control form-control-sm','id'=>'voucherTotalWithTax','readonly'])}}
                                                    </div>
                                                </div>
                                            </div>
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
                                                    <label class="form-label" for="supplier_id"> اختر مورد:</label>
                                                    {{Form::select('supplier_id',supliersList(),$invoice->supplier_id,['class'=>'select2 form-control form-control-lg','data-live-search'=>'true','id'=>'supplier_id'])}}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="invoice_date">تاريخ الفاتورة:</label>
                                            {{Form::date('invoice_date',date('Y-m-d'),['id'=>'invoice_date','class'=>'form-control form-control-md','required'])}}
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
            // Define variables to hold total values
            let voucherSubTotal = 0;
            let totalLineTax = 0; // Variable to accumulate the total line tax

            let voucherTotalDiscountForLines = 0;
            let voucherDiscount = 0;
            let voucherTotalDiscount = 0;
            let voucherTotalAfterDiscounts = 0;

            let voucherTotalTax = 0;

            // Get all rows containing products
            const productRows = document.querySelectorAll('.productRow');

            productRows.forEach(row => {
                // Get the values for each field
                const amount = parseFloat(row.querySelector('[name="Amount[]"]').value) || 0;
                const price = parseFloat(row.querySelector('[name="Price[]"]').value) || 0;
                const lineTotalPrice = amount * price;

                const taxType = row.querySelector('[name="lineTaxType[]"]').value;
                const taxSelect = row.querySelector('[name="lineTax[]"]');
                let netPriceWithTax = lineTotalPrice;
                let lineTaxAmount = 0; // Variable for each line tax

                // Update the respective fields
                const totalLineDiscount = row.querySelector('[name="lineDiscountPriceForUnit[]"]').value * amount;
                const lineAllowdDiscountPrice = row.querySelector('[name="lineAllowdDiscountForUnit[]"]').value * amount;

                voucherTotalDiscountForLines += totalLineDiscount;
                voucherDiscount += lineAllowdDiscountPrice;
                voucherTotalDiscount += (totalLineDiscount+lineAllowdDiscountPrice);

                if (taxType === 'taxable' || taxType === 'withTaxes') {
                    const tax = parseFloat(taxSelect.value) || 0;
                    lineTaxAmount = ((lineTotalPrice-totalLineDiscount-lineAllowdDiscountPrice) * tax) / 100;
                    row.querySelector('[name="lineTaxesAmount[]"]').value = lineTaxAmount;
                    netPriceWithTax += lineTaxAmount;
                    taxSelect.disabled = false;
                } else if (taxType === 'noneTaxable') {
                    taxSelect.disabled = true;
                }
                netPriceWithTax = (lineTotalPrice-totalLineDiscount-lineAllowdDiscountPrice) + lineTaxAmount;

                // Accumulate the line tax to total line tax
                totalLineTax += lineTaxAmount;
                row.querySelector('[name="lineDiscountPrice[]"]').value = totalLineDiscount;
                row.querySelector('[name="lineTotalPrice[]"]').value = (lineTotalPrice).toFixed(2);
                row.querySelector('[name="lineNetPrice[]"]').value = (lineTotalPrice-totalLineDiscount).toFixed(2);
                row.querySelector('[name="lineAllowdDiscountPrice[]"]').value = lineAllowdDiscountPrice.toFixed(2);
                row.querySelector('[name="lineTotalAfterAllDiscounts[]"]').value = (lineTotalPrice-totalLineDiscount-lineAllowdDiscountPrice).toFixed(2);
                row.querySelector('[name="lineNetPriceWithTax[]"]').value = netPriceWithTax.toFixed(2);

                // Accumulate totals
                voucherSubTotal += lineTotalPrice;
                voucherTotalAfterDiscounts += (lineTotalPrice-totalLineDiscount-lineAllowdDiscountPrice);

                if (amount > 0) {
                    voucherTotalTax += parseFloat(row.querySelector('[name="lineTaxesAmount[]"]').value);
                }
            });

            // Get voucher-level tax
            // const voucherTaxElement = document.getElementById('voucherTaxType');
            // const voucherTax = parseFloat(voucherTaxElement.options[voucherTaxElement.selectedIndex].value) || 0;

            // Calculate totals
            // const voucherTotalTax = (voucherSubTotal * voucherTax) / 100 + totalLineTax;
            const totalWithTax = (voucherSubTotal-voucherTotalDiscount) + voucherTotalTax;

            // Update the totals in the UI
            document.getElementById('voucherTotal').value = voucherSubTotal.toFixed(2);
            document.getElementById('voucherTax').value = voucherTotalTax;
            document.getElementById('voucherTotalWithTax').value = totalWithTax.toFixed(2);


            document.getElementById('voucherTotalDiscountForLines').innerText = voucherTotalDiscountForLines;
            document.getElementById('voucherDiscount').innerText = voucherDiscount;
            document.getElementById('voucherTotalDiscount').innerText = voucherTotalDiscount;
            document.getElementById('voucherTotalAfterDiscounts').innerText = voucherTotalAfterDiscounts;
        }

        // Attach the function to input fields for live updates
        // document.querySelectorAll('[name="Amount[]"], [name="Price[]"], #voucherTaxType').forEach(input => {
        //     input.addEventListener('input', function () {
        //         updateInvoiceTotals(this);
        //     });
        // });

        // // Attach the function to the select elements for lineTaxType and lineTax
        // document.querySelectorAll('[name="lineTaxType[]"], [name="lineTax[]"], #voucherTaxType').forEach(select => {
        //     select.addEventListener('change', function () {
        //         updateInvoiceTotals(this);
        //     });
        // });
    </script>
@stop
