<?php

namespace App\Http\Controllers\admin\suppliers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OtherPurchases;
use App\Models\OtherPurchasePayments;
use App\Models\OtherPurchasePoducts;

class OtherPurchasesController extends Controller
{
    //new
    public function index()
    {
        $otherPurchases = OtherPurchases::where('type', 'new')->orderBy('id','desc')->paginate(25);
        return view('AdminPanel.otherPurchases.new.index', [
            'title' => 'المشتريات الأخرى',
            'active' => 'OtherPurchases',
            'otherPurchases' => $otherPurchases,
            'breadcrumb' => [
                [
                    'link' => url('/otherPurchases'),
                    'txt' => 'مشتريات أخرى',
                ]
            ],
        ]);
    }

    public function create()
    {
        return view('AdminPanel.otherPurchases.new.create', [
            'title' => 'المشتريات الأخرى',
            'active' => 'OtherPurchases',
            'breadcrumb' => [
                [
                    'link' => url('/otherPurchases'),
                    'txt' => 'مشتريات أخرى',
                ],
                [
                    'link' => '',
                    'txt' => 'إضافة فاتورة مشتريات أخرى',
                ]
            ],
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'type' => 'required',
            'invoice_date' => 'required',
            'demand_date' => 'required',
            'recieve_date' => 'required',
            // 'total' => 'required',
            'EmployeeID' => 'required',
            'note' => 'required',
        ];
        $error_messages =[
            'type.required' => 'برجاء اختيار نوع الفاتورة',
            'invoice_date.required' => 'برجاء ادخال تاريخ الفاتورة',
            'demand_date.required' => 'برجاء ادخال تاريخ الطلب',
            'recieve_date.required' => 'برجاء ادخال تاريخ الاستلام',
            'note.required' => 'برجاء ادخال البيان',
            'EmployeeID.required' => 'برجاء اختيار الموظف',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            // return redirect()->back()->withErrors($validator);
            return redirect()->back()->withInput()->withErrors($validator);
        }

        $total = 0;
        for ($i=0; $i <count($request['product']) ; $i++) {
            $total +=($request['piecesNumber'][$i] * $request['WholeSale'][$i]) ;
        }

        $otherPurchase = OtherPurchases::create([
            'type'        => $request->type,
            'EmployeeID'  => $request->EmployeeID,
            'invoice_date'=> $request->invoice_date,
            'total' => $total - ($request->offer/100),
            'offer' => $request->offer,
            'purchasesExpense' => $request->purchasesExpense,
            'demand_date' => $request->demand_date,
            'recieve_date'=> $request->recieve_date,
            'note' => $request->note,
            'branch_id' => $request->branch_id,
        ]);

        if ($otherPurchase != '') {
            if ($request->paid != '' && $request->paid >0 && $request->SafeID != '') {
                OtherPurchasePayments::create([
                    'PaymentDate' => $otherPurchase->invoice_date,
                    'other_purchases_id' => $otherPurchase->id,
                    'EmployeeID'  => $otherPurchase->EmployeeID,
                    'type'        => $otherPurchase->type,
                    'amount'      => $request->paid,
                    'safeID'      => $request->SafeID,
                ]);
            }

            for ($i=0; $i <count($request['product']) ; $i++) {
                if ($request['piecesNumber'][$i] > 0) {
                    $otherPurchaseProducts = OtherPurchasePoducts::create([
                        'other_purchases_id' => $otherPurchase->id,
                        'productName' => $request['product'][$i],
                        'piecesNumber' =>$request['piecesNumber'][$i],
                        'wholeSalePrice' => $request['WholeSale'][$i],
                    ]);
                }
            }
        }

        if ($otherPurchaseProducts != '') {
            return redirect()->route('otherPurchases.index')->with([
                'success'=>'تم إضافة فاتورة مشتريات أخرى',
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

    public function destroy($id)
    {
        $otherPurchase = OtherPurchases::findOrfail($id);
        $otherPurchase->otherPurchaseProducts->each->delete();

        //delete purchase
        if($otherPurchase->delete()){
            return redirect()->route('otherPurchases.index')->with([
                'success'=>'تم حذف الفاتورة بنجاح '
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

################################################################

    //return
    public function ReturnIndex()
    {
        $otherReturnPurchases = OtherPurchases::where('type', 'return')->orderBy('id','desc')->paginate(25);
        return view('AdminPanel.otherPurchases.return.index', [
            'title' => 'المشتريات الأخرى',
            'active' => 'ReturnOtherPurchases',
            'otherReturnPurchases' => $otherReturnPurchases,
            'breadcrumb' => [
                [
                    'link' => url('/purchases/return'),
                    'txt' => 'مرتجعات مشتريات أخرى',
                ]
            ],
        ]);
    }

    public function ReturnCreate()
    {
        return view('AdminPanel.otherPurchases.return.create', [
            'title' => 'المشتريات الأخرى',
            'active' => 'ReturnPurchases',
            'breadcrumb' => [
                [
                    'link' => url('/otherPurchases/return'),
                    'txt' => 'مرتجعات مشتريات أخرى',
                ],
                [
                    'link' => '',
                    'txt' => 'إضافة فاتورة مرتجع مشتريات أخرى',
                ]
            ],
        ]);
    }

    public function ReturnStore(Request $request){
        $rules = [
            'type' => 'required',
            'invoice_date' => 'required',
            'demand_date' => 'required',
            'recieve_date' => 'required',
            // 'total' => 'required',
            'EmployeeID' => 'required',
            'note' => 'required',
        ];
        $error_messages =[
            'type.required' => 'برجاء اختيار نوع الفاتورة',
            'invoice_date.required' => 'برجاء ادخال تاريخ الفاتورة',
            'demand_date.required' => 'برجاء ادخال تاريخ الطلب',
            'recieve_date.required' => 'برجاء ادخال تاريخ الاستلام',
            'note.required' => 'برجاء ادخال البيان',
            'EmployeeID.required' => 'برجاء اختيار الموظف',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            // return redirect()->back()->withErrors($validator);
            return redirect()->back()->withInput()->withErrors($validator);
        }

        $total = 0;
        for ($i=0; $i <count($request['product']) ; $i++) {
            $total +=($request['piecesNumber'][$i] * $request['WholeSale'][$i]) ;
        }

        $otherPurchase = OtherPurchases::create([
            'type'        => $request->type,
            'EmployeeID'  => $request->EmployeeID,
            'invoice_date'=> $request->invoice_date,
            'referenceID'  => $request->otherPurchaseReferenceID,
            'total' => $total - ($request->offer/100),
            'offer' => $request->offer,
            'purchasesExpense' => $request->purchasesExpense,
            'demand_date' => $request->demand_date,
            'recieve_date'=> $request->recieve_date,
            'note' => $request->note,
        ]);

        if ($otherPurchase) {
            if ($request->paid != '' && $request->paid >0 && $request->SafeID != '') {
                OtherPurchasePayments::create([
                    'PaymentDate' => $otherPurchase->invoice_date,
                    'other_purchases_id' => $otherPurchase->id,
                    'EmployeeID'  => $otherPurchase->EmployeeID,
                    'type'        => $otherPurchase->type,
                    'amount'      => $request->paid,
                    'safeID'      => $request->SafeID,
                ]);
            }

            for ($i=0; $i <count($request['product']) ; $i++) {
                $otherPurchaseProduct = OtherPurchasePoducts::create([
                    'other_purchases_id' => $otherPurchase->id,
                    'productName' => $request['product'][$i],
                    'piecesNumber' =>$request['piecesNumber'][$i],
                    'wholeSalePrice' => $request['WholeSale'][$i],
                ]);
            }
        }

        if ($otherPurchaseProduct) {
            return redirect()->route('otherPurchases.return.index')->with([
                'success'=>'تم إضافة فاتورة مرتجع مشتريات أخرى جديدة '
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

    public function ReturnDestroy($id)
    {
        $otherPurchaseReturn = OtherPurchases::findOrfail($id);
        $otherPurchaseReturn->otherPurchaseProducts->each->delete();

        //delete purchase
        if($otherPurchaseReturn->delete()){
            return redirect()->route('otherPurchases.return.index')->with([
                'success'=>'تم حذف الفاتورة بنجاح '
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

################################################################

    public function show($id)
    {
        $otherPurchase = OtherPurchases::findOrFail($id);
        if ($otherPurchase->type == 'new') {
            return view('AdminPanel.otherPurchases.show', [
                'title' => 'المشتريات الأخرى',
                'active' => 'OtherPurchases',
                'otherPurchase' => $otherPurchase,
                'breadcrumb' => [
                    [
                        'link' => url('/otherPurchases'),
                        'txt' => 'مشتريات أخرى',
                    ],
                    [
                        'link' => '',
                        'txt' => 'عرض تفاصيل الفاتورة',
                    ]
                ],
            ]);
        }
         elseif($otherPurchase->type == 'return'){
             return view('AdminPanel.otherPurchases.show', [
                'title' => 'المشتريات الأخرى',
                'active' => 'ReturnOtherPurchases',
                 'otherPurchase' => $otherPurchase,
                 'breadcrumb' => [
                     [
                         'link' => url('/otherPurchases/return'),
                         'txt' => 'مرتجعات مشتريات أخرى',
                     ],
                     [
                         'link' => '',
                         'txt' => 'عرض تفاصيل الفاتورة',
                     ]
                 ],
             ]);
         }
    }

################################################################

    public function PaymentStore(Request $request){
        $otherPurchase = OtherPurchases::findOrFail($request->otherPurchaseID);
        $otherPurchasePaymentsSum = OtherPurchasePayments::where('other_purchases_id', $otherPurchase->id)->sum('amount');
        $rest = $otherPurchase->total - $otherPurchasePaymentsSum;
        $rules = [
            'PaymentDate' => 'required',
            'amount' => ['required','numeric', "between:0,$rest"],
            'safeID' => 'required',
        ];
        $error_messages =[
            'PaymentDate.required' => 'برجاء ادخال تاريخ الدفع',
            'amount.required' => 'برجاء ادخال المبلغ',
            'safeID.required' => 'برجاء اختيار الخزنة',
            'amount.between' => 'المبلغ المتبقي من الفاتورة هو: '. $rest,
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            return redirect()->back()->withInput()->withErrors($validator);
        }

        $otherPurchasePayment = OtherPurchasePayments::create([
            'PaymentDate'=> $request->PaymentDate,
            'other_purchases_id' => $request->otherPurchaseID,
            'type'       => $otherPurchase->type,
            'EmployeeID' => $request->EmployeeID,
            'amount'     => $request->amount,
            'safeID'     => $request->safeID,
        ]);

        if ($otherPurchasePayment != ''){
            if ($otherPurchasePayment->type == 'new'){
                return redirect()->back()->with([
                    'success'  => 'تم إضافة دفعة جديدة من الفاتورة',
                    'Active'  => 'OtherPurchases'
                ]);
            }
            else{
                return redirect()->back()->with([
                    'success'  => 'تم إضافة دفعة جديدة من الفاتورة'
                ]);
            }
        }
    }

    public function purchasePaymentDestroy($id)
    {
        $otherPurchasePayment = OtherPurchasePayments::findOrfail($id);
        $otherPurchasePayment->delete();
        return redirect()->back()->with([
            'success'=>'تم حذف الفاتورة الدفعة بنجاح ',
        ]);
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }
}
