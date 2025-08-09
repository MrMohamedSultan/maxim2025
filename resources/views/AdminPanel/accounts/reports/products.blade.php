@extends('AdminPanel.layouts.master')
@section('content')
<div id="printIt">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table mb-0 text-center">
                        <thead>
                            <tr>
                                <th scope="col" class="text-nowrap">#</th>
                                <th scope="col" class="text-nowrap">اسم القطعة</th>
                                <th scope="col" class="text-nowrap">كود القطعه</th>
                                <th scope="col" class="text-nowrap">نوع القطعه</th>
                                <th scope="col" class="text-nowrap">تاريخ الشراء</th>
                                <th scope="col" class="text-nowrap">عدد مرات التأجير</th>
                                <th scope="col" class="text-nowrap">تاريخ العملية</th>
                                <th scope="col" class="text-nowrap">عدد مرات التأجير المسلمه</th>
                                <th scope="col" class="text-nowrap">الحجوزات المستقبليه</th>
                                <th scope="col" class="text-nowrap">القيمة الشرائية</th>
                                <th scope="col" class="text-nowrap">الإهلاك</th>
                                <th scope="col" class="text-nowrap">صافي القيمة بعد الإهلاك</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $X = 1; ?>
                        @foreach ($products as $key => $product)
                            <tr>
                                <td class="text-nowrap">
                                    {{$X}}
                                </td>
                                <td>
                                    {{$product->title}}
                                </td>
                                <td >
                                    {{$product->code}}
                                </td>
                                <td class="text-nowrap">
                                    {{$product->category->name ?? '-'}}
                                </td>
                                <td class="text-nowrap">
                                    @if ($product->purchaseItem != '')
                                        {{$product->purchaseItem->purchase->recieve_date ?? '-'}}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-wrap">
                                    @if ($product->invoices != '')
                                        {{$product->invoices()->where('type','rent')->count() ?? '-'}}
                                        <br>
                                        {{$product->invoices()->where('type','rent')->sum('invoices.Total') ?? '-'}} ج.م
                                    @else
                                        0
                                    @endif
                                </td>
                                <td class="text-wrap">
                                    @if ($product->invoices != '')
                                        {{$product->invoices()->where('type','rent')->orderBy('id','desc')->first()->InvoiceDate ?? '-'}}
                                    @else
                                        0
                                    @endif
                                </td>
                                <td class="text-wrap">
                                    @if ($product->invoices != '')
                                        {{$product->invoices()->where('type','rent')->where('status','done')->count() ?? '-'}}
                                    @else
                                        0
                                    @endif
                                </td>
                                <td class="text-wrap">
                                    @if ($product->invoices != '')
                                        {{$product->invoices()->where('type','rent')->where('status','new')->count() ?? '-'}}
                                    @else
                                        0
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    @if ($product->purchaseItem != '')
                                        {{$product->purchaseItem->Price * $product->purchaseItem->Amount}}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    {{$product->getProductDepreciation()}}
                                </td>
                                <td class="text-nowrap">
                                    {{$product->getSalesCost() ?? '-'}}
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




@stop

@section('page_buttons')
    <span class="btn btn-sm btn-primary" onclick="printdiv('printIt')">طباعة</span>
    <a class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#searchClientMoves">
        <i class="ficon" data-feather="search"></i>
        البحث
    </a>
    <div class="modal fade" id="searchClientMoves" tabindex="-1" aria-labelledby="searchClientMovesLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="searchLabel">مرشحات البحث</h5>
                </div>
                {{Form::open(['method'=>'GET'])}}
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 text-start">
                                <label class="form-label" for="supplier_id"> كود الفستان</label>
                                {{Form::text('productCode',isset($_GET['productCode']) ? $_GET['productCode'] : '',['id'=>'search_productCode','class'=>'form-control form-control-sm'])}}
                            </div>
                            <div class="col-md-6 text-start">
                                <label class="form-label" for="supplier_id"> اختر مورد:</label>
                                {{Form::select('supplier_id',[''=>'اختر المورد'] + supliersList(),isset($_GET['supplier_id']) ? $_GET['supplier_id'] : '',['class'=>'select2 form-control form-control-sm','data-select2-id'=>'3','data-live-search'=>'true'])}}
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">بحث</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                    </div>
                {{Form::close()}}
            </div>
        </div>
    </div>

@stop
