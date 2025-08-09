<?php

namespace App\Http\Controllers\admin\accounts;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Operation;
use App\Models\Entry;
use Response;

class EntryController extends Controller
{
    public function index()
    {
        $fromDate = thisMonthDays()[0];
        if (isset($_GET['fromDate'])) {
            if ($_GET['fromDate'] != '') {
                $fromDate = $_GET['fromDate'];
            }
        }
        $toDate = thisMonthDays()[count(thisMonthDays())-1];
        if (isset($_GET['toDate'])) {
            if ($_GET['toDate'] != '') {
                $toDate = $_GET['toDate'];
            }
        }
        $days = thisPeriodDays($fromDate,$toDate);
        // return $days;
        $operations = Operation::whereIn('date',$days)->orderBy('id','desc')->get();
        return view('AdminPanel.accounts.Entries.index', [
            'active' => 'Entries',
            'title' => 'قيود اليومية',
            'operations' => $operations,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'القيود المحاسبية'
                ],
            ],
        ]);
    }

    public function create()
    {
        // return getAccountsTreeOptionsList();
        return view('AdminPanel.accounts.Entries.create', [
            'active' => 'Entries',
            'title' => 'قيود اليومية',
            'breadcrumbs' => [
                [
                    'url' => url('/entries'),
                    'text' => 'القيود المحاسبية'
                ],
                [
                    'url' => '',
                    'text' => 'إضافة قيد جديد'
                ]
            ],
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'date' => 'required',
        ];
        $error_messages =[
            'date.required' => 'برجاء ادخال التاريخ',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            return redirect()->back()->withErrors($validator)->withInput($request->all());
        }

        // $submitEntry = submitEntry($request->date, $request->comment, null, null, $request['DebitAcc'], $request['DebitAmount'], $request['CreditAcc'], $request['CreditAmount'], $request['CreditNotes'], $request['DebitNotes'], $request['settlement']);
            //Insert into operations
        $operation = Operation::create([
            'comment' => $request->comment,
            'date' => $request->date,
            'linked_id' => null,
            'type' => null,
            'settlement' => $request['settlement']
        ]);

        //Insert into entries
        if ($operation) {
            for ($i=0; $i <count($request['DebitAcc']) ; $i++) {
                $details = [
                    'operation_id' => $operation->id,
                    'debit' => $request['DebitAmount'][$i],
                    'account_tree_id' => $request['DebitAcc'][$i],
                    'branch_id' => $request['branch_id'],
                ];
                if ($request['DebitNotes'] != null) {
                    $details['notes'] = $request['DebitNotes'][$i];
                }
                Entry::create($details);
            }

            for ($i=0; $i <count($request['CreditAcc']) ; $i++) {
                $details = [
                    'operation_id' => $operation->id,
                    'credit' => $request['CreditAmount'][$i],
                    'account_tree_id' => $request['CreditAcc'][$i],
                    'branch_id' => $request['branch_id'],
                ];
                if ($request['CreditNotes'] != null) {
                    $details['notes'] = $request['CreditNotes'][$i];
                }
                Entry::create($details);
            }
        }

        return redirect()->route('entries.index')->with([
            'success'=>'تم إنشاء القيد بنجاح',
            'active' => 'Entries',
        'title' => 'قيود اليومية',]);

    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
        $operation = Operation::find($id);
        return view('AdminPanel.accounts.Entries.edit', [
            'active' => 'Entries',
            'title' => 'قيود اليومية',
            'operation' => $operation,
            'breadcrumbs' => [
                [
                    'url' => url('/entries'),
                    'text' => 'القيود المحاسبية'
                ],
                [
                    'url' => '',
                    'text' => 'تعديل العملية رقم: '.$id
                ]
            ],
        ]);
    }

    public function update(Request $request, $id)
    {
        // return $request;
        $rules = [
            'date' => 'required',
        ];
        $error_messages =[
            'date.required' => 'برجاء ادخال التاريخ',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            return redirect()->back()->withErrors($validator)->withInput($request->all());
        }

        $updateEntry = updateEntry($id,
                                    $request->date,
                                    $request->comment,
                                    null,
                                    null,
                                    $request['DebitAcc'],
                                    $request['DebitAmount'],
                                    $request['CreditAcc'],
                                    $request['CreditAmount'],
                                    $request['CreditNotes'],
                                    $request['DebitNotes'],
                                    $request['settlement']);
        return back()->with([
            'success'=>'تم تعديل العملية بنجاح',
            'active' => 'Entries',
        'title' => 'قيود اليومية',]);

    }

    public function destroy($id)
    {
        //
    }
    public function delete($id)
    {
        $operation = Operation::find($id);
        if ($operation->entries != '') {
            foreach ($operation->entries as $key => $value) {
                $value->delete();
            }
        }
        if ($operation->delete()) {
            return Response::json($id);
        }
        return Response::json("false");
    }
}
