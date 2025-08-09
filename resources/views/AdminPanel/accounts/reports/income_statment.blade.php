@extends('AdminPanel.layouts.master')
@section('content')
<?php
    $year = date('Y');
    $branches = branchesArrayList();
?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered">
                    <thead style="position: sticky;top: 83px" class="bg-dark text-white">
                        <tr>
                            <td>البيان / الفرع</td>
                            @foreach ($branches as $branch)
                                <td>{{$branch->name}}</td>
                            @endforeach
                            <td>المجموع</td>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- حسابات الإيرادات --}}
                        <tr>
                            <td>الإيرادات</td>
                            <?php $total_revenues = []; ?>
                            @foreach ($branches as $branch)
                                <?php $total_revenues['branch_'.$branch->id] = 0; ?>
                                <td></td>
                            @endforeach
                            <td></td>
                        </tr>
                        <?php
                            $get_revenues_accounts = DB::table('account_trees')->whereIn('mainAcc_id',[getSettingValue('sales_revenue_main_acc_id'),getSettingValue('rent_revenue_main_acc_id')])
                                                        ->get();
                        ?>
                        @foreach ($get_revenues_accounts as $revenues_account)
                            <tr>
                                <td>{{$revenues_account->account_name}}</td>
                                <?php $the_row_total = 0; ?>
                                @foreach ($branches as $branch)
                                    <td>
                                        <?php
                                            $the_branch_account = App\Models\AccountTree::where('mainAcc_id',$revenues_account->id)
                                                                                            ->where('branch_id',$branch->id)->first();
                                        ?>
                                        {{$the_branch_account != '' ? $the_branch_account->accountTotalsNet($year) : ''}}
                                        <?php
                                            $the_row_total += $the_branch_account != '' ? $the_branch_account->accountTotalsNet($year) : 0;
                                            $total_revenues['branch_'.$branch->id] += $the_branch_account != '' ? $the_branch_account->accountTotalsNet($year) : 0;
                                        ?>
                                    </td>
                                @endforeach
                                <td>{{$the_row_total}}</td>
                            </tr>
                        @endforeach
                        <tr class="bg-dark text-white">
                            <td>مجموع الإيرادات</td>
                            <?php $total_total_revenue = 0; ?>
                            @foreach ($branches as $branch)
                                <td>{{$total_revenues['branch_'.$branch->id]}}</td>
                                <?php $total_total_revenue += $total_revenues['branch_'.$branch->id]; ?>
                            @endforeach
                            <td>{{$total_total_revenue}}</td>
                        </tr>



                        {{-- حسابات المرتجعات --}}
                        <tr>
                            <td>مرتجعات</td>
                            <?php $total_returns = []; ?>
                            @foreach ($branches as $branch)
                                <?php $total_returns['branch_'.$branch->id] = 0; ?>
                                <td></td>
                            @endforeach
                            <td></td>
                        </tr>
                        <?php
                            $get_returns_accounts = DB::table('account_trees')->whereIn('mainAcc_id',[getSettingValue('sales_return_main_acc_id'),getSettingValue('rent_return_main_acc_id')])
                                                        ->get();
                        ?>
                        @foreach ($get_returns_accounts as $returns_account)
                            <tr>
                                <td>{{$returns_account->account_name}}</td>
                                <?php $the_row_total = 0; ?>
                                @foreach ($branches as $branch)
                                    <td>
                                        <?php
                                            $the_branch_account = App\Models\AccountTree::where('mainAcc_id',$returns_account->id)
                                                                                            ->where('branch_id',$branch->id)->first();
                                        ?>
                                        {{$the_branch_account != '' ? $the_branch_account->accountTotalsNet($year) : ''}}
                                        <?php
                                            $the_row_total += $the_branch_account != '' ? $the_branch_account->accountTotalsNet($year) : 0;
                                            $total_returns['branch_'.$branch->id] += $the_branch_account != '' ? $the_branch_account->accountTotalsNet($year) : 0;
                                        ?>
                                    </td>
                                @endforeach
                                <td>{{$the_row_total}}</td>
                            </tr>
                        @endforeach
                        <tr class="bg-dark text-white">
                            <td>مجموع المرتجعات </td>
                            <?php $total_total_return = 0; ?>
                            @foreach ($branches as $branch)
                                <td>{{$total_returns['branch_'.$branch->id]}}</td>
                                <?php $total_total_return += $total_returns['branch_'.$branch->id]; ?>
                            @endforeach
                            <td>{{$total_total_return}}</td>
                        </tr>

                        {{-- صافي الإيرادات --}}
                        <tr class="bg-info text-white">
                            <td>صافي الإيرادات</td>
                            @foreach ($branches as $branch)
                                <td>{{$total_revenues['branch_'.$branch->id] - $total_returns['branch_'.$branch->id]}}</td>
                            @endforeach
                            <td>{{$total_total_revenue - $total_total_return}}</td>
                        </tr>



                        {{-- حسابات تكاليف البيع والتأجير --}}
                        <tr>
                            <td>تكلفة بيع</td>
                            <?php $total_sales_costs = []; ?>
                            @foreach ($branches as $branch)
                                <?php $total_sales_costs['branch_'.$branch->id] = 0; ?>
                                <td></td>
                            @endforeach
                            <td></td>
                        </tr>
                        <?php
                            $get_sales_costs_accounts = DB::table('account_trees')->whereIn('mainAcc_id',[getSettingValue('sales_cost_main_acc_id')])
                                                        ->get();
                        ?>
                        @foreach ($get_sales_costs_accounts as $costs_account)
                            <tr>
                                <td>{{$costs_account->account_name}}</td>
                                <?php $the_row_total = 0; ?>
                                @foreach ($branches as $branch)
                                    <td>
                                        <?php
                                            $the_branch_account = App\Models\AccountTree::where('mainAcc_id',$costs_account->id)
                                                                                            ->where('branch_id',$branch->id)->first();
                                        ?>
                                        {{$the_branch_account != '' ? $the_branch_account->accountTotalsNet($year) : ''}}
                                        <?php
                                            $the_row_total += $the_branch_account != '' ? $the_branch_account->accountTotalsNet($year) : 0;
                                            $total_sales_costs['branch_'.$branch->id] += $the_branch_account != '' ? $the_branch_account->accountTotalsNet($year) : 0;
                                        ?>
                                    </td>
                                @endforeach
                                <td>{{$the_row_total}}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td>تكلفة اهلاك</td>
                            <?php $total_rent_costs = []; ?>
                            @foreach ($branches as $branch)
                                <?php $total_rent_costs['branch_'.$branch->id] = 0; ?>
                                <td></td>
                            @endforeach
                            <td></td>
                        </tr>
                        <?php
                            $get_rent_costs_accounts = DB::table('account_trees')->whereIn('mainAcc_id',[getSettingValue('rent_cost_main_acc_id')])
                                                        ->get();
                        ?>
                        @foreach ($get_rent_costs_accounts as $costs_account)
                            <tr>
                                <td>{{$costs_account->account_name}}</td>
                                <?php $the_row_total = 0; ?>
                                @foreach ($branches as $branch)
                                    <td>
                                        <?php
                                            $the_branch_account = App\Models\AccountTree::where('mainAcc_id',$costs_account->id)
                                                                                            ->where('branch_id',$branch->id)->first();
                                        ?>
                                        {{$the_branch_account != '' ? $the_branch_account->accountTotalsNet($year) : ''}}
                                        <?php
                                            $the_row_total += $the_branch_account != '' ? $the_branch_account->accountTotalsNet($year) : 0;
                                            $total_rent_costs['branch_'.$branch->id] += $the_branch_account != '' ? $the_branch_account->accountTotalsNet($year) : 0;
                                        ?>
                                    </td>
                                @endforeach
                                <td>{{$the_row_total}}</td>
                            </tr>
                        @endforeach
                        <tr class="bg-dark text-white">
                            <td>إجمالى تكلفة بضاعة مباعة</td>
                            <?php $total_sales_rent_costs = 0; ?>
                            @foreach ($branches as $branch)
                                <td>{{$total_sales_costs['branch_'.$branch->id]+$total_rent_costs['branch_'.$branch->id]}}</td>
                                <?php $total_sales_rent_costs += ($total_sales_costs['branch_'.$branch->id]+$total_rent_costs['branch_'.$branch->id]); ?>
                            @endforeach
                            <td>{{$total_sales_rent_costs}}</td>
                        </tr>


                        {{-- هامش الربح --}}
                        <?php
                            $profit_margin_totals = [];
                        ?>
                        <tr class="bg-info text-white">
                            <td>هامش الربح</td>
                            <?php $total_total_row = 0; ?>
                            @foreach ($branches as $branch)
                                <?php $profit_margin_totals['branch_'.$branch->id] = ($total_revenues['branch_'.$branch->id] - $total_returns['branch_'.$branch->id]) - ($total_sales_costs['branch_'.$branch->id]+$total_rent_costs['branch_'.$branch->id]); ?>
                                <td>
                                    <?php $total_row = ($total_revenues['branch_'.$branch->id] - $total_returns['branch_'.$branch->id]) - ($total_sales_costs['branch_'.$branch->id]+$total_rent_costs['branch_'.$branch->id]); ?>
                                    {{$total_row}}
                                    <?php $total_total_row += $total_row; ?>
                                </td>
                            @endforeach
                            <td>{{$total_total_row}}</td>
                        </tr>



                        {{-- حسابات مصروفات بيعية --}}
                        <tr>
                            <td>مصروفات بيعية</td>
                            <?php $total_branch_sales_costs = []; ?>
                            @foreach ($branches as $branch)
                                <?php $total_branch_sales_costs['branch_'.$branch->id] = 0; ?>
                                <td></td>
                            @endforeach
                            <td></td>
                        </tr>
                        <?php
                            $get_branch_sales_costs_accounts = DB::table('account_trees')->whereIn('mainAcc_id',[getSettingValue('branch_sales_expenses_main_acc_id')])
                                                        ->get();
                        ?>
                        @foreach ($get_branch_sales_costs_accounts as $costs_account)
                            <tr>
                                <td>{{$costs_account->account_name}}</td>
                                <?php $the_row_total = 0; ?>
                                @foreach ($branches as $branch)
                                    <td>
                                        <?php
                                            $the_branch_account = App\Models\AccountTree::where('mainAcc_id',$costs_account->id)
                                                                                            ->where('branch_id',$branch->id)->first();
                                        ?>
                                        {{$the_branch_account != '' ? $the_branch_account->accountTotalsNet($year) : ''}}
                                        <?php
                                            $the_row_total += $the_branch_account != '' ? $the_branch_account->accountTotalsNet($year) : 0;
                                            $total_branch_sales_costs['branch_'.$branch->id] += $the_branch_account != '' ? $the_branch_account->accountTotalsNet($year) : 0;
                                        ?>
                                    </td>
                                @endforeach
                                <td>{{$the_row_total}}</td>
                            </tr>
                        @endforeach
                        <tr class="bg-dark text-white">
                            <td>مجموع مصروفات بيعية </td>
                            <?php $total_sales_branch_sales_costs = 0; ?>
                            @foreach ($branches as $branch)
                                <td>{{$total_sales_costs['branch_'.$branch->id]+$total_branch_sales_costs['branch_'.$branch->id]}}</td>
                                <?php $total_sales_branch_sales_costs += ($total_sales_costs['branch_'.$branch->id]+$total_branch_sales_costs['branch_'.$branch->id]); ?>
                            @endforeach
                            <td>{{$total_sales_branch_sales_costs}}</td>
                        </tr>



                        {{-- حسابات مصروفات إدارية --}}
                        <tr>
                            <td>مصروفات إدارية</td>
                            <?php $total_branch_management_costs = []; ?>
                            @foreach ($branches as $branch)
                                <?php $total_branch_management_costs['branch_'.$branch->id] = 0; ?>
                                <td></td>
                            @endforeach
                            <td></td>
                        </tr>
                        <?php
                            $get_branch_sales_costs_accounts = App\Models\AccountTree::whereIn('mainAcc_id',[getSettingValue('expenses_main_acc_id')])
                                                        ->get();
                        ?>
                        @foreach ($get_branch_sales_costs_accounts as $costs_account)
                            <tr>
                                <td>{{$costs_account->account_name}}</td>
                                <?php $the_row_total = 0; ?>
                                @foreach ($branches as $branch)
                                    <td>
                                        <?php
                                            $this_branch_cost = $costs_account->accountTotalsNetForBranch($branch->id, $year);
                                            $total_branch_management_costs['branch_'.$branch->id] += $this_branch_cost;
                                            echo $this_branch_cost;
                                            $the_row_total += $this_branch_cost;
                                        ?>
                                    </td>
                                @endforeach
                                <td>{{$the_row_total}}</td>
                            </tr>
                        @endforeach
                        <tr class="bg-dark text-white">
                            <td>مجموع مصروفات إدارية </td>
                            <?php $total_sales_branch_sales_costs = 0; ?>
                            @foreach ($branches as $branch)
                                <td>{{$total_branch_management_costs['branch_'.$branch->id]}}</td>
                                <?php $total_sales_branch_sales_costs += ($total_branch_management_costs['branch_'.$branch->id]); ?>
                            @endforeach
                            <td>{{$total_sales_branch_sales_costs}}</td>
                        </tr>



                        {{-- الربح / الخسارة --}}
                        <?php
                            $total_profit =0;
                            $total_profit_branch =[];
                        ?>
                        <tr class="bg-info text-white">
                            <td>الربح / الخسارة</td>
                            @foreach ($branches as $branch)
                                <td>{{$profit_margin_totals['branch_'.$branch->id] - $total_branch_management_costs['branch_'.$branch->id]}}</td>

                                <?php
                                    $total_profit += ($profit_margin_totals['branch_'.$branch->id] - $total_branch_management_costs['branch_'.$branch->id]);
                                    $total_profit_branch['branch_'.$branch->id] = ($profit_margin_totals['branch_'.$branch->id] - $total_branch_management_costs['branch_'.$branch->id]);
                                ?>
                            @endforeach
                            <td>{{$total_profit}}</td>
                        </tr>

                        {{-- إيرادات أخرى --}}
                        <?php
                            $total_other_profit =0;
                            $total_other_profit_branch =[];
                            $get_other_revenues_accounts = App\Models\AccountTree::where('mainAcc_id',4)
                                                        ->whereNotIn('id',[345,317])
                                                        ->get();
                        ?>
                        <tr>
                            <td>إيرادات أخرى</td>
                            @foreach ($branches as $branch)
                                <?php $total_other_profit_branch['branch_'.$branch->id] = 0; ?>
                                <td></td>
                            @endforeach
                            <td></td>
                        </tr>
                        @foreach ($get_other_revenues_accounts as $item)
                            <tr>
                                <td>{{$item->account_name}}</td>
                                @foreach ($branches as $branch)
                                    <?php $row_total =0; ?>
                                    <td>
                                        <?php
                                            $this_branch_other_profit = $item->accountTotalsNetForBranch($branch->id, $year);
                                            $total_other_profit_branch['branch_'.$branch->id] += $this_branch_other_profit;
                                            echo $this_branch_other_profit;
                                            $row_total+=$this_branch_other_profit;
                                            $total_other_profit += $this_branch_other_profit;
                                        ?>
                                    </td>
                                @endforeach
                                <td>{{$row_total}}</td>
                            </tr>
                        @endforeach

                        {{-- الربح / الخسارة بعد الإيرادات الأخرى --}}
                        <tr class="bg-info text-white">
                            <td>الربح / الخسارة</td>
                            @foreach ($branches as $branch)
                                <td>{{$total_profit_branch['branch_'.$branch->id]+$total_other_profit_branch['branch_'.$branch->id]}}</td>
                            @endforeach
                            <td>{{$total_profit+$row_total}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@stop
