<?php

namespace App\Http\Controllers\admin\products;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductAmounts;
use App\Models\Category;
use App\Models\Purchase;
use App\Models\Operation;
use App\Models\Entry;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductsImport;
use App\Models\transfeer_voucher;
use App\Models\transfeer_voucher_item;
use App\Models\ProductHistory;
use App\Models\Branches;
use App\Models\Invoice;
use App\Models\Supplier;
use App\Models\AccountTree;
use Carbon\Carbon;
use Response;

class ProductController extends Controller
{

    public function inventory_movement()
    {
        $movements = ProductHistory::orderBy('id','desc');
        if (isset($_GET['branch_id'])) {
            if ($_GET['branch_id'] != '') {
                $movements = $movements->where('branch_id',$_GET['branch_id']);
            }
        }
        if (isset($_GET['movement_type'])) {
            if ($_GET['movement_type'] != '') {
                $movements = $movements->where('movement_type',$_GET['movement_type']);
            }
        }
        if (isset($_GET['client_supplier'])) {
            if ($_GET['client_supplier'] == 'supplier') {
                $movements = $movements->whereIn('movement_type',['purchase_new','purchase_return']);
                if (isset($_GET['client_supplier_id'])) {
                    if ($_GET['client_supplier_id'] != '') {
                        $supplierAcc = AccountTree::find($_GET['client_supplier_id']);
                        if ($supplierAcc != '') {
                            $supplier = Supplier::find($supplierAcc['linked_id']);
                            $purchasesIds = Purchase::where('supplier_id',$supplier->id)->pluck('id')->toArray();
                            $movements = $movements->whereIn('movement_linked_id',$purchasesIds);
                        }
                    }
                }
            }
            if ($_GET['client_supplier'] == 'client') {
                $movements = $movements->whereIn('movement_type',['sale','rent','return_sale','return_rent']);
                if (isset($_GET['client_supplier_id'])) {
                    if ($_GET['client_supplier_id'] != '') {
                        $invoicesIds = Invoice::where('ClientID',$_GET['client_supplier_id'])->pluck('id')->toArray();
                        $movements = $movements->whereIn('movement_linked_id',$invoicesIds);
                    }
                }
            }
        }
        $movements = $movements->paginate(50);
        // Calculate total of lineNetPriceWithTax
        $totalLineNetPriceWithTax = $movements->reduce(function ($carry, $movement) {
            $invoiceItem = $movement->invoiceItem();

            if ($invoiceItem) {
                //إضافة المشتريات
                if ($movement->up_down === 'up' && !isset($invoiceItem->total)) {
                    $carry += $invoiceItem->lineTotalPrice;
                }
                //إضافة مرتجع المبيعات
                if ($movement->up_down === 'up' && isset($invoiceItem->total)) {
                    $carry += $movement->invoiceItem()->product->averageCost() * $movement->amount;
                }
                //خصم تكلفة المبيعات
                if ($movement->up_down === 'down' && isset($invoiceItem->total)) {
                    $carry -= $movement->invoiceItem()->product->averageCost() * $movement->amount;
                }
                //خصم مردود المشتريات
                if ($movement->up_down === 'down' && !isset($invoiceItem->total)) {
                    $carry -= $invoiceItem->lineTotalPrice;
                }
            }

            return $carry;
        }, 0);
        $netAmounts = $movements->reduce(function ($theAmounts, $movement) {
            if ($movement->up_down === 'up') {
                $theAmounts += $movement->amount;
            }
            if ($movement->up_down === 'down') {
                $theAmounts -= $movement->amount;
            }

            return $theAmounts;
        }, 0);
        return view('AdminPanel.products.inventory_movement', [
            'title' => 'دليل المخازن',
            'active' => 'inventory_movement',
            'movements' => $movements->appends($_GET),
            'totalLineNetPriceWithTax' => $totalLineNetPriceWithTax,
            'netAmounts' => $netAmounts,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'حركات المخزون',
                ]
            ],
        ]);
    }
    public function inventory_balance()
    {
        $products = Product::orderBy('id','desc');
        // if (isset($_GET['branch_id'])) {
        //     if ($_GET['branch_id'] != '') {
        //         $products = $products->where('branch_id',$_GET['branch_id']);
        //     }
        // }
        $products = $products->paginate(50);
        return view('AdminPanel.products.inventory_balance', [
            'title' => 'دليل المخازن',
            'active' => 'inventory_balance',
            'products' => $products,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'حركات المخزون',
                ]
            ],
        ]);
    }
    public function stores_listing()
    {
        $branches = Branches::orderBy('id','desc')->get();
        return view('AdminPanel.products.stores_listing', [
            'title' => 'دليل المخازن',
            'active' => 'stores_listing',
            'branches' => $branches,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'دليل المخازن',
                ]
            ],
        ]);
    }
    public function getCategoriesByStore($storeId)
    {
        $categories = Category::whereHas('products.amounts', function($query) use ($storeId) {
            $query->where('branch_id', $storeId);
        })->get();

        return response()->json($categories);
    }

    public function getProductsByCategoryAndStore($storeId, $categoryId)
    {
        $products = Product::where('category_id', $categoryId)
                    ->whereHas('amounts', function($query) use ($storeId) {
                        $query->where('branch_id', $storeId);
                    })->get();

        return response()->json($products);
    }

    public function getAjaxList()
    {
        $search_word = isset($_GET['q']) ? $_GET['q'] : '';
        $branch = isset($_GET['branch_id']) ? $_GET['branch_id'] : '';
        $cate_id = isset($_GET['cate_id']) ? $_GET['cate_id'] : '';
        $voucherType = isset($_GET['voucherType']) ? $_GET['voucherType'] : '';
        $products = Product::where('title','LIKE','%'.$_GET['q'].'%')->orWhere('code','LIKE','%'.$search_word.'%')->get();
        $arr = [];
        foreach ($products as $key => $value) {
            if ($voucherType == 'purchases') {
                $arr[] = [
                    "id" => $value['id'],
                    "name" => $value['title'].' ('.$value['code'].')',
                ];
            } elseif ($voucherType == 'transfeer') {
                if ($branch != '') {
                    if ($value->branch_amount($branch) > 0) {
                        $arr[] = [
                            "id" => $value['id'],
                            "name" => $value['title'].' ('.$value['code'].')',
                        ];
                    }
                }
            } else {
                if ($value['category_id'] == $cate_id) {
                    if ($branch != '') {
                        $total = $value->totals()['total'] + $value->totals()['rents'];
                        if ($total > 0) {
                            $arr[] = [
                                "id" => $value['id'],
                                "name" => $value['title'].' ('.$value['code'].')',
                            ];
                        }
                    }
                }
            }
        }
        return Response::json($arr);
    }
    public function index(Request $request)
    {
        $products = Product::where('forsale',1);
        $productsCount = Product::where('forsale',1);
        if (isset($_GET['branch_id'])) {
            if ($_GET['branch_id'] != '') {
                $productsInBranchIds = ProductAmounts::where('branch_id',$_GET['branch_id'])->pluck('product_id')->toArray();
                $products = $products->whereIn('id',$productsInBranchIds);
                $productsCount = $products->whereIn('id',$productsInBranchIds);
            }
        }
        if (isset($_GET['dress_code'])) {
            if ($_GET['dress_code'] != '') {
                $products = $products->where('code',$_GET['dress_code']);
                $productsCount = $products->where('code',$_GET['dress_code']);
            }
        }
        if (isset($_GET['cate'])) {
            if ($_GET['cate'] != '') {
                $products = $products->where('category_id',$_GET['cate']);
                $productsCount = $products->where('category_id',$_GET['cate']);
            }
        }
        if (isset($_GET['name'])) {
            if ($_GET['name'] != '') {
                $products = $products->where('title','LIKE', '%'. $_GET['name'] .'%');
                $productsCount = $products->where('title','LIKE', '%'. $_GET['name'] .'%');
            }
        }
        if (isset($_GET['forsale'])) {
            if ($_GET['forsale'] != '') {
                $products = $products->where('forsale',$_GET['forsale']);
                $productsCount = $products->where('forsale',$_GET['forsale']);
            }
        }

        $products = $products->orderBy('id','desc')->paginate(25)->appends($request->except('page'));
        $productsCount = $productsCount->orderBy('id','desc')->count();
        return view('AdminPanel.products.index', [
            'title' => 'إدارة المنتجات',
            'active' => isset($_GET['forsale']) ? 'otherProducts' : 'Products',
            'products' => $products->appends($_GET),
            'productsCount' => $productsCount,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'المنتجات',
                ]
            ],
        ]);
    }

    public function create()
    {
        return view('AdminPanel.products.create', [
            'title' => 'إدارة المنتجات',
            'active' => 'Products',
            'breadcrumbs' => [
                [
                    'url' => url('/products'),
                    'text' => 'المنتجات',
                ],
                [
                    'url' => '',
                    'text' => 'إضافة منتج',
                ]
            ],
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'title' => 'required',
            'code' => 'nullable|unique:products',
            'category' => 'required',
        ];
        $error_messages =[
            'title.required' => 'برجاء ادخال إسم الصنف',
            'code.unique' => 'هذا الكود مستخدم من قبل',
            'category.required' => 'برجاء اختيار القسم',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            return redirect()->back()->withInput()->withErrors($validator);
        }
        $data = [
            'title' => $request->title,
            'code' => $request->code,
            'category_id' => $request->category,
            'price' => $request->price,
            'offer' => $request->offer,
            'rental' => $request->rental,
            'type' => $request->type,
            'rental1_price' => $request->rental1_price,
            'rental2_price' => $request->rental2_price,
            'max_discount' => $request->max_discount,
        ];

        $product = Product::create($data);

        if ($product) {
            return redirect()->back()->with([
                'success'=>'تم إدخال المنتج بنجاح'
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

    public function show($id)
    {
        // Retrieve the product or fail
        $product = Product::findOrFail($id);

        // Start building the query on the historyActions relationship
        $history_actions = $product->historyActions();

        // Check if the invoiceType is provided and filter by it
        $invoiceType = request()->get('invoiceType');
        if (!empty($invoiceType)) {
            $history_actions->where('movement_type', $invoiceType);
        }

        // Check if the fromDate or toDate are provided
        $fromDate = request()->get('fromDate');
        $toDate = request()->get('toDate');

        if (!empty($fromDate) || !empty($toDate)) {
            try {
                // If both fromDate and toDate are provided
                if (!empty($fromDate) && !empty($toDate)) {
                    $fromDate = Carbon::parse($fromDate)->startOfDay();
                    $toDate = Carbon::parse($toDate)->endOfDay();
                    $history_actions->whereBetween('created_at', [$fromDate, $toDate]);

                // If only fromDate is provided, filter from that date onward
                } elseif (!empty($fromDate)) {
                    $fromDate = Carbon::parse($fromDate)->startOfDay();
                    $history_actions->where('created_at', '>=', $fromDate);

                // If only toDate is provided, filter up to that date
                } elseif (!empty($toDate)) {
                    $toDate = Carbon::parse($toDate)->endOfDay();
                    $history_actions->where('created_at', '<=', $toDate);
                }
            } catch (\Exception $e) {
                return response()->json(['error' => 'Invalid date format'], 400);
            }
        }

        // Fetch the filtered history actions
        $history_actions = $history_actions->get();

        // Return the view with data
        return view('AdminPanel.products.show', [
            'title' => 'إدارة المنتجات',
            'active' => 'Products',
            'product' => $product,
            'history_actions' => $history_actions,
            'breadcrumbs' => [
                [
                    'url' => route('admin.products.index'),
                    'text' => 'المنتجات',
                ],
                [
                    'url' => '',
                    'text' => 'بيانات المنتج: ' . $product->title,
                ],
            ],
        ]);
    }

    public function edit($id)
    {
        $product = Product::findOrfail($id);
        return view('AdminPanel.products.edit')->with([
            'title' => 'إدارة المنتجات',
            'active' => 'Products',
            'product' => $product,
            'breadcrumbs' => [
                [
                    'url' => '/products',
                    'text' => 'المنتجات',
                ],
                [
                    'url' => '',
                    'text' => 'تعديل بيانات المنتج',
                ]
            ],
        ]);
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'title' => 'required',
            'code' => 'required',
            'category' => 'required',
        ];
        $error_messages =[
            'name.required' => 'برجاء ادخال إسم الصنف',
            'code.required' => 'برجاء ادخال كود الصنف',
            'category.required' => 'برجاء اختيار القسم',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            return redirect()->back()->withErrors($validator)->withInput($request->all());
        }
        $product = Product::findOrfail($id);
        $product->update([
            'title' => $request->title,
            'code' => $request->code,
            'category_id' => $request->category,
            'price' => $request->price,
            'offer' => $request->offer,
            'rental' => $request->rental,
            'type' => $request->type,
            'rental1_price' => $request->rental1_price,
            'rental2_price' => $request->rental2_price,
            'max_discount' => $request->max_discount,
        ]);
        if ($product) {

            if ($request->Attachments != '') {
                $Files = [];
                if ($request->hasFile('Attachments')) {
                    foreach ($request->Attachments as $file) {
                        $Files[] = upload_image_without_resize('products/'.$product->id , $file );
                    }
                    $product['Attachments'] = base64_encode(serialize($Files));
                    $product->update();
                }
            }
            return redirect()->route('admin.products.index')->with([
                'success'=>'تم تعديل المنتج بنجاح'
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

    public function destroy($id)
    {
        $product = Product::findOrfail($id);
        if($product->delete()){
            delete_folder('uploads/products/'.$id);
            return redirect()->route('admin.products.index')->with([
                'success'=>'تم حذف المنتج بنجاح ',
                'title' => 'إدارة المنتجات',
                'active' => 'Products',
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

    public function ProductsShortage(){
        // $products = Product::orderBy('id','desc')->paginate(25);
        $products = Product::orderBy('id','desc');
        if (isset($_GET['title'])) {
            if ($_GET['title'] != '') {
                $products = $products->where('title','LIKE',"%".$_GET['title']."%");
            }
        }

        if (isset($_GET['code'])) {
            if ($_GET['code'] != '') {
                $products = $products->where('code','LIKE',"%".$_GET['code']."%");
            }
        }
        $products = $products->paginate(25);



        if (isset($_GET['date'])) {
            if ($_GET['date'] != '') {
                $dates[]= $_GET['date'];
            }else{
                $today = \Carbon\Carbon::now();
                $dates = [];
                for($i=1; $i <= 31; ++$i) {
                    $dates[] = $today->addDay()->format('Y-m-d');
                }
            }
        }else{
            $today = \Carbon\Carbon::now();
            $dates = [];
            for($i=1; $i <= 31; ++$i) {
                $dates[] = $today->addDay()->format('Y-m-d');
            }
        }

        return view('AdminPanel.products.ProductsReport', [
            'title' => 'إدارة المنتجات',
            'active' => 'ProductsReport',
            'products' => $products,
            'dates' => $dates,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'تقرير عجز المنتجات',
                ]
            ],
        ]);
    }

    public function ajaxStoreProduct(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'category' => 'required',
        ],
        [
            'title.required' => 'برجاء ادخال إسم الصنف',
            'category.required' => 'برجاء اختيار القسم',
        ]);

        $data = [
            'title' => $request->title,
            'category_id' => $request->category,
            'price' => $request->price,
            'offer' => $request->offer,
            'rental' => $request->rental,
        ];

        if ($request->stock > 0) {
            $data['stock'] = $request->stock;
        }

        $product = Product::create($data);

        return response()->json(['success'=>'Successfully']);
    }

    public function ProductsBarcodes(){
        //get all sections for select filter
        $sectionsList = Category::orderBy('name','asc')->pluck('name','id')->all();

        // $products = Product::orderBy('id','desc')->paginate(25);
        $products = Product::orderBy('id','desc');
        if (isset($_GET['category_id'])) {
            if ($_GET['category_id'] != '') {
                $products = $products->where('category_id',$_GET['category_id']);
            }
        }

        if (isset($_GET['product_id'])) {
            if ($_GET['product_id'] != 'all') {
                $products = $products->where('id',$_GET['product_id']);
            }
        }

        if (isset($_GET['purchase_id'])) {
            if ($_GET['purchase_id'] != '') {
                $thisPurchase = Purchase::find($_GET['purchase_id']);
                if ($thisPurchase != '') {
                    $ProductIds = [];
                    if ($thisPurchase->purchaseProducts != '') {
                        foreach ($thisPurchase->purchaseProducts as $key => $value) {
                            $ProductIds[] = $value['product_id'];
                        }
                    }
                    $products = $products->whereIn('id',$ProductIds);
                }
            }
        }

        $products = $products->paginate(25);
        return view('AdminPanel.products.ProductsBarcodes', [
            'title' => 'إدارة المنتجات',
            'active' => 'ProductsBarcodes',
            'sectionsList' => $sectionsList,
            'products' => $products,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'طباعة الباركود',
                ]
            ],
        ]);
    }
    public function uploadProducts(Request $request){
        $this->validate($request, array(
            'excel'      => 'required|file'
        ));

        Excel::import(new ProductsImport, request()->file('excel'));
        return redirect()->back()->with([
            'success'=>'تم رفع الملف بنجاح',
            'title' => 'إدارة المنتجات',
            'active' => 'products',
        ]);
    }
    public function deletePhoto($id,$photo,$X)
    {
        if (!userCan('products_delete_photo')) {
            return Response::json("false");
        }
        $product = Product::find($id);
        $Files = [];
        if ($product->Attachments != '') {
            $Files = unserialize(base64_decode($product->Attachments));
        }
        if (in_array($photo,$Files)) {
            delete_image('uploads/products/'.$id , $photo);
            if (($key = array_search($photo, $Files)) !== false) {
                unset($Files[$key]);
            }
            $product['Attachments'] = base64_encode(serialize($Files));
            $product->update();
            return Response::json('photo_'.$X);
        }
        return Response::json("false");
    }


    public function transfeerProducts()
    {
        $transfeer_vouchers = transfeer_voucher::orderBy('id','desc');
        if (isset($_GET['branch_id'])) {
            # code...
        }
        $transfeer_vouchers = $transfeer_vouchers->paginate(25);
        return view('AdminPanel.products.transfeerProducts', [
            'title' => 'إدارة المنتجات',
            'active' => 'transfeerProducts',
            'transfeer_vouchers' => $transfeer_vouchers,
            'breadcrumbs' => [
                [
                    'url' => url('/products'),
                    'text' => 'المنتجات',
                ],
                [
                    'url' => '',
                    'text' => 'طلبات نقل الأصناف',
                ]
            ],
        ]);
    }


    public function transfeerProductsNewRequest()
    {
        $transfeer_vouchers = transfeer_voucher::orderBy('id','desc');
        if (isset($_GET['branch_id'])) {
            # code...
        }
        $transfeer_vouchers = $transfeer_vouchers->paginate(25);
        return view('AdminPanel.products.transfeerProductsNewRequest', [
            'title' => 'نقل الأصناف',
            'active' => 'transfeerProducts',
            'transfeer_vouchers' => $transfeer_vouchers,
            'breadcrumbs' => [
                [
                    'url' => url('/products'),
                    'text' => 'الأصناف البيعية',
                ],
                [
                    'url' => route('products.transfeerProducts'),
                    'text' => 'سجل نقل الأصناف',
                ],
                [
                    'url' => '',
                    'text' => 'طلبات نقل جديد',
                ]
            ],
        ]);
    }



    public function submitTransfeerProducts(Request $request)
    {
        if ($request->branch_id == auth()->user()->branch_id) {
            return redirect()->back()->with(['faild'=>'لا يمكن اتمام العملية حيث أنك قد قمت بإختيار نفس الفرع الخاص بك!']);
        }
        $data = $request->except(['_token','product','Amount','transfeer_type','branch_id','request_branch','voucherType']);
        $data['user_id'] = auth()->user()->id;
        foreach ($request->product as $key => $value) {
            if ($request['transfeer_type'] == 'to') {
                $from_branch_id = $request->request_branch;
                $to_branch_id = $request->branch_id;
            } else {
                $from_branch_id = $request->branch_id;
                $to_branch_id = $request->request_branch;
            }
            $product = Product::find($value);
            if ($product->branch_amount($from_branch_id) < $request['Amount'][$key]) {
                return redirect()->back()->with(['faild'=>'لا يمكن نقل الكمية المختارة من المنتج: '.$product->title.' ('.$product->code.') حيث أن الكمية غير متوافرة!']);
            }
        }
        $data['from_branch'] = $from_branch_id;
        $data['to_branch'] = $to_branch_id;
        $data['date'] = date('Y-m-d');


        $voucher = transfeer_voucher::create($data);
        for ($i=0; $i < count($request->product); $i++) {
            $voucher_product = transfeer_voucher_item::create([
                'transfeer_voucher_id' => $voucher->id,
                'product_id' => $request['product'][$i],
                'amount' => $request['Amount'][$i]
            ]);
            // $product = Product::find($value);
            decreaseProductAmount($request['product'][$i],$data['from_branch'],$request['Amount'][$i]);
            increaseProductAmount($request['product'][$i],$data['to_branch'],$request['Amount'][$i]);

            $from_branch_account = checkProductAccountInBranch($request['product'][$i],$data['from_branch']);
            $to_branch_account = checkProductAccountInBranch($request['product'][$i],$data['to_branch']);

            // $total = ($voucher_product->product->getSalesCost() / $voucher_product->product->branch_amount($data['from_branch']))*$request['Amount'][$i];
            // /**
            //  * تسجيل قيمة نقل الأصناف
            //  */
            // //Insert into operations
            // $operation = Operation::create([
            //     'comment' => 'تسجيل قيمة نقل الصنف:'.$voucher_product->product->title.' بفاتورة نقل رقم: '.$voucher->id.' من فرع: '.$voucher->fromBranch->name.' إلى فرع: '.$voucher->toBranch->name,
            //     'date' => date('Y-m-d'),
            //     'linked_id' => $voucher->id,
            //     'type' => 'product_transfeer',
            //     'settlement' => 0
            // ]);

            // //Insert into entries
            // $details = [
            //     'operation_id' => $operation->id,
            //     'debit' => round($total,2),
            //     'account_tree_id' => $to_branch_account->id,
            //     'branch_id' => $to_branch_account->branch_id,
            //     'notes' => 'تسجيل قيمة نقل الصنف:'.$voucher_product->product->title.' بفاتورة نقل رقم: '.$voucher->id.' من فرع: '.$voucher->fromBranch->name.' إلى فرع: '.$voucher->toBranch->name
            // ];
            // Entry::create($details);

            // $details = [
            //     'operation_id' => $operation->id,
            //     'credit' => round($total,2),
            //     'account_tree_id' => $from_branch_account->id,
            //     'branch_id' => $from_branch_account->branch_id,
            //     'notes' => 'تسجيل قيمة نقل الصنف:'.$voucher_product->product->title.' بفاتورة نقل رقم: '.$voucher->id.' من فرع: '.$voucher->fromBranch->name.' إلى فرع: '.$voucher->toBranch->name
            // ];
            // Entry::create($details);
        }

        if ($voucher) {
            return redirect()->route('products.transfeerProducts')->with([
                'success'=>'تم ارسال الطلب بنجاح'
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }
}
