<?php

namespace App\Http\Controllers\admin\sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Clients;
use App\Models\InvoiceProduct;
use App\Models\InvoicePayments;
use App\Models\ProductAmounts;
use App\Models\Product;
use App\Models\User;
use App\Models\RentalDay;
use App\Models\SafesBanks;
use App\Models\Operation;
use App\Models\Entry;
use App\Models\AccountTree;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\InvoicesImport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InvoiceController extends Controller
{
    public function invoicesSearch()
    {
        $invoices = Invoice::orderBy('id','desc');
        if (isset($_GET['invoiceId'])) {
            if ($_GET['invoiceId'] != '') {
                $invoices = $invoices->where('id',$_GET['invoiceId']);
            }
        }
        if (isset($_GET['fromDate'])) {
            if ($_GET['fromDate'] != '') {
                $invoices = $invoices->whereDate('created_at','>=',$_GET['fromDate']);
            }
        }
        if (isset($_GET['toDate'])) {
            if ($_GET['toDate'] != '') {
                $invoices = $invoices->whereDate('created_at','<=',$_GET['toDate']);
            }
        }
        if (isset($_GET['productCode'])) {
            if ($_GET['productCode'] != '') {
                $product = Product::where('code',$_GET['productCode'])->first();
                if ($product != '') {
                    $productInvoices = $product->invoices;
                    $ids = [];
                    foreach ($productInvoices as $key => $value) {
                        $ids[] = $value->id;
                    }
                    $invoices = $invoices->whereIn('id',$ids);
                }
            }
        }
        if (isset($_GET['clientName'])) {
            if ($_GET['clientName'] != '') {
                $Client = Clients::where('name','LIKE', '%'. $_GET['clientName'] .'%')->first();
                if ($Client != '') {
                    $invoices = $invoices->where('ClientID',$Client->id);
                }
            }
        }
        if (isset($_GET['clientPhone'])) {
            if ($_GET['clientPhone'] != '') {
                $Client = Clients::where('cellphone', $_GET['clientPhone'])->orWhere('phone', $_GET['clientPhone'])->first();
                if ($Client != '') {
                    $invoices = $invoices->where('ClientID',$Client->id);
                }
            }
        }
        $invoices = $invoices->paginate(25);
        return view('AdminPanel.invoices.invoicesSearch', [
            'title' => 'إدارة المبيعات والمردودات',
            'active' => 'Invoices',
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'نتائج البحث'
                ],
            ],
            'invoices' => $invoices,
        ]);
    }

    public function unpaidInvoices()
    {
        $invoices = $invoices = Invoice::where('PaymentStatus', null)->paginate(25);
        return view('AdminPanel.invoices.invoicesSearch', [
            'title' => 'إدارة المبيعات والمردودات',
            'active' => 'Invoices',
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'فواتير تحت التحصيل'
                ],
            ],
            'invoices' => $invoices,
        ]);
    }


    //rental
    public function index()
    {
        $invoices = Invoice::orderBy('id','desc')->where(['Type'=>'rent', 'Status'=>'new']);
        if (!userCan('view_invoices') && userCan('invoices_view_branch')) {
            $invoices = $invoices->where('branch_id',auth()->user()->branch_id);
        }
        if (isset($_GET['id'])) {
            if ($_GET['id'] != '') {
                $invoices = $invoices->where('id',$_GET['id']);
            }
        }
        if (isset($_GET['fromDate'])) {
            if ($_GET['fromDate'] != '') {
                $invoices = $invoices->whereDate('created_at','>=',$_GET['fromDate']);
            }
        }
        if (isset($_GET['toDate'])) {
            if ($_GET['toDate'] != '') {
                $invoices = $invoices->whereDate('created_at','<=',$_GET['toDate']);
            }
        }
        if (isset($_GET['dress_code'])) {
            if ($_GET['dress_code'] != '') {
                $product = Product::where('code',$_GET['dress_code'])->first();
                if ($product != '') {
                    $productInvoices = $product->invoices;
                    $ids = [];
                    foreach ($productInvoices as $key => $value) {
                        $ids[] = $value->id;
                    }
                    $invoices = $invoices->whereIn('id',$ids);
                }
            }
        }
        $invoices = $invoices->paginate(25);
        return view('AdminPanel.invoices.rent.index', [
            'title' => 'إدارة المبيعات والمردودات',
            'active' => 'Invoices',
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'إدارة التأجير'
                ],
            ],
            'invoices' => $invoices,
        ]);
    }

    public function create()
    {
        return view('AdminPanel.invoices.rent.create', [
            'title' => 'إدارة المبيعات والمردودات',
            'active' => 'Invoices',
            'breadcrumbs' => [
                [
                    'url' => route('admin.invoices.index'),
                    'text' => 'إدارة التأجير'
                ],
                [
                    'url' => '',
                    'text' => 'إضافة فاتورة تأجير'
                ]
            ],
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'InvoiceDate' => 'required',
            'DeliverDate' => 'required',
            'WeddingDate' => 'required',
            'BackDate'    => 'required',
            'EmployeeID'  => 'required',
            // 'Total'      => 'required',
            'ClientID'    => 'required_without:clientName,clientPhone,AdditionalPhone,ClientAddress',
        ];
        $error_messages =[
            'InvoiceDate.required' => 'برجاء ادخال تاريخ الفاتورة',
            'DeliverDate.required' => 'برجاء ادخال ميعاد التسلم',
            'WeddingDate.required' => 'برجاء ادخال ميعاد الفرح',
            'EmployeeID.required' => 'برجاء اختيار الموظف',
            'Notes.required' => 'برجاء ادخال البيان ',
            'ClientID.required_without' => 'برجاء اختيار عميل أو إضافة عميل جديد',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            // return redirect()->back()->withErrors($validator);
            return redirect()->back()->withInput()->withErrors($validator);
        }




        try {
            DB::beginTransaction();
            if ($request->clientName != null && $request->clientPhone != null && $request->AdditionalPhone != null && $request->ClientAddress != null) {
                $client = Clients::create([
                    'name' => $request->clientName,
                    'phone' => $request->clientPhone,
                    'cellphone' => $request->AdditionalPhone,
                    'address' => $request->ClientAddress,
                    'referral' => $request->ClientRefferal,
                    'ClientMackup' => $request->ClientMackup,
                    'branch_id' => $request->branch_id,
                    'ClientPhotoGrapher' => $request->ClientPhotoGrapher,
                    'birth_date' => $request->birth_date,
                    'wedding_date' => $request->wedding_date,
                    'status'=>'current',
                    'UID' => auth()->user()->id
                ]);
            } else {
                $client = Clients::find($request->ClientID);
                $client->update(['status'=>'current']);
            }
            //sum the totals
            $total = $taxes = $lines_taxes = $totalAfterTaxes = $totalWithOutTax = 0;
            $discount = $linesDiscount = 0;
            $productIds = [];
            for ($i=0; $i <count($request['product']) ; $i++) {
                if ($request['Amount'][$i] > 0) {
                    if (checkProductInBranch($request['product'][$i],$request['branch_id']) < $request['Amount'][$i]) {
                        return redirect()->back()->withInput()->with('faild', 'الكمية التي ترغب في بيعها غير متوفرة في الفرع الذي قمت بإختياره');
                    }
                    $productIds[] = [
                        'product_amount' => $request['Amount'][$i],
                        'product_price' => $request['Price'][$i]
                    ];
                    $discount += $request['lineDiscountPrice'][$i];
                    $linesDiscount += $request['lineDiscountPrice'][$i];
                    $total +=$request['Price'][$i]*$request['Amount'][$i];
                    $totalWithOutTax +=($request['Price'][$i]*$request['Amount'][$i]) - $request['lineDiscountPrice'][$i];
                    $lines_taxes += isset($request['lineTaxesAmount'][$i]) ? $request['lineTaxesAmount'][$i] : 0;
                }
            }
            $taxes += $request['voucherTax'] > 0 ? (($request['voucherTax']/100) * ($totalWithOutTax-$request['voucherDiscount'])) : 0;
            $totalAfterTaxes = $totalWithOutTax - $request['voucherDiscount'] + $lines_taxes + $taxes;
            $discount += $request['voucherDiscount'];


            $invoice = Invoice::create([
                'Type'              => $request->Type,
                'Status'            => $request->Status,
                'InvoiceDate'       => $request->InvoiceDate,
                'DeliverDate'       => $request->DeliverDate,
                'WeddingDate'       => $request->WeddingDate,
                'BackDate'          => $request->BackDate,
                'productType'       => $request->productType,
                'Notes'             => $request->Notes,
                'Total'             => $total,
                'ClientID'          => $client->id,
                'SleeveLength'      => $request->SleeveLength,
                'AlZand'            => $request->AlZand,
                'ShoulderWidth'     => $request->ShoulderWidth,
                'Chest'             => $request->Chest,
                'Bracelets'         => $request->Bracelets,
                'Central'           => $request->Central,
                'ChestLength'       => $request->ChestLength,
                'Corsage'           => $request->Corsage,
                'TotalLength'       => $request->TotalLength,
                'Back'              => $request->Back,
                'DressSize'         => $request->DressSize,
                'cate'              => $_GET['cate'],
                'branch_id'         => $request->branch_id,
                'Discount'          => $discount,
                'insurance_amount'  => $request->insurance_amount,

                'voucherDiscount'   => $request->voucherDiscount,
                'linesDiscount'     => $linesDiscount,
                'voucherTax'        => $taxes,
                'lines_taxes'       => $lines_taxes,
                'totalAfterTaxes'   => $totalAfterTaxes

            ]);

            foreach($request->EmployeeID as $EmployeeID){
                $thisEmployee = User::find($EmployeeID);
                // if ($thisEmployee->currentCommition($total)['ammount'] > 0) {
                    $invoice->salesMan()->attach($EmployeeID, [
                        'commission_rate' => $thisEmployee->currentCommition($total)['rate'],
                        'commission_ammount' => $thisEmployee->currentCommition($total)['ammount'],
                        'type' => 'rent'
                    ]);
                // }
            }

            $total_cost =0;
            for ($i=0; $i <count($request['product']) ; $i++) {
                $theProduct = Product::find($request['product'][$i]);
                // if ($theProduct->hand_made == 1) {
                //     $productC_cost = $theProduct->purchaseItem != '' ? ($theProduct->purchaseItem->Price * $request['Amount'][$i]) / 10 : ($theProduct->WholeSale * $request['Amount'][$i]) / 10;
                // } else {
                //     $productC_cost = $theProduct->purchaseItem != '' ? ($theProduct->purchaseItem->Price * $request['Amount'][$i]) / 4 : ($theProduct->WholeSale * $request['Amount'][$i]) / 4;
                // }

                // if ($productC_cost > $theProduct->saleRentCost()) {
                    $productC_cost = $theProduct->saleRentCost();
                // }

                $invoiceProduct = InvoiceProduct::create([
                    'product_cate_id' =>$theProduct->category_id,
                    'invoice_type' =>$invoice->Type,
                    'InvoiceID' => $invoice->id,
                    'ProductID' => $request['product'][$i],
                    'price' =>$request['Price'][$i],
                    'amount' => $request['Amount'][$i],
                    'rent_cost' => round($productC_cost,2),
                    'total' =>$request['Price'][$i]*$request['Amount'][$i],

                    'lineDiscountPrice' => $request['lineDiscountPrice'][$i],
                    'lineTotalPrice' => $request['lineTotalPrice'][$i],
                    'lineNetPrice' => $request['lineNetPrice'][$i],
                    'lineTaxType' => $request['lineTaxType'][$i],
                    'lineTax' => isset($request['lineTax'][$i]) ? $request['lineTax'][$i] : 0,
                    'lineNetPriceWithTax' => $request['lineNetPriceWithTax'][$i],
                    'lineDiscountPriceForUnit' => $request['lineDiscountPriceForUnit'][$i],
                    'lineAllowdDiscountPrice' => $request['lineAllowdDiscountPrice'][$i],
                    'lineAllowdDiscountForUnit' => $request['lineAllowdDiscountForUnit'][$i],
                    'lineTotalAfterAllDiscounts' => $request['lineTotalAfterAllDiscounts'][$i],
                    'lineTaxesAmount' => $request['lineTaxesAmount'][$i],
                    'branch_id' => $invoice['branch_id'],

                ]);
                $amount_available = $theProduct->amounts()->where('branch_id',$request->branch_id)->first();
                if ($amount_available != '') {
                    $amount_available->update([
                        // 'amount' => $amount_available->amount - $request['Amount'][$i],
                        'rents' => $amount_available->rents + $request['Amount'][$i],
                    ]);
                } else {
                    DB::rollBack();
                    return redirect()->back()->with('faild','أحد المنتجات لا يتوافر منها أي كمية في المخزن المختار');
                }
                $product = Product::where('id',$invoiceProduct->ProductID)->first();
                $rentalDay = RentalDay::create([
                    'InvoiceID' => $invoice->id,
                    'ProductID' => $request['product'][$i],
                    'ClientID' => $invoice->ClientID,
                    'DeliverDate' => $invoice->DeliverDate,
                    'BackDate' => $invoice->BackDate,
                ]);

                $total_cost += $productC_cost;
            }
            /**
             * تسجيل استحقاق عملية التأجير
             */
            //Insert into operations
            $operation = Operation::create([
                'comment' => 'استحقاق كامل قيمة فاتورة التأجير رقم: '.$invoice->id.' على العميل: '.$client->Name,
                'date' => $request->InvoiceDate,
                'linked_id' => $invoice->id,
                'type' => 'rent',
                'settlement' => 0
            ]);

            //Insert into entries
            $details = [
                'operation_id' => $operation->id,
                'debit' => $invoice->Total + $invoice->voucherTax + $invoice->lines_taxes,
                'account_tree_id' => 25,
                'branch_id' => $invoice->branch_id,
                'notes' => 'استحقاق كامل قيمة فاتورة التأجير رقم: '.$invoice->id.' على العميل: '.$client->Name
            ];
            Entry::create($details);

            $details = [
                'operation_id' => $operation->id,
                'credit' => $invoice->Total,
                'account_tree_id' => 319,
                'branch_id' => $invoice->branch_id,
                'notes' => 'استحقاق كامل قيمة فاتورة التأجير رقم: '.$invoice->id.' على العميل: '.$client->Name
            ];
            Entry::create($details);


            /**
             * تسجيل ضريبة عملية الإيجار
             */
            if (($invoice->voucherTax+$invoice->lines_taxes) > 0) {
                $details = [
                    'operation_id' => $operation->id,
                    'credit' => ($invoice->voucherTax+$invoice->lines_taxes),
                    'account_tree_id' => 97,
                    'branch_id' => $invoice->branch_id,
                    'notes' => 'تسجيل ضريبة فاتورة الإيجار رقم: '.$invoice->id
                ];
                Entry::create($details);
            }


            /**
             * تسجيل الخصم الخاص بعملية البيع
             */
            if (($invoice->voucherDiscount+$invoice->linesDiscount) > 0) {
                //Insert into entries
                $details = [
                    'operation_id' => $operation->id,
                    'debit' => ($invoice->voucherDiscount+$invoice->linesDiscount),
                    'account_tree_id' => 1784,
                    'branch_id' => $invoice->branch_id,
                    'notes' => 'الخصم المسموح به في فاتورة التأجير رقم: '.$invoice->id.' على العميل: '.$client->Name
                ];
                Entry::create($details);

                $details = [
                    'operation_id' => $operation->id,
                    'credit' => ($invoice->voucherDiscount+$invoice->linesDiscount),
                    'account_tree_id' => 25,
                    'branch_id' => $invoice->branch_id,
                    'notes' => 'الخصم المسموح به في فاتورة التأجير رقم: '.$invoice->id.' على العميل: '.$client->Name
                ];
                Entry::create($details);


            }



            /**
             * تسجيل تكلفة عملية التأجير
             */
            if ($total_cost > 0) {
                //Insert into operations
                $operation = Operation::create([
                    'comment' => 'تسجيل تكلفة فاتورة التأجير رقم: '.$invoice->id,
                    'date' => $request->InvoiceDate,
                    'linked_id' => $invoice->id,
                    'type' => 'rent_cost',
                    'settlement' => 0
                ]);

                //Insert into entries
                $details = [
                    'operation_id' => $operation->id,
                    'debit' => $total_cost,
                    'account_tree_id' => 75,
                    'branch_id' => $invoice->branch_id,
                    'notes' => 'تسجيل تكلفة فاتورة التأجير رقم: '.$invoice->id
                ];
                Entry::create($details);
                $details = [
                    'operation_id' => $operation->id,
                    'credit' => $total_cost,
                    'account_tree_id' => 35,
                    'branch_id' => $invoice->branch_id,
                    'notes' => 'تسجيل تكلفة فاتورة التأجير رقم: '.$invoice->id
                ];
                Entry::create($details);

            }
            // Everything OK
            DB::commit();

        } catch (\PDOException $e) {
            Log::error('خطأ في تسجيل عملية التأجير: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);

            // something went wrong with the database
            DB::rollBack();
            // return $e;
            return redirect()->back()->withInput()->with(['faild'=>'لم تتم العملية بنجاح في قاعدة البيانات يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
        } catch (\Exception $e) {
            Log::error('خطأ في تسجيل عملية التأجير: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);

            // something went wrong
            DB::rollBack();
            // throw $e;

            return redirect()->back()->withInput()->with(['faild'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
        }

        return redirect()->route('admin.index')->with([
            'success'=>'تم إضافة فاتورة إيجار جديدة '
        ]);
    }

    public function edit($id)
    {
        $invoice = Invoice::findOrfail($id);
        return view('AdminPanel.invoices.rent.edit')->with([
            'title' => 'البيانات',
            'invoice' => $invoice,
            'title' => 'إدارة المبيعات والمردودات',
            'active' => 'Invoices',
            'breadcrumbs' => [
                [
                    'url' => route('admin.invoices.index'),
                    'text' => 'إدارة التأجير'
                ],
                [
                    'url' => url('/invoices/show/'.$id),
                    'text' => 'فاتورة رقم: '.$id
                ],
                [
                    'url' => '',
                    'text' => 'تعديل فاتورة تأجير'
                ]
            ],
        ]);
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'DeliverDate' => 'required',
            'WeddingDate' => 'required',
            'BackDate'    => 'required',
        ];
        $error_messages =[
            'DeliverDate.required' => 'برجاء ادخال ميعاد التسلم',
            'WeddingDate.required' => 'برجاء ادخال ميعاد الفرح',
            'BackDate.required'    => 'برجاء اختيار ميعاد الأسترجاع',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            return redirect()->back()->withErrors($validator);
            // return redirect()->back()->withInput()->withErrors($validator);
        }

        //sum the totals
        $total = $taxes = $lines_taxes = $totalAfterTaxes = $totalWithOutTax = 0;
        $discount = $linesDiscount = 0;
        $productIds = [];
        for ($i=0; $i <count($request['product']) ; $i++) {
            if ($request['Amount'][$i] > 0) {
                if (checkProductInBranch($request['product'][$i],$request['branch_id']) < $request['Amount'][$i]) {
                    return redirect()->back()->with('faild', 'الكمية التي ترغب في بيعها غير متوفرة في الفرع الذي قمت بإختياره');
                }
                $productIds[] = [
                    'product_amount' => $request['Amount'][$i],
                    'product_price' => $request['Price'][$i]
                ];
                $discount += $request['lineDiscountPrice'][$i];
                $linesDiscount += $request['lineDiscountPrice'][$i];
                $total +=$request['Price'][$i]*$request['Amount'][$i];
                $totalWithOutTax +=($request['Price'][$i]*$request['Amount'][$i]) - $request['lineDiscountPrice'][$i];
                $lines_taxes += isset($request['lineTaxesAmount'][$i]) ? $request['lineTaxesAmount'][$i] : 0;
            }
        }
        $taxes += $request['voucherTax'] > 0 ? (($request['voucherTax']/100) * ($totalWithOutTax-$request['voucherDiscount'])) : 0;
        $totalAfterTaxes = $totalWithOutTax - $request['voucherDiscount'] + $lines_taxes + $taxes;
        $discount += $request['voucherDiscount'];


        $invoice = Invoice::with(['invoiceProducts', 'accountOperations.entries'])->findOrFail($id);

        //Invoice Log
        checkForInvoiceUpdatedData($_POST,$invoice);

        $details = [
            'DeliverDate'       => $request->DeliverDate,
            'WeddingDate'       => $request->WeddingDate,
            'BackDate'          => $request->BackDate,
            'Notes'             => $request->Notes,
            'Total'             => $total,
            'SleeveLength'      => $request->SleeveLength,
            'AlZand'            => $request->AlZand,
            'ShoulderWidth'     => $request->ShoulderWidth,
            'Chest'             => $request->Chest,
            'Bracelets'         => $request->Bracelets,
            'Central'           => $request->Central,
            'ChestLength'       => $request->ChestLength,
            'Corsage'           => $request->Corsage,
            'TotalLength'       => $request->TotalLength,
            'Back'              => $request->Back,
            'DressSize'         => $request->DressSize,
            'insurance_amount'  => $request->insurance_amount,

            'voucherDiscount'   => $request->voucherDiscount,
            'linesDiscount'     => $linesDiscount,
            'voucherTax'        => $taxes,
            'lines_taxes'       => $lines_taxes,
            'totalAfterTaxes'   => $totalAfterTaxes
        ];
        if ($request->Discount != '' && $request->Discount <= $total) {
            $details['Discount'] = $request->Discount;
        }
        $invoice->update($details);


        // Get existing product IDs from the invoice
        $existingProductIds = $invoice->invoiceProducts->pluck('ProductID')->toArray();

        // Get submitted product IDs from the request
        $newProductIds = $request['product'];
        // Check if there are new product IDs not already in the invoice
        $newProducts = array_diff($newProductIds, $existingProductIds);
        //this incoive products check if ther is new ones
        if (!empty($newProducts)) {

            DB::beginTransaction();

            try {
                // Step 1: Delete old data
                if ($invoice->invoiceProducts) {
                    foreach ($invoice->invoiceProducts as $invoiceProduct) {
                        $invoiceProduct->delete();
                    }

                    RentalDay::where('InvoiceID', $invoice->id)->delete();
                }

                $total_cost = 0;

                // Step 2: Process new products
                for ($i = 0; $i < count($request['product']); $i++) {
                    $theProduct = Product::find($request['product'][$i]);

                    // Use saleRentCost directly
                    $productC_cost = $theProduct->saleRentCost();

                    $invoiceProduct = InvoiceProduct::create([
                        'product_cate_id' => $theProduct->category_id,
                        'invoice_type' => $invoice->Type,
                        'InvoiceID' => $invoice->id,
                        'ProductID' => $request['product'][$i],
                        'price' => $request['Price'][$i],
                        'amount' => $request['Amount'][$i],
                        'rent_cost' => round($productC_cost, 2),
                        'total' => $request['Price'][$i] * $request['Amount'][$i],

                        // Line item fields
                        'lineDiscountPrice' => $request['lineDiscountPrice'][$i],
                        'lineTotalPrice' => $request['lineTotalPrice'][$i],
                        'lineNetPrice' => $request['lineNetPrice'][$i],
                        'lineTaxType' => $request['lineTaxType'][$i],
                        'lineTax' => $request['lineTax'][$i] ?? 0,
                        'lineNetPriceWithTax' => $request['lineNetPriceWithTax'][$i],
                        'lineDiscountPriceForUnit' => $request['lineDiscountPriceForUnit'][$i],
                        'lineAllowdDiscountPrice' => $request['lineAllowdDiscountPrice'][$i],
                        'lineAllowdDiscountForUnit' => $request['lineAllowdDiscountForUnit'][$i],
                        'lineTotalAfterAllDiscounts' => $request['lineTotalAfterAllDiscounts'][$i],
                        'lineTaxesAmount' => $request['lineTaxesAmount'][$i],
                        'branch_id' => $invoice->branch_id,
                    ]);

                    // Update product stock
                    $amount_available = $theProduct->amounts()->where('branch_id', $request->branch_id)->first();
                    if ($amount_available) {
                        $amount_available->update([
                            'rents' => $amount_available->rents + $request['Amount'][$i],
                        ]);
                    } else {
                        DB::rollBack();
                        return redirect()->back()->with('faild', 'أحد المنتجات لا يتوافر منها أي كمية في المخزن المختار');
                    }

                    // Create RentalDay record
                    RentalDay::create([
                        'InvoiceID' => $invoice->id,
                        'ProductID' => $request['product'][$i],
                        'ClientID' => $invoice->ClientID,
                        'DeliverDate' => $invoice->DeliverDate,
                        'BackDate' => $invoice->BackDate,
                    ]);

                    $total_cost += $productC_cost;
                }

                // Filter entries from accountOperations where account_tree_id is in [25, 319, 318]
                $entries = $invoice->accountOperations
                    ->flatMap(function ($operation) {
                        return $operation->entries;
                    })
                    ->whereIn('account_tree_id', [25, 319, 318]);

                $entries->transform(function ($entry) use ($totalAfterTaxes) {
                    if (!is_null($entry->debit)) {
                        $entry->debit = $totalAfterTaxes;
                    }
                    if (!is_null($entry->credit)) {
                        $entry->credit = $totalAfterTaxes;
                    }
                    $entry->save(); // Save the changes to the database
                    return $entry;
                });

                DB::commit();
                return redirect()->back()->with('success', 'تم تحديث الفاتورة والمنتجات بنجاح');

            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->back()->with('faild', 'حدث خطأ أثناء التحديث: ' . $e->getMessage());
            }

        }
        // redirect to show page that has print button
        // I can redirect wanted page according to $invoice->Status
        if ($invoice) {

            return redirect()->route('admin.invoices.index')->with([
                'success'=>'تم تعديل فاتورة إيجار بنجاح ',
                'title' => 'إدارة المبيعات والمردودات',
                'active' => 'Invoices',
            ]);
        }
        return redirect()->back()->with(['faild'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

    public function destroy($id)
    {
        $invoice = Invoice::findOrfail($id);
        if ($invoice){
            for ($i=0; $i <count($invoice->invoiceProducts) ; $i++) {
                if ($invoice->invoiceProducts) {
                    foreach ($invoice->invoiceProducts as $invoiceProduct){
                        $rentalDays = RentalDay::where('InvoiceID', $invoice->id)->get();
                        foreach($rentalDays as $rentalDay){
                            $rentalDay->delete();
                        }
                        $invoiceProduct->delete();
                        increaseProductAmount($invoiceProduct->ProductID,$invoice['branch_id'],$invoiceProduct->amount);
                    }
                }
            }
            $invoice->delete();
            return redirect()->back()->with([
                'success'=>'تم حذف الفاتورة بنجاح ',
            ]);
        }
        return redirect()->back()->with(['faild'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

#######################################################
    //sales
    public function SaleIndex()
    {
        $invoices = Invoice::orderBy('id','desc')->where(['Type'=>'sale', 'Status'=>'new']);
        if (!userCan('view_invoices') && userCan('invoices_view_branch')) {
            $invoices = $invoices->where('branch_id',auth()->user()->branch_id);
        }
        if (isset($_GET['id'])) {
            if ($_GET['id'] != '') {
                $invoices = $invoices->where('id',$_GET['id']);
            }
        }
        if (isset($_GET['fromDate'])) {
            if ($_GET['fromDate'] != '') {
                $invoices = $invoices->whereDate('created_at','>=',$_GET['fromDate']);
            }
        }
        if (isset($_GET['toDate'])) {
            if ($_GET['toDate'] != '') {
                $invoices = $invoices->whereDate('created_at','<=',$_GET['toDate']);
            }
        }
        if (isset($_GET['dress_code'])) {
            if ($_GET['dress_code'] != '') {
                $product = Product::where('code',$_GET['dress_code'])->first();
                if ($product != '') {
                    $productInvoices = $product->invoices;
                    $ids = [];
                    foreach ($productInvoices as $key => $value) {
                        $ids[] = $value->id;
                    }
                    $invoices = $invoices->whereIn('id',$ids);
                }
            }
        }
        $invoices = $invoices->paginate(25);
        return view('AdminPanel.invoices.sale.index', [
            'title' => 'إدارة المبيعات والمردودات',
            'active' => 'SaleInvoices',
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'إدارة المبيعات'
                ]
            ],
            'invoices' => $invoices,
        ]);
    }

    public function SaleCreate()
    {
        if (isset($_GET['barcode'])) {
            if ($_GET['barcode'] == 'yes') {
                return view('AdminPanel.invoices.barcodeSales.create', [
                    'title' => 'إدارة المبيعات',
                    'active' => 'SaleInvoices',
                    'breadcrumbs' => [
                        [
                            'url' => route('admin.invoices.index.sale').'?type=barcode',
                            'text' => 'إدارة المبيعات'
                        ],
                        [
                            'url' => '',
                            'text' => 'إضافة فاتورة بيع جديدة'
                        ]
                    ],
                ]);
            }
        }
        return view('AdminPanel.invoices.sale.create', [
            'title' => 'إدارة المبيعات',
            'active' => 'SaleInvoices',
            'breadcrumbs' => [
                [
                    'url' => route('admin.invoices.index.sale'),
                    'text' => 'إدارة المبيعات'
                ],
                [
                    'url' => '',
                    'text' => 'إضافة فاتورة بيع جديدة'
                ]
            ],
        ]);
    }


    public function SaleStore(Request $request)
    {
        $total = 0;
        for ($i=0; $i <count($request['product']) ; $i++) {
            // if (checkProductAvilabilty($request['product'][$i]) == 0) {
            //     return redirect()->back()->withInput()->with([
            //         'faild'=>'تم إضافة فاتورة إيجار جديدة ',
            //     ]);
            // }
            $total +=($request['Price'][$i] * $request['Amount'][$i]) ;
        }
        if ($request['productType'] == 'barcode') {
            $rules = [
                'InvoiceDate' => 'required',
                'EmployeeID' => 'required',
                'ClientID'   => 'required_without:clientName,clientPhone,AdditionalPhone,ClientAddress',
            ];
        } else {
            $rules = [
                'InvoiceDate' => 'required',
                'DeliverDate' => 'required',
                'WeddingDate' => 'required',
                'EmployeeID' => 'required',
                'ClientID'   => 'required_without:clientName,clientPhone,AdditionalPhone,ClientAddress',
            ];
        }
        $error_messages =[
            'InvoiceDate.required' => 'برجاء ادخال تاريخ الفاتورة',
            'DeliverDate.required' => 'برجاء ادخال ميعاد التسلم',
            'WeddingDate.required' => 'برجاء ادخال ميعاد الفرح',
            'EmployeeID.required' => 'برجاء اختيار الموظف',
            'Notes.required' => 'برجاء ادخال البيان ',
            'ClientID.required_without' => 'برجاء اختيار عميل أو إضافة عميل جديد',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            // return redirect()->back()->withErrors($validator);
            return redirect()->back()->withInput()->withErrors($validator);
        }


        try {
            DB::beginTransaction();
            if ($request->clientName != null && $request->clientPhone != null && $request->AdditionalPhone != null && $request->ClientAddress != null) {
                $client = Clients::create([
                    'name' => $request->clientName,
                    'phone' => $request->clientPhone,
                    'cellphone' => $request->AdditionalPhone,
                    'address' => $request->ClientAddress,
                    'referral' => $request->ClientRefferal,
                    'ClientMackup' => $request->ClientMackup,
                    'branch_id' => $request->branch_id,
                    'ClientPhotoGrapher' => $request->ClientPhotoGrapher,
                    'birth_date' => $request->birth_date,
                    'wedding_date' => $request->wedding_date,
                    'status'=>'current',
                    'UID' => auth()->user()->id
                ]);
            } else {
                $client = Clients::find($request->ClientID);
                $client->update(['status'=>'current']);
            }

            //sum the totals
            $total = $taxes = $lines_taxes = $totalAfterTaxes = $totalWithOutTax = 0;
            $discount = $linesDiscount = 0;
            $productIds = [];
            for ($i=0; $i <count($request['product']) ; $i++) {
                if ($request['Amount'][$i] > 0) {
                    if (checkProductInBranch($request['product'][$i],$request['branch_id']) < $request['Amount'][$i]) {
                        return redirect()->back()->with('faild', 'الكمية التي ترغب في بيعها غير متوفرة في الفرع الذي قمت بإختياره');
                    }
                    $productIds[] = [
                        'product_amount' => $request['Amount'][$i],
                        'product_price' => $request['Price'][$i]
                    ];
                    $discount += $request['lineDiscountPrice'][$i];
                    $linesDiscount += $request['lineDiscountPrice'][$i];
                    $total +=$request['Price'][$i]*$request['Amount'][$i];
                    $totalWithOutTax +=($request['Price'][$i]*$request['Amount'][$i]) - $request['lineDiscountPrice'][$i];
                    $lines_taxes += isset($request['lineTaxesAmount'][$i]) ? $request['lineTaxesAmount'][$i] : 0;
                }
            }
            $taxes += $request['voucherTax'] > 0 ? (($request['voucherTax']/100) * ($totalWithOutTax-$request['voucherDiscount'])) : 0;
            $totalAfterTaxes = $totalWithOutTax - $request['voucherDiscount'] + $lines_taxes + $taxes;
            $discount += $request['voucherDiscount'];

            //insert into invoice
            $invoice = Invoice::create([
                'Type'         => $request->Type,
                'Status'       => $request->Status,
                'InvoiceDate'  => $request->InvoiceDate,
                'DeliverDate'  => $request->DeliverDate,
                'productType'  => $request->productType,
                'WeddingDate'  => $request->WeddingDate,
                'BackDate'     => $request->BackDate,
                'Notes'        => $request->Notes,
                'Total'        => $total,
                'ClientID'     => $client->id,
                'SleeveLength' => $request->SleeveLength,
                'AlZand'       => $request->AlZand,
                'ShoulderWidth'=> $request->ShoulderWidth,
                'Chest'        => $request->Chest,
                'Bracelets'    => $request->Bracelets,
                'Central'      => $request->Central,
                'ChestLength'  => $request->ChestLength,
                'Corsage'      => $request->Corsage,
                'TotalLength'  => $request->TotalLength,
                'Back'         => $request->Back,
                'DressSize'    => $request->DressSize,
                'cate'         => isset($_GET['cate']) ? $_GET['cate'] : 0,
                'branch_id'    => $request->branch_id,
                'Discount'    => $discount,

                'voucherDiscount' => $request->voucherDiscount,
                'linesDiscount' => $linesDiscount,
                'voucherTax' => $taxes,
                'lines_taxes' => $lines_taxes,
                'totalAfterTaxes' => $totalAfterTaxes
            ]);

            foreach($request->EmployeeID as $EmployeeID){
                $thisEmployee = User::find($EmployeeID);
                // if ($thisEmployee->currentCommition($total)['ammount'] > 0) {
                    $invoice->salesMan()->attach($EmployeeID, [
                        'commission_rate' => $thisEmployee->currentCommition($total)['rate'],
                        'commission_ammount' => $thisEmployee->currentCommition($total)['ammount'],
                        'type' => 'sale'
                    ]);
                // }
            }

            $total_cost =0;
            for ($i=0; $i <count($request['product']) ; $i++) {
                $theProduct = Product::find($request['product'][$i]);
                $single_cost = $theProduct->purchaseItem != '' ? $theProduct->purchaseItem->Price * $request['Amount'][$i] : 0;
                if (!isset($_GET['cate'])) {
                    $invoice->update([
                        'cate' => $theProduct->category_id
                    ]);
                }
                if ($single_cost > $theProduct->saleRentCost('sale')) {
                    $single_cost = $theProduct->saleRentCost('sale');
                }
                $invoiceProduct = InvoiceProduct::create([
                    'product_cate_id' =>$theProduct->category_id,
                    'invoice_type' =>$invoice->Type,
                    'InvoiceID' => $invoice->id,
                    'ProductID' => $request['product'][$i],
                    'price' =>$request['Price'][$i],
                    'amount' => $request['Amount'][$i],
                    'sales_cost' => round($single_cost,2),
                    'total' =>$request['Price'][$i]*$request['Amount'][$i],

                    'lineDiscountPrice' => $request['lineDiscountPrice'][$i],
                    'lineTotalPrice' => $request['lineTotalPrice'][$i],
                    'lineNetPrice' => $request['lineNetPrice'][$i],
                    'lineTaxType' => $request['lineTaxType'][$i],
                    'lineTax' => isset($request['lineTax'][$i]) ? $request['lineTax'][$i] : 0,
                    'lineNetPriceWithTax' => $request['lineNetPriceWithTax'][$i],
                    'lineDiscountPriceForUnit' => $request['lineDiscountPriceForUnit'][$i],
                    'lineAllowdDiscountPrice' => $request['lineAllowdDiscountPrice'][$i],
                    'lineAllowdDiscountForUnit' => $request['lineAllowdDiscountForUnit'][$i],
                    'lineTotalAfterAllDiscounts' => $request['lineTotalAfterAllDiscounts'][$i],
                    'lineTaxesAmount' => $request['lineTaxesAmount'][$i],
                    'branch_id' => $invoice['branch_id'],

                ]);
                $amount_available = $theProduct->amounts()->where('branch_id',$request->branch_id)->first();
                if ($amount_available == '') {
                    DB::rollBack();
                    return redirect()->back()->withInput()->with(['faild'=>'يرجى مراجعة كمية الصنف المختار في الفرع المختار!']);
                }
                $amount_available->update([
                    'amount' => $amount_available->amount - $request['Amount'][$i],
                ]);
                $total_cost += $theProduct->averageCost()*$request['Amount'][$i];
            }
            /**
             * تسجيل استحقاق عملية البيع
             */
            //Insert into operations
            $operation = Operation::create([
                'comment' => 'استحقاق كامل قيمة فاتورة البيع رقم: '.$invoice->id.' على العميل: '.$client->Name,
                'date' => $request->InvoiceDate,
                'linked_id' => $invoice->id,
                'type' => 'sales',
                'settlement' => 0
            ]);

            //Insert into entries
            $details = [
                'operation_id' => $operation->id,
                'debit' => $invoice->Total + $invoice->voucherTax + $invoice->lines_taxes,
                'account_tree_id' => 25,
                'branch_id' => $invoice->branch_id,
                'notes' => 'استحقاق كامل قيمة فاتورة البيع رقم: '.$invoice->id.' على العميل: '.$client->Name
            ];
            Entry::create($details);

            $details = [
                'operation_id' => $operation->id,
                'credit' => $invoice->Total,
                // 'account_tree_id' => $invoice->category->salesAccount()->subs()->where('branch_id',$request->branch_id)->first()->id,
                'account_tree_id' => 318,
                'branch_id' => $invoice->branch_id,
                'notes' => 'استحقاق كامل قيمة فاتورة البيع رقم: '.$invoice->id.' على العميل: '.$client->Name
            ];
            Entry::create($details);


            /**
             * تسجيل ضريبة عملية البيع
             */
            if (($invoice->voucherTax+$invoice->lines_taxes) > 0) {
                $details = [
                    'operation_id' => $operation->id,
                    'credit' => ($invoice->voucherTax+$invoice->lines_taxes),
                    // 'account_tree_id' => $invoice->category->salesCostAccount()->subs()->where('branch_id',$request->branch_id)->first()->id,
                    'account_tree_id' => 97,
                    'branch_id' => $invoice->branch_id,
                    'notes' => 'تسجيل ضريبة فاتورة البيع رقم: '.$invoice->id
                ];
                Entry::create($details);
            }



            /**
             * تسجيل الخصم الخاص بعملية البيع
             */
            if (($invoice->voucherDiscount+$invoice->linesDiscount) > 0) {
                //Insert into entries
                $details = [
                    'operation_id' => $operation->id,
                    'debit' => ($invoice->voucherDiscount+$invoice->linesDiscount),
                    'account_tree_id' => 1784,
                    'branch_id' => $invoice->branch_id,
                    'notes' => 'الخصم المسموح به في فاتورة البيع رقم: '.$invoice->id.' على العميل: '.$client->Name
                ];
                Entry::create($details);

                $details = [
                    'operation_id' => $operation->id,
                    'credit' => ($invoice->voucherDiscount+$invoice->linesDiscount),
                    'account_tree_id' => 25,
                    'branch_id' => $invoice->branch_id,
                    'notes' => 'الخصم المسموح به في فاتورة البيع رقم: '.$invoice->id.' على العميل: '.$client->Name
                ];
                Entry::create($details);


            }

            /**
             * تسجيل تكلفة عملية البيع
             */
            if ($total_cost > 0) {
                //Insert into operations
                $operation = Operation::create([
                    'comment' => 'تسجيل تكلفة فاتورة البيع رقم: '.$invoice->id,
                    'date' => $request->InvoiceDate,
                    'linked_id' => $invoice->id,
                    'type' => 'sales_cost',
                    'settlement' => 0
                ]);

                //Insert into entries
                $details = [
                    'operation_id' => $operation->id,
                    'debit' => $total_cost,
                    // 'account_tree_id' => $invoice->category->salesCostAccount()->subs()->where('branch_id',$request->branch_id)->first()->id,
                    'account_tree_id' => 75,
                    'branch_id' => $invoice->branch_id,
                    'notes' => 'تسجيل تكلفة فاتورة البيع رقم: '.$invoice->id
                ];
                Entry::create($details);
                $details = [
                    'operation_id' => $operation->id,
                    'credit' => $total_cost,
                    // 'account_tree_id' => $invoice->category->salesCostAccount()->subs()->where('branch_id',$request->branch_id)->first()->id,
                    'account_tree_id' => 35,
                    'branch_id' => $invoice->branch_id,
                    'notes' => 'تسجيل تكلفة فاتورة البيع رقم: '.$invoice->id
                ];
                Entry::create($details);
            }
            // Everything OK
            DB::commit();

        } catch (\PDOException $e) {
            Log::error('خطأ في تسجيل عملية البيع: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);

            // something went wrong with the database
            DB::rollBack();
            return redirect()->back()->withInput()->with(['faild'=>'لم تتم العملية بنجاح في قاعدة البيانات يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
        } catch (\Exception $e) {
            Log::error('خطأ في تسجيل عملية البيع: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);

            // something went wrong
            DB::rollBack();
            throw $e;

            return redirect()->back()->withInput()->with(['faild'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
        }

        return redirect()->route('admin.index')->with([
            'success'=>'تم إضافة فاتورة بيع جديدة '
        ]);
    }

    public function searchProductWithBarCode()
    {
        $product = [];
        if (isset($_GET['q'])) {
            if ($_GET['q'] != '') {
                $search = Product::find($_GET['q']);
                if ($search != '') {
                    $price = $search['price'];
                    if (isset($_GET['type'])) {
                        if ($_GET['type'] == 'rent') {
                            $price = $search['rental'];
                        }
                    }
                    $product = [
                        'id' => $search['id'],
                        'name' => $search['title'],
                        'price' => $price,
                        'offer' => $search['offer'],
                        'rental' => $search['rental'],
                        'amount' => '1',
                        'WholeSale' => $search['WholeSale'],
                        'total' => $search['price']
                    ];
                }
            }
        }
        return json_encode($product);
    }

    public function BarcodeSaleStore(Request $request)
    {
        $rules = [
            'InvoiceDate' => 'required',
            'EmployeeID' => 'required',
            'clientPhone'   => 'required_with:clientName',
        ];
        $error_messages =[
            'InvoiceDate.required' => 'برجاء ادخال تاريخ الفاتورة',
            'EmployeeID.required' => 'برجاء اختيار الموظف',
            'clientPhone.required_with' => 'يجب إدخال رقم الهاتف الخاص بالعميل',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            // return redirect()->back()->withErrors($validator);
            return redirect()->back()->withInput()->withErrors($validator);
        }

        if ($request->clientName != null && $request->clientPhone != null) {
            $client = Clients::create([
                'name' => $request->clientName,
                'phone' => $request->clientPhone,
                'cellphone' => $request->AdditionalPhone,
                'address' => $request->ClientAddress,
                'ClientRefferal' => $request->ClientRefferal,
                'ClientMackup' => $request->ClientMackup,
                'ClientPhotoGrapher' => $request->ClientPhotoGrapher,
                'status'=>'current',
            ]);
        }

        $total = 0;
        for ($i=0; $i <count($request['ProductID']) ; $i++) {
            $total +=($request['SinglePrice'][$i] * $request['amount'][$i]) ;
        }

        $invoice = Invoice::create([
            'Type'         => $request->Type,
            'Status'       => $request->Status,
            'InvoiceDate'  => $request->InvoiceDate,
            'productType'  => $request->productType,
            'Total'        => $total,
            'EmployeeID'   => $request->EmployeeID,
            'Discount'  => $request->Discount ?? 0
        ]);

        if ($invoice) {
            if ($request->paid != '' && $request->SafeID != '') {
                InvoicePayments::create([
                    'PaymentDate' => $invoice->InvoiceDate,
                    'InvoiceID'   => $invoice->id,
                    'ClientID'    => $invoice->ClientID,
                    'EmployeeID'  => $invoice->EmployeeID,
                    // 'amount'      => $request->paid,
                    // 'safeID'      => $request->SafeID,
                ]);
            }

            for ($i=0; $i <count($request['ProductID']) ; $i++) {
                $theProduct = Product::find($request['product'][$i]);
                $invoiceProduct = InvoiceProduct::create([
                    'product_cate_id' =>$theProduct->category_id,
                    'invoice_type' =>$invoice->Type,
                    'InvoiceID' => $invoice->id,
                    'ProductID' => $request['ProductID'][$i],
                    'price' =>$request['SinglePrice'][$i],
                    'amount' => $request['amount'][$i],
                ]);

                if ($invoiceProduct) {
                    $product = Product::where('id',$invoiceProduct->ProductID)->first();
                    $product->update([
                        'available' => $product->available - $invoiceProduct->amount,
                    ]);
                }
            }
        }

        if ($invoiceProduct) {
            return redirect()->route('admin.invoices.print',['type'=>'barcode','id'=>$invoice->id])->with([
                'success'=> 'تم إضافة فاتورة بيع جديدة ',
                'title' => 'إدارة المبيعات والمردودات',
                'active' => 'SaleInvoices',
            ]);
        }
        return redirect()->back()->with(['faild'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

    public function SaleEdit($id)
    {
        $invoice = Invoice::findOrfail($id);
        return view('AdminPanel.invoices.sale.edit')->with([
            'title' => 'إدارة المبيعات والمردودات',
            'active' => 'SaleInvoices',
            'title' => 'البيانات',
            'invoice' => $invoice,
            'breadcrumbs' => [
                [
                    'url' => route('admin.invoices.index.sale'),
                    'text' => 'إدارة المبيعات'
                ],
                [
                    'url' => '',
                    'text' => 'تعديل بيانات الفاتورة'
                ]
            ],
        ]);
    }

    public function SaleUpdate(Request $request, $id)
    {
        $rules = [
            'DeliverDate' => 'required',
            'WeddingDate' => 'required',
        ];
        $error_messages =[
            'DeliverDate.required' => 'برجاء ادخال ميعاد التسلم',
            'WeddingDate.required' => 'برجاء ادخال ميعاد الفرح',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            return redirect()->back()->withErrors($validator);
            // return redirect()->back()->withInput()->withErrors($validator);
        }

        $total = 0;
        for ($i=0; $i <count($request['product']) ; $i++) {
            $total +=($request['Price'][$i] * $request['Amount'][$i]) ;
        }
        $invoice = Invoice::findOrfail($id);
        //Invoice Log
        checkForInvoiceUpdatedData($_POST,$invoice);

        $details = [
            'DeliverDate'  => $request->DeliverDate,
            'WeddingDate'  => $request->WeddingDate,
            'BackDate'     => $request->BackDate,
            'Notes'        => $request->Notes,
            'Total'        => $total,
            'SleeveLength' => $request->SleeveLength,
            'AlZand'       => $request->AlZand,
            'ShoulderWidth'=> $request->ShoulderWidth,
            'Chest'        => $request->Chest,
            'Bracelets'    => $request->Bracelets,
            'Central'      => $request->Central,
            'ChestLength'  => $request->ChestLength,
            'Corsage'      => $request->Corsage,
            'TotalLength'  => $request->TotalLength,
            'Back'         => $request->Back,
            'DressSize'    => $request->DressSize,
        ];
        if ($request->Discount != '' && $request->Discount <= $total) {
            $details['Discount'] = $request->Discount;
        }
        $invoice->update($details);

        if ($invoice->invoiceProducts) {
            foreach($invoice->invoiceProducts as $invoiceProduct){
                $product = Product::where('id',$invoiceProduct->ProductID)->first();
                $product->update([
                    'available' => $product->available + $invoiceProduct->amount,
                ]);
                $invoiceProduct->delete();
            }

            for ($i=0; $i <count($request['product']) ; $i++) {
                $theProduct = Product::find($request['product'][$i]);
                $invoiceProduct = InvoiceProduct::create([
                    'product_cate_id' =>$theProduct->category_id,
                    'invoice_type' =>$invoice->Type,
                    'InvoiceID' => $invoice->id,
                    'ProductID' => $request['product'][$i],
                    'price' =>$request['Price'][$i],
                    'amount' => $request['Amount'][$i],
                    'total' =>$request['Price'][$i]*$request['Amount'][$i],
                ]);

                if ($invoiceProduct) {
                    $product = Product::where('id',$invoiceProduct->ProductID)->first();
                    $product->update([
                        'available' => $product->available - $invoiceProduct->amount,
                    ]);
                }
            }
        }

        if ($invoiceProduct) {
            return redirect()->route('admin.invoices.index.sale')->with([
                'success'=>'تم تعديل فاتورة إيجار بنجاح ',
                'title' => 'إدارة المبيعات والمردودات',
                'active' => 'SaleInvoices',
            ]);
        }
        return redirect()->back()->with(['faild'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

    public function SaleDestroy($id)
    {
        $invoice = Invoice::findOrfail($id);
        if ($invoice){
            $invoice->delete();
            return redirect()->back()->with([
                'success'=>'تم حذف الفاتورة بنجاح ',
            ]);
        }
        return redirect()->back()->with(['faild'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

########################################################
    //return
    public function ReturnIndex()
    {
        $invoices = Invoice::whereIn('Type',['return_sale','return_rent'])->orderBy('id','desc')->paginate(25);
        return view('AdminPanel.invoices.return.index', [
            'title' => 'إدارة المبيعات والمردودات',
            'active' => 'SaleRetutnInvoices',
            'invoices' => $invoices,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'مردودات المبيعات والتأجير'
                ],
            ],
        ]);
    }

    public function ReturnCreate($id)
    {
        $invoice = Invoice::find($id);
        return view('AdminPanel.invoices.return.create', [
            'title' => 'إدارة المبيعات والمردودات',
            'active' => 'SaleRetutnInvoices',
            'title' => 'البيانات',
            'invoice' => $invoice,
            'breadcrumbs' => [
                [
                    'url' => route('admin.invoices.return.index'),
                    'text' => 'إدارة المرتجعات'
                ],
                [
                    'url' => '',
                    'text' => 'إضافة فاتورة مرتجع جديدة'
                ]
            ],
        ]);
    }

    public function ReturnStore(Request $request,$id){

        $total = 0;
        for ($i=0; $i <count($request['product']) ; $i++) {
            $total += $request['lineNetPriceWithTax'][$i];
        }
        if ($total<=0) {
            return redirect()->back()->withInput()->with('faild','يرجى اختيار سعر وعدد الصنف');
        }
        $rules = [
            'InvoiceDate' => 'required',
            'EmployeeID'  => 'required',
            // 'ClientID'    => 'required',
        ];
        $error_messages =[
            'InvoiceDate.required' => 'برجاء ادخال تاريخ الفاتورة',
            'EmployeeID.required' => 'برجاء اختيار الموظف',
            // 'ClientID.required' => 'برجاء اختيار العميل',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            // return redirect()->back()->withErrors($validator);
            return redirect()->back()->withInput()->withErrors($validator);
        }


        try {
            DB::beginTransaction();


            //sum the totals
            $total = $voucherTax = $lines_taxes = $totalAfterTaxes = $totalWithOutTax = 0;
            $discount = $linesDiscount = $voucherDiscount = 0;
            $productIds = [];
            $all_amounts = 0;
            for ($i=0; $i <count($request['product']) ; $i++) {
                if ($request['Amount'][$i] > 0) {
                    $total += $request['Price'][$i]*$request['Amount'][$i];
                    $totalWithOutTax += $request['Price'][$i]*$request['Amount'][$i];
                    $lines_taxes += $request['lineTaxesAmount'][$i];
                    $linesDiscount += $request['lineDiscountPrice'][$i];
                    $voucherDiscount += $request['lineAllowdDiscountPrice'][$i];

                    $all_amounts += $request['Amount'][$i];
                }
            }
            if ($all_amounts <= 0) {
                return redirect()->back()->withInput()->with(['faild'=>'لم تقم بإدخال عدد القطع']);
            }
            $voucherTax += $request['total_taxes'];
            $totalAfterTaxes = $totalWithOutTax + $request['total_taxes'];


            $referenceInvoice = Invoice::findOrFail($id);

            $invoice = Invoice::create([
                'Type'         => 'return_'.$referenceInvoice->Type,
                'Status'       => 'done',
                'InvoiceDate'  => $request->InvoiceDate,
                'referenceID'  => $id,
                'Total'        => $total,
                'Notes'        => $request->Notes,
                'EmployeeID'   => $request->EmployeeID,
                'ClientID'     => $referenceInvoice->ClientID,
                'productType'  => $referenceInvoice->productType,
                'cate'         => $referenceInvoice->cate,
                'Discount'     => $request->Discount,
                'branch_id'    => $referenceInvoice->branch_id,

                'voucherDiscount' => $voucherDiscount,
                'linesDiscount' => $linesDiscount,
                'voucherTax' => $voucherTax,
                'lines_taxes' => $lines_taxes,
                'totalAfterTaxes' => $totalAfterTaxes


            ]);

            $client = Clients::find($referenceInvoice->ClientID);

            $total_cost =0;
            for ($i=0; $i <count($request['product']) ; $i++) {
                if ($request['Amount'][$i] > 0) {
                    $theProduct = Product::find($request['product'][$i]);
                    $cost = 0;
                    $product_item_in_original_invoice = InvoiceProduct::where('InvoiceID',$id)->where('ProductID',$request['product'][$i])->first();
                    if ($product_item_in_original_invoice != '') {
                        if ($product_item_in_original_invoice->sales_cost != null) {
                            $cost += $product_item_in_original_invoice->sales_cost * $request['Amount'][$i];
                        } else {
                            $cost += $product_item_in_original_invoice->rent_cost * $request['Amount'][$i];
                        }
                    }
                    $invoiceProduct = InvoiceProduct::create([
                        'product_cate_id' =>$theProduct->category_id,
                        'invoice_type' =>$invoice->Type,
                        'InvoiceID' => $invoice->id,
                        'ProductID' => $request['product'][$i],
                        'price' =>$request['Price'][$i],
                        'amount' => $request['Amount'][$i],
                        'total' =>$request['Price'][$i]*$request['Amount'][$i],

                        'lineDiscountPrice' => $request['lineDiscountPrice'][$i],
                        'lineTotalPrice' => $request['lineTotalPrice'][$i],
                        'lineNetPrice' => $request['lineNetPrice'][$i],
                        'lineTaxType' => $request['lineTaxType'][$i],
                        'lineTax' => isset($request['lineTax'][$i]) ? $request['lineTax'][$i] : 0,
                        'lineNetPriceWithTax' => $request['lineNetPriceWithTax'][$i],
                        'lineDiscountPriceForUnit' => $request['lineDiscountPriceForUnit'][$i],
                        'lineAllowdDiscountPrice' => $request['lineAllowdDiscountPrice'][$i],
                        'lineAllowdDiscountForUnit' => $request['lineAllowdDiscountForUnit'][$i],
                        'lineTotalAfterAllDiscounts' => $request['lineTotalAfterAllDiscounts'][$i],
                        'lineTaxesAmount' => $request['lineTaxesAmount'][$i],
                        'branch_id' => $invoice['branch_id'],

                    ]);
                    if ($referenceInvoice->Type == 'rent') {
                        $invoiceProduct->update(['rent_cost'=>$cost]);
                    } else {
                        $invoiceProduct->update(['sales_cost'=>$cost]);
                    }
                    $amount_available = $theProduct->amounts()->where('branch_id',$referenceInvoice->branch_id)->first();
                    if ($invoice->Type == 'return_rent') {
                        $amount_available->update([
                            'amount' => $amount_available->amount + $request['Amount'][$i],
                            'rents' => $amount_available->rents - $request['Amount'][$i],
                        ]);
                    } else {
                        $amount_available->update([
                            'amount' => $amount_available->amount + $request['Amount'][$i],
                        ]);
                    }
                    $total_cost += $cost;
                }
            }
            /**
             * تسجيل استحقاق عملية مردودات البيع
             */
            //Insert into operations
            $operation = Operation::create([
                'comment' => 'تسجيل كامل قيمة فاتورة مردودات البيع رقم: '.$invoice->id.' لصالح العميل: '.$client->Name,
                'date' => $request->InvoiceDate,
                'linked_id' => $invoice->id,
                'type' => 'return_'.$referenceInvoice->Type,
                'settlement' => 0
            ]);

            //Insert into entries
            $details = [
                'operation_id' => $operation->id,
                'debit' => $invoice->Total,
                'account_tree_id' => $invoice->Type == 'return_rent' ? 347 : 346,
                'branch_id' => $invoice->branch_id,
                'notes' => 'تسجيل كامل قيمة فاتورة مردودات البيع رقم: '.$invoice->id.' لصالح العميل: '.$client->Name
            ];
            Entry::create($details);

            if (($invoice->voucherTax) > 0) {
                $details = [
                    'operation_id' => $operation->id,
                    'debit' => ($invoice->voucherTax),
                    'account_tree_id' => 97,
                    'branch_id' => $invoice->branch_id,
                    'notes' => 'تسجيل ضريبة فاتورة مردودات البيع رقم: '.$invoice->id.' لصالح العميل: '.$client->Name
                ];
                Entry::create($details);
            }

            $details = [
                'operation_id' => $operation->id,
                'credit' => $invoice->Total + ($invoice->voucherTax),
                'account_tree_id' => 25,
                'branch_id' => $invoice->branch_id,
                'notes' => 'تسجيل كامل قيمة فاتورة مردودات البيع رقم: '.$invoice->id.' لصالح العميل: '.$client->Name
            ];
            Entry::create($details);

            if ($invoice->Type == 'return_rent') {
                $rental_days = RentalDay::where('InvoiceID',$id)->delete();
            }

            /**
             * تسجيل تكلفة عملية مردودات البيع
             */
            if ($total_cost > 0) {
                //Insert into operations
                $operation = Operation::create([
                    'comment' => 'استرجاع تكلفة فاتورة مردودات البيع رقم: '.$invoice->id,
                    'date' => $request->InvoiceDate,
                    'linked_id' => $invoice->id,
                    'type' => $referenceInvoice->Type.'_return_cost',
                    'settlement' => 0
                ]);

                //Insert into entries
                $details = [
                    'operation_id' => $operation->id,
                    'debit' => $total_cost,
                    'account_tree_id' => 35,
                    'branch_id' => $invoice->branch_id,
                    'notes' => 'استرجاع تكلفة فاتورة مردودات البيع/التأجير رقم: '.$invoice->id
                ];
                Entry::create($details);

                $details = [
                    'operation_id' => $operation->id,
                    'credit' => $total_cost,
                    'account_tree_id' => $invoice->Type == 'return_rent' ? 74 : 75,
                    'branch_id' => $invoice->branch_id,
                    'notes' => 'استرجاع تكلفة فاتورة مردودات البيع/التأجير رقم: '.$invoice->id
                ];
                Entry::create($details);
            }

            /**
             * تسجيل رد الخصم الخاص بعملية البيع
             */
            if (($invoice->voucherDiscount+$invoice->linesDiscount) > 0) {
                //Insert into entries
                $details = [
                    'operation_id' => $operation->id,
                    'debit' => ($invoice->voucherDiscount+$invoice->linesDiscount),
                    'account_tree_id' => 25,
                    'branch_id' => $invoice->branch_id,
                    'notes' => 'رد الخصم المسموح به في فاتورة البيع رقم: '.$invoice->id.' على العميل: '.$client->Name
                ];
                Entry::create($details);

                $details = [
                    'operation_id' => $operation->id,
                    'credit' => ($invoice->voucherDiscount+$invoice->linesDiscount),
                    'account_tree_id' => 1784,
                    'branch_id' => $invoice->branch_id,
                    'notes' => 'رد الخصم المسموح به في فاتورة البيع رقم: '.$invoice->id.' على العميل: '.$client->Name
                ];
                Entry::create($details);


            }

            // Everything OK
            DB::commit();

        } catch (\PDOException $e) {
            Log::error('خطأ في تسجيل عملية رد المبيعات / التأجير: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);

            // something went wrong with the database
            DB::rollBack();
            return redirect()->back()->withInput()->with(['faild'=>'لم تتم العملية بنجاح في قاعدة البيانات يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
        } catch (\Exception $e) {
            Log::error('خطأ في تسجيل عملية رد المبيعات / التأجير: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);

            // something went wrong
            DB::rollBack();
            throw $e;

            return redirect()->back()->withInput()->with(['faild'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
        }


        return redirect()->route('admin.invoices.return.index')->with([
            'success'=>'تم إضافة فاتورة مرتجع جديدة '
        ]);
    }

    public function ReturnEdit($id)
    {
        $invoice = Invoice::findOrfail($id);
        return view('AdminPanel.invoices.return.edit')->with([
            'title' => 'إدارة المبيعات والمردودات',
            'active' => 'SaleRetutnInvoices',
            'title' => 'البيانات',
            'invoice' => $invoice,
            'breadcrumbs' => [
                [
                    'url' => route('admin.invoices.return.index'),
                    'text' => 'إدارة المرتجعات'
                ],
                [
                    'url' => '',
                    'text' => 'تعديل بيانات الفاتورة'
                ]
            ],
        ]);
    }

    public function ReturnUpdate(Request $request, $id)
    {
        // Validation
        $total = 0;
        for ($i=0; $i <count($request['product']) ; $i++) {
            $total +=($request['Price'][$i] * $request['Amount'][$i]) ;
        }
        $invoice = Invoice::findOrfail($id);
        $invoice->update([
            'Notes'        => $request->Notes,
            'Discount'     => $request->Discount,
            'Total'        => $total
        ]);


            /**
             * تسجيل رد الخصم
             */
            if ($invoice->Discount > 0) {
                //get the operation
                $operation = Operation::where('linked_id',$id)->whereIn('type',['invoices_return_discount'])->first();
                if ($operation != '') {
                    $entry = Entry::where('operation_id',$operation->id)->whereNotNull('debit')->first();
                    if ($entry != '') {
                        $entry->update(['debit'=>$invoice->Discount]);
                    }
                    $entry = Entry::where('operation_id',$operation->id)->whereNotNull('credit')->first();
                    if ($entry != '') {
                        $entry->update(['credit'=>$invoice->Discount]);
                    }
                }
            }


        if ($invoice->invoiceProducts) {
            foreach($invoice->invoiceProducts as $invoiceProduct){
                $product = Product::where('id',$invoiceProduct->ProductID)->first();
                $product->update([
                    'available' => $product->available + $invoiceProduct->amount,
                ]);
                $invoiceProduct->delete();
            }

            for ($i=0; $i <count($request['product']) ; $i++) {
                $theProduct = Product::find($request['product'][$i]);
                $invoiceProduct = InvoiceProduct::create([
                    'product_cate_id' =>$theProduct->category_id,
                    'invoice_type' =>$invoice->Type,
                    'InvoiceID' => $invoice->id,
                    'ProductID' => $request['product'][$i],
                    'price' =>$request['Price'][$i],
                    'amount' => $request['Amount'][$i],
                    'total' =>$request['Price'][$i]*$request['Amount'][$i],
                ]);

                if ($invoiceProduct) {
                    $product = Product::where('id',$invoiceProduct->ProductID)->first();
                    $product->update([
                        'available' => $product->available - $invoiceProduct->amount,
                    ]);
                }
            }
        }

        if ($invoiceProduct) {
            return redirect()->route('admin.invoices.return.index')->with([
                'success'=>'تم تعديل فاتورة مرتجع بيع بنجاح ',
                'title' => 'إدارة المبيعات والمردودات',
                'active' => 'SaleRetutnInvoices',
            ]);
        }
        return redirect()->back()->with(['faild'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

    public function ReturnDestroy($id)
    {
        $invoice = Invoice::findOrfail($id);
        if ($invoice){
            for ($i=0; $i <count($invoice->invoiceProducts) ; $i++) {
                if ($invoice->invoiceProducts) {
                    foreach ($invoice->invoiceProducts as $invoiceProduct){
                        $product = Product::where('id',$invoiceProduct->ProductID)->first();
                        if ($product) {
                            $product->update([
                                'available' => $product->available + $invoiceProduct->amount,
                            ]);
                        }
                        $invoiceProduct->delete();
                    }
                }
            }
            $invoice->delete();
            return redirect()->back()->with([
                'success'=>'تم حذف الفاتورة بنجاح ',
            ]);
        }
        return redirect()->back()->with(['faild'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

    public function returnPaymentCancel(Request $request,$id){
        $returnInvoice = Invoice::findOrFail($id);
        if ($returnInvoice->paymentsTotals()['rest'] <= 0) {
            return redirect()->back()->withInput()->with('faild','لا يوجد أي مبالغ لإلغاءها');
        }


        try {
            DB::beginTransaction();
            $data = [
                'PaymentDate'   => date('Y-m-d'),
                'InvoiceID'     => $id,
                'Status'        => 'cancel',
                'Type'          => $returnInvoice->Type,
                'ClientID'      => $returnInvoice->ClientID,
                'EmployeeID'    => auth()->user()->id,
                'amount'        => $returnInvoice->paymentsTotals()['rest'],
                'branch_id'     => $returnInvoice->branch_id
            ];
            $invoicePayment = InvoicePayments::create($data);

            //get client account
            $client_account = $invoicePayment->invoice->client->account;


            if (in_array($returnInvoice->Type,['return_sale','return_rent'])) {
                $return_revenue_account = AccountTree::where('type','return_invoice_revenue')->where('linked_id',$invoicePayment->branch_id)->first();
                if ($return_revenue_account == '') {
                    $invoicePayment->delete();
                    return redirect()->back()->with('faild','عفواً يوجد خطأ في شجرة الحسابات يرجى التواصل مع الدعم الفني');
                }
                //Insert into operations
                $operation = Operation::create([
                    'comment' => 'تسجيل إلغاء أموال من فاتورة رقم '.$returnInvoice->id.' الخاصة بالعميل: '.$client_account->account_name,
                    'date' => date('Y-m-d'),
                    'linked_id' => $returnInvoice->id,
                    'type' => $returnInvoice->Type,
                    'settlement' => 0
                ]);
                //Insert into entries
                $details = [
                    'operation_id' => $operation->id,
                    'debit' => $invoicePayment->amount,
                    'account_tree_id' => $client_account->id,
                    'branch_id' => $invoicePayment->branch_id,
                    'notes' => 'تسجيل إلغاء أموال من فاتورة رقم '.$returnInvoice->id.' الخاصة بالعميل: '.$client_account->account_name
                ];
                Entry::create($details);

                $details = [
                    'operation_id' => $operation->id,
                    'credit' => $invoicePayment->amount,
                    'account_tree_id' => $return_revenue_account->id,
                    'branch_id' => $invoicePayment->branch_id,
                    'notes' => 'تسجيل إلغاء أموال من فاتورة رقم '.$returnInvoice->id.' الخاصة بالعميل: '.$client_account->account_name
                ];
                Entry::create($details);
            }
            $returnInvoice->update(['Status'=>'done']);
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
            'success'=>'تم إلغاء باقي الدفعات بنجاح'
        ]);
    }
########################################################

    public function show($id)
    {
        $invoice = Invoice::findOrfail($id);
        if ($invoice->Type == 'rent' && $invoice->Status == 'new'){
            return view('AdminPanel.invoices.show', [
                'title' => 'البيانات',
                'invoice' => $invoice,
                'active'  => 'Invoices',
                'breadcrumbs' => [
                    [
                        'url' => route('admin.invoices.index'),
                        'text' => 'إدارة التأجير'
                    ],
                    [
                        'url' => '',
                        'text' => 'عرض تفاصيل الفاتورة'
                    ]
                ],
            ]);
        }
        elseif($invoice->Type == 'sale' && $invoice->Status == 'new'){
            return view('AdminPanel.invoices.show', [
                'title' => 'البيانات',
                'invoice' => $invoice,
                'active'  => 'SaleInvoices',
                'breadcrumbs' => [
                    [
                        'url' => route('admin.invoices.index.sale'),
                        'text' => 'إدارة المبيعات'
                    ],
                    [
                        'url' => '',
                        'text' => 'عرض تفاصيل الفاتورة'
                    ]
                ],
            ]);
        }
        elseif($invoice->Type == 'return_sale' || $invoice->Type == 'return_rent'){
            return view('AdminPanel.invoices.show', [
                'title' => 'البيانات',
                'invoice' => $invoice,
                'active'  => 'SaleRetutnInvoices',
                'breadcrumbs' => [
                    [
                        'url' => route('admin.invoices.return.index'),
                        'text' => 'إدارة المرتجعات'
                    ],
                    [
                        'url' => '',
                        'text' => 'عرض تفاصيل الفاتورة'
                    ]
                ],
            ]);
        }
    }
    // public function printInvoice($type,$id)
    // {
    //     $invoice = Invoice::findOrfail($id);
    //     return view('AdminPanel.invoices.includes.'.$type, [
    //  'invoice' => $invoice,
    // 'title' => 'إدارة المبيعات والمردودات',//
    // 'active' => ''
    //     ]);
    // }

########################################################

    public function position(Request $request){
        if (is_array($request->invoiceID)) {
            if (count($request->invoiceID) == 0) {
                return back()->with(['faild'=>'لم تقم بإختيار أي فواتير']);
            }
            $invoices = Invoice::whereIn('id',$request->invoiceID)->get();
        } else {
            $invoices = Invoice::whereIn('id',[$request->invoiceID])->get();
        }
        foreach ($invoices as $invoice) {
            if ($request->position == 'delete') {
                $invoice->delete();
            } elseif ($request->position == 'toSale') {
                createInvoiceLog($invoice->id,'rent','Type','rent','sale','تم تغيير نوع الفاتورة من إيجار إلى مبيعات  ');
                $invoice->update([
                    'Type' => 'sale'
                ]);
            } elseif ($request->position == 'toRent') {
                createInvoiceLog($invoice->id,'sale','Type','rent','sale','تم تغيير نوع الفاتورة من مبيعات إلى إيجار');
                $invoice->update([
                    'Type' => 'rent'
                ]);
            } else {
                $invoice->update([
                    'position' => $request->position
                ]);
            }

        }
        return redirect()->back()->with([
            'success'  => 'تم تنفيذ الإجراء بنجاح',
        ]);
    }

    public function getInOutWarsha(Request $request){
        $thisEmployee = User::find(auth()->user()->id);
        $invoice = Invoice::findOrFail($request->invoiceID);
        if (!in_array($request->position,['warshaDone','casher','client','store'])) {
            if (auth()->user()->invoices()->where('invoices.id',$request->invoiceID)->first() == '') {
                $invoice->salesMan()->attach($thisEmployee->id, [
                    'commission_rate' => $thisEmployee->currentCommition($invoice['Total'])['rate'],
                    'commission_ammount' => $thisEmployee->currentCommition($invoice['Total'])['ammount'],
                    'type' => 'rent',
                    'user_position' => $request->position == 'warshaOut' ? 'warshaOut' : 'warsha',
                    'status' => 'active'
                ]);
            }
        }
        $invoice->update([
            'position' => $request->position
        ]);
        return redirect()->back()->with([
            'success'  => 'تم تغيير حالة الفاتورة بنجاح',
        ]);
    }

########################################################

    public function PaymentStore(Request $request){

        $invoice = Invoice::findOrFail($request->InvoiceID);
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
                'paymentMethod' => $request->paymentMethod,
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
            if ($request->paymentMethod == 'partener') {
                // if ($invoicePayment->partener == '') {
                //     DB::rollBack();
                //     return redirect()->back()->withInput()->with(['faild'=>'يوجد خطأ في حساب الشريط يرجى مراجعة الدعم الفني']);
                // }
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
                    'account_tree_id' => $invoice->Type == 'return_rent' ? 347 : 346,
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

    public function invoicePaymentDestroy($id)
    {
        $invoicePayment = InvoicePayments::findOrfail($id);
        $invoicePayment->delete();
        return redirect()->back()->with([
            'success'=>'تم حذف الدفعه بنجاح ',
        ]);
    }

    public function invoicePaymentTransfeer(Request $request,$id)
    {
        $invoice = Invoice::find($request->invoiceID);
        if ($invoice == '') {
            return redirect()->back()->with([
                'faild'=>'لا توجد فاتورة بهذا الرقم',
            ]);
        }
        $invoicePayment = InvoicePayments::findOrfail($id);
        $invoicePayment->InvoiceID = $request->invoiceID;
        $invoicePayment->update();
        return redirect()->back()->with([
            'success'=>'تم نقل الدفعة بنجاح إلى الفاتورة رقم:  '.$request->invoiceID.' والصادرة بإسم العميل: '.$invoice->client->Name,
        ]);
    }


    /**
     *
     * printing functions
     */
    public function printInvoice($type,$id)
    {
        $invoice = Invoice::find($id);
        if ($invoice != '') {
            //print barcode invoice
            if ($type == 'barcode') {
                return view('AdminPanel.invoices.barcodeSales.printInvoice', [
                    'title' => 'البيانات',
                    'invoice' => $invoice,
                    'title' => 'إدارة المبيعات والمردودات',
                    'active' => 'SaleInvoices',
                    'breadcrumbs' => [
                        [
                            'url' => route('admin.invoices.index.sale').'?type=barcode',
                            'text' => 'إدارة المبيعات'
                        ],
                        [
                            'url' => '',
                            'text' => 'طباعة الفاتورة رقم: '.$id
                        ]
                    ],
                ]);
            } else {
                return view('AdminPanel.invoices.print.'.$type, [
                    'title' => 'البيانات',
                    'invoice' => $invoice,
                    'title' => 'إدارة المبيعات والمردودات',
                    'active' => ''
                ]);
            }

        }
        return redirect('/home')->with(['falid'=>'يوجد خطأ في الفاتورة يرجى التواصل مع الدعم الفني']);
    }
    public function uploadInvoices(Request $request){
        $this->validate($request, array(
            'excel'      => 'required|file'
        ));

        Excel::import(new InvoicesImport, request()->file('excel'));
        return redirect()->back()->with([
            'success'=>'تم رفع الملف بنجاح',
            'title' => 'إدارة المبيعات والمردودات',
            'active' => 'products',
        ]);
    }
}
