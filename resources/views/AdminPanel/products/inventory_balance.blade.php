@extends('AdminPanel.layouts.master')
@section('content')
<?php
    $year = date('Y');
    if (isset($_GET['year'])) {
        if ($_GET['year'] != '') {
            $year = $_GET['year'];
        }
    }
?>

    <!-- Bordered table start -->
    <div class="row" id="table-bordered">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{$title}}</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>مخزن/قسم/منتج</th>
                                    <th class="text-center">الكود</th>
                                    <th colspan="2" class="text-center">بداية الفترة</th>
                                    <th colspan="2" class="text-center">الحركة</th>
                                    <th colspan="2" class="text-center">نهاية الفترة</th>
                                </tr>
                                <tr class="text-center">
                                    <th scope="col" class="text-nowrap"></th>
                                    <th scope="col" class="text-nowrap"></th>
                                    <th scope="col" class="text-nowrap">كمية</th>
                                    <th scope="col" class="text-nowrap">قيمة</th>
                                    <th scope="col" class="text-nowrap">كمية</th>
                                    <th scope="col" class="text-nowrap">قيمة</th>
                                    <th scope="col" class="text-nowrap">كمية</th>
                                    <th scope="col" class="text-nowrap">قيمة</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $X = 1; ?>
                                @foreach ($products as $product)
                                    <?php
                                        $first_inventory = $product->ProductFirstInventory()->where('year',$year)->first();
                                    ?>
                                    <tr class="text-center">
                                        <td class="text-nowrap">
                                            {{$product->title}}
                                        </td>
                                        <td class="text-nowrap">
                                            {{$product->code}}
                                        </td>
                                        <td>
                                            {{$first_inventory != '' ? $first_inventory->first_inventory : 0}}
                                        </td>
                                        <td>
                                            {{$first_inventory != '' ? $first_inventory->first_inventory_cost : 0}}
                                        </td>
                                        <td>{{$product->fullCostQuantity($year)['total_quantity']}}</td>
                                        <td>{{$product->fullCostQuantity($year)['total_cost']}}</td>
                                        <td>
                                            {{$first_inventory != '' ? $first_inventory->first_inventory + $product->fullCostQuantity($year)['total_quantity'] : $product->fullCostQuantity($year)['total_quantity']}}
                                        </td>
                                        <td>
                                            {{$first_inventory != '' ? $first_inventory->first_inventory_cost + $product->fullCostQuantity($year)['total_cost'] : $product->fullCostQuantity($year)['total_cost']}}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>

@stop

@section('page_buttons')
<a href="javascript:;" data-bs-target="#searchMovements" data-bs-toggle="modal" class="btn btn-primary btn-sm">
    {{trans('common.search')}}
</a>

<div class="modal fade text-md-start" id="searchMovements" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-edit-expense">
        <div class="modal-content">
            <div class="modal-header bg-transparent">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-5 px-sm-5 pt-50">
                {{Form::open(['files'=>'true','id'=>'searchMevementsForm', 'class'=>'row gy-1 pt-75', 'method'=>'GET'])}}
                <div class="row justify-content-center">
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="branch_id">{{trans('common.branch')}}</label>
                        <?php $branchesList = App\Models\Branches::orderBy('name','asc')->pluck('name','id')->all(); ?>
                        {{Form::select('branch_id',[''=>'الجميع'] + $branchesList,isset($_GET['branch_id']) ? $_GET['branch_id'] : '',['id'=>'branch_id', 'class'=>'form-select'])}}
                    </div>
                    <div class="col-12 text-center mt-2 pt-50">
                        <button type="submit" class="btn btn-primary me-1">{{trans('common.search')}}</button>
                        <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal" aria-label="Close">
                            {{trans('common.Cancel')}}
                        </button>
                    </div>
                </div>
                {{Form::close()}}
            </div>
        </div>
    </div>
</div>

@stop
