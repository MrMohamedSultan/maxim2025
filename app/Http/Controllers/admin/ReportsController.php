<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Expenses;
use App\Models\User;
use App\Models\Invoice;
use App\Models\Category;
use App\Models\roles;
use App\Models\SafesBanks;
use App\Models\InvoicePayments;
use App\Models\PurchasePayments;
use App\Models\Purchase;
use App\Models\MoneyTransfeers;
use App\Models\Partner;
use App\Models\AccountTree;
use App\Models\Operation;
use App\Models\Entry;
use App\Models\Product;
use App\Models\Clients;
use App\Models\Supplier;
use App\Exports\SalesReportExport;
use App\Exports\ClientsReportExport;
use App\Exports\InvoiceExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportsController extends Controller
{
    //
    public function accountsReport()
    {
        //check if authenticated
        if (!userCan('reports_accounts_view') && !userCan('reports_accounts_view_branch')) {
            return redirect()->route('admin.index')
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        return view('AdminPanel.reports.accounts',[
            'active' => 'accountsReport',
            'title' => trans('common.accountsReport'),
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => trans('common.accountsReport')
                ]
            ]
        ]);
    }
    public function userFollowUpsReport()
    {
        //check if authenticated
        if (!userCan('followups_view') && !userCan('followups_view_branch') && !userCan('followups_view_team') && !userCan('followups_view_mine_only')) {
            return redirect()->route('admin.index')
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        $user = auth()->user();
        if (isset($_GET['agent_id'])) {
            if ($_GET['agent_id'] != '') {
                $user = User::find($_GET['agent_id']);
                if ($user == '') {
                    return redirect()->route('admin.index')
                                        ->with('faild',trans('common.userNotFound'));
                }
            }
        }

        return view('AdminPanel.reports.followups.user',[
            'active' => 'userFollowUpsReport',
            'title' => trans('common.userFollowUpsReport'),
            'user' => $user,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => trans('common.userFollowUpsReport')
                ]
            ]
        ]);
    }
    public function teamFollowUpsReport()
    {
        //check if authenticated
        if (!userCan('followups_view') && !userCan('followups_view_branch') && !userCan('followups_view_team')) {
            return redirect()->route('admin.index')
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }

        return view('AdminPanel.reports.followups.team',[
            'active' => 'teamFollowUpsReport',
            'title' => trans('common.teamFollowUpsReport'),
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => trans('common.teamFollowUpsReport')
                ]
            ]
        ]);
    }
    public function branchFollowUpsReport()
    {
        //check if authenticated
        if (!userCan('followups_view') && !userCan('followups_view_branch')) {
            return redirect()->route('admin.index')
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }

        return view('AdminPanel.reports.followups.branch',[
            'active' => 'branchFollowUpsReport',
            'title' => trans('common.branchFollowUpsReport'),
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => trans('common.branchFollowUpsReport')
                ]
            ]
        ]);
    }

    public function employees_evaluations_report()
    {
        //check if authenticated
        if (!userCan('employees_team_evaluations_create') && !userCan('employees_evaluations_create')) {
            return redirect()->route('admin.index')
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        $list = [];
        $users = User::where('status','Active');
        if (userCan('employees_team_evaluations_create') && !userCan('employees_evaluations_create')) {
            $team_1st_leaders = User::where('leader_id',auth()->user()->id)->pluck('id')->toArray();
            $team_1st_leaders[] = auth()->user()->id;
            $users = $users->whereIn('leader_id',$team_1st_leaders)->get();
        }else {
            $users = $users->get();
        }
        return view('AdminPanel.reports.evaluations',[
            'active' => 'employees_evaluations_report',
            'title' => trans('common.employees_evaluations_report'),
            'users' => $users,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => trans('common.employees_evaluations_report')
                ]
            ]
        ]);
    }


    public function WarshaReport()
    {
        $warsha_report = Invoice::whereIn('position', ['warsha','warshaDone','warshaOut','warshaPinding']);
        $warsha_pinding = Invoice::whereIn('position', ['warshaPinding']);
        $warsha_working_on = Invoice::whereIn('position', ['warsha']);
        $warsha_done = Invoice::whereIn('position', ['warshaDone']);
        $warsha_out = Invoice::whereIn('position', ['warshaOut']);

        if (isset($_GET['fromDate']) && isset($_GET['toDate'])) {
            if ($_GET['fromDate'] != '' && $_GET['toDate'] != '') {
                if ($_GET['fromDate'] == $_GET['toDate']) {
                    $days = [$_GET['fromDate']];
                } else {
                    if (strtotime($_GET['fromDate']) < strtotime($_GET['toDate'])) {
                        $period = new \DatePeriod(
                            new \DateTime($_GET['fromDate']),
                            new \DateInterval('P1D'),
                            new \DateTime($_GET['toDate'])
                        );
                        $days = [];
                        foreach ($period as $key => $value) {
                            $days[] = $value->format('Y-m-d');
                        }
                    }
                }
            }
        }

        if (isset($days)) {
            $warsha_report = $warsha_report->whereIn('InvoiceDate',$days);
            $warsha_pinding = $warsha_pinding->whereIn('InvoiceDate',$days);
            $warsha_working_on = $warsha_working_on->whereIn('InvoiceDate',$days);
            $warsha_done = $warsha_done->whereIn('InvoiceDate',$days);
            $warsha_out = $warsha_out->whereIn('InvoiceDate',$days);
        }

        if (isset($_GET['warsha_employee'])) {
            if ($_GET['warsha_employee'] != 'all') {
                $warsha_employee = $_GET['warsha_employee'];
            }
        }

        $warsha_report = $warsha_report->orderBy('id','desc')->paginate(25);
        $warsha_pinding = $warsha_pinding->count();
        $warsha_working_on = $warsha_working_on->count();
        $warsha_done = $warsha_done->count();
        $warsha_out = $warsha_out->count();

        $warsha_employees = User::where('warshaPosition', 'yes')->pluck('name','id')->all();
        return view('AdminPanel.reports.WarshaReport', [
            'title' => 'تقرير الورشة',
            'active' => 'WarshaReport',
            'warsha_report' => $warsha_report,
            'warsha_pinding' => $warsha_pinding,
            'warsha_working_on' => $warsha_working_on,
            'warsha_done' => $warsha_done,
            'warsha_out' => $warsha_out,
            'warsha_employees' => $warsha_employees,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'تقرير الورشة',
                ]
            ],
        ]);
    }



    public function monthlyFullReport()
    {
        return view('AdminPanel.reports.monthlyFullReport', [
            'title' => 'التقرير الشهري الشامل',
            'active' =>  'full_monthly_report',
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'التقرير الشامل',
                ]
            ],
        ]);
    }

    public function sales()
    {
        $invoices = Invoice::where('Type','sale');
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
        $invoices = $invoices->whereIn('InvoiceDate',$thisPeriod)->get();
        // return $thisPeriod;
        return view('AdminPanel.reports.sales')->with([
            'title' => 'تقرير المبيعات',
            'active' => 'SalesReport',
            'invoices' => $invoices,
            'thisPeriod' => $thisPeriod,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'التقارير'
                ],
                [
                    'url' => '',
                    'text' => 'تقرير المبيعات والإيجارات'
                ]
            ],
        ]);
    }
    public function SalesReportExport()
    {
        $cate_id = $_GET['cate_id'];
        $cate = Category::find($cate_id);
        $year = $_GET['year'];

        $months = monthArray();

        $reportLines = [
            [
                'title' => 'الشهر',
            ],
            [
                'title' => 'اجمالى الايجارات',
            ],
            [
                'title' => 'عدد الفساتين المستاجره',
            ],
            [
                'title' => 'اجمالى المبيعات',
            ],
            [
                'title' => 'عدد الفساتين المباعه',
            ],
            [
                'title' => 'اجمالى مبلغ ايجارات وبيع',
            ],
            [
                'title' => 'كميه المباع والمستاجر',
            ],
            [
                'title' => 'متوسط سعر الايجار',
            ],
            [
                'title' => 'متوسط سعر البيع',
            ]
        ];
        foreach ($months as $key => $month) {
            $reportLines[0][$key] = $month;
        }
        foreach ($months as $key => $month) {
            $reportLines[1][$key] = $cate->totals($key,$year)['total_rentals_money'] ?? 0;
        }
        foreach ($months as $key => $month) {
            $reportLines[2][$key] = $cate->totals($key,$year)['total_rentals_quantity'] ?? 0;
        }
        foreach ($months as $key => $month) {
            $reportLines[3][$key] = $cate->totals($key,$year)['total_sales_money'] ?? 0;
        }
        foreach ($months as $key => $month) {
            $reportLines[4][$key] = $cate->totals($key,$year)['total_sales_quantity'] ?? 0;
        }
        foreach ($months as $key => $month) {
            $reportLines[5][$key] = $cate->totals($key,$year)['total_rentals_sales_money'] ?? 0;
        }
        foreach ($months as $key => $month) {
            $reportLines[6][$key] = $cate->totals($key,$year)['total_rentals_sales_quantity'] ?? 0;
        }
        foreach ($months as $key => $month) {
            $reportLines[7][$key] = $cate->totals($key,$year)['average_rentals_price'] ?? 0;
        }
        foreach ($months as $key => $month) {
            $reportLines[8][$key] = $cate->totals($key,$year)['average_sales_price'] ?? 0;
        }
        return Excel::download(new SalesReportExport($reportLines), 'report_'.$cate->name.'_'.date("Y-m-d").'.xlsx');
    }

    public function safes()
    {
        if (!userCan('safes_view')) {
            return redirect()->route('admin.Stats')
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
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

        }
        $id = SafesBanks::pluck('id')->toArray();
        //المبيعات وإيراداتها
        $todaySalePaids = InvoicePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->where(['Type'=>'sale', 'Status'=>'new'])->get();
        $TotalTodaySaleInvoices = Invoice::whereIn('InvoiceDate', $today)->where(['Type'=>'sale', 'Status'=>'new'])->sum('Total');
        $TotalTodaySalePaids = InvoicePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->where(['Type'=>'sale', 'Status'=>'new'])->sum('amount');

        //الإيجارات وإيراداتها
        $todayRentPaids = InvoicePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->where(['Type'=>'rent', 'Status'=>'new'])->get();
        $TotalTodayRentInvoices = Invoice::whereIn('InvoiceDate', $today)->where(['Type'=>'rent', 'Status'=>'new'])->sum('Total');
        $TotalTodayRentPaids = InvoicePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->where(['Type'=>'rent', 'Status'=>'new'])->sum('amount');

        //مردودات ومرتجعاتها
        $todayReturnPaids = InvoicePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->whereIn('Type', ['return_sale','return_rent'])->get();
        $TotalTodayReturnInvoices = Invoice::whereIn('InvoiceDate', $today)->whereIn('Type', ['return_sale','return_rent'])->sum('Total');
        $TotalTodayReturnPaids = InvoicePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->whereIn('Type', ['return_sale','return_rent'])->sum('amount');

        //مشتريات ومدفوعاتها
        $todayPurchasePaids = PurchasePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->whereIn('type', ['new','inAdvance','down_payment'])->get();
        $TotalTodayPurchases = Purchase::whereIn('invoice_date', $today)->where('Type', 'new')->sum('total');
        $TotalTodayPurchasePaids = PurchasePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->whereIn('type',  ['new','inAdvance','down_payment'])->sum('amount');

        //مردودات مشتريات ومدفوعاتها
        $todayPurchaseReturnsPaids = PurchasePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->where('Type', 'return')->get();
        $TotalTodayPurchaseReturns = Purchase::whereIn('invoice_date', $today)->where('Type', 'return')->sum('total');
        $TotalTodayPurchaseReturnsPaids = PurchasePayments::whereIn('PaymentDate', $today)->whereIn('safeID',$id)->where('Type', 'return')->sum('amount');

        $expenses = Expenses::whereIn('ExpenseDate', $today)->whereIn('safe_id',$id)->get();
        $TotalExpenses = Expenses::whereIn('ExpenseDate', $today)->whereIn('safe_id',$id)->sum('Expense');
        // return $TotalExpenses;
        return view('AdminPanel.accounts.reports.safes', [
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
            'active' =>  'full_safes',
            'title' => 'تقرير الخزينة',
            'breadcrumbs' => [
                [
                    'url' => route('admin.safes'),
                    'text' => 'إدارة الخزائن',
                ],
                [
                    'url' => '',
                    'text' => 'تقرير إجمالي الخزائن ',
                ]
            ],
        ]);
    }


    public function products()
    {
        if (!userCan('view_products_moves_report')) {
            return redirect()->back()
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }

        $products = Product::orderBy('id','desc');
        if (isset($_GET['productCode'])) {
            if ($_GET['productCode'] != '') {
                $products = $products->where('code',$_GET['productCode']);
            }
        }
        if (isset($_GET['supplier_id'])) {
            if ($_GET['supplier_id'] != '') {
                $supplier = Supplier::find($_GET['supplier_id']);
                if ($supplier != '') {
                    if ($supplier->purchases()->count() > 0) {
                        $productIds = $supplier->purchases()
                                                ->with('purchaseProducts:purchase_id,product_id')
                                                ->get()
                                                ->flatMap(function ($purchase) {
                                                    return $purchase->purchaseProducts->pluck('product_id');
                                                })
                                                ->unique()
                                                ->values()
                                                ->all();
                    }
                }
                $products = $products->whereIn('id',$productIds);
            }
        }
        $products = $products->get();

        return view('AdminPanel.accounts.reports.products', [
            'products' =>  $products,
            'active' =>  'full_safes',
            'title' => 'تقرير حركة الأصناف',
            'breadcrumbs' => [
                [
                    'url' => route('admin.products.index'),
                    'text' => 'إدارة الأصناف',
                ],
                [
                    'url' => '',
                    'text' => 'تقرير حركة الأصناف ',
                ]
            ],
        ]);
    }


    public function productsDelivery()
    {
        if (!userCan('view_deliver_products_report_all') && !userCan('view_deliver_products_report_branch')) {
            return redirect()->back()
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        $invoices = Invoice::query();
        if (isset($_GET['invoiceId'])) {
            if ($_GET['invoiceId'] != '') {
                $invoices = $invoices->where('id',$_GET['invoiceId']);
            }
        }
        if (isset($_GET['from_date'])) {
            if ($_GET['from_date'] != '') {
                $invoices = $invoices->whereDate('created_at','>=',$_GET['from_date']);
            }
        }
        if (isset($_GET['to_date'])) {
            if ($_GET['to_date'] != '') {
                $invoices = $invoices->whereDate('created_at','<=',$_GET['to_date']);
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
        $invoices = $invoices->where(['isDelivered'=>'no'])->orderByRaw("STR_TO_DATE(WeddingDate, '%Y-%m-%d') ASC")->get();
        return view('AdminPanel.accounts.reports.invoicesDelivery', [
            'invoices' =>  $invoices,
            'active' =>  'deliver_products_report',
            'title' => 'تقرير تسليمات العملاء',
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'تقرير تسليمات العملاء',
                ]
            ],
        ]);
    }
    public function productsDeliveryExport()
    {
        $invoices = Invoice::query();
        if (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {
            $invoices = $invoices->whereBetween('created_at', [$_GET['from_date'], $_GET['to_date'] . ' 23:59:59']);
        } elseif (!empty($_GET['from_date'])) {
            $invoices = $invoices->where('created_at', '>=', $_GET['from_date']);
        } elseif (!empty($_GET['to_date'])) {
            $invoices = $invoices->where('created_at', '<=', $_GET['to_date'] . ' 23:59:59');
        }
        $invoices = $invoices->where(['isDelivered'=>'no'])->orderByRaw("STR_TO_DATE(WeddingDate, '%Y-%m-%d') ASC")->get();

        return Excel::download(new InvoiceExport($invoices), 'report_deliver_products_'.date("Y-m-d").'.xlsx');
    }

    public function clients()
    {
        $clients = Clients::orderBy('id','asc');
        if (isset($_GET['name'])) {
            if ($_GET['name'] != '') {
                $clients = $clients->where('name','LIKE','%'.$_GET['name'].'%');
            }
        }
        if (isset($_GET['phone'])) {
            if ($_GET['phone'] != '') {
                $clients = $clients->where('phone',$_GET['phone'])
                                    ->orWhere('cellphone',$_GET['phone']);
            }
        }
        if (isset($_GET['birth_date'])) {
            if ($_GET['birth_date'] != '') {
                $clients = $clients->where('birth_date',$_GET['birth_date']);
            }
        }
        if (isset($_GET['wedding_date'])) {
            if ($_GET['wedding_date'] != '') {
                $clients = $clients->where('wedding_date',$_GET['wedding_date']);
            }
        }
        $clients = $clients->paginate(25);
        return view('AdminPanel.reports.clients')->with([
            'active' => 'ClientsReport',
            'title' => 'تقرير العملاء',
            'clients' => $clients,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'إدارة العملاء'
                ],
                [
                    'url' => '',
                    'text' => 'تقرير العملاء'
                ]
            ],
        ]);
    }
    public function clientDetails($id)
    {
        $client = Clients::find($id);
        $invoices = $client->sales;
        $payments = $client->payments;
        $rows = $invoices->concat($payments)->sortBy('created_at');

        // Debugging output
        // return $rows;

        return view('AdminPanel.reports.clientDetails')->with([
            'active' => 'ClientsReport',
            'title' => 'تقرير العملاء',
            'client' => $client,
            'rows' => $rows,
            'breadcrumbs' => [
                [
                    'url' => route('admin.clients'),
                    'text' => 'إدارة العملاء'
                ],
                [
                    'url' => route('admin.management.reports.clients'),
                    'text' => 'تقرير العملاء'
                ],
                [
                    'url' => '',
                    'text' => $client->Name
                ]
            ],
        ]);
    }
    public function ClientsReportExport()
    {
        $clients = Clients::orderBy('id','asc');
        if (isset($_GET['name'])) {
            if ($_GET['name'] != '') {
                $clients = $clients->where('Name','LIKE','%'.$_GET['name'].'%');
            }
        }
        if (isset($_GET['phone'])) {
            if ($_GET['phone'] != '') {
                $clients = $clients->where('phone',$_GET['phone'])
                                    ->orWhere('cellphone',$_GET['phone']);
            }
        }
        if (isset($_GET['birth_date'])) {
            if ($_GET['birth_date'] != '') {
                $clients = $clients->where('birth_date',$_GET['birth_date']);
            }
        }
        if (isset($_GET['wedding_date'])) {
            if ($_GET['wedding_date'] != '') {
                $clients = $clients->where('wedding_date',$_GET['wedding_date']);
            }
        }
        $clients = $clients->get();

        $reportLines = [
            [
                'name' => 'الإسم',
                'phone' => 'الهاتف',
                'mobile' => 'المحمول',
                'address' => 'العنوان',
                'sales' => 'المبيعات',
                'returns' => 'المرتجعات',
                'net_sales' => 'صافي المبيعات',
                'payments' => 'المدفوعات',
                'balance' => 'الرصيد'
            ]
        ];
        foreach ($clients as $key => $client) {
            $reportLines[] = [
                'name' => $client->Name,
                'phone' => $client->phone,
                'mobile' => $client->cellphone,
                'address' => $client->address,
                'sales' => $client->salesTotals()['totalSalesAfterDiscount'],
                'returns' => $client->salesTotals()['totalReturns'],
                'net_sales' => $client->salesTotals()['netSales'],
                'payments' => $client->paymentsTotal()['salesPayments'],
                'balance' => $client->paymentsTotal()['net']
            ];
        }
        return Excel::download(new ClientsReportExport($reportLines), 'report_clients_'.date("Y-m-d").'.xlsx');
    }
}
