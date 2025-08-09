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
                        <tr>
                            <td>الأصول المتداولة</td>
                            <td colspan="{{count($branches)}}"></td>
                        </tr>
                        <tr>
                            <td>النقدية وما في حكمها</td>
                            <?php
                                $account = App\Models\AccountTree::find(13);
                                $total_row = 0;
                                $total_section1 = 0;
                            ?>
                            @foreach ($branches as $branch)
                                <?php
                                    $cell_data = $account->accountTotalsNetForBranch($branch->id, $year);
                                    $total_branches_section1['branch_'.$branch->id] = $cell_data;
                                    $total_row += $cell_data;
                                ?>
                                <td>{{$cell_data}}</td>
                            @endforeach
                            <td>{{$total_row}}</td>
                            <?php $total_section1 += $total_row; ?>
                        </tr>
                        <tr>
                            <td>مدينون تجاريون</td>
                            <?php
                                $account = App\Models\AccountTree::find(24);
                                $total_row = 0;
                            ?>
                            @foreach ($branches as $branch)
                                <?php
                                    $cell_data = $account->accountTotalsNetForBranch($branch->id, $year);
                                    $total_branches_section1['branch_'.$branch->id] += $cell_data;
                                    $total_row += $cell_data;
                                ?>
                                <td>{{$cell_data}}</td>
                            @endforeach
                            <td>{{$total_row}}</td>
                            <?php $total_section1 += $total_row; ?>
                        </tr>
                        {{-- <tr>
                            <td>الذمم المدينة الأخرى</td>
                            <?php
                                $account = App\Models\AccountTree::find(24);
                                $total_row = 0;
                            ?>
                            @foreach ($branches as $branch)
                                <?php
                                    $cell_data = $account->accountTotalsNetForBranch($branch->id, $year);
                                    $total_branches_section1['branch_'.$branch->id] += $cell_data;
                                    $total_row += $cell_data;
                                ?>
                                <td>{{$cell_data}}</td>
                            @endforeach
                            <td>{{$total_row}}</td>
                        </tr> --}}
                        <tr>
                            <td>مخزون آخر المدة</td>
                            <?php
                                $account = App\Models\AccountTree::find(35);
                                $total_row = 0;
                            ?>
                            @foreach ($branches as $branch)
                                <?php
                                    $cell_data = $account->accountTotalsNetForBranch($branch->id, $year);
                                    $total_branches_section1['branch_'.$branch->id] += $cell_data;
                                    $total_row += $cell_data;
                                ?>
                                <td>{{$cell_data}}</td>
                            @endforeach
                            <td>{{$total_row}}</td>
                            <?php $total_section1 += $total_row; ?>
                        </tr>
                        <tr class="bg-dark text-white">
                            <td></td>
                            @foreach ($branches as $branch)
                                <td>{{$total_branches_section1['branch_'.$branch->id]}}</td>
                            @endforeach
                            <td>{{$total_section1}}</td>
                        </tr>


                        <tr>
                            <td>الأصول الثابتة (بالصافي)</td>
                            <td colspan="{{count($branches)}}"></td>
                        </tr>

                        <?php
                            foreach ($branches as $branch) {
                                $total_branches_section2['branch_'.$branch->id] = 0;
                            }
                            $account = App\Models\AccountTree::find(46);
                            $total_row = 0;
                            $total_section2 = 0;
                        ?>
                        @foreach ($account->subs as $item)
                            <tr>
                                <td>{{$item->account_name}}</td>
                                @foreach ($branches as $branch)
                                    <?php
                                        $cell_data = $account->accountTotalsNetForBranch($branch->id, $year);
                                        $total_branches_section2['branch_'.$branch->id] += $cell_data;
                                        $total_row += $cell_data;
                                    ?>
                                    <td>{{$cell_data}}</td>
                                @endforeach
                                <td>{{$total_row}}</td>
                                <?php $total_section2 += $total_row; ?>
                            </tr>
                        @endforeach
                        <tr class="bg-dark text-white">
                            <td>مجموع الأصول</td>
                            @foreach ($branches as $branch)
                                <td>{{$total_branches_section2['branch_'.$branch->id]}}</td>
                            @endforeach
                            <td>{{$total_section2}}</td>
                        </tr>


                        <tr>
                            <td>الإلتزامات المتداولة</td>
                            <td colspan="{{count($branches)}}"></td>
                        </tr>
                        <?php
                            foreach ($branches as $branch) {
                                $total_branches_section3['branch_'.$branch->id] = 0;
                            }
                            $account = App\Models\AccountTree::find(8);
                            $total_row = 0;
                            $total_section3 = 0;
                        ?>
                        @foreach ($account->subs as $item)
                            <tr>
                                <td>{{$item->account_name}}</td>
                                @foreach ($branches as $branch)
                                    <?php
                                        $cell_data = $account->accountTotalsNetForBranch($branch->id, $year);
                                        $total_branches_section3['branch_'.$branch->id] += $cell_data;
                                        $total_row += $cell_data;
                                    ?>
                                    <td>{{$cell_data}}</td>
                                @endforeach
                                <td>{{$total_row}}</td>
                                <?php $total_section3 += $total_row; ?>
                            </tr>
                        @endforeach
                        {{-- <tr>
                            <td>دائنون تجاريون (الموردين)</td>
                            @foreach ($branches as $branch)
                                <td>0</td>
                            @endforeach
                            <td>0</td>
                        </tr>
                        <tr>
                            <td>مصروفات مستحقة</td>
                            @foreach ($branches as $branch)
                                <td>0</td>
                            @endforeach
                            <td>0</td>
                        </tr>
                        <tr>
                            <td>مخصص ضرائب</td>
                            @foreach ($branches as $branch)
                                <td>0</td>
                            @endforeach
                            <td>0</td>
                        </tr>
                        <tr>
                            <td>مخصص تأمينات</td>
                            @foreach ($branches as $branch)
                                <td>0</td>
                            @endforeach
                            <td>0</td>
                        </tr> --}}
                        <tr class="bg-dark text-white">
                            <td></td>
                            @foreach ($branches as $branch)
                                <td>{{$total_branches_section3['branch_'.$branch->id]}}</td>
                            @endforeach
                            <td>{{$total_section3}}</td>
                        </tr>


                        <tr>
                            <td>مطلوبات غير متداولة وحقوق ملكية</td>
                            <td colspan="{{count($branches)}}"></td>
                        </tr>
                        <?php
                            foreach ($branches as $branch) {
                                $total_branches_section4['branch_'.$branch->id] = 0;
                            }
                            $account = App\Models\AccountTree::find(3);
                            $total_row = 0;
                            $total_section4 = 0;
                        ?>
                        @foreach ($account->subs as $item)
                            <tr>
                                <td>{{$item->account_name}}</td>
                                @foreach ($branches as $branch)
                                    <?php
                                        $cell_data = $account->accountTotalsNetForBranch($branch->id, $year);
                                        $total_branches_section4['branch_'.$branch->id] += $cell_data;
                                        $total_row += $cell_data;
                                    ?>
                                    <td>{{$cell_data}}</td>
                                @endforeach
                                <td>{{$total_row}}</td>
                                <?php $total_section4 += $total_row; ?>
                            </tr>
                        @endforeach
                        <tr class="bg-dark text-white">
                            <td>مجموع الإلتزامات وحقوق الملكية</td>
                            @foreach ($branches as $branch)
                                <td>{{$total_branches_section3['branch_'.$branch->id]+$total_branches_section4['branch_'.$branch->id]}}</td>
                            @endforeach
                            <td>{{$total_section4+$total_section3}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@stop
