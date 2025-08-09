<?php

namespace App\Http\Controllers\admin\accounts;
use App\Http\Controllers\Controller;

use App\Models\Entry;
use Illuminate\Http\Request;
use App\Models\AccountTree;
use App\Http\Requests\CreateAccountTreeRequest;
use App\Http\Requests\UpdateAccountTreeRequest;
use Response;

class AccountTreeController extends Controller
{
    public function index()
    {
        //$accountTrees = AccountTree::where('mainAcc_id','0')->orderBy('id','asc')->paginate(25);
        // $accountTrees = AccountTree::where('mainAcc_id','0')->get();
        $accounts = AccountTree::where('mainAcc_id','0')->get();
        return view('AdminPanel.accounts.accountTrees.index', [
            'active' => 'accountTrees',
            'title' => 'شجرة الحسابات',
            'accounts' => $accounts,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'إدارة شجرة الحسابات'
                ]
            ],
        ]);
    }

    public function create()
    {
        return view('AdminPanel.accounts.accountTrees.create', [
            'active' => 'accountTrees',
            'title' => 'إنشاء حساب',
            'breadcrumbs' => [
                [
                    'url' => route('accountTrees.index'),
                    'text' => 'إدارة شجرة الحسابات'
                ],
                [
                    'url' => '',
                    'text' => 'إضافة شجرة حسابات'
                ]
            ],
        ]);
    }

    public function store(CreateAccountTreeRequest $request)
    {

        if ($request->mainAcc_id != '') {
            $checkMainAccCode = AccountTree::find($request->mainAcc_id);
            if ($checkMainAccCode != '') {
                $code = $checkMainAccCode->account_code.'01';
            } else {
                $code = 0;
            }
        }else{
            $checkMainAccCode = AccountTree::where('mainAcc_id','0')->orderBy('id','desc')->first();
            if ($checkMainAccCode != '') {
                $code = $checkMainAccCode->account_code + 1;
            } else {
                $code = 1;
            }
        }

        $accountTree = AccountTree::create([
            'account_name' => $request->account_name,
            'account_code' => $request->account_code ?? $code,
            'mainAcc_id'   => $request->mainAcc_id ?? 0,
            'accountType'   => $request->accountType,
            'level'   => $request->level,
            'income_general_statment'   => $request->income_general_statment,
            'main_acc_status'   => $request->main_acc_status,
            'income_statment_status'   => $request->income_statment_status,
            'income_statment_equation'   => $request->income_statment_equation,
            'income_statment_order'   => $request->income_statment_order,
            'general_statment_status'   => $request->general_statment_status,
            'general_statment_equation'   => $request->general_statment_equation,
            'general_statment_order'   => $request->general_statment_order,
        ]);
        if($accountTree){
            return redirect()->route('accountTrees.index')->with([
                'success'=>'تم إنشاء الحساب بنجاح',
                'Active' => 'accountTrees',
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

    public function show($id)
    {
        $accountTree = AccountTree::findOrFail($id);
        $accs = [$id];
        foreach ($accountTree->subs as $sub1) {
            $accs[] = $sub1->id;
            foreach ($sub1->subs as $sub2) {
                $accs[] = $sub2->id;
                foreach ($sub2->subs as $sub3) {
                    $accs[] = $sub3->id;
                    foreach ($sub3->subs as $sub4) {
                        $accs[] = $sub4->id;
                    }
                }
            }
        }
        $entries = Entry::whereIn('account_tree_id',$accs)->orderBy('id','desc')->get();
        // return $entries;
        return view('AdminPanel.accounts.accountTrees.show', [
            'active' => 'accountTrees',
            'entries' => $entries,
            'account' => $accountTree,
            'title' => 'دفتر الاستاذ المساعد',
            'breadcrumbs' => [
                [
                    'url' => route('accountTrees.index'),
                    'text' => 'إدارة شجرة الحسابات'
                ],
                [
                    'url' => '',
                    'text' => $accountTree->account_name,
                ]
            ],
        ]);
    }

    public function edit($id)
    {
        $accountTree = AccountTree::findOrFail($id);
        return view('AdminPanel.accounts.accountTrees.edit', [
            'active' => 'accountTrees',
            'accountTree' => $accountTree,
            'title' => 'تعديل الحساب',
            'breadcrumbs' => [
                [
                    'url' => route('accountTrees.index'),
                    'text' => 'إدارة شجرة الحسابات'
                ],
                [
                    'url' => '',
                    'text' => 'تعديل بيانات شجرة الحسابات'
                ]
            ],
        ]);
    }

    public function update(UpdateAccountTreeRequest $request, $id)
    {
        $accountTree = AccountTree::findOrfail($id);
        $accountTree->update([
            'account_name' => $request->account_name,
            'account_code' => $request->account_code,
            'mainAcc_id'   => $request->mainAcc_id ?? 0,
            'accountType'   => $request->accountType,
            'level'   => $request->level,
            'income_general_statment'   => $request->income_general_statment,
            'main_acc_status'   => $request->main_acc_status,
            'income_statment_status'   => $request->income_statment_status,
            'income_statment_equation'   => $request->income_statment_equation,
            'income_statment_order'   => $request->income_statment_order,
            'general_statment_status'   => $request->general_statment_status,
            'general_statment_equation'   => $request->general_statment_equation,
            'general_statment_order'   => $request->general_statment_order,
        ]);
        if($accountTree){
            return redirect()->route('accountTrees.index')->with([
                'success'=>'تم تعديل بيانات الحساب بنجاح',
                'active' => 'accountTrees',
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

    public function destroy($id)
    {
        $accountTree = AccountTree::findOrfail($id);
        if ($accountTree->subs != '') {
            $accountTree->subs->delete();
        }
        if($accountTree->delete()){
            return redirect()->route('accountTrees.index')->with([
                'success'=>'تم حذف الحساب بنجاح ',
                'active' => 'accountTrees',
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }
    public function search(Request $request)
    {
        if ($request->account_id == '' && $request->account_name == '') {
            return back()->with(['failed'=>'يرجى ادخال اسم الحساب او رقم الحساب']);
        }
        if ($request->account_id != '') {
            $accountTree = AccountTree::findOrfail($request->account_id);
            if ($accountTree != '') {
                return redirect()->route('accountTrees.show', $accountTree->id);
            }
        }
        if ($request->account_name != '') {
            $accountTree = AccountTree::where('account_name','LIKE','%'.$request->account_id.'%')->orderBy('id','desc')->first();
            if ($accountTree != '') {
                return redirect()->route('accountTrees.show', $accountTree->id);
            }
        }
        return back()->with(['failed'=>'لم نستطع الحصول على بيانات لما تبحث عنه يرجى التواصل مع الدعم الفني']);
    }
    public function getAccountSubs($account_id)
    {
        $data = getAccountsTreeSubs($account_id);
        $html = '';
        if ($data['main_account'] != '') {
            if (count($data['subs']) > 0) {
                $html .= '<tr id="sub_'.$account_id.'_table"><td colspan="4"><table class="table">';
                foreach ($data['subs'] as $key => $account) {
                    $html .= '<tr class="row_'.$account['id'].'">';
                    $html .= '<td class="text-nowrap"></td>';
                    $html .= '<td class="text-nowrap">'. $account->account_name .'</td>';
                    $html .= '<td class="text-nowrap text-center">'. $account->account_code .'</td>';
                    $html .= '<td class="text-nowrap text-center">';

                    $html .= '<a class="btn btn-sm btn-info me-1" href="';
                    $html .= route('accountTrees.create', ['mainAcc_id'=>$account->id]);
                    $html .= '">إضافة حساب فرعي</a>';

                    if($account->subs()->count() > 0){
                        $html .= '<button type="button" class="btn btn-sm btn-warning me-1" id="sub_'. $account->id .'" onclick="';
                        $html .= "loadSubAccounts('". $account->id ."')";
                        $html .= '">الحسابات الفرعية</button>';
                    }
                    // if (userCan(['Admin','view_entries'])) {
                        $html .= '<a class="btn btn-sm btn-primary me-1" href="';
                        $html .= route('accountTrees.show', $account->id);
                        $html .= '">عرض الاستاذ المساعد</a>';
                    // }
                    // if (userCan(['Admin','edit_accountTree'])) {
                        $html .= '<a class="btn btn-sm btn-info me-1" href="';
                        $html .= route('accountTrees.edit', $account->id);
                        $html .= '">تعديل</a>';
                    // }
                    // if (userCan(['Admin','delete_accountTree'])) {

                        $html .= "<button type='button' class='btn btn-sm btn-danger me-1' onclick='";
                        $html .= 'confirmDelete("';
                        $html .= route('accountTrees.delete',['id'=>$account->id]);
                        $html .= '","';
                        $html .= $account->id;
                        $html .= '"';
                        $html .= ")'>";
                        $html .= 'حذف';
                        $html .= '</button>';
                        // $html .= '<a class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#exampleModal'.$account->id.'">حذف</a>';
                        // $html .= '<div class="modal fade" id="exampleModal'.$account->id.'" tabindex="-1" aria-labelledby="exampleModalLabel'.$account->id.'" aria-hidden="true">';
                        // $html .= '<div class="modal-dialog"><div class="modal-content"><div class="modal-header">';
                        // $html .= '<h5 class="modal-title" id="exampleModalLabel'.$account->id.'">تأكيد الحذف</h5></div>';
                        // $html .= '<div class="modal-body">هل أنت متأكد من هذا الحساب</div><div class="modal-footer">';
                        // $html .= '<form action="';
                        // $html .= route('accountTrees.destroy', $account->id);
                        // $html .= '" method="DELETE">';
                        // $html .= csrf_field();
                        // $html .= '<button type="submit" class="btn btn-primary">تأكيد الحذف</button></form>';
                        // $html .= '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>';
                        // $html .= '</div></div></div></div>';
                    // }
                    $html .= '</td></tr>';
                }
                $html .= '</table></td></tr>';
            }
        }
        return $html;
    }
    public function getSubAcountList(Request $request)
    {
        $searchWord = $request->input('q', '');
        if ($searchWord == '') {
            return [
                [
                    "id" => '',
                    "name" => 'لا يوجد نتائج',
                ]
            ];
        }
        if (isset($_GET['type']) && $_GET['type'] == 'lastLevel') {
            $accountList = AccountTree::where('account_name', 'LIKE', '%' . $searchWord . '%')
                ->whereDoesntHave('subs')
                ->where('main_acc_status','0')
                ->get(['id', 'account_name']);
        } else {
            $accountList = AccountTree::where('account_name','LIKE','%'.$_GET['q'].'%')->get();
        }


        $arr = $accountList->map(function ($account) {
            return [
                "id" => $account->id,
                "name" => $account->account_name,
            ];
        })->toArray();

        return Response::json($arr);
    }

    public function delete($id)
    {
        $account = AccountTree::find($id);
        // $data = getAccountsTreeSubs($id);
        // if ($data['main_account'] != '') {
        //     if (count($data['subs']) > 0) {
        //         foreach ($data['subs'] as $key => $account) {
        //             $account->delete
        //         }
        //     }
        // }
        if ($account->delete()) {
            return Response::json($id);
        }
        return Response::json("false");
    }
}
