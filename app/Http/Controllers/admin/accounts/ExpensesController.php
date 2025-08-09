<?php

namespace App\Http\Controllers\admin\accounts;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SafesBanks;
use App\Models\Expenses;
use App\Models\Operation;
use App\Models\Entry;
use App\Models\AccountTree;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ExpensesImport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;
use Response;

class ExpensesController extends Controller
{
    public function index()
    {
        //check if authenticated
        if (!userCan('expenses_view') && !userCan('expenses_view_branch')) {
            return redirect()->route('admin.index')
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }

        //select from DB
        $expenses = Expenses::whereNotIn('Type',['transfeerToAnother'])->orderBy('id','desc');

        //if not allowed to view all just return his branch employees
        if (!userCan('expenses_view')) {
            $expenses = $expenses->where('branch_id',auth()->user()->branch_id);
        } else {
            //filter by branch
            if (isset($_GET['branch_id'])) {
                if ($_GET['branch_id'] != 'all') {
                    $expenses = $expenses->where('branch_id',$_GET['branch_id']);
                }
            }
        }
        //filter by type
        if (isset($_GET['Type'])) {
            if ($_GET['Type'] != 'all') {
                $expenses = $expenses->where('Type',$_GET['Type']);
            }
        }
        //filter by month
        $month = [date('m')];
        $year = date('Y');
        if (isset($_GET['month']) && isset($_GET['year'])) {
            if ($_GET['month'] != '' && $_GET['year'] != '') {
                $month = $_GET['month'];
                $year = $_GET['year'];
            }
        }
        $expenses = $expenses->whereIn('month',$month)->where('year',$year);
        $expenses = $expenses->get();

        return view('AdminPanel.accounts.expenses.index',[
            'active' => 'expenses',
            'title' => trans('common.expenses'),
            'expenses' => $expenses,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => trans('common.expenses')
                ]
            ]
        ]);
    }

    public function store(Request $request)
    {
        if (!userCan('expenses_create')) {
            return redirect()->back()
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }

        //check if user assigned to branch
        if (!userCan('Admin') && auth()->user()->branch == '') {
            return redirect()->back()
                                ->with('faild',trans('common.youAreNotAssgnedToAnyBranchPleaseContactAdmin'));
        }
        $data = $request->except(['_token','Attachments']);
        $data['month'] = date('m',strtotime($request['ExpenseDate']));
        $data['year'] = date('Y',strtotime($request['ExpenseDate']));
        $data['UID'] = auth()->user()->id;

        $safe = SafesBanks::find($request['safe_id']);
        // $data['branch_id'] = $safe->branch_id;
        try {
            DB::beginTransaction();

            $expense = Expenses::create($data);

            if ($request->Attachments != '') {
                $Files = [];
                if ($request->hasFile('Attachments')) {
                    foreach ($request->Attachments as $file) {
                        $Files[] = upload_image_without_resize('expenses/'.$expense->id , $file );
                    }
                    $expense['Attachments'] = base64_encode(serialize($Files));
                    $expense->update();
                }
            }

            /**
             * تسجيل قيد المصروف
             */
            //Insert into operations
            $operation = Operation::create([
                'comment' => 'تسجيل قيد المصروف رقم '.$expense->id,
                'date' => $request->ExpenseDate,
                'linked_id' => $expense->id,
                'type' => 'expense',
                'settlement' => 0
            ]);

            //Insert into entries
            $details = [
                'operation_id' => $operation->id,
                'debit' => $request->Expense,
                'account_tree_id' => $expense->expensesType->account->subs()->where('branch_id',$request->branch_id)->first()->id,
                'notes' => 'تسجيل قيد المصروف رقم '.$expense->id
            ];
            Entry::create($details);


            if ($request->paymentMethod == 'partener') {
                $creditAccount = $expense->partener->account('partner_account')->id;
            } else {
                $creditAccount = $expense->safe->account->id;
            }

            $details = [
                'operation_id' => $operation->id,
                'credit' => $request->Expense,
                'account_tree_id' => $creditAccount,
                'notes' => 'تسجيل قيد المصروف رقم '.$expense->id
            ];
            Entry::create($details);

            // Everything OK
            DB::commit();

        } catch (\PDOException $e) {

            // something went wrong with the database
            DB::rollBack();
            return redirect()->back()->withInput()->with(['faild'=>'لم تتم العملية بنجاح في قاعدة البيانات يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
        } catch (\Exception $e) {

            // something went wrong
            DB::rollBack();
            throw $e;

            return redirect()->back()->withInput()->with(['faild'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
        }
        return redirect()->back()
                        ->with('success',trans('common.successMessageText'));


    }

    public function update(Request $request, $id)
    {
        if (!userCan('expenses_edit')) {
            return redirect()->back()
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        $expense = Expenses::find($id);
        $data = $request->except(['_token','Attachments']);
        $data['month'] = date('m',strtotime($request['ExpenseDate']));
        $data['year'] = date('Y',strtotime($request['ExpenseDate']));
        $data['UID'] = auth()->user()->id;

        $safe = SafesBanks::find($request['safe_id']);
        $data['branch_id'] = $safe->branch_id;

        if ($request->Attachments != '') {
            if ($expense->Attachments != '') {
                $Files = unserialize(base64_decode($expense->Attachments));
            } else {
                $Files = [];
            }
            if ($request->hasFile('Attachments')) {
                foreach ($request->Attachments as $file) {
                    $Files[] = upload_image_without_resize('expenses/'.$id , $file );
                }
                $data['Attachments'] = base64_encode(serialize($Files));
            }
        }

        $update = Expenses::find($id)->update($data);
        if ($update) {
            return redirect()->back()
                            ->with('success',trans('common.successMessageText'));
        } else {
            return redirect()->back()
                            ->with('faild',trans('common.faildMessageText'));
        }

    }

    public function deletePhoto($id,$photo,$X)
    {
        if (!userCan('expenses_delete_photo')) {
            return Response::json("false");
        }
        $expense = Expenses::find($id);
        $Files = [];
        if ($expense->Attachments != '') {
            $Files = unserialize(base64_decode($expense->Attachments));
        }
        if (in_array($photo,$Files)) {
            delete_image('uploads/expenses/'.$id , $photo);
            if (($key = array_search($photo, $Files)) !== false) {
                unset($Files[$key]);
            }
            $expense['Attachments'] = base64_encode(serialize($Files));
            $expense->update();
            return Response::json('photo_'.$X);
        }
        return Response::json("false");
    }

    public function delete($id)
    {
        if (!userCan('expenses_delete')) {
            return Response::json("false");
        }
        $expense = Expenses::find($id);
        if ($expense->delete()) {
            delete_folder('uploads/expenses/'.$id);
            return Response::json($id);
        }
        return Response::json("false");
    }
    public function uploadExpenses(Request $request)
    {
        $this->validate($request, [
            'excel' => 'required|file'
        ]);

        try {
            Excel::import(new ExpensesImport, $request->file('excel'));

            return redirect()->back()->with([
                'success' => 'تم رفع الملف بنجاح'
            ]);
        } catch (Throwable $e) {
            // Log the error for debugging
            Log::error('Excel Import Error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return redirect()->back()->with([
                'error' => 'حدث خطأ أثناء رفع الملف، يرجى التأكد من صحة البيانات.'
            ]);
        }
    }

}
