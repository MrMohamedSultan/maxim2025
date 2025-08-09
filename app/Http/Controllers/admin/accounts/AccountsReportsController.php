<?php

namespace App\Http\Controllers\admin\accounts;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AccountTree;
use Response;

class AccountsReportsController extends Controller
{
    //
    public function income_statement ()
    {
        $accounts = AccountTree::where('income_statment_status','yes')->orderBy('income_statment_order','asc')->get();
        return view('AdminPanel.accounts.reports.income_statment', [
            'active' => 'income_statment',
            'title' => 'قائمة الدخل',
            'accounts' => $accounts,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'قائمة الدخل'
                ]
            ],
        ]);
    }
    public function balance_sheet ()
    {
        $accounts = AccountTree::where('general_statment_status','yes')->orderBy('general_statment_order','asc')->get();
        return view('AdminPanel.accounts.reports.balance_sheet', [
            'active' => 'balance_sheet',
            'title' => 'الميزانية العمومية',
            'accounts' => $accounts,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'الميزانية العمومية'
                ]
            ],
        ]);
    }
    public function audit_balance ()
    {
        $accounts = AccountTree::where('general_statment_status','yes')->orderBy('general_statment_order','asc')->get();
        return view('AdminPanel.accounts.reports.audit_balance', [
            'active' => 'audit_balance',
            'title' => 'ميزان المراجعة',
            'accounts' => $accounts,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'ميزان المراجعة'
                ]
            ],
        ]);
    }
}
