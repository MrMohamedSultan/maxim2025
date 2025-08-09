<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountsContoller extends Controller
{
    public function trialBalanceBefore(){
        return view('reports.accounts.trialBalanceBefore', with([
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'ميزان مراجعة قبل التسوية'
                ]
            ],
            'Active' => 'trial_balance_before',
        ]));
    }
    public function incomeList(){
        return view('reports.accounts.incomeList', with([
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'قائمة الدخل'
                ]
            ],
            'Active' => 'income_list',
        ]));
    }
    public function trialBalanceAfter(){
        return view('reports.accounts.trialBalanceAfter', with([
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'ميزان مراجعة بعد التسوية'
                ]
            ],
            'Active' => 'trial_balance_after',
        ]));
    }
    public function financialStatment(){
        return view('reports.accounts.financialStatment', with([
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'قائمة المركز المالي'
                ]
            ],
            'Active' => 'financial_statment',
        ]));
    }
}
