<?php

namespace App\Http\Controllers\admin\suppliers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\PurchasePayments;
use App\Models\Operation;
use App\Models\Entry;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Response;

class SupplierController extends Controller
{
    //
    public function index()
    {
        $suppliers = Supplier::orderBy('id','desc')->paginate(25);
        return view('AdminPanel.suppliers.index')->with([
            'title' => 'إدارة الموردين',
            'active' => 'Suppliers',
            'suppliers' => $suppliers,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'إدارة الموردين'
                ]
            ],
        ]);
    }

    public function create()
    {
        return view('AdminPanel.suppliers.create')->with([
            'title' => 'إدارة الموردين',
            'active' => 'Suppliers',
            'breadcrumbs' => [
                [
                    'url' => url('/suppliers'),
                    'text' => 'إدارة الموردين'
                ],
                [
                    'url' => url(''),
                    'text' => 'إضافة مورد جديد'
                ]
            ],
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'OwnerName' => 'required',
            'cellphone' => 'required',
        ];
        $error_messages =[
            'OwnerName.required' => 'برجاء ادخال إسم صاحب الشركة',
            'cellphone.required' => 'برجاء إدخال رقم المحمول',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            return redirect()->back()->withErrors($validator)->withInput($request->all());
        }
        $supplier = Supplier::create([
            'CompanyName' => $request->CompanyName,
            'OwnerName' => $request->OwnerName,
            'phone' => $request->phone,
            'cellphone' => $request->cellphone,
            'address' => $request->address,
        ]);
        if ($supplier) {
            return redirect()->back()->with([
                'success'=>'تم إضافة مورد بنجاح'
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('AdminPanel.suppliers.edit')->with([
            'title' => 'إدارة الموردين',
            'active' => 'Suppliers',
            'supplier' => $supplier,
            'breadcrumbs' => [
                [
                    'url' => url('/suppliers'),
                    'text' => 'إدارة الموردين'
                ],
                [
                    'url' => url(''),
                    'text' => 'تعديل بيانات مورد'
                ]
            ],
        ]);
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'OwnerName' => 'required',
            'cellphone' => 'required',
        ];
        $error_messages =[
            'OwnerName.required' => 'برجاء ادخال إسم صاحب الشركة',
            'cellphone.required' => 'برجاء إدخال رقم المحمول',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            return redirect()->back()->withErrors($validator)->withInput($request->all());
        }

        $supplier = Supplier::findOrFail($id);
        $supplier->update([
            'CompanyName' => $request->CompanyName,
            'OwnerName' => $request->OwnerName,
            'phone' => $request->phone,
            'cellphone' => $request->cellphone,
            'address' => $request->address,
        ]);
        if ($supplier) {
            return redirect()->back()->with([
                'success'=>'تم تعديل بيانات المورد بنجاح'
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

    public function delete($id)
    {
        //
        $Supplier = Supplier::findOrfail($id);
            //delete Supplier Purchases
            $Supplier->purchases()->delete();
        //get Supplier account
        if ($Supplier->account() != '') {
            $Supplier->account()->delete();
        }

        //delete Supplier
        if ($Supplier->delete()) {
            return Response::json($id);
        }
        return Response::json("false");
    }


    public function transactions($id)
    {
        $supplier = Supplier::find($id);
        $years = yearArray();
        $months = ['01','02','03','04','05','06','07','08','09','10','11','12'];
        if (isset($_GET['year'])) {
            if ($_GET['year'] != 'all') {
                $years = [$_GET['year']];
            }
        }
        if (isset($_GET['month'])) {
            if ($_GET['month'] != 'all') {
                $months = [$_GET['month']];
            }
        }
        $thisPeriod = [];
        foreach ($years as $yearK => $theYear) {
            foreach ($months as $monthK => $theMonth) {
                $thisMonthDaysCount = cal_days_in_month(CAL_GREGORIAN, $theMonth,$theYear);
                for ($i=1; $i <= $thisMonthDaysCount; $i++) {
                    $thisPeriod[] = date('Y-m-d',strtotime($theYear.'-'.$theMonth.'-'.$i));
                }
            }
        }
        // return $supplier->fullOperations('2023-12-25');
        // return $thisPeriod;
        return view('AdminPanel.suppliers.SupplierMoves')->with([
            'title' => 'إدارة الموردين',
            'active' => 'Suppliers',
            'supplier' => $supplier,
            'thisPeriod' => $thisPeriod,
            'breadcrumbs' => [
                [
                    'url' => url('/suppliers'),
                    'text' => 'إدارة الموردين'
                ],
                [
                    'url' => '',
                    'text' => 'حركات المورد: '.$supplier['CompanyName']
                ]
            ],
        ]);
    }


    public function paymentStore(Request $request,$supplier_id)
    {
        $rules = [
            'amount' => 'required',
            'paymentMethod' => 'required',
            'safeID' => 'required',
        ];
        $error_messages =[
            'amount.required' => 'برجاء ادخال القيمة المدفوعة',
            'paymentMethod.required' => 'برجاء اختيار طريقة الدفع',
            'safeID.required' => 'برجاء اختيار الخزينة أو الحساب المدفوع منه'
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            // return redirect()->back()->withErrors($validator);
            return redirect()->back()->withInput()->withErrors($validator);
        }


        try {
            DB::beginTransaction();
            $supplier = Supplier::find($supplier_id);
            if ($supplier->account() == '') {
                return redirect()->back()->withInput()->with(['faild'=>'يوجد خطأ في الإستعلام عن حساب المورد في الحسابات يرجى مراجعة الدعم الفني!']);
            }
            $data = [
                'PaymentDate'=> $request->PaymentDate,
                'PurchaseID' => $request->PurchaseID,
                'SupplierID' => $request->SupplierID,
                'type'       => 'down_payment',
                'EmployeeID' => $request->EmployeeID,
                'amount'     => $request->amount,
                'paymentMethod' => $request->paymentMethod,
                'transaction_id' => $request->transaction_id,
                // 'branch_id' => auth()->->branch_id,
                'safeID' => $request->safeID
            ];
            $purchasePayment = PurchasePayments::create($data);

            /**
             * تسجيل استحقاق عملية البيع
             */
            //Insert into operations
            if ($purchasePayment->paymentMethod == 'partener') {
                $credit_account_id = $purchasePayment->safeID;
                $comment = 'دفع أموال لصالح المورد: '.$purchasePayment->supplier->CompanyName.' من جاري الشريك: '.$purchasePayment->partener->account_name;
            } else {
                $credit_account_id = $purchasePayment->safe->account->id;
                $comment = 'دفع أموال لصالح المورد: '.$purchasePayment->supplier->CompanyName.' من الخزينة: '.$purchasePayment->safe->Title;
            }
            $operation = Operation::create([
                'comment' => $comment,
                'date' => $request->PaymentDate,
                'linked_id' => $supplier->id,
                'type' => 'sales',
                'settlement' => 0
            ]);

            //Insert into entries
            $details = [
                'operation_id' => $operation->id,
                'debit' => $request->amount,
                'account_tree_id' => $supplier->account()->id,
                'notes' => $comment
            ];
            Entry::create($details);


            $details = [
                'operation_id' => $operation->id,
                'credit' => $request->amount,
                'account_tree_id' => $credit_account_id,
                'notes' => $comment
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

        return redirect()->back()->with([
            'success'=>'تم إضافة مدفوعات جديدة '
        ]);
    }

}
