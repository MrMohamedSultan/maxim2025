<?php

namespace App\Http\Controllers\admin\suppliers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\PurchaseProduct;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\PurchasePayments;
use App\Models\SafesBanks;
use App\Models\Operation;
use App\Models\Entry;
use App\Models\AccountTree;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Response;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::where('type', 'new');
        if (isset($_GET['supplier'])) {
            if ($_GET['supplier'] != '') {
                $purchases = $purchases->where('supplier_id',$_GET['supplier']);
            }
        }
        if (isset($_GET['id'])) {
            if ($_GET['id'] != '') {
                $purchases = $purchases->where('id',$_GET['id']);
            }
        }
        if (isset($_GET['fromDate'])) {
            if ($_GET['fromDate'] != '') {
                $purchases = $purchases->whereDate('created_at','>=',$_GET['fromDate']);
            }
        }
        if (isset($_GET['toDate'])) {
            if ($_GET['toDate'] != '') {
                $purchases = $purchases->whereDate('created_at','<=',$_GET['toDate']);
            }
        }
        if (isset($_GET['dress_code'])) {
            if ($_GET['dress_code'] != '') {
                $product = Product::where('code',$_GET['dress_code'])->first();
                if ($product != '') {
                    $product_purchases = $product->purchases;
                    $ids = [];
                    foreach ($product_purchases as $key => $value) {
                        $ids[] = $value->id;
                    }
                    $purchases = $purchases->whereIn('id',$ids);
                }
            }
        }
        $purchases = $purchases->orderBy('id','desc')->paginate(25);
        return view('AdminPanel.purchases.new.index', [
            'title' => 'إدارة المشتريات ومردوداتها',
            'active' => 'Purchases',
            'purchases' => $purchases,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'المشتريات',
                ]
            ],
        ]);
    }

    public function create()
    {
        return view('AdminPanel.purchases.new.create', [
            'title' => 'إدارة المشتريات ومردوداتها',
            'active' => 'Purchases',
            'breadcrumbs' => [
                [
                    'url' => url('/purchase'),
                    'text' => 'المشتريات',
                ],
                [
                    'url' => '',
                    'text' => 'إضافة فاتورة مشتريات',
                ]
            ],
        ]);
    }

    public function store(Request $request)
    {
        // return $request;
        $rules = [
            'supplier_id'   => 'required_without:CompanyName,OwnerName',
            'EmployeeID' => 'required',
        ];
        $error_messages =[
            'EmployeeID.required' => 'برجاء اختيار الموظف',
            'supplier_id.required_without' => 'برجاء اختيار مورد أو إضافة مورد جديد',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            // return redirect()->back()->withErrors($validator);
            return redirect()->back()->withInput()->withErrors($validator);
        }

        $supplier = Supplier::find($request->supplier_id);

        if ($supplier == '') {
            return redirect()->back()->withInput()->withErrors($validator);
        }
        // try {
        //     DB::beginTransaction();
            $total = $taxes = $lines_taxes = $totalAfterTaxes = $totalWithOutTax = 0;
            $discount = $linesDiscount = 0;
            for ($i=0; $i <count($request['productName']) ; $i++) {
                $productIds[] = [
                    'product_amount' => $request['Amount'][$i],
                    'product_price' => $request['Price'][$i]
                ];
                $discount += $request['lineDiscountPrice'][$i]*$request['Amount'][$i];
                $linesDiscount += $request['lineDiscountPrice'][$i];
                $totalWithOutTax +=$request['lineNetPrice'][$i];
                $total +=$request['Price'][$i]*$request['Amount'][$i];
                $lines_taxes += isset($request['lineTaxesAmount'][$i]) ? $request['lineTaxesAmount'][$i] : 0;
            }
            $taxes += $request['voucherTax'] > 0 ? (($request['voucherTax']/100) * ($totalWithOutTax-$request['voucherDiscount'])) : 0;
            $totalAfterTaxes = $totalWithOutTax + $lines_taxes;
            $discount += $request['voucherDiscount'];
            $data = [
                'type'        => $request->type,
                'supplier_id' => $supplier->id,
                'EmployeeID'  => $request->EmployeeID,
                'invoice_date'=> $request->invoice_date,
                'branch_id'  => $request->branch_id,
                'total' => $total,
                'taxes' => $taxes,
                'lines_taxes' => $lines_taxes,
                'totalAfterTaxes' => $totalAfterTaxes,
                'offer' => 0,
                'demand_date' => $request->demand_date,
                'recieve_date'=> $request->recieve_date,
                'note' => $request->note,
                'Discount' => $discount,
                'linesDiscount' => $linesDiscount,
                'voucherDiscount' => $request['voucherDiscount']
            ];
            $purchase = Purchase::create($data);

            $total = 0;
            for ($i=0; $i <count($request['productName']) ; $i++) {
                $product = Product::find($request['productName'][$i]);

                $total += $request['lineNetPriceWithTax'][$i];

                $purchaseProduct = PurchaseProduct::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'Amount' => $request['Amount'][$i],
                    'Price' => $request['Price'][$i],
                    'discount' => $request['lineDiscountPrice'][$i],
                    'lineTotalPrice' => $request['lineTotalPrice'][$i],
                    'lineDiscountPrice' => $request['lineDiscountPrice'][$i],
                    'lineDiscountPriceForUnit' => $request['lineDiscountPriceForUnit'][$i],
                    'lineNetPrice' => $request['lineNetPrice'][$i],
                    'lineAllowdDiscountPrice' => $request['lineAllowdDiscountPrice'][$i],
                    'lineAllowdDiscountForUnit' => $request['lineAllowdDiscountForUnit'][$i],
                    'lineTotalAfterAllDiscounts' => $request['lineTotalAfterAllDiscounts'][$i],
                    'lineTaxType' => $request['lineTaxType'][$i],
                    'lineTax' => isset($request['lineTax'][$i]) ? $request['lineTax'][$i] : 0,
                    'lineTaxesAmount' => $request['lineTaxesAmount'][$i],
                    'lineNetPriceWithTax' => $request['lineNetPriceWithTax'][$i],
                    'branch_id' => $purchase['branch_id'],
                ]);

                increaseProductAmount($product->id,$purchase['branch_id'],$purchaseProduct->Amount);

            }

            if ($purchase ) {
                /**
                 * تسجيل استحقاق عملية المشتريات
                 */
                //Insert into operations
                $operation = Operation::create([
                    'comment' => 'استحقاق كامل قيمة فاتورة المشتريات رقم: '.$purchase->id,
                    'date' => $request->invoice_date,
                    'linked_id' => $purchase->id,
                    'type' => 'sales',
                    'settlement' => 0
                ]);

                //Insert into entries
                $details = [
                    'operation_id' => $operation->id,
                    'debit' => $purchase->total,
                    'account_tree_id' => 35,
                    'branch_id' => $purchase->branch_id,
                    'notes' => 'استحقاق كامل قيمة فاتورة المشتريات رقم: '.$purchase->id
                ];
                Entry::create($details);
                //تسجيل الضرائب في حالة وجودها
                if (($purchase->taxes + $purchase->lines_taxes) > 0) {

                    //Insert into entries
                    $details = [
                        'operation_id' => $operation->id,
                        'debit' => ($purchase->taxes + $purchase->lines_taxes),
                        'account_tree_id' => 95,
                        'branch_id' => $purchase->branch_id,
                        'notes' => 'ضرائب فاتورة المشتريات رقم: '.$purchase->id
                    ];
                    Entry::create($details);

                }

                $details = [
                    'operation_id' => $operation->id,
                    'credit' => $purchase->total + ($purchase->taxes + $purchase->lines_taxes),
                    'account_tree_id' => $purchase->supplier->account()->id,
                    'branch_id' => $purchase->branch_id,
                    'notes' => 'استحقاق كامل قيمة فاتورة المشتريات رقم: '.$purchase->id
                ];
                Entry::create($details);


                /**
                 * تسجيل الخصم الخاص بعملية البيع
                 */
                if (($purchase->voucherDiscount + $purchase->linesDiscount) > 0) {
                    //Insert into entries
                    $details = [
                        'operation_id' => $operation->id,
                        'debit' => ($purchase->voucherDiscount+$purchase->linesDiscount),
                        'account_tree_id' => $purchase->supplier->account()->id,
                        'branch_id' => $purchase->branch_id,
                        'notes' => 'الخصم المكتسب في فاتورة المشتريات رقم: '.$purchase->id
                    ];
                    Entry::create($details);

                    $details = [
                        'operation_id' => $operation->id,
                        'credit' => ($purchase->voucherDiscount+$purchase->linesDiscount),
                        'account_tree_id' => 76,
                        'branch_id' => $purchase->branch_id,
                        'notes' => 'الخصم المكتسب في فاتورة المشتريات رقم: '.$purchase->id
                    ];
                    Entry::create($details);
                }





                if ($request->paid != '' && $request->paid > 0) {
                    if ($request->paymentMethod != 'partener') {
                        $safe = SafesBanks::find($request->safeID);
                        if ($safe->account == '') {
                            return redirect()->route('admin.purchases.index')->with([
                                'failed'  => 'يوجد مشكلة في حساب: ('.$safe->name.') خاصة بإستقبال مدفوعات ولكن تم تسجيل الفاتورة بنجاح يرجى التواصل مع الدعم الفني',
                            ]);
                        }
                    }


                    $paymentData = [
                        'PaymentDate' => $purchase->invoice_date,
                        'PurchaseID'  => $purchase->id,
                        'SupplierID'  => $purchase->supplier_id,
                        'EmployeeID'  => $purchase->EmployeeID,
                        'amount'      => $request->paid,
                        'type'        => 'inAdvance',
                        'paymentMethod' => $request->paymentMethod,
                        'transaction_id' => $request->transaction_id,
                        'safeID' => $request->safeID
                    ];
                    PurchasePayments::create($paymentData);
                }

                if ($request->Attachments != '') {
                    $Files = [];
                    if ($request->hasFile('Attachments')) {
                        foreach ($request->Attachments as $file) {
                            $Files[] = upload_image_without_resize('purchases/'.$purchase->id , $file );
                        }
                        $purchase['Attachments'] = base64_encode(serialize($Files));
                        $purchase->update();
                    }
                }
            }

        // } catch (\PDOException $e) {

        //     // something went wrong with the database
        //     DB::rollBack();
        //     return redirect()->back()->withInput()->with(['faild'=>'لم تتم العملية بنجاح في قاعدة البيانات يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
        // } catch (\Exception $e) {

        //     // something went wrong
        //     DB::rollBack();
        //     throw $e;

        //     return redirect()->back()->withInput()->with(['faild'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
        // }

        return redirect()->route('admin.purchases.index')->with([
            'success'=>'تم إضافة فاتورة شراء',
            'title' => 'إدارة المشتريات ومردوداتها',
            'active' => 'Purchases',
        ]);
    }

    public function destroy($id)
    {
        $purchase = Purchase::findOrfail($id);
        //update products available column
        foreach($purchase->purchaseProducts as $purchaseProduct){
            $product = Product::where('id',$purchaseProduct->product_id)->first();
            if ($product != '') {
                $product->update([
                    'available' => $product->available - $purchaseProduct->Amount,
                    'stock' => $product->available - $purchaseProduct->Amount,
                ]);
            }
        }
        //delete purchase products
        $purchase->purchaseProducts->each->delete();
        //delete purchase payments
        $purchase->purchasePayments->each->delete();

        //delete purchase
        if($purchase->delete()){
            delete_folder('uploads/purchases/'.$id);
            return redirect()->route('admin.purchases.index')->with([
                'success'=>'تم حذف الفاتورة بنجاح ',
                'title' => 'إدارة المشتريات ومردوداتها',
                'active' => 'Purchases',
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

###############################################################

    public function ReturnIndex()
    {
        $purchases = Purchase::where('type', 'return');
        if (isset($_GET['supplier'])) {
            if ($_GET['supplier'] != '') {
                $purchases = $purchases->where('supplier_id',$_GET['supplier']);
            }
        }
        if (isset($_GET['supplier'])) {
            if ($_GET['supplier'] != '') {
                $purchases = $purchases->where('supplier_id',$_GET['supplier']);
            }
        }
        if (isset($_GET['id'])) {
            if ($_GET['id'] != '') {
                $purchases = $purchases->where('id',$_GET['id']);
            }
        }
        if (isset($_GET['fromDate'])) {
            if ($_GET['fromDate'] != '') {
                $purchases = $purchases->whereDate('created_at','>=',$_GET['fromDate']);
            }
        }
        if (isset($_GET['toDate'])) {
            if ($_GET['toDate'] != '') {
                $purchases = $purchases->whereDate('created_at','<=',$_GET['toDate']);
            }
        }
        if (isset($_GET['dress_code'])) {
            if ($_GET['dress_code'] != '') {
                $product = Product::where('code',$_GET['dress_code'])->first();
                if ($product != '') {
                    $product_purchases = $product->purchases()->where('type','return')->get();
                    $ids = [];
                    foreach ($product_purchases as $key => $value) {
                        $ids[] = $value->id;
                    }
                    $purchases = $purchases->whereIn('id',$ids);
                }
            }
        }
        $purchases = $purchases->orderBy('id','desc')->paginate(25);
        return view('AdminPanel.purchases.return.index', [
            'title' => 'إدارة المشتريات ومردوداتها',
            'active' => 'ReturnPurchases',
            'purchases' => $purchases,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'مرتجعات المشتريات',
                ]
            ],
        ]);
    }

    public function ReturnCreate($id)
    {
        $invoice = Purchase::find($id);
        return view('AdminPanel.purchases.return.create', [
            'title' => 'إدارة المشتريات ومردوداتها',
            'active' => 'ReturnPurchases',
            'invoice' => $invoice,
            'breadcrumbs' => [
                [
                    'url' => route('admin.purchases.index'),
                    'text' => 'مرتجعات المشتريات',
                ],
                [
                    'url' => '',
                    'text' => 'إضافة فاتورة مرتجع مشتريات',
                ]
            ],
        ]);
    }

    public function ReturnStore($id,Request $request){
        // return $request;
        $invoice = Purchase::find($id);
        //validation
        $rules = [
            'EmployeeID' => 'required',
            'note' => 'nullable',
        ];
        $error_messages =[
            'invoice_date.required' => 'برجاء ادخال تاريخ الفاتورة',
            'EmployeeID.required' => 'برجاء اختيار الموظف',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            return redirect()->back()->withInput()->withErrors($validator);
        }




        try {
            DB::beginTransaction();

            $total = $taxes = $lines_taxes = $totalAfterTaxes = $totalWithOutTax = 0;
            $discount = $linesDiscount = 0;
            $productIds = [];
            for ($i=0; $i <count($request['productId']) ; $i++) {
                if ($request['Amount'][$i] > 0) {
                    if (checkProductInBranch($request['productId'][$i],$request['branch_id']) < $request['Amount'][$i]) {
                        return redirect()->back()->with('faild', 'الكمية التي ترغب في ردها غير متوفرة في الفرع الذي قمت بإختياره');
                    }
                    $productIds[] = [
                        'product_amount' => $request['Amount'][$i],
                        'product_price' => $request['Price'][$i]
                    ];
                    $discount += $request['lineAllowdDiscountPrice'][$i];
                    $linesDiscount += $request['lineDiscountPrice'][$i];
                    $totalWithOutTax +=$request['lineTotalPrice'][$i];
                    $total +=$request['Price'][$i]*$request['Amount'][$i];
                    $lines_taxes += $request['lineTaxesAmount'][$i];
                }
            }
            $taxes += $request['voucherTax'];
            $totalAfterTaxes = $totalWithOutTax + $lines_taxes;
            // $discount += $request['voucherDiscount'];

            $data = [
                'type'         => $request->type,
                'invoice_date' => $request->invoice_date,
                'referenceID'  => $id,
                'note'         => $request->note,
                'total'        => $total,
                'EmployeeID'   => $request->EmployeeID,
                'supplier_id'  => $invoice->supplier_id,
                'branch_id'     => $request->branch_id,
                'paymentMethod' => $request->paymentMethod,
                'transaction_id' => $request->transaction_id,

                'taxes' => $taxes,
                'lines_taxes' => $lines_taxes,
                'totalAfterTaxes' => $totalAfterTaxes,
                'linesDiscount' => $linesDiscount,
                'voucherDiscount' => $discount,
            ];
            if (in_array($request->paymentMethod,['bank','wallet'])) {
                $paymentData['safeID'] = $request->safeID;
            }
            $purchase = Purchase::create($data);

            for ($i=0; $i <count($request['productId']) ; $i++) {
                if ($request['Amount'][$i] > 0) {
                    $product = Product::find($request['productId'][$i]);

                    $purchaseProduct = PurchaseProduct::create([
                        'purchase_id' => $purchase->id,
                        'product_id' => $product->id,
                        'Amount' => $request['Amount'][$i],
                        'Price' => $request['Price'][$i],
                        'lineTotalPrice' => $request['lineTotalPrice'][$i],
                        'lineDiscountPrice' => $request['lineDiscountPrice'][$i],
                        'lineDiscountPriceForUnit' => $request['lineDiscountPriceForUnit'][$i],
                        'lineNetPrice' => $request['lineNetPrice'][$i],
                        'lineAllowdDiscountPrice' => $request['lineAllowdDiscountPrice'][$i],
                        'lineAllowdDiscountForUnit' => $request['lineAllowdDiscountForUnit'][$i],
                        'lineTotalAfterAllDiscounts' => $request['lineTotalAfterAllDiscounts'][$i],
                        'lineTaxType' => $request['lineTaxType'][$i],
                        'lineTax' => isset($request['lineTax'][$i]) ? $request['lineTax'][$i] : 0,
                        'lineTaxesAmount' => $request['lineTaxesAmount'][$i],
                        'lineNetPriceWithTax' => $request['lineNetPriceWithTax'][$i],
                        'branch_id' => $purchase['branch_id'],
                    ]);

                    decreaseProductAmount($product->id,$purchase['branch_id'],$purchaseProduct->Amount);
                }
            }

            /**
             * رد الفاتورة لحساب المورد
             */
            //Insert into operations
            $operation = Operation::create([
                'comment' => 'تسجيل قيمة المردودات للمورد: '.$purchase->supplier->account()->account_name.' بفاتورة رقم: '.$purchase->id,
                'date' => $request->invoice_date,
                'linked_id' => $purchase->id,
                'type' => 'purchase_return',
                'settlement' => 0
            ]);
            //Insert into entries

            $details = [
                'operation_id' => $operation->id,
                'debit' => $purchase->totalAfterTaxes,
                'account_tree_id' => $purchase->supplier->account()->id,
                'branch_id' => $purchase->branch_id,
                'notes' => 'تسجيل قيمة المردودات للمورد: '.$purchase->supplier->account()->account_name.' بفاتورة رقم: '.$purchase->id,
            ];
            Entry::create($details);

            $details = [
                'operation_id' => $operation->id,
                'credit' => $purchase->total,
                'account_tree_id' => 35,
                'branch_id' => $purchase->branch_id,
                'notes' => 'تسجيل قيمة المردودات للمورد: '.$purchase->supplier->account()->account_name.' بفاتورة رقم: '.$purchase->id,
            ];
            Entry::create($details);
            //تسجيل الضرائب في حالة وجودها
            if (($purchase->totalAfterTaxes-$purchase->total) > 0) {

                //Insert into entries
                $details = [
                    'operation_id' => $operation->id,
                    'credit' => ($purchase->totalAfterTaxes-$purchase->total),
                    'account_tree_id' => 95,
                    'branch_id' => $purchase->branch_id,
                    'notes' => 'ضرائب فاتورة مردودات المشتريات رقم: '.$purchase->id
                ];
                Entry::create($details);

            }

            //تسجيل الخصومات في حالة وجودها
            if (($purchase->linesDiscount+$purchase->voucherDiscount) > 0) {

                //Insert into entries
                $details = [
                    'operation_id' => $operation->id,
                    'debit' => ($purchase->linesDiscount+$purchase->voucherDiscount),
                    'account_tree_id' => 76,
                    'branch_id' => $purchase->branch_id,
                    'notes' => 'تسجيل قيمة الخصم في المردودات للمورد: '.$purchase->supplier->account()->account_name.' بفاتورة رقم: '.$purchase->id,
                ];
                Entry::create($details);
                    $details = [
                    'operation_id' => $operation->id,
                    'credit' => ($purchase->linesDiscount+$purchase->voucherDiscount),
                    'account_tree_id' => $purchase->supplier->account()->id,
                    'branch_id' => $purchase->branch_id,
                    'notes' => 'تسجيل قيمة الخصم في المردودات للمورد: '.$purchase->supplier->account()->account_name.' بفاتورة رقم: '.$purchase->id,
                ];
                Entry::create($details);

            }

            if ($request->paid != '' && $request->paid > 0 && $request->SafeID != '') {
                $paymentData = [
                    'PaymentDate' => $purchase->invoice_date,
                    'PurchaseID'  => $purchase->id,
                    'SupplierID'  => $purchase->supplier_id,
                    'EmployeeID'  => $purchase->EmployeeID,
                    'amount'      => $request->paid,
                    'type'        => 'return',
                    'paymentMethod' => $request->paymentMethod,
                    'transaction_id' => $request->transaction_id
                ];
                if (in_array($request->paymentMethod,['bank','wallet'])) {
                    $paymentData['safeID'] = $request->safeID;
                }
                PurchasePayments::create($paymentData);
            }

            // Everything OK
            DB::commit();
        } catch (\PDOException $e) {
            Log::error('خطأ في تسجيل عملية إرجاع فاتورة المشتريات: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);

            // something went wrong with the database
            DB::rollBack();
            return redirect()->back()->withInput()->with(['faild'=>'لم تتم العملية بنجاح في قاعدة البيانات يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
        } catch (\Exception $e) {
            Log::error('خطأ في تسجيل عملية إرجاع فاتورة المشتريات: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);

            // something went wrong
            DB::rollBack();
            throw $e;

            return redirect()->back()->withInput()->with(['faild'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
        }

        return redirect()->route('admin.purchases.return.index')->with([
            'success'=>'تم إضافة فاتورة مرتجع مشتريات جديدة '
        ]);
    }

    public function ReturnDestroy($id)
    {
        $purchase = Purchase::findOrfail($id);
        //update products available column
        foreach($purchase->purchaseProducts as $purchaseProduct){
            $product = Product::where('id',$purchaseProduct->product_id)->first();
            if ($product != '') {
                $product->update([
                    'available' => $product->available + $purchaseProduct->Amount,
                    'stock' => $product->available + $purchaseProduct->Amount,
                ]);
            }
        }
        //delete purchase products
        $purchase->purchaseProducts->each->delete();

        //delete purchase
        if($purchase->delete()){
            return redirect()->route('admin.purchases.return.index')->with([
                'success'=>'تم حذف الفاتورة بنجاح ',
                'title' => 'إدارة المشتريات ومردوداتها',
                'active' => 'Products',
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

################################################################

    public function show($id)
    {
        $purchase = Purchase::findOrFail($id);
        if ($purchase->type == 'new') {
            return view('AdminPanel.purchases.show', [
                'title' => 'إدارة المشتريات ومردوداتها',
                'active' => 'Purchases',
                'purchase' => $purchase,
                'breadcrumbs' => [
                    [
                        'url' => route('admin.purchases.index'),
                        'text' => 'المشتريات',
                    ],
                    [
                        'url' => '',
                        'text' => 'عرض تفاصيل الفاتورة',
                    ]
                ],
            ]);
        }
        elseif($purchase->type == 'return'){
            return view('AdminPanel.purchases.show', [
                'title' => 'إدارة المشتريات ومردوداتها',
                'active' => 'ReturnPurchases',
                'purchase' => $purchase,
                'breadcrumbs' => [
                    [
                        'url' => url('/purchases/return'),
                        'text' => 'مرتجعات المشتريات',
                    ],
                    [
                        'url' => '',
                        'text' => 'عرض تفاصيل الفاتورة',
                    ]
                ],
            ]);
        }
    }

################################################################

    public function PaymentStore(Request $request){
        $safe = SafesBanks::find($request->safeID);
        //     if ($safe->account == '') {
        //         return redirect()->back()->with([
        //             'failed'  => 'يوجد مشكلة في حساب: ('.$safe->name.') خاصة بإستقبال مدفوعات يرجى التواصل مع الدعم الفني',
        //         ]);
        //     }

        $purchase = Purchase::findOrFail($request->PurchaseID);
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
            'paymentMethod' => $request->paymentMethod,
            'transaction_id' => $request->transaction_id,
            'branch_id' => $purchase->branch_id,
            'safeID' => $request->safeID
        ];
        $purchasePayment = PurchasePayments::create($data);

        return redirect()->back()->with([
            'success'  => 'تم إضافة دفعة جديدة من الفاتورة'
        ]);
    }

    public function purchasePaymentDestroy($id)
    {
        $purchasePayment = PurchasePayments::findOrfail($id);
        $purchasePayment->delete();
        return redirect()->back()->with([
            'success'=>'تم حذف الفاتورة الدفعة بنجاح ',
        ]);
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }
    public function deletePhoto($id,$photo,$X)
    {
        if (!userCan('purchases_delete_photo')) {
            return Response::json("false");
        }
        $purchse = Purchase::find($id);
        $Files = [];
        if ($purchse->Attachments != '') {
            $Files = unserialize(base64_decode($purchse->Attachments));
        }
        if (in_array($photo,$Files)) {
            delete_image('uploads/purchases/'.$id , $photo);
            if (($key = array_search($photo, $Files)) !== false) {
                unset($Files[$key]);
            }
            $purchse['Attachments'] = base64_encode(serialize($Files));
            $purchse->update();
            return Response::json('photo_'.$X);
        }
        return Response::json("false");
    }


    /**
     *
     * printing functions
     */
    public function print($id)
    {
        $purchase = Purchase::find($id);
        if ($purchase != '') {
            //print barcode invoice
            return view('AdminPanel.purchases.print', [
                'title' => 'طباعة الفاتورة',
                'purchase' => $purchase,
                'title' => 'إدارة المشتريات',
                'active' => 'purchases',
                'breadcrumbs' => [
                    [
                        'url' => '',
                        'text' => 'طباعة فاتورة المشتريات رقم: '.$id
                    ]
                ],
            ]);
        }
        return redirect('/home')->with(['falid'=>'يوجد خطأ في الفاتورة يرجى التواصل مع الدعم الفني']);
    }
}
