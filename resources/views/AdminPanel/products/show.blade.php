@extends('AdminPanel.layouts.master')
@section('content')

<?php
    $year = date('Y');
    if (isset($_GET['year'])) {
        if ($_GET['year'] != '') {
            $year = $_GET['year'];
        }
    }
    $first_inventory = $product->ProductFirstInventory()->where('year',$year)->first();
?>
    <!-- Bordered table start -->
    <div class="row" id="table-bordered">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{$product->title}}</h4>
                </div>
                <div class="card-body">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="info-tab" data-bs-toggle="tab" href="#info" aria-controls="info" role="tab" aria-selected="true">
                                بيانات المنتج
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="history-tab" data-bs-toggle="tab" href="#history" aria-controls="history" role="tab" aria-selected="false">
                                تاريخ المنتج
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="info" aria-labelledby="info-tab" role="tabpanel">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-1">
                                        <label class="form-label" for="title">إسم الصنف:</label>
                                        <input type="text" class="form-control" placeholder="إسم الصنف" value="{{ $product->title }}"  name="title" id="title" disabled />
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-1">
                                        <label class="form-label" for="code">كود الصنف:</label>
                                        <input type="text" class="form-control" placeholder="كود الصنف" value="{{ $product->code }}"  name="code" id="code" disabled />
                                    </div>
                                </div>

                                <div class="clearfix"></div>

                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="rental"> القسم:</label>
                                        <?php
                                            $categories = App\Models\Category::orderBy('id','asc')->get();
                                        ?>
                                        <select class="select2 form-control form-control-lg" data-live-search="true" id="role" name="category" disabled>
                                            <option value="" selected>حدد القسم</option>
                                            @foreach ($categories as $category)
                                                <option {{ $category->id == $product->category_id ? "selected" : "" }} value="{{$category->id}}">{{$category->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="WholeSale">متوسط سعر الشراء:</label>
                                        <input type="text" class="form-control" value="{{ $product->averageCost() }}"  name="WholeSale" id="WholeSale" disabled />
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="WholeSale">اخر سعر الشراء:</label>
                                        <input type="text" class="form-control" value="{{ $product->latestPurchasePrice() }}"  name="WholeSale" id="WholeSale" disabled />
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="price">سعر البيع:</label>
                                        <input type="text" class="form-control" placeholder="سعر البيع" value="{{ $product->price }}"  name="price" id="price"  disabled />
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="offer">سعر البيع بعد الخصم:</label>
                                        <input type="text" class="form-control" placeholder="سعر البيع" value="{{ $product->offer }}"  name="offer" id="offer" disabled />
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="rental">سعر التأجير:</label>
                                        <input type="text" class="form-control" placeholder="سعر التأجير" value="{{ $product->rental }}"  name="rental" id="rental" disabled />
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="rental1_price">سعر أول لبسه:</label>
                                        <input type="number" class="form-control" value="{{ $product->rental1_price }}"  name="rental1_price" id="rental1_price" disabled />
                                        @error('rental1_price')
                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="rental2_price">سعر تاني لبسه:</label>
                                        <input type="number" class="form-control" value="{{ $product->rental2_price }}"  name="rental2_price" id="rental2_price" disabled />
                                        @error('rental2_price')
                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="max_discount">الخصم المسموح به:</label>
                                        <input type="number" class="form-control" value="{{ $product->max_discount }}"  name="max_discount" id="max_discount" disabled />
                                        @error('max_discount')
                                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="history" aria-labelledby="history-tab" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-bordered mb-2">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="text-wrap text-center px-0">تاريخ</th>
                                            <th scope="col" class="text-wrap text-center px-0">نوع الحدث</th>
                                            <th scope="col" class="text-wrap text-center px-0">رقم الفاتوره</th>
                                            <th scope="col" class="text-wrap text-center px-0">المورد</th>
                                            <th scope="col" class="text-wrap text-center px-0">اسم العميل </th>
                                            <th scope="col" class="text-wrap text-center px-0">القسم</th>
                                            <th scope="col" class="text-wrap text-center px-0">الفرع</th>
                                            <th scope="col" class="text-wrap text-center px-0">كميه الفاتوره </th>
                                            <th scope="col" class="text-wrap text-center px-0">الكميه بالمخزن</th>
                                            <th scope="col" class="text-wrap text-center px-0">القيمه الاجماليه</th>
                                            <th scope="col" class="text-wrap text-center px-0">سعر الوحده بالفاتوره</th>
                                            <th scope="col" class="text-wrap text-center px-0">متوسط تكلفه الوحده</th>
                                            <th scope="col" class="text-wrap text-center px-0">سعر الوحده بالفاتوره عند البيع</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $X = 1; $total_amount = $total_value = 0; ?>
                                        @if ($first_inventory != '')
                                            <tr>
                                                <td class="text-wrap">{{getArabicDate($first_inventory->created_at)}}</td>
                                                <td class="text-wrap">رصيد أول الفترة</td>
                                                <td class="text-wrap"></td>
                                                <td class="text-wrap">{{$first_inventory->first_inventory}}</td>
                                                <td class="text-wrap">{{$first_inventory->first_inventory_cost}}</td>
                                                <td class="text-wrap"></td>
                                                <td class="text-wrap"></td>
                                                <td class="text-wrap"></td>
                                                <td class="text-wrap"></td>
                                                <td class="text-wrap"></td>
                                                <td class="text-wrap"></td>
                                                <td class="text-wrap"></td>
                                            </tr>
                                            @php
                                                $total_amount += $first_inventory->first_inventory;
                                            @endphp
                                        @endif
                                        @foreach ($history_actions as $action)
                                            @if ($action->up_down == 'up')
                                                @php
                                                    $total_amount += $action->amount;

                                                    if (isset($action->invoiceItem()->Price)) {
                                                        $total_value += $action->invoiceItem()->Price * $action->amount;
                                                    }
                                                    if (isset($action->invoiceItem()->price)) {
                                                        $total_value += $product->averageCost() * $action->amount;
                                                    }
                                                    // $total_value += $action->invoiceItem()->lineNetPriceWithTax ?? 0;
                                                @endphp
                                            @elseif ($action->up_down == 'down')
                                                @php
                                                    $total_amount -= $action->amount;
                                                    $total_value -= $product->averageCost()*$action->amount;
                                                @endphp
                                            @endif
                                            <tr>
                                                <td class="text-wrap">{{$action->created_at->format('d-m-Y')}}</td>
                                                <td class="text-nowrap px-1 text-center">
                                                    {!!$action->movementTxt()!!}
                                                </td>
                                                <td class="text-wrap px-1 text-center">
                                                    {{$action->movement_linked_id}}
                                                </td>
                                                <td class="text-wrap px-1">
                                                    <small>
                                                        {{$action->invoice->supplier->CompanyName ?? '-'}}
                                                    </small>
                                                </td>
                                                <td class="text-wrap px-1">
                                                    <small>
                                                        {{$action->invoice->client->Name ?? '-'}}
                                                    </small>
                                                </td>
                                                <td class="text-wrap px-1">
                                                    <small>
                                                        {{$action->product->category->name ?? '-'}}
                                                    </small>
                                                </td>
                                                <td class="text-wrap px-1">
                                                    <small>
                                                        {{$action->branch->name ?? '-'}}
                                                    </small>
                                                </td>
                                                <td class="text-wrap">{{$action->amount}}</td>
                                                <td class="text-wrap">{{$total_amount}}</td>
                                                <td class="text-wrap">{{$total_value}}</td>
                                                <td class="text-wrap">
                                                    {{-- {{$action->invoiceItem()->lineNetPriceWithTax/$action->amount}} --}}
                                                    @php
                                                        if (isset($action->invoiceItem()->Price)) {
                                                            echo $action->invoiceItem()->Price;
                                                        }
                                                        if (isset($action->invoiceItem()->price)) {
                                                            echo $product->averageCost();
                                                        }
                                                    @endphp
                                                </td>
                                                <td class="text-wrap">
                                                    {{$total_amount > 0 ? round($total_value/$total_amount,2) : ''}}
                                                </td>
                                                <td class="text-wrap">
                                                    @php
                                                        if (in_array($action->movement_type,['sale','rent','return_sale','return_rent'])) {
                                                            if ($action->invoiceItem()->amount > 0) {
                                                                echo $product->averageCost();
                                                            }
                                                        }
                                                    @endphp
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bordered table end -->
@stop

@section('page_buttons')
    <a class="btn btn-danger btn-sm mr-1" data-bs-toggle="modal" data-bs-target="#productsSearch">
        <span>بحث</span>
    </a>
    <!-- Modal -->
    <div class="modal fade" id="productsSearch" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            {{Form::open(['method'=>'GET'])}}
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">ابحث عن انواع الفواتير ، بالتاريخ</h5>
                    </div>
                    <div class="modal-body text-start">
                        <div class="row">
                            <div class="col-3">
                                <label class="form-label" for="invoiceType">نوع الفاتورة:</label>
                                {{Form::select('invoiceType',[
                                    '' => 'كل الأنواع',
                                    'sale' => 'فواتير البيع',
                                    'rent' => 'فواتير الإيجار',
                                    'return_sale' => 'فواتير مردود البيع',
                                    'return_rent' => 'فواتير مردود الإيجار',
                                    'purchase_new' => 'فاتورة شراء',
                                    'purchase_return' => 'فاتورة مرتجع مشتريات'
                                ],isset($_GET['invoiceType']) ? $_GET['invoiceType'] : '',['id'=>'invoiceType','class'=>'form-control'])}}
                            </div>
                            <div class="col-md-3 text-md-start">
                                <div class="mb-1">
                                    <label class="form-label" for="search_fromDate">من تاريخ:</label>
                                    {{Form::date('fromDate',isset($_GET['fromDate']) ? $_GET['fromDate'] : '',['id'=>'search_fromDate','class'=>'form-control form-control-sm'])}}
                                </div>
                            </div>
                            <div class="col-md-3 text-md-start">
                                <div class="mb-1">
                                    <label class="form-label" for="search_toDate">إلى تاريخ:</label>
                                    {{Form::date('toDate',isset($_GET['toDate']) ? $_GET['toDate'] : '',['id'=>'search_toDate','class'=>'form-control form-control-sm'])}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">بحث</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                    </div>
                </div>
            {{Form::close()}}
        </div>
    </div>
@stop
