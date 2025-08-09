<?php

namespace App\Http\Controllers\admin\hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SalaryRequest;
use App\Models\Operation;
use App\Models\Entry;
use App\Models\AccountTree;
use App\Models\SafesBanks;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use Response;
use Carbon\Carbon;

class SalariesController extends Controller
{
    //
    public function index()
    {
        //check if authenticated
        if (!userCan('employees_account_view') && !userCan('employees_account_view_branch')) {
            return redirect()->route('admin.index')
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }

        //filter by employment date
        $month = date('m');
        $year = date('Y');
        if (isset($_GET['month']) && isset($_GET['year'])) {
            if ($_GET['month'] != '' && $_GET['year'] != '') {
                $month = $_GET['month'];
                $year = $_GET['year'];
            }
        }

        //select from DB
        $users = User::orderBy('name','asc');
        // $users = $users->where('status','Active');

        //if not allowed to view all just return his branch employees
        if (!userCan('employees_account_view')) {
            $users = $users->where('branch_id',auth()->user()->branch_id);
        } else {
            //filter by branch
            if (isset($_GET['branch_id'])) {
                if ($_GET['branch_id'] != 'all') {
                    $users = $users->where('branch_id',$_GET['branch_id']);
                }
            }
        }
        //filter by status
        // if (isset($_GET['status'])) {
        //     if ($_GET['status'] != 'all') {
        //         $users = $users->where('status',$_GET['status']);
        //     }
        // } else {
        //     $users = $users->where('status','Active');
        // }
        $users = $users->get();

        $usersList = [];
        $last_day_in_the_month = date("Y-m-t", strtotime(date($year.'-'.$month.'-d')));
        $first_day_in_the_month = date("Y-m-d", strtotime(date($year.'-'.$month.'-01')));
        foreach ($users as $key => $value) {
            if ($value['unemployment_date'] == null) {
                if (strtotime($value['employment_date']) <= strtotime($last_day_in_the_month)) {
                    $usersList[] = $value;
                }
            } else {
                if (strtotime($value['unemployment_date']) >= strtotime($first_day_in_the_month)
                    && strtotime($value['employment_date']) <= strtotime($last_day_in_the_month)) {
                    $usersList[] = $value;
                }
            }
        }
        // return $usersList;

        return view('AdminPanel.hr.salaries.index',[
            'active' => 'salaries',
            'title' => trans('common.salaries'),
            'users' => $usersList,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => trans('common.salaries')
                ]
            ]
        ]);
    }

    public function EmployeeSalary($user_id)
    {
        $month = date('m');
        $year = date('Y');
        if (isset($_GET['month']) && isset($_GET['year'])) {
            if ($_GET['month'] != '' && $_GET['year'] != '') {
                $month = $_GET['month'];
                $year = $_GET['year'];
            }
        }

        $user = User::find($user_id);
        return view('AdminPanel.hr.salaries.view',[
            'active' => 'salaries',
            'title' => trans('common.salaryDetails'),
            'user' => $user,
            'breadcrumbs' => [
                [
                    'url' => route('admin.salaries'),
                    'text' => trans('common.salaries')
                ],
                [
                    'url' => '',
                    'text' => trans('common.salaryDetails').': '.$user->name
                ]
            ]
        ]);
    }

    public function payOutSalary(Request $request, $user_id)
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
        $month = date('m');
        $year = date('Y');
        if (isset($_GET['month']) && isset($_GET['year'])) {
            if ($_GET['month'] != '' && $_GET['year'] != '') {
                $month = $_GET['month'];
                $year = $_GET['year'];
            }
        }

        $safe = SafesBanks::find($request['safe_id']);
        try {
            DB::beginTransaction();
            $data = $request->except(['_token']);
            $thisUser = User::find($user_id);
            $data['forMonth'] = $month;
            $data['forYear'] = $year;
            $data['month'] = $month; //date('m',strtotime($request['Date']));
            $data['year'] = $year; //date('Y',strtotime($request['Date']));
            $data['UID'] = auth()->user()->id;
            $data['branch_id'] = $thisUser->branch_id;
            $data['EmployeeID'] = $user_id;
            $data['safe_id'] = $request['safe_id'];

            $salary = SalaryRequest::create($data);

            /**
             * تسجيل قيد صرف راتب الموظف
             */
            //Insert into operations
            $operation = Operation::create([
                'comment' => 'تسجيل قيد استحقاق راتب:  '.$thisUser->name,
                'date' => $request->Date,
                'linked_id' => $salary->id,
                'type' => 'salary',
                'settlement' => 0
            ]);

            // //Insert into entries
            // $details = [
            //     'operation_id' => $operation->id,
            //     'debit' => $request->DeliveredSalary,
            //     'account_tree_id' => 493,
            //     'notes' => 'تسجيل قيد استحقاق راتب:  '.$thisUser->name
            // ];
            // Entry::create($details);


            // $details = [
            //     'operation_id' => $operation->id,
            //     'credit' => $request->DeliveredSalary,
            //     'account_tree_id' => 473,
            //     'notes' => 'تسجيل قيد استحقاق راتب:  '.$thisUser->name
            // ];
            // Entry::create($details);

            //Insert into entries
            $details = [
                'operation_id' => $operation->id,
                'debit' => $request->DeliveredSalary,
                'account_tree_id' => 493,
                'notes' => 'تسجيل قيد صرف راتب:  '.$thisUser->name
            ];
            Entry::create($details);


            if ($request->paymentMethod == 'partener') {
                $creditAccount = $salary->partener->account('partner_account')->id;
            } else {
                $creditAccount = $salary->safe->account->id;
            }

            $details = [
                'operation_id' => $operation->id,
                'credit' => $request->DeliveredSalary,
                'account_tree_id' => $creditAccount,
                'notes' => 'تسجيل قيد صرف راتب:  '.$thisUser->name
            ];
            Entry::create($details);


            // Everything OK
            DB::commit();

        } catch (\PDOException $e) {
            Log::error('خطأ في تسجيل بيانات صرف راتب: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);
            // something went wrong with the database
            DB::rollBack();
            return redirect()->back()->withInput()->with(['faild'=>'لم تتم العملية بنجاح في قاعدة البيانات يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
        } catch (\Exception $e) {
            Log::error('خطأ في تسجيل بيانات صرف راتب: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);

            // something went wrong
            DB::rollBack();
            throw $e;

            return redirect()->back()->withInput()->with(['faild'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
        }
        return redirect()->back()
                        ->with('success',trans('common.successMessageText'));


    }




    public function payOutSalaryMass(Request $request)
    {
        // return $request;
        if (!userCan('expenses_create')) {
            return redirect()->back()
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }

        //check if user assigned to branch
        if (!userCan('Admin') && auth()->user()->branch == '') {
            return redirect()->back()
                                ->with('faild',trans('common.youAreNotAssgnedToAnyBranchPleaseContactAdmin'));
        }
        $month = date('m');
        $year = date('Y');
        if (isset($_GET['month']) && isset($_GET['year'])) {
            if ($_GET['month'] != '' && $_GET['year'] != '') {
                $month = $_GET['month'];
                $year = $_GET['year'];
            }
        }

        $safe = SafesBanks::find($request['safe_id']);
        try {
            DB::beginTransaction();

            $data = $request->except(['_token','safeID','users']);
            foreach ($request['users'] as $key => $user_id) {
                # code...
                $thisUser = User::find($user_id);
                if ($thisUser->monthSalary($details['forMonth'],$details['forYear'])['net'] > 0) {
                    # code...
                    $details['forMonth'] = $request['forMonth'];
                    $details['forYear'] = $request['forYear'];
                    $details['month'] = $request['forMonth'];
                    $details['year'] = $request['forYear'];
                    $details['UID'] = auth()->user()->id;
                    $details['branch_id'] = $thisUser->branch_id;
                    $details['EmployeeID'] = $user_id;
                    $details['safe_id'] = $request['safeID'];
                    $details['DeliveredSalary'] = $thisUser->monthSalary($details['forMonth'],$details['forYear'])['net'];

                    $salary = SalaryRequest::create($details);

                    $details = null;
                    /**
                     * تسجيل قيد صرف راتب الموظف
                     */
                    //Insert into operations
                    $operation = Operation::create([
                        'comment' => 'تسجيل قيد استحقاق راتب:  '.$thisUser->name,
                        'date' => $request->Date,
                        'linked_id' => $salary->id,
                        'type' => 'salary',
                        'settlement' => 0
                    ]);

                    // //Insert into entries
                    // $details = [
                    //     'operation_id' => $operation->id,
                    //     'debit' => $request->DeliveredSalary,
                    //     'account_tree_id' => 493,
                    //     'notes' => 'تسجيل قيد استحقاق راتب:  '.$thisUser->name
                    // ];
                    // Entry::create($details);


                    // $details = [
                    //     'operation_id' => $operation->id,
                    //     'credit' => $request->DeliveredSalary,
                    //     'account_tree_id' => 473,
                    //     'notes' => 'تسجيل قيد استحقاق راتب:  '.$thisUser->name
                    // ];
                    // Entry::create($details);

                    //Insert into entries
                    $details = [
                        'operation_id' => $operation->id,
                        'debit' => $request->DeliveredSalary,
                        'account_tree_id' => 493,
                        'notes' => 'تسجيل قيد صرف راتب:  '.$thisUser->name
                    ];
                    Entry::create($details);


                    if ($request->paymentMethod == 'partener') {
                        $creditAccount = $salary->partener->account('partner_account')->id;
                    } else {
                        $creditAccount = $salary->safe->account->id;
                    }

                    $details = [
                        'operation_id' => $operation->id,
                        'credit' => $request->DeliveredSalary,
                        'account_tree_id' => $creditAccount,
                        'notes' => 'تسجيل قيد صرف راتب:  '.$thisUser->name
                    ];
                    Entry::create($details);
                    $details = null;
                }
            }


            // Everything OK
            DB::commit();

        } catch (\PDOException $e) {
            Log::error('خطأ في تسجيل بيانات صرف راتب: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);
            // something went wrong with the database
            DB::rollBack();
            return redirect()->back()->withInput()->with(['faild'=>'لم تتم العملية بنجاح في قاعدة البيانات يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
        } catch (\Exception $e) {
            Log::error('خطأ في تسجيل بيانات صرف راتب: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);

            // something went wrong
            DB::rollBack();
            throw $e;

            return redirect()->back()->withInput()->with(['faild'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
        }
        return redirect()->back()
                        ->with('success',trans('common.successMessageText'));


    }

}
