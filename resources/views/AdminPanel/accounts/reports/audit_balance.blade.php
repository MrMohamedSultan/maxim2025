@extends('AdminPanel.layouts.master')
@section('content')
<?php
    $year = date('Y');
    $branches = branchesArrayList();
    $type = '';
    if (isset($_GET['type'])) {
        if ($_GET['type'] != '') {
            $type = $_GET['type'];
        }
    }
    $level = '';
    if (isset($_GET['max_level'])) {
        if ($_GET['max_level'] != '') {
            $level = $_GET['max_level'];
        }
    }
?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered">
                    <thead style="position: sticky;top: 83px" class="bg-dark text-white">
                        <tr>
                            <td>البيان</td>
                            <td>رصيد سابق مدين</td>
                            <td>رصيد سابق دائن</td>
                            <td>حركة حالية مدينة</td>
                            <td>حركة حالية دائنة</td>
                            <td>رصيد حركة مدينة</td>
                            <td>رصيد حركة دائنة</td>
                            <td>رصيد حالي مدين</td>
                            <td>رصيد حالي دائن</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $main_accounts = App\Models\AccountTree::where('mainAcc_id', 0)->orderBy('id', 'asc')->get();
                        $totals = [
                            'debit_before' => 0, 'credit_before' => 0,
                            'debit' => 0, 'credit' => 0,
                            'debit_net' => 0, 'credit_net' => 0,
                            'debit_current' => 0, 'credit_current' => 0
                        ];

                        function renderAccountRow($account, $year, $depth = 0, &$totals, $type, $max_level) {
                            if ($depth >= $max_level) {
                                return;
                            }

                            $calculations = $account->accountTotalsNetFromEntries($year);
                            $before_debit_net = max($calculations['debit_before'] - $calculations['credit_before'], 0);
                            $before_credit_net = max($calculations['credit_before'] - $calculations['debit_before'], 0);
                            $this_debit = $calculations['debit'];
                            $this_credit = $calculations['credit'];
                            $this_debit_net = max($this_debit - $this_credit, 0);
                            $this_credit_net = max($this_credit - $this_debit, 0);
                            $current_debit_net = $before_debit_net + $this_debit_net;
                            $current_credit_net = $before_credit_net + $this_credit_net;

                            // Check if the account should be displayed based on the 'type' parameter
                            $should_display = match($type) {
                                'zero_balance' => $this_debit == 0 && $this_credit == 0,
                                'none_zero_balance' => $this_debit > 0 || $this_credit > 0,
                                default => true,
                            };

                            if ($should_display) {
                                // Update totals
                                $totals['debit_before'] += $before_debit_net;
                                $totals['credit_before'] += $before_credit_net;
                                $totals['debit'] += $this_debit;
                                $totals['credit'] += $this_credit;
                                $totals['debit_net'] += $this_debit_net;
                                $totals['credit_net'] += $this_credit_net;
                                $totals['debit_current'] += $current_debit_net;
                                $totals['credit_current'] += $current_credit_net;

                                $bg_class = match($depth) {
                                    0 => 'bg-primary',
                                    1 => 'bg-info',
                                    2 => 'bg-success',
                                    3 => 'bg-warning',
                                    default => ''
                                };
                                $text_class = $depth <= 3 ? 'text-white' : '';
                                ?>
                                <tr class="<?php echo $bg_class; ?> <?php echo $text_class; ?>">
                                    <td><?php echo str_repeat('-', $depth) . ' ' . $account->id . ' . ' . $account->account_name; ?></td>
                                    <td><?php echo $before_debit_net; ?></td>
                                    <td><?php echo $before_credit_net; ?></td>
                                    <td><?php echo $this_debit; ?></td>
                                    <td><?php echo $this_credit; ?></td>
                                    <td><?php echo $this_debit_net; ?></td>
                                    <td><?php echo $this_credit_net; ?></td>
                                    <td><?php echo $current_debit_net; ?></td>
                                    <td><?php echo $current_credit_net; ?></td>
                                </tr>
                                <?php
                            }

                            if ($depth < $max_level - 1) {
                                foreach ($account->subs as $sub_account) {
                                    renderAccountRow($sub_account, $year, $depth + 1, $totals, $type, $max_level);
                                }
                            }
                        }

                        ?>

                        <?php foreach ($main_accounts as $account): ?>
                            <?php renderAccountRow($account, $year, 0, $totals, $type, $level); ?>
                        <?php endforeach; ?>

                        <tr class="bg-dark text-white">
                            <td>إجماليات</td>
                            <td><?php echo $totals['debit_before']; ?></td>
                            <td><?php echo $totals['credit_before']; ?></td>
                            <td><?php echo $totals['debit']; ?></td>
                            <td><?php echo $totals['credit']; ?></td>
                            <td><?php echo $totals['debit_net']; ?></td>
                            <td><?php echo $totals['credit_net']; ?></td>
                            <td><?php echo $totals['debit_current']; ?></td>
                            <td><?php echo $totals['credit_current']; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@stop


@section('page_buttons')
    <a class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#searchAuditReporst">
        <i class="ficon" data-feather="search"></i>
        البحث
    </a>
    <div class="modal fade" id="searchAuditReporst" tabindex="-1" aria-labelledby="searchAuditReporstLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="searchLabel">مرشحات البحث</h5>
                </div>
                {{Form::open(['method'=>'get'])}}
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 text-start">
                                <div class="mb-1">
                                    <label class="form-label" for="type">الحسابات المعروضة</label>
                                    {{Form::select('type',[
                                        '' => 'كافة الحسابات',
                                        'zero_balance' => 'حسابات بدون معاملات',
                                        'none_zero_balance' => 'حسابات تم التعامل بها فقط'
                                    ],isset($_GET['type']) ? $_GET['type'] : '',['class'=>'form-control form-control-md'])}}
                                </div>
                            </div>
                            <div class="col-md-12 text-start">
                                <div class="mb-1">
                                    <label class="form-label" for="max_level">الحد الأقصى للحسابات المعروضة</label>
                                    {{Form::select('max_level',[
                                        '' => 'كل المستويات',
                                        '1' => 'المستوى الأول',
                                        '2' => 'المستوى الثاني',
                                        '3' => 'المستوى الثالث',
                                        '4' => 'المستوى الرابع',
                                        '5' => 'المستوى الخامس',
                                    ],isset($_GET['max_level']) ? $_GET['max_level'] : '',['class'=>'form-control form-control-md'])}}
                                </div>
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
