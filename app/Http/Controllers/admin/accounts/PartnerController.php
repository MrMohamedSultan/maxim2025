<?php

namespace App\Http\Controllers\admin\accounts;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;
use App\Models\AccountTree;
use Illuminate\Support\Facades\Validator;
use Response;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::orderBy('id','asc')->paginate(20);
        return view('AdminPanel.accounts.partners.index')->with([
            'active' => 'partners',
            'title' => 'إدارة الشركاء والحصص',
            'partners' => $partners,
            'breadcrumbs' => [
                [
                    'url' => url('/partners'),
                    'text' => 'إدارة الشركاء'
                ]
            ],
        ]);
    }


    public function store(Request $request)
    {
        $rules = [
            'name' => 'required',
            'value' => 'required|numeric|min:1,max:100',
        ];
        $error_messages =[
            'name.required' => 'برجاء ادخال إسم الشريك',
            'value.required' => 'برجاء ادخال النسبة',
            'value.between' => 'برجاء إدخال النسبة المئوية بشكل صحيح',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            return redirect()->back()->withErrors($validator)->withInput($request->all());
        }

        $partner = Partner::create([
            'name' => $request->name,
            'value' => $request->value,
        ]);
        if ($partner) {
            return redirect()->route('partners.index')->with([
                'success'=>'تم إضافة الشريك بنجاح',
                'active' => 'Partners',
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

    public function newEntry($id)
    {
        $account = AccountTree::findOrFail($id);
        $partner = Partner::find($account->linked_id);
        return view('AdminPanel.accounts.partners.newEntry', [
            'account' => $account,
            'partner' => $partner,
            'active' => 'Entries',
            'title' => 'قيد جديد',
            'breadcrumbs' => [
                [
                    'url' => url('/partners'),
                    'text' => 'إدارة الشركاء'
                ],
                [
                    'url' => '',
                    'text' => 'إضافة قيد جديد:'.$partner->name
                ]
            ],
        ]);
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'name' => 'required',
            'value' => 'required|numeric|min:1,max:100',
        ];
        $error_messages =[
            'name.required' => 'برجاء ادخال إسم الشريك',
            'value.required' => 'برجاء ادخال النسبة',
            'value.between' => 'برجاء إدخال النسبة المئوية بشكل صحيح',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            return redirect()->back()->withErrors($validator)->withInput($request->all());
        }

        $partner = Partner::findOrFail($id);
        $partner->update([
            'name' => $request->name,
            'value' => $request->value,
        ]);

        if ($partner) {
            $partner->account()->update(['account_name'=>$request->name]);
            return redirect()->route('partners.index')->with([
                'success'=>'تم تعديل بيانات الشريك بنجاح',
                'active' => 'Partners',
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

    public function delete($id)
    {
        if (!userCan('partners_delete')) {
            return Response::json("false");
        }
        $Partner = Partner::find($id);
        if ($Partner->delete()) {
            return Response::json($id);
        }
        return Response::json("false");
    }
}
