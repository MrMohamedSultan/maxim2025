<?php
function userCan($ability)
{
    if (is_array($ability)) {
        foreach ($ability as $key => $value) {
            if (auth()->user()->role == 1 || auth()->user()->hisRole->canDo($value) == 1) {
                return true;
            }
        }
    } else {
        if (auth()->user()->role == 1 || auth()->user()->hisRole->canDo($ability) == 1) {
            return true;
        }
    }


    return false;
}
function jobTitles()
{
    $titles = [
        'مدير نظام', 'مدير الموارد البشرية',
        'محاسب', 'مدير مبيعات', 'ممثل مبيعات', 'قائد فريق عمل',
        'خبير مبيعات', 'موظف', 'عامل'
    ];
    return $titles;
}
function leadersList()
{
    $list = [];

    $users = App\Models\User::where('leader','1')->get();
    foreach ($users as $key => $value) {
        $list[$value['id']] = $value['name'];
    }

    return $list;
}
function deductionTypesArray($lang)
{
    $arr = [
        'management' => [
            'name_en' => '',
            'name_ar' => 'خصم إداري',
            'type' => 'minus'
        ],
        'absence' => [
            'name_en' => '',
            'name_ar' => 'خصم للغياب',
            'type' => 'minus'
        ],
        'late' => [
            'name_en' => '',
            'name_ar' => 'خصم للتأخير',
            'type' => 'minus'
        ],
        'early' => [
            'name_en' => '',
            'name_ar' => 'خصم للإنصراف المبكر',
            'type' => 'minus'
        ],
        'onAccount' => [
            'name_en' => '',
            'name_ar' => 'سلفة',
            'type' => 'minus'
        ],
        'overtime' => [
            'name_en' => '',
            'name_ar' => 'اوفر تايم',
            'type' => 'plus'
        ],
        'commission' => [
            'name_en' => '',
            'name_ar' => 'عمولة',
            'type' => 'plus'
        ],
        'incentive' => [
            'name_en' => '',
            'name_ar' => 'حافز',
            'type' => 'plus'
        ],
        'reward' => [
            'name_en' => '',
            'name_ar' => 'مكافأة',
            'type' => 'plus'
        ]
    ];
    $list = [];
    foreach ($arr as $key => $value) {
        $list[$key] = $value['name_'.$lang];
    }
    return [
            'details' => $arr,
            'list'=>$list
        ];
}
function getActiveUsersList()
{
    $users = App\Models\User::where('status','Active');
    if (!userCan('employees_account_view')) {
        $users = $users->where('branch_id',auth()->user()->branch_id);
    }
    $users = $users->orderBy('name','asc')->pluck('name','id')->all();
    return $users;
}
function salariesStats($branch = 'all', $month = null, $year = null)
{
    if ($branch == 'all') {
        $users = App\Models\User::get();
    } else {
        $users = App\Models\User::where('branch_id',$branch)->get();
    }
    if ($month == null) {
        $month = date('m');
    }
    if ($year == null) {
        $year = date('Y');
    }
    $list = [
        'basic' => 0,
        'plus' => 0,
        'minus' => 0,
        'delivered' => 0,
        'net' => 0
    ];
    foreach ($users as $user) {
        $last_day_in_the_month = date("Y-m-t", strtotime(date($year.'-'.$month.'-d')));
        $first_day_in_the_month = date("Y-m-d", strtotime(date($year.'-'.$month.'-01')));
        //get current employees
        if ($user['unemployment_date'] == null) {
            if (strtotime($user['employment_date']) <= strtotime($last_day_in_the_month)) {
                $list['basic'] += $user->monthSalary($month, $year)['basic'];
                $list['plus'] += $user->monthSalary($month, $year)['plus'];
                $list['minus'] += $user->monthSalary($month, $year)['minus'];
                $list['delivered'] += $user->monthSalary($month, $year)['delivered'];
                $list['net'] += $user->monthSalary($month, $year)['net'];
            }
        } else {
            if (strtotime($user['unemployment_date']) >= strtotime($first_day_in_the_month)
                && strtotime($user['employment_date']) <= strtotime($last_day_in_the_month)) {
                $list['basic'] += $user->monthSalary($month, $year)['basic'];
                $list['plus'] += $user->monthSalary($month, $year)['plus'];
                $list['minus'] += $user->monthSalary($month, $year)['minus'];
                $list['delivered'] += $user->monthSalary($month, $year)['delivered'];
                $list['net'] += $user->monthSalary($month, $year)['net'];
            }
        }

    }
    return $list;
}
function vacationTypesArray($lang)
{
    $list = [
        'ar' => [
            'normal' => 'إعتيادية',
            'emergency' => 'عارضه',
            'sick' => 'مرضي',
            'work_from_home' => 'عمل من المنزل',
            'paid_vacation' => 'إجازة مدفوعة',
            'noPayment' => 'بدون أجر'
        ],
        'en' => [
            'normal' => 'إعتيادية',
            'emergency' => 'عارضه',
            'sick' => 'مرضي',
            'work_from_home' => 'عمل من المنزل',
            'paid_vacation' => 'إجازة مدفوعة',
            'noPayment' => 'بدون أجر'
        ]
    ];
    return $list[$lang];
}
function attendancePermissions($lang)
{
    $list = [
        'ar' => [
            'late' => 'تأخير حضور',
            'early' => 'انصراف مبكر',
            'temporaryDismissal' => 'انصراف مؤقت',
            'overTime' => 'تكليف ساعات إضافية'
        ],
        'en' => [
            'late' => 'تأخير حضور',
            'early' => 'انصراف مبكر',
            'temporaryDismissal' => 'انصراف مؤقت',
            'overTime' => 'تكليف ساعات إضافية'
        ]
    ];
    return $list[$lang];
}
function getDatesFromRange($start, $end, $format = 'Y-m-d') {
    $array = array();
    $interval = new \DateInterval('P1D');

    $realEnd = new \DateTime($end);
    $realEnd->add($interval);

    $period = new \DatePeriod(new \DateTime($start), $interval, $realEnd);

    foreach($period as $date) {
        $array[] = $date->format($format);
    }

    return $array;
}

function getEvaluationItemValues()
{
    return [
        '' => 'غير مؤثر',
        '0' => 'ضعيف جداً - 0',
        '1' => 'ضعيف - 1',
        '2' => 'جيد - 2',
        '3' => 'ممتاز - 3'
    ];
}

function getEmployeeMonths($employee_id)
{
    $list = [];
    $employee = App\Models\User::find($employee_id);
    $to_year = date('Y');
    $to_month = date('m');
    if ($employee->unemployment_date != null) {
        $to_year = date('Y',strtotime($employee->unemployment_date));
        $to_month = date('m',strtotime($employee->unemployment_date));
    }
    $from_year = date('Y',strtotime($employee->employment_date));
    $from_month = date('m',strtotime($employee->employment_date));

    // $current = date($from_year.'-'.$from_month.'-1');
    // $end = date($to_year.'-'.$to_month.'-25');
    // $ret = array();

    $start    = (new DateTime($from_year.'-'.$from_month.'-1'))->modify('first day of this month');
    $end      = (new DateTime($to_year.'-'.$to_month.'-25'))->modify('first day of next month');
    $interval = DateInterval::createFromDateString('1 month');
    $period   = new DatePeriod($start, $interval, $end);

    foreach ($period as $dt) {
        $list[$dt->format("Y-m")] = $dt->format("Y-m");
    }

    return array_reverse($list);
}
