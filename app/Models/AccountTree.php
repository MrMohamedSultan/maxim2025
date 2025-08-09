<?php

namespace App\Models;
use App\Models\Entry;
use App\Models\Operation;
use Illuminate\Support\Facades\DB;

use Illuminate\Database\Eloquent\Model;

class AccountTree extends Model
{
    protected $guarded = [];
    public function accountTotals()
    {
        return $this->hasMany(AccountsBalanceTotals::class,'account_id');
    }
    public function accountTotalsForYear($type, $year = null)
    {
        if ($year == null) {
            $year = date("Y");
        }
        $total = 0;
        $this_year_totals = $this->accountTotals()->where('year',$year)->first();
        if ($this_year_totals != '') {
            $net += $this_year_totals[$type];
        }
        foreach ($this->subs as $key => $value) {
            $this_year_totals = $value->accountTotals()->where('year',$year)->first();
            if ($this_year_totals != '') {
                $net += $this_year_totals[$type];
            }
            foreach ($value->subs as $key => $sub) {
                $this_year_totals = $sub->accountTotals()->where('year',$year)->first();
                if ($this_year_totals != '') {
                    $net += $this_year_totals[$type];
                }
                foreach ($sub->subs as $key => $sub2) {
                    $this_year_totals = $sub2->accountTotals()->where('year',$year)->first();
                    if ($this_year_totals != '') {
                        $net += $this_year_totals[$type];
                    }
                }
            }
        }
        return $total;
    }
    public function accountTotalsNet($year = null)
    {
        if ($year == null) {
            $year = date("Y");
        }
        $net = 0;
        $this_year_totals = $this->accountTotals()->where('year',$year)->first();
        if ($this_year_totals != '') {
            if ($this->accountType == 'Credit') {
                $net += $this_year_totals->credit_total - $this_year_totals->debit_total;
            } else {
                $net += $this_year_totals->debit_total - $this_year_totals->credit_total;
            }
        }
        foreach ($this->subs as $key => $value) {
            $this_year_totals = $value->accountTotals()->where('year',$year)->first();
            if ($this_year_totals != '') {
                if ($value->accountType == 'Credit') {
                    $net += $this_year_totals->credit_total - $this_year_totals->debit_total;
                } else {
                    $net += $this_year_totals->debit_total - $this_year_totals->credit_total;
                }
            }
        }
        return $net;
    }
    public function accountTotalsNetForBranch($branch_id, $year = null)
    {
        if ($year == null) {
            $year = date("Y");
        }
        $accounts_list = [$this->id];
        foreach ($this->subs as $sub1) {
            $accounts_list[] = $sub1->id;

            foreach ($sub1->subs as $sub2) {
                $accounts_list[] = $sub2->id;

                foreach ($sub2->subs as $sub3) {
                    $accounts_list[] = $sub3->id;

                    foreach ($sub3->subs as $sub4) {
                        $accounts_list[] = $sub4->id;

                        foreach ($sub4->subs as $sub5) {
                            $accounts_list[] = $sub5->id;
                        }
                    }
                }
            }
        }
        $net = 0;
        $debit = DB::table('entries')
                            // ->selectRaw('SUM(debit) - SUM(credit) AS total_difference')
                            ->where('branch_id',$branch_id)
                            ->whereIn('account_tree_id',$accounts_list)
                            ->whereYear('created_at', $year)
                            // ->value('total_difference');
                            ->sum('debit');
        $credit = DB::table('entries')
                            // ->selectRaw('SUM(debit) - SUM(credit) AS total_difference')
                            ->where('branch_id',$branch_id)
                            ->whereIn('account_tree_id',$accounts_list)
                            ->whereYear('created_at', $year)
                            // ->value('total_difference');
                            ->sum('credit');
        if ($debit > $credit) {
            return $debit-$credit;
        }
        return $credit-$debit;
    }
    public function accountTotalsNetFromEntries($year = null)
    {
        if ($year == null) {
            $year = date("Y");
        }
        $accounts_list = [$this->id];
        foreach ($this->subs as $sub1) {
            $accounts_list[] = $sub1->id;

            foreach ($sub1->subs as $sub2) {
                $accounts_list[] = $sub2->id;

                foreach ($sub2->subs as $sub3) {
                    $accounts_list[] = $sub3->id;

                    foreach ($sub3->subs as $sub4) {
                        $accounts_list[] = $sub4->id;

                        foreach ($sub4->subs as $sub5) {
                            $accounts_list[] = $sub5->id;

                            foreach ($sub5->subs as $sub6) {
                                $accounts_list[] = $sub6->id;
                            }
                        }
                    }
                }
            }
        }
        $net = 0;
        $debit = DB::table('entries')
                            ->whereIn('account_tree_id',$accounts_list)
                            ->whereYear('created_at', $year)
                            ->sum('debit');
        $credit = DB::table('entries')
                            ->whereIn('account_tree_id',$accounts_list)
                            ->whereYear('created_at', $year)
                            ->sum('credit');
        $debit_before = DB::table('entries')
                            ->whereIn('account_tree_id',$accounts_list)
                            ->whereYear('created_at', '<', $year)
                            ->sum('debit');
        $credit_before = DB::table('entries')
                            ->whereIn('account_tree_id',$accounts_list)
                            ->whereYear('created_at', '<', $year)
                            ->sum('credit');
        return [
            'debit_before' => $debit_before,
            'credit_before' => $credit_before,
            'debit' => $debit,
            'credit' => $credit
        ];
    }
    public function entries()
    {
        return $this->hasMany(Entry::class,'account_tree_id');
    }
    public function accountTreeEntriesLevels($month = null, $year = null)
    {
        $accountTreesIds  =  AccountTree::where('mainAcc_id', $this->id)
                                        ->orWhere('id', $this->id)
                                        ->orderBy('id','desc')
                                        ->pluck('id')->toArray();
        $selectedOperations= Entry::whereIn('account_tree_id', $accountTreesIds)
                                    ->orderBy('id','desc')->pluck('operation_id')->toArray();
        if ($this->id == '52') {
            $entries = [];
            $operations = Operation::whereIn('id', $selectedOperations)->with('entries')->get();
            // return $operations;
            // $data = Entry::whereIn('operation_id',$selectedOperations)
            //                 ->orderBy('id','desc')->get();
            foreach ($operations as $operationK => $operationV) {
                foreach ($operationV['entries'] as $entryK => $entryV) {
                    if (in_array($entryV->account_tree_id,$accountTreesIds)) {
                        $account = ['account_name'=>'(حساب محذوف)'];
                        if ($operationV->purchase != '') {
                            if ($operationV->purchase->supplier != '') {
                                $account = ['account_name'=>$operationV->purchase->supplier->CompanyName];
                            }
                        }

                        $entryV['notes'] = 'فاتورة الشراء رقم: '.$operationV['linked_id'].' من المورد: '.$account['account_name'];
                        $entries[] = $entryV;
                    }
                }
            }
        } else {
            $entries = Entry::whereIn('operation_id',$selectedOperations)
                            ->whereNotIn('account_tree_id',$accountTreesIds)
                            ->orderBy('id','desc')->get();
        }

        return $entries;
    }
    public function fullOperations($date = null)
    {
        $accountTreesIds  =  AccountTree::where('mainAcc_id', $this->id)
                                        ->orWhere('id', $this->id)
                                        ->orderBy('id','desc')
                                        ->pluck('id')->toArray();
        $selectedOperations = Entry::whereIn('account_tree_id', $accountTreesIds)->pluck('operation_id')->toArray();
        $operations = Operation::whereIn('id',$selectedOperations);
        if ($date != null) {
            $operations = $operations->whereDate('created_at',$date);
        }
        $operations = $operations->orderBy('id','desc')->get();
        return $operations;
    }
    public function operations()
    {
        $accountTreesIds  =  AccountTree::where('mainAcc_id', $this->id)
                                        ->orWhere('id', $this->id)
                                        ->orderBy('id','desc')
                                        ->pluck('id')->toArray();
        $selectedOperations = Entry::whereIn('account_tree_id', $accountTreesIds)
                                    ->orderBy('id','desc')->get();
        return $selectedOperations;
    }
    public function subs()
    {
        return $this->hasMany(AccountTree::class, 'mainAcc_id');
    }
    public function mainAccount(){
        return $this->belongsTo(AccountTree::class,'mainAcc_id');
    }
    public function totalDebit($day = null)
    {
        $subIds = [];
        // $getAllSubIds = getSubAccountIds($this->id);
        // if (count($getAllSubIds) > 0) {
            $subIds = $this->subs()->pluck('id')->toArray();
        // }
        $subIds[] = $this->id;
        // if ($day != null) {
        //     $selectedOperations = Entry::whereIn('account_tree_id', $subIds)
        //                                 ->orderBy('id','desc')
        //                                 ->pluck('operation_id')
        //                                 ->toArray();
        //     $Operations = Operation::whereIn('id',$selectedOperations)
        //                                 ->where('date',$day)
        //                                 ->pluck('id')
        //                                 ->toArray();
        //     $total_debit = Entry::whereIn('operation_id', $Operations)->sum('debit');
        // } else {
            // $selectedOperations = Entry::whereIn('account_tree_id', $subIds)
            //                             ->orderBy('id','desc')
            //                             ->pluck('operation_id')
            //                             ->toArray();
            // $Operations = Operation::whereIn('id',$selectedOperations)
            //                             ->where('date',$day)
            //                             ->pluck('id')
            //                             ->toArray();
            $total_debit = Entry::whereIn('account_tree_id', $subIds)->sum('debit');
        // }

        return $total_debit;
    }
    public function totalCredit($day = null)
    {
        $subIds = [];
        // $getAllSubIds = getSubAccountIds($this->id);
        // if (count($getAllSubIds) > 0) {
            $subIds = $this->subs()->pluck('id')->toArray();
        // }
        $subIds[] = $this->id;
        // if ($day != null) {
        //     $selectedOperations = Entry::whereIn('account_tree_id', $subIds)
        //                                 ->orderBy('id','desc')
        //                                 ->pluck('operation_id')
        //                                 ->toArray();
        //     $Operations = Operation::whereIn('id',$selectedOperations)
        //                                 ->where('date',$day)
        //                                 ->pluck('id')
        //                                 ->toArray();
        //     $total_credit = Entry::whereIn('operation_id', $Operations)->sum('credit');
        // } else {
            // $selectedOperations = Entry::whereIn('account_tree_id', $subIds)
            //                             ->orderBy('id','desc')
            //                             ->pluck('operation_id')
            //                             ->toArray();
            // $Operations = Operation::whereIn('id',$selectedOperations)
            //                             ->where('date',$day)
            //                             ->pluck('id')
            //                             ->toArray();
            $total_credit = Entry::whereIn('account_tree_id', $subIds)->sum('credit');
        // }

        return $total_credit;
    }

    public function balance()
    {
        return $this->totalDebit() - $this->totalCredit();
    }

    public function assets()
    {
        return $this->hasMany(Asset::class, 'main_acc_id');
    }
}
