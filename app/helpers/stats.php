<?php
use Carbon\Carbon;
function daysForChart($month = null, $year = null)
{
    $thisMonthDaysChart = '';
    $thisMonthDaysCount = cal_days_in_month(CAL_GREGORIAN,$month,$year);
    for ($i=1; $i <= $thisMonthDaysCount; $i++) {
        $thisMonthDaysChart .= $i;
        if ($i<$thisMonthDaysCount) {
            $thisMonthDaysChart .= ',';
        }
    }
    return $thisMonthDaysChart;
}

function monthsForThisYear($year = null)
{
    $monthsArray = [];
    for ($i=1; $i <= 12; $i++) {
        $thisMonth = str_pad($i, 2, '0', STR_PAD_LEFT);
        if ($year == date('Y')) {
            if ($thisMonth <= date('m')) {
                $monthsArray[] = $thisMonth;
            }
        } else {
            $monthsArray[] = $thisMonth;
        }

    }
    return $monthsArray;
}
function allMonthsArray($year = null)
{
    $StartDate = strtotime("Dec 2020");
    $StopDate = strtotime(date('M Y'));
    $current = $StartDate;
    $ret = array();

    while( $current<$StopDate ){

        $next = date('Y-M-01', $current) . "+1 month";
        $current = strtotime($next);
        $ret[] = date('Y-M-01', $current);
    }

    return array_reverse($ret);
}


function expensesForChart($branch = 'all', $month = null, $year = null)
{
    $ExpensesChart = '';
    $thisMonthDaysCount = cal_days_in_month(CAL_GREGORIAN,$month,$year);
    for ($i=1; $i <= $thisMonthDaysCount; $i++) {
        $day = $year.'-'.$month.'-'.str_pad($i, 2, '0', STR_PAD_LEFT);
        if ($branch == 'all') {
            $dayExpenses = App\Models\Expenses::whereNotIn('Type',['transfeerToAnother'])->where('ExpenseDate',$day)->sum('Expense');
        } else {
            $dayExpenses = App\Models\Expenses::whereNotIn('Type',['transfeerToAnother'])->where('branch_id',$branch)->where('ExpenseDate',$day)->sum('Expense');
        }
        $ExpensesChart .= $dayExpenses;
        if ($i<$thisMonthDaysCount) {
            $ExpensesChart .= ',';
        }
    }
    return $ExpensesChart;
}

function revenueForChart($branch = 'all',$month = null, $year = null)
{
    $RevenueChart = '';
    $thisMonthDaysCount = cal_days_in_month(CAL_GREGORIAN,$month,$year);
    for ($i=1; $i <= $thisMonthDaysCount; $i++) {
        $day = $year.'-'.$month.'-'.str_pad($i, 2, '0', STR_PAD_LEFT);
        if ($branch == 'all') {
            $dayRevenue = App\Models\Revenues::whereNotIn('Type',['transfeerFromAnother'])->where('Date',$day)->sum('amount');
        } else {
            $dayRevenue = App\Models\Revenues::whereNotIn('Type',['transfeerFromAnother'])->where('branch_id',$branch)->where('Date',$day)->sum('amount');
        }
        $RevenueChart .= $dayRevenue;
        if ($i<$thisMonthDaysCount) {
            $RevenueChart .= ',';
        }
    }
    return $RevenueChart;
}
function expensesTotals($branch = 'all',$month = null, $year = null)
{
    $totalManagmentExpenses = App\Models\Expenses::whereNotIn('Type',['withdrawal','transfeerToAnother'])
                                            ->whereIn('month',$month)
                                            ->where('year',$year);
    $totalSalariesExpenses = App\Models\SalaryRequest::whereIn('month',$month)
                                                ->where('year',$year);
    $totalWithdrawalExpenses = App\Models\Expenses::where('Type','withdrawal')
                                            ->whereIn('month',$month)
                                            ->where('year',$year);

    $yearManagmentExpenses = App\Models\Expenses::whereNotIn('Type',['withdrawal','transfeerToAnother'])
                                            ->where('year',$year);
    $yearSalariesExpenses = App\Models\SalaryRequest::where('year',$year);
    $yearWithdrawalExpenses = App\Models\Expenses::where('Type','withdrawal')
                                            ->where('year',$year);

    if ($branch != 'all') {
        $totalManagmentExpenses = $totalManagmentExpenses->where('branch_id',$branch);
        $totalSalariesExpenses = $totalSalariesExpenses->where('branch_id',$branch);
        $totalWithdrawalExpenses = $totalWithdrawalExpenses->where('branch_id',$branch);

        $yearManagmentExpenses = $yearManagmentExpenses->where('branch_id',$branch);
        $yearSalariesExpenses = $yearSalariesExpenses->where('branch_id',$branch);
        $yearWithdrawalExpenses = $yearWithdrawalExpenses->where('branch_id',$branch);
    }

    $totalManagmentExpenses = $totalManagmentExpenses->sum('Expense');
    $totalSalariesExpenses = $totalSalariesExpenses->sum('DeliveredSalary');
    $totalWithdrawalExpenses = $totalWithdrawalExpenses->sum('Expense');

    $yearManagmentExpenses = $yearManagmentExpenses->sum('Expense');
    $yearSalariesExpenses = $yearSalariesExpenses->sum('DeliveredSalary');
    $yearWithdrawalExpenses = $yearWithdrawalExpenses->sum('Expense');

    return [
        'management' => $totalManagmentExpenses,
        'salaries' => $totalSalariesExpenses,
        'withdrawal' => $totalWithdrawalExpenses,
        'total' => $totalManagmentExpenses + $totalSalariesExpenses + $totalWithdrawalExpenses,
        'yearTotal' => $yearManagmentExpenses + $yearSalariesExpenses + $yearWithdrawalExpenses
    ];
}
function revenuesTotals($branch = 'all',$month = 'all', $year = 'all')
{
    $month_revenues = App\Models\Revenues::whereNotIn('Type',['transfeerFromAnother','deposits'])
                                            ->whereIn('month',$month)
                                            ->where('year',$year);
    $totalDeposits = App\Models\Revenues::where('Type','deposits')
                                            // ->where('month',$month)
                                            ->where('year',$year);

    $yearRevenues = App\Models\Revenues::whereNotIn('Type',['transfeerFromAnother','deposits'])->where('year',$year);
    $yearDeposits = App\Models\Revenues::where('Type','deposits')->where('year',$year);

    if ($branch != 'all') {
        $month_revenues = $month_revenues->where('branch_id',$branch);
        $totalDeposits = $totalDeposits->where('branch_id',$branch);

        $yearRevenues = $yearRevenues->where('branch_id',$branch);
        $yearDeposits = $yearDeposits->where('branch_id',$branch);
    }

    $month_revenues = 0;
    $totalDeposits = 0;

    $yearRevenues = 0;
    $yearDeposits = 0;

    return [
        'month_revenues' => $month_revenues,
        'deposits' => $totalDeposits,
        'total' => $yearRevenues + $totalDeposits,
        'year_revenues' => $yearRevenues
    ];
}
function teamFollowupsStats($leader,$month = null, $year = null)
{
    $thisMonth = date('m');
    $thisYear = date('Y');
    if ($month != null) {
        $thisMonth = $month;
    }
    if ($year != null) {
        $thisYear = $year;
    }
    $teamMembers[] = $leader;
    $myTeam = App\Models\User::where('status','Active')->where('leader',$leader)->get();
    foreach ($myTeam as $myTeamKey => $myTeamV) {
        $teamMembers[] = $myTeamV['id'];
    }
    $followUps = App\Models\ClientFollowUps::where('status','Done')
                                ->where('month',$month)
                                ->where('year',$year)
                                ->whereIn('UID',$teamMembers)->get();
    $list = [
        'Mail' => $followUps->where('contactingType','Mail')->count(),
        'Call' => $followUps->where('contactingType','Call')->count(),
        'InVisit' => $followUps->where('contactingType','InVisit')->count(),
        'OutVisit' => $followUps->where('contactingType','OutVisit')->count(),
        'UnitVisit' => $followUps->where('contactingType','UnitVisit')->count()
    ];

    return $list;
}
function teamMonthFollowupsStats($leader,$month = null, $year = null)
{
    $numbers = [
        'Mail' => '',
        'Call' => '',
        'InVisit' => '',
        'OutVisit' => '',
        'UnitVisit' => ''
    ];
    $thisMonthDaysCount = cal_days_in_month(CAL_GREGORIAN,$month,$year);
    $teamMembers[] = $leader;
    $myTeam = App\Models\User::where('status','Active')->where('leader',$leader)->get();
    foreach ($myTeam as $myTeamKey => $myTeamV) {
        $teamMembers[] = $myTeamV['id'];
    }
    for ($i=1; $i <= $thisMonthDaysCount; $i++) {
        $day = $year.'-'.$month.'-'.$i;
        $followUps = App\Models\ClientFollowUps::where('status','Done')
                                    ->where('contactingDateTime',$day)
                                    ->where('year',$year)
                                    ->whereIn('UID',$teamMembers)->get();
        $emails = $followUps->where('contactingType','Mail')->count();
        $numbers['Mail'] .= $emails;
        if ($i<$thisMonthDaysCount) {
            $numbers['Mail'] .= ',';
        }

        $Calls = $followUps->where('contactingType','Call')->count();
        $numbers['Call'] .= $Calls;
        if ($i<$thisMonthDaysCount) {
            $numbers['Call'] .= ',';
        }

        $InVisits = $followUps->where('contactingType','InVisit')->count();
        $numbers['InVisit'] .= $InVisits;
        if ($i<$thisMonthDaysCount) {
            $numbers['InVisit'] .= ',';
        }

        $OutVisits = $followUps->where('contactingType','OutVisit')->count();
        $numbers['OutVisit'] .= $OutVisits;
        if ($i<$thisMonthDaysCount) {
            $numbers['OutVisit'] .= ',';
        }

        $UnitVisits = $followUps->where('contactingType','UnitVisit')->count();
        $numbers['UnitVisit'] .= $UnitVisits;
        if ($i<$thisMonthDaysCount) {
            $numbers['UnitVisit'] .= ',';
        }
    }
    return $numbers;
}
function branchFollowupsStats($branch,$month = null, $year = null)
{
    $thisMonth = date('m');
    $thisYear = date('Y');
    if ($month != null) {
        $thisMonth = $month;
    }
    if ($year != null) {
        $thisYear = $year;
    }
    if ($branch == 'all') {
        $followUps = App\Models\ClientFollowUps::where('status','Done')
                                    ->where('month',$month)
                                    ->where('year',$year)->get();
    } else {
        $branchMembers[] = $branch;
        $mybranch = App\Models\User::where('status','Active')->where('branch_id',$branch)->get();
        foreach ($mybranch as $mybranchKey => $mybranchV) {
            $branchMembers[] = $mybranchV['id'];
        }
        $followUps = App\Models\ClientFollowUps::where('status','Done')
                                    ->where('month',$month)
                                    ->where('year',$year)
                                    ->whereIn('UID',$branchMembers)->get();
    }

    $list = [
        'Mail' => $followUps->where('contactingType','Mail')->count(),
        'Call' => $followUps->where('contactingType','Call')->count(),
        'InVisit' => $followUps->where('contactingType','InVisit')->count(),
        'OutVisit' => $followUps->where('contactingType','OutVisit')->count(),
        'UnitVisit' => $followUps->where('contactingType','UnitVisit')->count()
    ];

    return $list;
}
function branchMonthFollowupsStats($branch,$month = null, $year = null)
{
    $numbers = [
        'Mail' => '',
        'Call' => '',
        'InVisit' => '',
        'OutVisit' => '',
        'UnitVisit' => ''
    ];
    $thisMonthDaysCount = cal_days_in_month(CAL_GREGORIAN,$month,$year);
    if ($branch == 'all') {
        $mybranch = App\Models\User::where('status','Active')->get();
        foreach ($mybranch as $mybranchKey => $mybranchV) {
            $branchMembers[] = $mybranchV['id'];
        }
    }else {
        $branchMembers[] = $branch;
        $mybranch = App\Models\User::where('status','Active')->where('branch_id',$branch)->get();
        foreach ($mybranch as $mybranchKey => $mybranchV) {
            $branchMembers[] = $mybranchV['id'];
        }
    }
    for ($i=1; $i <= $thisMonthDaysCount; $i++) {
        $day = $year.'-'.$month.'-'.$i;
        $followUps = App\Models\ClientFollowUps::where('status','Done')
                                    ->where('contactingDateTime',$day)
                                    ->where('year',$year)
                                    ->whereIn('UID',$branchMembers)->get();
        $emails = $followUps->where('contactingType','Mail')->count();
        $numbers['Mail'] .= $emails;
        if ($i<$thisMonthDaysCount) {
            $numbers['Mail'] .= ',';
        }

        $Calls = $followUps->where('contactingType','Call')->count();
        $numbers['Call'] .= $Calls;
        if ($i<$thisMonthDaysCount) {
            $numbers['Call'] .= ',';
        }

        $InVisits = $followUps->where('contactingType','InVisit')->count();
        $numbers['InVisit'] .= $InVisits;
        if ($i<$thisMonthDaysCount) {
            $numbers['InVisit'] .= ',';
        }

        $OutVisits = $followUps->where('contactingType','OutVisit')->count();
        $numbers['OutVisit'] .= $OutVisits;
        if ($i<$thisMonthDaysCount) {
            $numbers['OutVisit'] .= ',';
        }

        $UnitVisits = $followUps->where('contactingType','UnitVisit')->count();
        $numbers['UnitVisit'] .= $UnitVisits;
        if ($i<$thisMonthDaysCount) {
            $numbers['UnitVisit'] .= ',';
        }
    }
    return $numbers;
}

function homeStates()
{
    return [
        'todayClients' => App\Models\Clients::whereDate('created_at', Carbon::today())->count(),
        'monthClients' => App\Models\Clients::whereMonth('created_at', Carbon::now()->month)->count(),
        'monthDisqualifiedClients' => App\Models\Clients::where('status','disqualified')->whereMonth('created_at', Carbon::now()->month)->count(),
        'monthLostClients' => App\Models\Clients::where('status','lost')->whereMonth('created_at', Carbon::now()->month)->count(),
        'monthCurrentClients' => App\Models\Clients::where('status','current')->whereMonth('created_at', Carbon::now()->month)->count(),
        'monthRevenue' => 0,
        'monthExpenses' => App\Models\Expenses::whereMonth('created_at', Carbon::now())->sum('Expense'),
        'monthNet' =>0 - App\Models\Expenses::whereMonth('created_at', Carbon::now())->sum('Expense')
    ];
}

function clientsPageStats($month, $year, $employee = 'all', $source = 'all', $service = 'all')
{
    $sourceClients = App\Models\Clients::where('status','!=','current');
    if ($month != 'all') {
        $sourceClients = $sourceClients->whereMonth('updated_at',$month);
    }
    if ($year != 'all') {
        $sourceClients = $sourceClients->whereYear('updated_at',$year);
    }
    $sourceClients = $sourceClients->get();

    if ($employee != 'all') {
        $sourceClients = $sourceClients->where('UID',$employee);
    }
    if ($source != 'all') {
        $sourceClients = $sourceClients->where('referral',$source);
    }
    foreach (clientStatusArray() as $key => $value) {
        $list[$key] = $sourceClients->where('status',$key)->count();
    }
    // $list = [
    //     'open' => $sourceClients->where('status','open')->count(),
    //     'opportunity' => $sourceClients->where('status','opportunity')->count(),
    //     'preparingProposal' => $sourceClients->where('status','preparingProposal')->count(),
    //     'proposal' => $sourceClients->where('status','proposal')->count(),
    //     'lost' => $sourceClients->where('status','lost')->count(),
    //     'delayed' => $sourceClients->where('status','delayed')->count()
    // ];
    return $list;
}

function cotractsPageStats($month, $year, $agent = 'all', $client = 'all')
{
    $contracts = App\Models\ClientContracts::where('status','!=','cancel');
    if ($month != 'all') {
        $contracts = $contracts->where('month',$month);
    }
    if ($year != 'all') {
        $contracts = $contracts->where('year',$year);
    }
    if (isset($_GET['paymentStatus'])) {
        if ($_GET['paymentStatus'] == 'noPayment') {
            $contracts = $contracts->doesntHave('payments');
        }
        if ($_GET['paymentStatus'] == 'partialPayment') {
            $contracts = $contracts->whereColumn('paid','<', 'Total');
        }
        if ($_GET['paymentStatus'] == 'donePayment') {
            $contracts = $contracts->whereColumn('paid','=', 'Total');
        }
    }
    $contracts = $contracts->get();

    if ($agent != 'all') {
        $contracts = $contracts->where('AgentID',$agent);
    }
    if ($client != 'all') {
        $contracts = $contracts->where('ClientID',$client);
    }
    $list = [];
    $list['total'] = $contracts->count();
    $ids = $contracts->pluck('id')->toArray();
    $payments = App\Models\Revenues::whereIn('contract_id',$ids)->sum('amount');
    $list['payments'] = [
        'total' => number_format($contracts->sum('Total')),
        'paid' => number_format($payments),
        'rest' => number_format($contracts->sum('Total') - $payments)
    ];
    foreach (contractStatusList('ar') as $key => $value) {
        $list[$key] = $contracts->where('Status',$key)->count();
    }
    return $list;
}




function getUserStatistics($userID){
    // for casher
    //get latest accepted shift for login user
    $latestConfirmedShift = App\Models\Shift::where(['user_id'=> $userID, 'isConfirmed'=>'yes'])->latest()->first();
    $user = App\Models\User::find($userID);
    $safe_id = 0;
    if ($user != '') {
        $safe_id = $user->safe->id ?? '';
    }
    //check if we have shifts
    if ($latestConfirmedShift != '') {
        $latestDateTime = $latestConfirmedShift->updated_at;
    } else {
        $latestDateTime = Carbon::parse('2021-01-29 12:45:16')->startOfYear()->toDateTimeString();
    }
    //اجمالي فواتير المبيعات + اجمالي المحصل
    $UserShiftSaleInvoices = App\Models\Invoice::where('InvoiceDate', date('Y-m-d'))
                                            ->where('Type','sale')->where('Status','new')->get();
    $UserTotalShiftSaleInvoices = App\Models\Invoice::where('InvoiceDate', date('Y-m-d'))
                                            ->where('Type','sale')->where('Status','new')->sum('Total') -
                                    App\Models\Invoice::where('InvoiceDate', date('Y-m-d'))
                                            ->where('Type','sale')->where('Status','new')->sum('Discount');
    $UserTotalShiftSalePaids = App\Models\InvoicePayments::where('PaymentDate', date('Y-m-d'))
                                            ->where('Type','sale')
                                            ->where('Status','new')
                                            ->where('EmployeeID',$userID)->sum('amount');

    //اجمالي فواتير التأجير + اجمالي المحصل
    $UserShiftRentInvoices = App\Models\Invoice::where('InvoiceDate', date('Y-m-d'))
                                        ->where('Type','rent')->where('Status','new')->get();
    $UserTotalShiftRentInvoices = App\Models\Invoice::where('InvoiceDate', date('Y-m-d'))
                                        ->where('Type','rent')->where('Status','new')->sum('Total') -
                                    App\Models\Invoice::where('InvoiceDate', date('Y-m-d'))
                                        ->where('Type','rent')->where('Status','new')->sum('Discount');
    $UserTotalShiftRentPaids = App\Models\InvoicePayments::where('PaymentDate', date('Y-m-d'))
                                        ->where('Type','rent')
                                        ->where('Status','new')
                                        ->where('EmployeeID',$userID)->sum('amount');
    //إجمالي ما تم تحصيله نقداً
    $UserTotalShiftCashPayments = App\Models\InvoicePayments::where('PaymentDate', date('Y-m-d'))
                                                        ->whereIn('Type',['sale', 'rent'])
                                                        ->where('EmployeeID',$userID)
                                                        ->where('paymentMethod','cash')
                                                        ->sum('amount');

    //اجمالي المرتجعات المبيعات والتأجير + اجمالي المدفوع
    $UserShiftReturnInvoices = App\Models\Invoice::whereDate('created_at', today())->where(['Status'=>'return'])->get();
    $TotalShiftSaleReturn = App\Models\InvoicePayments::whereDate('created_at', today())->where('Type','return_sale')->whereIn('Status',['new','done'])->sum('amount');
    $TotalShiftRentReturn = App\Models\InvoicePayments::whereDate('created_at', today())->where('Type','return_rent')->whereIn('Status',['new','done'])->sum('amount');
    $UserTotalShiftReturnPaids = App\Models\InvoicePayments::whereDate('created_at', today())->whereIn('Type',['return_sale','return_rent'])->whereIn('Status',['new','done'])->where('EmployeeID',$userID)->sum('amount');
    //اجمالي المشتريات + اجمالي المدفوع
    $UserShiftPurchases = App\Models\Purchase::whereDate('created_at', today())->where(['type'=>'new'])->get();
    $UserTotalShiftPurchases = App\Models\Purchase::whereDate('created_at', today())->where(['type'=>'new'])->sum('total');
    $UserTotalShiftPurchasePaids = App\Models\PurchasePayments::whereDate('created_at', today())->where(['type'=>'new', 'EmployeeID'=>$userID])->sum('amount');
    //اجمالي مرتجعات المشتريات + اجمالي المحصل
    $UserShiftPurchaseReturns = App\Models\Purchase::whereDate('created_at', today())->where(['type'=>'return'])->get();
    $UserTotalShiftPurchaseReturns = App\Models\Purchase::whereDate('created_at', today())->where(['type'=>'return'])->sum('total');
    $UserTotalShiftPurchaseReturnsPaids = App\Models\PurchasePayments::whereDate('created_at', today())->where(['type'=>'return', 'EmployeeID'=>$userID])->sum('amount');
    //سلفيات
    $UserAdvanceDeductions = App\Models\SalariesDeductions::where('UID',$userID)->whereDate('created_at', today())->where(['Type'=>'Advance'])->where('UID',$userID)->get();
    $UserTotalAdvanceDeductions = App\Models\SalariesDeductions::where('UID',$userID)->whereDate('created_at', today())->where(['Type'=>'Advance'])->where('UID',$userID)->sum('Deduction');
    // المصروفات
    $UserExpenses = App\Models\Expenses::where('ExpenseDate', date('Y-m-d'))->where('UID',$userID)->get();
    $UserTotalExpenses = App\Models\Expenses::where('ExpenseDate', date('Y-m-d'))->where('UID',$userID)->sum('Expense');

    //for salesMan
    $salesManSaleInvoices = App\Models\Invoice::whereDate('created_at', today())->where(['Status'=>'sale', 'Type'=>'new', 'EmployeeID'=>$userID])->get();
    $salesManRentInvoices = App\Models\Invoice::whereDate('created_at', today())->where(['Status'=>'rent', 'Type'=>'new', 'EmployeeID'=>$userID])->get();
    $salesManReturnInvoices = App\Models\Invoice::whereDate('created_at', today())->where(['Type'=>'return', 'EmployeeID'=>$userID])->get();

    return[
        'UserTotalShiftSalePaids' =>  $UserTotalShiftSalePaids,
        'UserTotalShiftSaleInvoices' =>  $UserTotalShiftSaleInvoices,
        'UserTotalShiftRentPaids' =>  $UserTotalShiftRentPaids,
        'UserTotalShiftRentInvoices' =>  $UserTotalShiftRentInvoices,
        'UserTotalShiftCashPayments' =>  $UserTotalShiftCashPayments,
        'UserTotalShiftReturnPaids' =>  $UserTotalShiftReturnPaids,
        'TotalShiftSaleReturn' =>  $TotalShiftSaleReturn,
        'TotalShiftRentReturn' =>  $TotalShiftRentReturn,
        'UserTotalShiftPurchases' =>  $UserTotalShiftPurchases,
        'UserTotalShiftPurchasePaids' =>  $UserTotalShiftPurchasePaids,
        'UserTotalShiftPurchaseReturnsPaids' =>  $UserTotalShiftPurchaseReturnsPaids,
        'UserTotalShiftPurchaseReturns' =>  $UserTotalShiftPurchaseReturns,
        'UserTotalAdvanceDeductions' =>  $UserTotalAdvanceDeductions,
        'UserTotalExpenses' =>  $UserTotalExpenses,
        //casher tabs
        'UserShiftSaleInvoices' =>  $UserShiftSaleInvoices,
        'UserShiftRentInvoices' =>  $UserShiftRentInvoices,
        'UserShiftReturnInvoices' =>  $UserShiftReturnInvoices,
        'UserShiftPurchases' =>  $UserShiftPurchases,
        'UserShiftPurchaseReturns' =>  $UserShiftPurchaseReturns,
        'UserAdvanceDeductions' =>  $UserAdvanceDeductions,
        'UserExpenses' =>  $UserExpenses,
        //
        'salesManSaleInvoices' =>  $salesManSaleInvoices,
        'salesManRentInvoices' =>  $salesManRentInvoices,
        'salesManReturnInvoices' =>  $salesManReturnInvoices,
    ];
}

function getAdminStatistics(){
    if (userCan('Admin')) {
        $usersToLoop = App\Models\User::get();
    } else {
        $casherRole = App\Models\roles::where('name', 'casher')->first();
        $usersToLoop = $casherRole->users;
    }

    $TotalShiftSalePaids = $TotalShiftRentReturn = $TotalShiftSaleReturn = $TotalShiftSaleInvoices = $TotalShiftRentPaids = $TotalShiftRentInvoices =
    $TotalShiftReturnPaids = $TotalShiftReturnInvoices = $TotalShiftPurchases = $TotalShiftPurchasePaids =
    $TotalShiftPurchaseReturnsPaids = $TotalShiftPurchaseReturns = $TotalAdvanceDeductions = $TotalExpenses =0;
    // if (!userCan('Admin')) {
        $singleCashier = getUserStatistics(auth()->user()->id);
    // }
    // foreach($usersToLoop as $user){
    //     $singleCashier = getUserStatistics($user->id);
        $TotalShiftSalePaids += $singleCashier['UserTotalShiftSalePaids'];
        $TotalShiftSaleInvoices += $singleCashier['UserTotalShiftSaleInvoices'];
        $TotalShiftRentPaids += $singleCashier['UserTotalShiftRentPaids'];
        $TotalShiftRentInvoices += $singleCashier['UserTotalShiftRentInvoices'];
        $TotalShiftReturnPaids += $singleCashier['UserTotalShiftReturnPaids'];
        $TotalShiftSaleReturn += $singleCashier['TotalShiftSaleReturn'];
        $TotalShiftRentReturn += $singleCashier['TotalShiftRentReturn'];
        $TotalShiftPurchases += $singleCashier['UserTotalShiftPurchases'];
        $TotalShiftPurchasePaids += $singleCashier['UserTotalShiftPurchasePaids'];
        $TotalShiftPurchaseReturnsPaids += $singleCashier['UserTotalShiftPurchaseReturnsPaids'];
        $TotalShiftPurchaseReturns += $singleCashier['UserTotalShiftPurchaseReturns'];
        $TotalAdvanceDeductions += $singleCashier['UserTotalAdvanceDeductions'];
        $TotalExpenses += $singleCashier['UserTotalExpenses'];
    // }
    return[
        'singleCashier' =>  $singleCashier,
        'TotalShiftSalePaids' =>  $TotalShiftSalePaids,
        'TotalShiftSaleInvoices' =>  $TotalShiftSaleInvoices,
        'TotalShiftRentPaids' =>  $TotalShiftRentPaids,
        'TotalShiftRentInvoices' =>  $TotalShiftRentInvoices,
        'TotalShiftReturnPaids' =>  $TotalShiftReturnPaids,
        'TotalShiftSaleReturn' =>  $TotalShiftSaleReturn,
        'TotalShiftRentReturn' =>  $TotalShiftRentReturn,
        'TotalShiftPurchases' =>  $TotalShiftPurchases,
        'TotalShiftPurchasePaids' =>  $TotalShiftPurchasePaids,
        'TotalShiftPurchaseReturnsPaids' =>  $TotalShiftPurchaseReturnsPaids,
        'TotalShiftPurchaseReturns' =>  $TotalShiftPurchaseReturns,
        'TotalAdvanceDeductions' =>  $TotalAdvanceDeductions,
        'TotalExpenses' =>  $TotalExpenses,
        'netTotal' => ($TotalShiftRentPaids + $TotalShiftSalePaids + $TotalShiftPurchaseReturnsPaids) - ($TotalShiftReturnPaids + $TotalShiftPurchasePaids + $TotalAdvanceDeductions)
    ];
}



function checkSafeCredit($safe_type,$safe_id)
{
    $credit = 0;
    if ($safe_id == 'all') {
        $Safes = App\Models\SafesBanks::get();
        foreach ($Safes as $key => $value) {
            $credit += $value->totals()['balance'];
        }
    } else {
        if (in_array($safe_type , ['bank','wallet','Safe'])) {
            $Safe = App\Models\SafesBanks::find($safe_id);
            if ($Safe != '') {
                $credit += $Safe->totals()['balance'];
            }
        } else {
            if (auth()->user()->safe != '') {
                if (auth()->user()->safe != '') {
                    $credit += auth()->user()->safe->totals()['balance'];
                }
            }
        }
    }
    return $credit;
}

function supplierCredit($supplier_id = 'all')
{
    $credit = 0;
    $suppliers = App\Models\Supplier::get();
    foreach ($suppliers as $key => $value) {
        $credit += $value->purchasesTotals()['netPurchases'];
    }
    return $credit;
}


function partenersList()
{
    return App\Models\Partner::orderBy('id','asc')->get();
}

function getCateInvoicesTotal($days, $invoice_type, $cate_id)
{
    return App\Models\Invoice::whereIn('InvoiceDate', $days)->where('cate',$cate_id)->where(['Type'=>$invoice_type, 'Status'=>'new'])->sum('Total');
    // $TotalTodaySaleInvoices = App\Models\Invoice::whereIn('InvoiceDate', $days)->where(['Type'=>$invoice_type, 'Status'=>'new'])->get();
    // $total = 0;
    // foreach ($TotalTodaySaleInvoices as $key => $value) {
    //     $total = $value->invoiceProducts()->where('product_cate_id',$cate_id)->sum('total');
    // }
    // return $total;
}

function allSafeslastBalance() {
    $net = 0;
    $safes = App\Models\SafesBanks::get();
    foreach ($safes as $key => $value) {
        $net += $value->lastBalance();
    }
    return $net;
}
