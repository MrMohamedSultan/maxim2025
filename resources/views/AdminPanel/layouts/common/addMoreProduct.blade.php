@if (isset($_GET['cate']) || Route::is('products.transfeerProducts.newRequest'))
    {{-- <select class="selectpicker form-control productSelect" data-live-search="true"id="role" name="product[]" onchange="getProductDetails(this,'sale')">
        <option value="" selected>أختر من المنتجات</option>
        @foreach (getProductsList($_GET['cate']) as $key => $product)
            <option {{ old('product') == $key ? 'selected' : '' }} value="{{$key}}">{{$product}}</option>
        @endforeach
    </select> --}}
    <!--begin::Page Scripts(used by this page) -->
    @if (Route::is('products.transfeerProducts.newRequest'))
        <script type="text/template" id="RepeatAddProductTPL">
            <div class="More">
                <div class="row">
                    <div class="col-12"><hr></div>
                    <div class="col-md-4">
                        <div class="mb-1">
                            <label class="form-label" for="product"> أختر المنتج:</label>
                            {{Form::select('product[]',[],'',['class'=>'select2-products-ajax form-control form-control-sm','data-live-search'=>'true','required'])}}
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-1">
                            <label class="form-label" for="Amount"> عدد القطع:</label>
                            <input type="number" class="form-control form-control-sm" placeholder="0" value="" name="Amount[]" id="amount" required/>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-1">
                            <span class="delete btn btn-danger btn-sm" class="form-control" style="margin-top:25px;">
                                حذف
                            </span>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>
        </script>
    @else
        <script type="text/template" id="RepeatAddProductTPL">
            <div class="More">
                <div class="row">
                    <div class="col-12"><hr></div>
                    <div class="col-md-4">
                        <div class="mb-1">
                            <label class="form-label" for="product"> أختر المنتج:</label>
                            {{Form::select('product[]',[],'',['class'=>'select2-products-ajax form-control form-control-sm','data-live-search'=>'true','onchange'=>'getProductDetails(this,"sale")','required'])}}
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
                            <input type="number" class="form-control form-control-sm" placeholder="0" value="" onkeyup="updateInvoiceTotals(this)" name="Amount[]" id="amount" required/>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-1">
                            <label class="form-label" for="Price">سعر القطعة:</label>
                            <input type="number" class="form-control form-control-sm" placeholder="0" value="" onkeyup="updateInvoiceTotals(this)" name="Price[]" id="SinglePrice" required/>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="mb-1">
                            <label class="form-label" for="lineTotalPrice">إجمالي</label>
                            {{Form::number('lineTotalPrice[]',0,['class'=>'form-control form-control-sm lineTotalPrice','id'=>'lineTotalPrice','readonly'])}}
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-1">
                            <label class="form-label" for="lineDiscountPrice">خصم الصنف:</label>
                            {{Form::number('lineDiscountPrice[]',0,['class'=>'form-control form-control-sm lineDiscountPrice','id'=>'lineDiscountPrice','onkeyup'=>'updateInvoiceTotals(this)','required'])}}
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-1">
                            <label class="form-label text-nowrap" for="lineDiscountPriceForUnit">خصم الصنف للوحدة:</label>
                            {{Form::number('lineDiscountPriceForUnit[]',0,['class'=>'form-control form-control-sm lineDiscountPriceForUnit','id'=>'lineDiscountPriceForUnit','readonly'])}}
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-1">
                            <label class="form-label text-nowrap" for="lineNetPrice">إجمالي بعد الخصم</label>
                            <input type="hidden" id="lineTotalDiscount" value="0">
                            {{Form::number('lineNetPrice[]',0,['class'=>'form-control form-control-sm lineNetPrice','id'=>'lineNetPrice','readonly'])}}
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-1">
                            <label class="form-label text-nowrap" for="lineAllowdDiscountPrice">خصم مسموح به للصنف:</label>
                            {{Form::number('lineAllowdDiscountPrice[]',0,['class'=>'form-control form-control-sm lineAllowdDiscountPrice','id'=>'lineAllowdDiscountPrice','readonly'])}}
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-1">
                            <label class="form-label text-nowrap" for="lineAllowdDiscountForUnit">خصم مسموح به للوحدة:</label>
                            {{Form::number('lineAllowdDiscountForUnit[]',0,['class'=>'form-control form-control-sm lineAllowdDiscountForUnit','id'=>'lineAllowdDiscountForUnit','readonly'])}}
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-1">
                            <label class="form-label text-nowrap" for="lineTotalAfterAllDiscounts">الإجمالي بعد الخصومات:</label>
                            {{Form::number('lineTotalAfterAllDiscounts[]',0,['class'=>'form-control form-control-sm lineTotalAfterAllDiscounts','id'=>'lineTotalAfterAllDiscounts','readonly'])}}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-1">
                            <label class="form-label" for="lineTaxType">نوع الضريبة</label>
                            {{Form::select('lineTaxType[]',[
                                'taxable' => 'خاضع للضريبة',
                                'noneTaxable' => 'غير خاضع للضريبة',
                                'withTaxes' => 'ضريبة'
                            ],'',['class'=>'form-select form-control-sm lineTaxType','id'=>'lineTaxType'])}}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-1">
                            <label class="form-label" for="lineTax">ضريبة الصنف (%)</label>
                            {{Form::select('lineTax[]',getTaxesTypesList(),'',['class'=>'form-select form-control-sm lineTax','id'=>'lineTax','onkeyup'=>'updateInvoiceTotals(this)'])}}
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-1">
                            <label class="form-label" for="lineTaxes">قيمة الضريبة:</label>
                            {{Form::number('lineTaxesAmount[]',0,['class'=>'form-control form-control-sm lineTaxes','id'=>'lineTaxes','readonly'])}}
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-1">
                            <label class="form-label" for="lineNetPriceWithTax">صافي بعد الضريبة</label>
                            {{Form::number('lineNetPriceWithTax[]',0,['class'=>'form-control form-control-sm lineNetPriceWithTax','id'=>'lineNetPriceWithTax','readonly'])}}
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-1">
                            <span class="delete btn btn-danger btn-sm" class="form-control" style="margin-top:25px;">
                                حذف
                            </span>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>
        </script>
    @endif

    <script type="text/javascript">
        $(document).ready(function () {
            var max_fields = 50;
            var wrapper = $("#repeatableAddProduct");
            var add_product_button = $(".add_new_product");
            var RepeatOpponentTPL = $("#RepeatAddProductTPL").html();

            var x = 1;
            $(add_product_button).click(function (e) {
                e.preventDefault();
                if (x < max_fields) {
                    x++;
                    $(wrapper).append(RepeatOpponentTPL); //add input box
                    // $('.selectpicker').selectpicker('refresh');
                    selectProduct('select2-products-ajax');
                } else {
                    alert('You Reached the limits')
                }
            });

            $(wrapper).on("click", ".delete", function (e) {
                e.preventDefault();
                $(this).closest('.More').remove();
                x--;
            })

        });

    </script>

    @if (!Route::is('products.transfeerProducts.newRequest'))
        <script>

            function updateInvoiceTotals(element) {
                let voucherSubTotal = 0;
                let voucherTotalDiscountForLines = 0;
                let totalLineTax = 0;
                let totalAfterAllDiscounts = 0;

                const productRows = document.querySelectorAll('#repeatableAddProduct .row');

                productRows.forEach(row => {
                    const amount = parseFloat(row.querySelector('[name="Amount[]"]').value) || 0;
                    const price = parseFloat(row.querySelector('[name="Price[]"]').value) || 0;
                    const lineTotalPrice = amount * price;

                    const lineDiscount = parseFloat(row.querySelector('[name="lineDiscountPrice[]"]').value) || 0;
                    const netPrice = lineTotalPrice - lineDiscount;

                    const taxType = row.querySelector('[name="lineTaxType[]"]').value;
                    const taxSelect = row.querySelector('[name="lineTax[]"]');
                    let netPriceWithTax = netPrice;
                    let lineTaxAmount = 0;

                    // Calculate lineAllowdDiscountPrice
                    const lineAllowdDiscountPrice = parseFloat(row.querySelector('[name="lineAllowdDiscountPrice[]"]').value) || 0;
                    voucherTotalDiscountForLines += lineDiscount;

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

                    row.querySelector('[name="lineTotalPrice[]"]').value = lineTotalPrice.toFixed(2);
                    row.querySelector('[name="lineNetPrice[]"]').value = netPrice.toFixed(2);
                    row.querySelector('[name="lineNetPriceWithTax[]"]').value = netPriceWithTax.toFixed(2);

                    voucherSubTotal += lineTotalPrice;
                });

                const voucherDiscount = parseFloat(document.getElementById('voucherDiscount').value) || 0;
                const voucherTotalDiscount = voucherTotalDiscountForLines + voucherDiscount;

                const voucherTaxElement = document.getElementById('voucherTax');
                const voucherTax = parseFloat(voucherTaxElement.options[voucherTaxElement.selectedIndex].value) || 0;
                const voucherTotalTax = (totalAfterAllDiscounts * voucherTax) / 100 + totalLineTax;
                const totalWithTax = totalAfterAllDiscounts + voucherTotalTax;

                document.getElementById('voucherSubTotal').innerText = voucherSubTotal.toFixed(2);
                document.getElementById('voucherTotalDiscount').innerText = voucherTotalDiscount.toFixed(2);
                document.getElementById('voucherTotalAfterDiscounts').innerText = totalAfterAllDiscounts.toFixed(2);
                document.getElementById('voucherTotalTax').innerText = voucherTotalTax.toFixed(2);
                document.getElementById('voucherNetTotal').innerText = totalWithTax.toFixed(2);
                document.getElementById('voucherTotalDiscountForLines').innerText = voucherTotalDiscountForLines.toFixed(2);

                productRows.forEach(row => {
                    const amount = parseFloat(row.querySelector('[name="Amount[]"]').value) || 0;
                    const lineTotalPrice = parseFloat(row.querySelector('[name="lineTotalPrice[]"]').value) || 0;

                    const allowedDiscountPercentage = (lineTotalPrice / voucherSubTotal) * voucherDiscount;
                    const allowedDiscountForUnit = allowedDiscountPercentage / amount;
                    const discountPriceForUnit = (parseFloat(row.querySelector('[name="lineDiscountPrice[]"]').value) || 0) / amount;

                    // Set allowed discount and discount per unit
                    row.querySelector('[name="lineAllowdDiscountPrice[]"]').value = allowedDiscountPercentage.toFixed(2);
                    row.querySelector('[name="lineAllowdDiscountForUnit[]"]').value = allowedDiscountForUnit.toFixed(2);
                    row.querySelector('[name="lineDiscountPriceForUnit[]"]').value = discountPriceForUnit.toFixed(2);
                });
            }

            function getProductDetails(elem,priceType) {
                parentDiv = elem.parentNode.parentNode.parentNode.parentNode;
                var thePriceInp = parentDiv.querySelector("#SinglePrice");
                // console.log(parentDiv);
                var theAmountInp = parentDiv.querySelector("#amount");
                // var theThisTotalInp = parentDiv.querySelector("#SingleTotal");
                var voucherType = document.querySelector('[name="Type"]').value;
                $.ajax({    //create an ajax request to display.php
                    type: "GET",
                    url: "<?php echo url('/AdminPanel/searchProductWithBarCode?q="+elem.value+"&type="+voucherType+"'); ?>",
                    dataType: "html",   //expect html to be returned
                    success: function(data){
                        var res = $.parseJSON(data);
                        //$("#Price").val( res.Rental ); // this.value is enough for you
                        if(res.price != undefined && res.price != '')
                        {
                            // console.log('gggg');
                            if (priceType == 'sale') {
                                thePriceInp.value = res.price;
                            } else if(priceType == 'purchase') {
                                thePriceInp.value = res.WholeSale;
                            } else if(priceType == 'rent') {
                                thePriceInp.value = res.rental;
                            }
                            theAmountInp.value = '1';
                            // theThisTotalInp.value = parseInt(thePriceInp.value) * parseFloat(theAmountInp.value);
                        }else{
                            thePriceInp.value = '0';
                            theAmountInp.value = '1';
                            // theThisTotalInp.value = '0';
                        }
                        if (voucherType != 'transfeer') {
                            calculateTotals(priceType);
                            updateInvoiceTotals(elem);
                        }
                    }
                });
            }

            // Attach the function to input fields for live updates
            document.querySelectorAll('[name="Amount[]"], [name="Price[]"], [name="lineDiscountPrice[]"], [name="lineTax[]"], #voucherDiscount, #voucherTax').forEach(input => {
                input.addEventListener('input', function () {
                    updateInvoiceTotals(this);
                });
            });

            // Attach the function to the select elements for lineTaxType and lineTax
            document.querySelectorAll('[name="lineTaxType[]"], [name="lineTax[]"], #voucherTax').forEach(select => {
                select.addEventListener('change', function () {
                    updateInvoiceTotals(this);
                });
            });
        </script>
    @endif
@endif

@if (isset($_GET['barcode']))
    <script src="https://cdnjs.cloudflare.com/ajax/libs/underscore.js/1.4.4/underscore-min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            var max_fields          = 50;
            var wrapper             = $("#repeatableProducts");
            var add_button          = $(".add_Product");
            var RepeatOpponentTPL   = $("#RepeatProductTPL").html();

            var x = 1;

            var tmpl = _.template('<div class="row More singleProducts">' +
                '<div class="col-sm-4">' +
                    '<label>المنتج</label>' +
                    '<div class="form-group">' +
                        '<div class="form-line">' +
                            '<input type="text" name="ProductName[]" id="ProductName" value="<%= name %>" class="form-control" required>' +
                            '<input type="hidden" name="product[]" value="<%= id %>" class="form-control" required>' +
                            '<div id="livesearch"></div>' +
                        '</div>' +
                    '</div>' +
                '</div>' +
                '<div class="col-sm-2">' +
                    '<label>السعر</label>' +
                    '<div class="form-group">' +
                        '<div class="form-line">' +
                            '<input type="number" name="Price[]" id="SinglePrice" value="<%= price %>" class="form-control" onkeyup="updateTotals(this)" required>' +
                        '</div>' +
                    '</div>' +
                '</div>' +
                '<div class="col-sm-2">' +
                    '<label>الكمية</label>' +
                    '<div class="form-group">' +
                        '<div class="form-line">' +
                            '<input type="number" name="Amount[]" id="amount" value="<%= quantity %>" class="form-control" onkeyup="updateTotals(this)" required>' +
                        '</div>' +
                    '</div>' +
                '</div>' +
                '<div class="col-sm-2">' +
                    '<label>الإجمالى</label>' +
                    '<div class="form-group">' +
                        '<div class="form-line">' +
                            '<input type="number" name="SingleTotal[]" id="SingleTotal" value="<%= total %>" class="form-control SingleTotal" required>' +
                        '</div>' +
                    '</div>' +
                '</div>' +
                '<div class="col-sm-1">' +
                    '<span class="delete btn btn-danger mt-2">' +
                        'حذف' +
                    '</span>' +
                '</div>' +
                '<div class="clearfix"></div>' +
            '</div>');
            $('#barcodeScanner').keypress( _.debounce( function(e){
                console.log(this.value);
                e.preventDefault();
                $.ajax({    //create an ajax request to display.php
                    type: "GET",
                    url: "<?php echo url('/AdminPanel/searchProductWithBarCode?type=code&ProductType=barcode&q="+this.value+"'); ?>",
                    dataType: "html",   //expect html to be returned
                    success: function(data){
                        var res = $.parseJSON(data);
                        //$("#Price").val( res.Rental ); // this.value is enough for you
                        console.log(res);
                        if(res != undefined && res != '')
                        {
                            if (res.name !== undefined) {
                                var templateData = tmpl({id: res.id , name: res.name , price: res.price, quantity: 1, total: res.price});
                                $(wrapper).append(templateData); //add input box
                                calculateTotals();
                                var sum = 0;
                                jQuery("input[name='SingleTotal[]']").each( function() {
                                    sum += +this.value;
                                });
                                jQuery('#invoiceTotal').val( sum );
                                jQuery('#barcodeScanner').val( '' );
                            }

                        }else{
                            $('#barcodeScanner').val('');
                        }
                    }
                });
            }, 1000 ) );

            $(wrapper).on("click",".delete", function(e){
                e.preventDefault(); $(this).closest('.More').remove(); x--;
                calculateTotals();
            })
        });
    </script>
@endif
