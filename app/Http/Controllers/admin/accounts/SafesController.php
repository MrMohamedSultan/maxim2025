<?php

namespace App\Http\Controllers\admin\accounts;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SafesBanks;
use App\Models\InvoicePayments;
use App\Models\Invoice;
use App\Models\PurchasePayments;
use App\Models\Purchase;
use App\Models\Expenses;
use App\Models\MoneyTransfeers;
use App\Models\Partner;
use App\Models\AccountTree;
use App\Models\Operation;
use App\Models\Entry;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Response;

class SafesController extends Controller
{
    //
    public function index()
    {
        if (!userCan(['safes_view','safes_view_branch_only'])) {
            return redirect()->route('admin.index')
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }

        $safes = SafesBanks::orderBy('Title','asc');
        if (!userCan(['safes_view']) && userCan(['safes_view_branch_only'])) {
            $safes = $safes->where('branch_id',auth()->user()->branch_id);
        }
        $safes = $safes->paginate(25);
        return view('AdminPanel.accounts.safes.index',[
            'active' => 'safes',
            'title' => trans('common.safes'),
            'safes' => $safes,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => trans('common.safes')
                ]
            ]
        ]);
    }


    public function Stats($id)
    {
        if (!userCan('safes_view')) {
            return redirect()->route('admin.Stats')
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        $safe = SafesBanks::find($id);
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
        $entries = Entry::whereIn(DB::raw('DATE(created_at)'), $days)->where('account_tree_id',$safe->account->id)->orderBy('id','desc')->get();
        return view('AdminPanel.accounts.safes.Stats',[
            'active' => 'safes',
            'title' => trans('common.safes'),
            'safe' => $safe,
            'entries' => $entries,
            'breadcrumbs' => [
                [
                    'url' => route('admin.safes'),
                    'text' => trans('common.safes')
                ],
                [
                    'url' => '',
                    'text' => $safe->Title
                ]
            ]
        ]);
    }


    public function report($id)
    {
        if (!userCan('safes_view')) {
            return redirect()->route('admin.Stats')
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        $safe_details = SafesBanks::find($id);
        // if ($safe_details->) {
        //     # code...
        // }
        $today = [date('Y-m-d')];
        // Check if the parameters are set and not empty
        if (isset($_GET['from']) && isset($_GET['to']) && !empty($_GET['from']) && !empty($_GET['to'])) {
            // Parameters have values
            $fromDate = $_GET['from'];
            $toDate = $_GET['to'];

            // Convert string dates to DateTime objects
            $startDate = new \DateTime($fromDate);
            $endDate = new \DateTime($toDate);

            // Initialize an empty array to store dates
            $today = array();

            // Loop through each date and add it to the array
            while ($startDate <= $endDate) {
                $today[] = $startDate->format('Y-m-d');
                $startDate->modify('+1 day'); // Move to the next day
            }

            // Print the array of dates
            // print_r($today);
        }
        if (!is_array($id)) {
            $id = [$id];
        }
        // return $today;
        $todaySalePaids = InvoicePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->where(['Type'=>'sale', 'Status'=>'new'])->get();
        $TotalTodaySaleInvoices = Invoice::whereIn('InvoiceDate', $today)->where(['Type'=>'sale', 'Status'=>'new'])->sum('Total');
        $TotalTodaySalePaids = InvoicePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->where(['Type'=>'sale', 'Status'=>'new'])->sum('amount');

        $todayRentPaids = InvoicePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->where(['Type'=>'rent', 'Status'=>'new'])->get();
        $TotalTodayRentInvoices = Invoice::whereIn('InvoiceDate', $today)->where(['Type'=>'rent', 'Status'=>'new'])->sum('Total');
        $TotalTodayRentPaids = InvoicePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->where(['Type'=>'rent', 'Status'=>'new'])->sum('amount');

        $todayReturnPaids = InvoicePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->whereIn('Type', ['return_sale','return_rent'])->get();
        $TotalTodayReturnInvoices = Invoice::whereIn('InvoiceDate', $today)->whereIn('Type', ['return_sale','return_rent'])->sum('Total');
        $TotalTodayReturnPaids = InvoicePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->whereIn('Type', ['return_sale','return_rent'])->sum('amount');

        $todayPurchasePaids = PurchasePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->whereIn('type', ['new','inAdvance','down_payment'])->get();
        $TotalTodayPurchases = Purchase::whereIn('invoice_date', $today)->where('Type', 'new')->sum('total');
        $TotalTodayPurchasePaids = PurchasePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->whereIn('type',  ['new','inAdvance','down_payment'])->sum('amount');

        $todayPurchaseReturnsPaids = PurchasePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->where('Type', 'return')->get();
        $TotalTodayPurchaseReturns = Purchase::whereIn('invoice_date', $today)->where('Type', 'return')->sum('total');
        $TotalTodayPurchaseReturnsPaids = PurchasePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->where('Type', 'return')->sum('amount');

        $expenses = Expenses::whereIn('ExpenseDate', $today)->whereIn('safe_id',$id)->get();
        $TotalExpenses = Expenses::whereIn('ExpenseDate', $today)->whereIn('safe_id',$id)->sum('Expense');
        // return $TotalExpenses;

        $totalTransfeerIn = MoneyTransfeers::whereIn('date', $today)->where('to_type','safe')->where('to_safe_id',$safe_details->id)->sum('amount');
        $totalTransfeerOut = MoneyTransfeers::whereIn('date', $today)->where('from_type','safe')->where('from_safe_id',$safe_details->id)->sum('amount');
        return view('AdminPanel.accounts.safes.report', [
            'todaySalePaids' =>  $todaySalePaids,
            'todayRentPaids' =>  $todayRentPaids,
            'todayReturnPaids' =>  $todayReturnPaids,
            'todayPurchasePaids' =>  $todayPurchasePaids,
            'todayPurchaseReturnsPaids' =>  $todayPurchaseReturnsPaids,
            'TotalTodaySalePaids' =>  $TotalTodaySalePaids,
            'TotalTodaySaleInvoices' =>  $TotalTodaySaleInvoices,
            'TotalTodayRentPaids' =>  $TotalTodayRentPaids,
            'TotalTodayRentInvoices' =>  $TotalTodayRentInvoices,
            'TotalTodayReturnPaids' =>  $TotalTodayReturnPaids,
            'TotalTodayReturnInvoices' =>  $TotalTodayReturnInvoices,
            'TotalTodayPurchases' =>  $TotalTodayPurchases,
            'TotalTodayPurchasePaids' =>  $TotalTodayPurchasePaids,
            'TotalTodayPurchaseReturnsPaids' =>  $TotalTodayPurchaseReturnsPaids,
            'TotalTodayPurchaseReturns' =>  $TotalTodayPurchaseReturns,
            'expenses' =>  $expenses,
            'TotalExpenses' =>  $TotalExpenses+$TotalTodayPurchasePaids,
            'safe_details' =>  $safe_details,
            'totalTransfeerIn' =>  $totalTransfeerIn,
            'totalTransfeerOut' =>  $totalTransfeerOut,
            'days' => $today,
            'active' =>  'safes',
            'title' => 'تقرير الخزينة',
            'breadcrumbs' => [
                [
                    'url' => route('admin.safes'),
                    'text' => 'إدارة الخزائن',
                ],
                [
                    'url' => '',
                    'text' => 'تقرير: '.$safe_details->Title,
                ]
            ],
        ]);
    }
    public function transfeer(Request $request,$safe_id)
    {
        if (!userCan('safes_transfeer')) {
            return redirect()->back()
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        $safe_details = SafesBanks::find($safe_id);

        if ($request->paymentMethod == 'supplier') {
            $safe = SafesBanks::find($request->safeID);
            $purchase = Purchase::findOrFail($request->voucherID);
            $purchasePaymentsSum = PurchasePayments::where('PurchaseID', $purchase->id)->sum('amount');
            $rest = $purchase->totals()['net_rest'];
            $rules = [
                'PaymentDate' => 'required',
                'amount' => ['required','numeric', "between:0,$rest"]
            ];
            $error_messages =[
                'PaymentDate.required' => 'برجاء ادخال تاريخ الدفع',
                'amount.required' => 'برجاء ادخال المبلغ',
                'amount.between' => 'المبلغ المتبقي من الفاتورة هو: '. $rest,
            ];
            $validator = Validator::make($request->all(), $rules , $error_messages);
            if ($validator ->fails()){
                 return redirect()->back()->withInput()->withErrors($validator)->with(['faild'=>'يوجد خطأ ما في الدفع يرجع مراجعة البيانات مرة أخرى']);
            }

            $data = [
                'PaymentDate'=> $request->PaymentDate,
                'PurchaseID' => $request->PurchaseID,
                'SupplierID' => $request->SupplierID,
                'type'       => $purchase->type,
                'EmployeeID' => $request->EmployeeID,
                'amount'     => $request->amount,
                'paymentMethod' => $safe_details->mainAcc_id,
                'transaction_id' => $request->transaction_id,
                'branch_id' => $purchase->branch_id,
                'safeID' => $request->safeID
            ];
            $purchasePayment = PurchasePayments::create($data);

            return redirect()->back()->with([
                'success'  => 'تم إضافة دفعة جديدة من الفاتورة'
            ]);

        }
        if ($request->paymentMethod == 'client') {
            $invoice = Invoice::findOrFail($request->voucherID);
            $rest = $invoice->paymentsTotals()['rest'];
            $rules = [
                'PaymentDate' => 'required',
                'amount' => ['required','numeric', "between:0,$rest"],
            ];
            $error_messages =[
                'PaymentDate.required' => 'برجاء ادخال تاريخ الدفع',
                'amount.required' => 'برجاء ادخال المبلغ',
                'amount.between' => 'المبلغ المتبقي من الفاتورة هو: '. $rest,
            ];
            $validator = Validator::make($request->all(), $rules , $error_messages);
            if ($validator ->fails()){
                return redirect()->back()->withInput()->withErrors($validator);
            }
            try {
                DB::beginTransaction();
                $data = [
                    'PaymentDate'=> $request->PaymentDate,
                    'InvoiceID'  => $request->InvoiceID,
                    'Status'     => $invoice->Status,
                    'Type'       => $invoice->Type,
                    'ClientID'   => $request->ClientID,
                    'EmployeeID' => $request->EmployeeID,
                    'amount'     => $request->amount,
                    'paymentMethod' => $safe_details->mainAcc_id,
                    'transaction_id' => $request->transaction_id,
                    'safeID'        => $request->safeID,
                    'branch_id'     => $invoice->branch_id
                ];
                $invoicePayment = InvoicePayments::create($data);
                /**
                 * تسجيل استحقاق عملية البيع
                 */
                //get client account
                $client_account = $invoicePayment->invoice->client->account;
                //get safe account
                if ($safe_details->mainAcc_id == 'partener') {
                    $safe_account_id = $invoicePayment->safeID;
                } else {
                    $safe_account_id = $invoicePayment->safe->account->id;
                }


                if (!in_array($invoice->Type,['return_sale','return_rent'])) {
                    //Insert into operations
                    $operation = Operation::create([
                        'comment' => 'تسجيل تحصيل أموال من فاتورة رقم '.$invoice->id.' الخاصة بالعميل: '.$invoice->client->Name,
                        'date' => $request->PaymentDate,
                        'linked_id' => $invoice->id,
                        'type' => $invoice->Type,
                        'settlement' => 0
                    ]);
                    //Insert into entries
                    $details = [
                        'operation_id' => $operation->id,
                        'debit' => $request->amount,
                        'account_tree_id' => $safe_account_id,
                        'branch_id' => $invoicePayment->branch_id,
                        'notes' => 'تسجيل تحصيل أموال من فاتورة رقم '.$invoice->id.' الخاصة بالعميل: '.$invoice->client->Name
                    ];
                    Entry::create($details);

                    $details = [
                        'operation_id' => $operation->id,
                        'credit' => $request->amount,
                        'account_tree_id' => 25,
                        'branch_id' => $invoicePayment->branch_id,
                        'notes' => 'تسجيل تحصيل أموال من فاتورة رقم '.$invoice->id.' الخاصة بالعميل: '.$invoice->client->Name
                    ];
                    Entry::create($details);
                } else {
                    //Insert into operations
                    $operation = Operation::create([
                        'comment' => 'تسجيل دفع أموال من فاتورة مرتجع رقم '.$invoice->id.' الخاصة بالعميل: '.$invoice->client->Name,
                        'date' => $request->PaymentDate,
                        'linked_id' => $invoice->id,
                        'type' => $invoice->Type,
                        'settlement' => 0
                    ]);
                    //Insert into entries
                    $details = [
                        'operation_id' => $operation->id,
                        'debit' => $request->amount,
                        'account_tree_id' => $client_account->id,
                        'branch_id' => $invoicePayment->branch_id,
                        'notes' => 'تسجيل دفع أموال من فاتورة مرتجع رقم '.$invoice->id.' الخاصة بالعميل: '.$invoice->client->Name
                    ];
                    Entry::create($details);

                    $details = [
                        'operation_id' => $operation->id,
                        'credit' => $request->amount,
                        'account_tree_id' => $safe_account_id,
                        'branch_id' => $invoicePayment->branch_id,
                        'notes' => 'تسجيل دفع أموال من فاتورة مرتجع رقم '.$invoice->id.' الخاصة بالعميل: '.$invoice->client->Name
                    ];
                    Entry::create($details);
                }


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

            return redirect()->back()->with([
                'success'  => 'تم إضافة دفعة جديدة من الفاتورة'
            ]);
        }
        if (!in_array($request->paymentMethod, ['partener','supplier','client'])) {
            if ($request->safeID == $safe_id) {
                return redirect()->back()
                                ->with('faild','عفواً لا يمكنك النقل من خزينة إلى نفس الخزينة راجع البيانات مره أخرى');
            }
        }
        $data = $request->except(['_token','fromTo','paymentMethod','safeID']);
        $data['from_type'] = 'safe';
        $data['to_type'] = 'safe';
        $data['date'] = date('Y-m-d');
        $data['month'] = date('m');
        $data['year'] = date('Y');
        $data['user_id'] = auth()->user()->id;
        // $data['branch_id'] = $safe_details->branch_id;
        $the_account = AccountTree::where('linked_id',$safe_id)->where('type',$safe_details->Type)->first();
        //get safe account
        if ($request->paymentMethod == 'partener') {
            $other_account_id = $request['safeID'];
        } else {
            $other_safe = SafesBanks::find($request['safeID']);
            $other_account_id = $other_safe->account->id;
        }
        if ($request['fromTo'] == 'to') {
            $data['from_safe_id'] = $safe_id;
            $data['to_safe_id'] = $request->safeID;
            if ($request->paymentMethod == 'partener') {
                $data['to_type'] = 'partener';
                $other_safe = AccountTree::find($data['to_safe_id']);
                $coment = 'تسجيل نقل الاموال من '.$safe_details->Title.' إلى حساب '.$other_safe->account_name;
            } else {
                $coment = 'تسجيل نقل الاموال من '.$safe_details->Title.' إلى '.$other_safe->Title;
            }
        } else {
            $safe_details = SafesBanks::find($safe_id);
            $data['from_safe_id'] = $request->safeID;
            $data['to_safe_id'] = $safe_id;
            if ($request->paymentMethod == 'partener') {
                $data['from_type'] = 'partener';
                $other_safe = AccountTree::find($data['from_safe_id']);
                $coment = 'تسجيل نقل الاموال من '.$other_safe->account_name.' إلى حساب '.$safe_details->Title;
            } else {
                $coment = 'تسجيل نقل الاموال من '.$other_safe->Title.' إلى '.$safe_details->Title;
            }
        }


        try {
            DB::beginTransaction();
            $transfeer = MoneyTransfeers::create($data);
            /**
             * تسجيل عملية التحويل في الحسابات
             */

            //Insert into operations
            $operation = Operation::create([
                'comment' => $coment,
                'date' => $data['date'],
                'linked_id' => $transfeer->id,
                'type' => 'sales',
                'settlement' => 0
            ]);

            //Insert into entries
            $details = [
                'operation_id' => $operation->id,
                'debit' => $request->amount,
                'account_tree_id' => $request['fromTo'] == 'to' ? $other_account_id : $the_account->id,
                'notes' => $coment
            ];
            Entry::create($details);

            $details = [
                'operation_id' => $operation->id,
                'credit' => $request->amount,
                'account_tree_id' => $request['fromTo'] == 'to' ? $the_account->id : $other_account_id,
                'notes' => $coment
            ];
            Entry::create($details);

            // Everything OK
            DB::commit();

        } catch (\PDOException $e) {
            // return $e;
            // something went wrong with the database
            DB::rollBack();
            return redirect()->back()->withInput()->with(['faild'=>'لم تتم العملية بنجاح في قاعدة البيانات يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
        } catch (\Exception $e) {

            // something went wrong
            DB::rollBack();
            throw $e;

            return redirect()->back()->withInput()->with(['faild'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
        }
        return redirect()->back()->with([
            'success'  => 'تم تنفيذ التحويل بنجاح'
        ]);

    }
    public function store(Request $request)
    {
        if (!userCan('safes_create')) {
            return redirect()->back()
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        $data = $request->except(['_token']);

        $data['mainAcc_id'] = $request->Type;
        if ($request->Type == '14') {
            $data['Type'] = 'cash_safe';
        }
        if ($request->Type == '15') {
            $data['Type'] = 'bank_safe';
        }
        if ($request->Type == '16') {
            $data['Type'] = 'wallet_safe';
        }

        $branch = SafesBanks::create($data);
        if ($branch) {
            return redirect()->back()
                            ->with('success',trans('common.successMessageText'));
        } else {
            return redirect()->back()
                            ->with('faild',trans('common.faildMessageText'));
        }

    }

    public function update(Request $request, $id)
    {
        if (!userCan('safes_edit')) {
            return redirect()->back()
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        $branch = SafesBanks::find($id);
        $data = $request->except(['_token']);

        $update = SafesBanks::find($id)->update($data);
        if ($update) {
            return redirect()->back()
                            ->with('success',trans('common.successMessageText'));
        } else {
            return redirect()->back()
                            ->with('faild',trans('common.faildMessageText'));
        }

    }

    public function delete($id)
    {
        if (!userCan('safes_delete')) {
            return Response::json("false");
        }
        $branch = SafesBanks::find($id);
        if ($branch->delete()) {
            return Response::json($id);
        }
        return Response::json("false");
    }
}
