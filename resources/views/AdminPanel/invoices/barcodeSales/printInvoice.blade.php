@extends('Layouts.master')

@section('content')
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <!-- BreadCrumb -->
            <div class="content-header row">
                @include('Layouts.breadcrumb')
            </div>


            <div class="content-body">
                <div class="row invoice-preview">
                    <div class="col-lg-12">
                        <div class="card">

                            <div class="row p-2">
                                <!-- المنتجات -->
                                <div class="col-md-8" id="printIt">
                                    <!-- بيانات الفاتورة الأولية -->
                                    <div class="row pt-2 pr-2 pl-2 pb-0">
                                        <input type="hidden" name="Type" value="new">
                                        <input type="hidden" name="Status" value="sale">
                                        <input type="hidden" name="productType" value="barcode">
                                        <input type="hidden" name="InvoiceDate" value="{{date('Y-m-d')}}">
                                        <input type="hidden" name="productType" value="barcode">
                                        <div class="col-md-8">
                                            <h5>
                                                رقم الفاتورة: #
                                                {{$invoice->id}}
                                            </h5>
                                            <h5>
                                                تاريخ الفاتورة:
                                                {!! $invoice->arabicDate() !!}
                                            </h5>
                                            <h5>
                                                توقيت الفاتورة: {{$invoice->time()}}
                                            </h5>
                                            <h5>
                                                الموظف:
                                                @if(!userCan(['Admin']))
                                                    <input type="hidden" name="EmployeeID" value="{{auth()->user()->id}}">
                                                    {{auth()->user()->name}}
                                                @else
                                                    <div class="mb-1">
                                                        <label class="form-label" for="EmployeeID"> إسم الموظف:</label>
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
                                        <div class="col-md-4 text-center">
                                            @if (getSettingImageLink('logo') != '')
                                            <img src="{{getSettingImageLink('logo')}}" height="90" alt="">
                                        @endif
                                        </div>
                                        <!-- بيانات الفاتورة الأساسية -->
                                        <div class="col-12">
                                            <div class="divider divider-center mb-1">
                                                <div class="divider-text">
                                                    المنتجات بالفاتورة
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="repeatableProducts">
                                        <table class="table mb-0">
                                            <thead>
                                                <tr>
                                                    <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                                                    <th scope="col" class="text-nowrap">المنتج/الكود</th>
                                                    <th scope="col" class="text-nowrap">العدد</th>
                                                    <th scope="col" class="text-nowrap">القيمة</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $X = 1; ?>
                                                @foreach ($invoice->invoiceProducts as $item)
                                                    <tr>
                                                        <td class="text-nowrap"><?php echo $X; $X++; ?></td>
                                                        <td class="text-nowrap">{{$item->product->title}}<br><b>كود:</b> {{$item->product->code}}</td>
                                                        <td class="text-nowrap">{{$item->amount}}</td>
                                                        <td class="text-nowrap">{{$item->price}}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div id="totalCounts">
                                        <hr>
                                        <div class="card-body invoice-padding pb-0">
                                            <div class="row invoice-sales-total-wrapper">
                                                <div class="col-md-6 d-flex justify-content-start order-md-2 order-1">
                                                    <div class="invoice-total-wrapper">
                                                        <div class="invoice-total-item">
                                                            <p class="invoice-total-title">الإجمالي:</p>
                                                            <p class="invoice-total-amount"><span id="TotalSum">{{$invoice->Total}}</span> ج.م</p>
                                                        </div>
                                                        <div class="invoice-total-item mt-1 mb-1">
                                                            <p class="invoice-total-title">خصم:</p>
                                                            <p class="invoice-total-amount"><span id="TotalSum">{{$invoice->Discount != '' ? $invoice->Discount : '0'}}</span> ج.م</p>
                                                        </div>
                                                        <!-- <div class="invoice-total-item">
                                                            <p class="invoice-total-title">ضريبة:</p>
                                                            <p class="invoice-total-amount">0%</p>
                                                        </div> -->
                                                        <hr class="my-50">
                                                        <div class="invoice-total-item">
                                                            <p class="invoice-total-title">صافي:</p>
                                                            <p class="invoice-total-amount"><span id="restSum">{{$invoice->Total-$invoice->Discount}}</span> ج.م</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- الباركود والإجمالي والخصم وبيانات العميل -->
                                <div class="col-md-4 text-left">
                                    <div class="mb-1">
                                        <input type="button" value="طباعة" class="btn btn-md btn-info btn-block" onclick="printdiv('printIt')">
                                    </div>
                                    <div class="mb-1">
                                        <a href="{{url('/')}}/invoices/createSale?barcode=yes" class="btn btn-md btn-primary btn-block">
                                            فاتورة بيع باركود جديدة
                                        </a>
                                    </div>
                                    <div class="mb-1">
                                        <a href="{{url('/home')}}" class="btn btn-md btn-success btn-block">
                                            العودة إلى الصفحة الرئيسية
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>

@endsection
