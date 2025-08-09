<?php

namespace App\Http\Controllers;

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
        $operations = Operation::whereIn('date',$days)->orderBy('id','desc')->paginate(100);
        return view('AdminPanel.accounts.Entries.index', [
            'Active' => 'Entries',
            'operations' => $operations,
            'title' => 'القيود المحاسبية',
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
            'Active' => 'Entries',
            'title' => 'إضافة قيد جديد',
            'breadcrumbs' => [
                [
                    'url' => url('/AdminPanel/entries'),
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
                ];
                if ($request['CreditNotes'] != null) {
                    $details['notes'] = $request['CreditNotes'][$i];
                }
                Entry::create($details);
            }
        }

        return redirect()->route('entries.index')->with([
            'success'=>'تم إنشاء القيد بنجاح',
            'Active' => 'Entries',
        ]);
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
            'Active' => 'Entries',
            'operation' => $operation,
            'title' => 'تعديل القيد المحاسبي',
            'breadcrumbs' => [
                [
                    'url' => url('/AdminPanel/entries'),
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
            'Active' => 'Entries',
        ]);
    }

    public function destroy($id)
    {
        //
    }
    public function delete($id)
    {
        $operation = Operation::find($id);
        if ($operation->entries != '') {
            $operation->entries()->delete();
        }
        if ($operation->delete()) {
            return Response::json($id);
        }
        return Response::json("false");
    }
}
