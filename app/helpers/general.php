<?php
use App\Models\Invoice;
use App\Models\Branches;
function DayMonthOnly($your_date)
{
    $months = array("Jan" => "يناير",
                     "Feb" => "فبراير",
                     "Mar" => "مارس",
                     "Apr" => "أبريل",
                     "May" => "مايو",
                     "Jun" => "يونيو",
                     "Jul" => "يوليو",
                     "Aug" => "أغسطس",
                     "Sep" => "سبتمبر",
                     "Oct" => "أكتوبر",
                     "Nov" => "نوفمبر",
                     "Dec" => "ديسمبر");
    //$your_date = date('y-m-d'); // The Current Date
    $en_month = date("M", strtotime($your_date));
    foreach ($months as $en => $ar) {
        if ($en == $en_month) { $ar_month = $ar; }
    }

    $find = array ("Sat", "Sun", "Mon", "Tue", "Wed" , "Thu", "Fri");
    $replace = array ("السبت", "الأحد", "الإثنين", "الثلاثاء", "الأربعاء", "الخميس", "الجمعة");
    $ar_day_format = date("D", strtotime($your_date)); // The Current Day
    $ar_day = str_replace($find, $replace, $ar_day_format);

    header('Content-Type: text/html; charset=utf-8');
    $standard = array("0","1","2","3","4","5","6","7","8","9");
    $eastern_arabic_symbols = array("٠","١","٢","٣","٤","٥","٦","٧","٨","٩");
    $current_date = $ar_day.' '.date('d', strtotime($your_date)).' '.$ar_month.' '.date('Y', strtotime($your_date));
    $arabic_date = str_replace($standard , $eastern_arabic_symbols , $current_date);

    return $arabic_date;
}
function arabicMonth($your_date)
{
    $months = array("Jan" => "يناير",
                     "Feb" => "فبراير",
                     "Mar" => "مارس",
                     "Apr" => "أبريل",
                     "May" => "مايو",
                     "Jun" => "يونيو",
                     "Jul" => "يوليو",
                     "Aug" => "أغسطس",
                     "Sep" => "سبتمبر",
                     "Oct" => "أكتوبر",
                     "Nov" => "نوفمبر",
                     "Dec" => "ديسمبر");
    //$your_date = date('y-m-d'); // The Current Date
    $en_month = date("M", strtotime($your_date));
    foreach ($months as $en => $ar) {
        if ($en == $en_month) { $ar_month = $ar; }
    }
    return $ar_month;
}
function getTime($time)
{
    $time = '';
    $time .= date('H:m',strtotime($time));
    $time .= date('a',strtotime($time)) == 'am' ? ' ص ' : 'م';
    return $time;
}

function getArabicDate($your_date)
{
    $months = array("Jan" => "يناير", "Feb" => "فبراير", "Mar" => "مارس", "Apr" => "أبريل", "May" => "مايو", "Jun" => "يونيو", "Jul" => "يوليو", "Aug" => "أغسطس", "Sep" => "سبتمبر", "Oct" => "أكتوبر", "Nov" => "نوفمبر", "Dec" => "ديسمبر");
    //$your_date = date('y-m-d'); // The Current Date
    $en_month = date("M", strtotime($your_date));
    foreach ($months as $en => $ar) {
        if ($en == $en_month) { $ar_month = $ar; }
    }

    $find = array ("Sat", "Sun", "Mon", "Tue", "Wed" , "Thu", "Fri");
    $replace = array ("السبت", "الأحد", "الإثنين", "الثلاثاء", "الأربعاء", "الخميس", "الجمعة");
    $ar_day_format = date("D", strtotime($your_date)); // The Current Day
    $ar_day = str_replace($find, $replace, $ar_day_format);

    header('Content-Type: text/html; charset=utf-8');
    $standard = array("0","1","2","3","4","5","6","7","8","9");
    $eastern_arabic_symbols = array("٠","١","٢","٣","٤","٥","٦","٧","٨","٩");
    $current_date = $ar_day.' '.date('d', strtotime($your_date)).' / '.$ar_month.' / '.date('Y', strtotime($your_date));
    $arabic_date = str_replace($standard , $eastern_arabic_symbols , $current_date);

    return $arabic_date;
}

function panelLangMenu()
{
    $list = [];
    $locales = Config::get('app.locales');

    if (Session::get('Lang') != 'ar') {
        $list[] = [
            'flag' => 'ae',
            'text' => trans('common.lang1Name'),
            'lang' => 'ar'
        ];
    } else {
        $selected = [
            'flag' => 'ae',
            'text' => trans('common.lang1Name'),
            'lang' => 'ar'
        ];
    }
    if (Session::get('Lang') != 'en') {
        $list[] = [
            'flag' => 'us',
            'text' => trans('common.lang2Name'),
            'lang' => 'en'
        ];
    } else {
        $selected = [
            'flag' => 'us',
            'text' => trans('common.lang2Name'),
            'lang' => 'en'
        ];
    }
    if (Session::get('Lang') != 'fr') {
        $list[] = [
            'flag' => 'fr',
            'text' => trans('common.lang3Name'),
            'lang' => 'fr'
        ];
    } else {
        $selected = [
            'flag' => 'fr',
            'text' => trans('common.lang3Name'),
            'lang' => 'fr'
        ];
    }

    return [
        'selected' => $selected,
        'list' => $list
    ];
}

function getCssFolder()
{
    return trans('common.cssFile');
}

function getCountriesList($lang,$value)
{
    $list = [];
    $countries =  App\Models\Countries::orderBy('name_'.$lang,'asc')->get();
    foreach ($countries as $country) {
        $list[$country[$value]] = $country['name_'.$lang] != '' ? $country['name_'.$lang] : $country['name_en'];
    }
    return $list;
}

function getRolesList($lang,$value,$guard = null)
{
    $list = [];
    if ($guard == null) {
        $roles =   App\Models\roles::orderBy('name_'.$lang,'asc')->get();
    } else {
        $roles =   App\Models\roles::where('guard',$guard)->orderBy('name_'.$lang,'asc')->get();
    }
    foreach ($roles as $role) {
        $list[$role[$value]] = $role['name_'.$lang] != '' ? $role['name_'.$lang] : $role['name_ar'];
    }
    return $list;
}

function getSectionsList($lang)
{
    $list = [];
    $sections =  App\Models\Sections::where('main_section','0')->orderBy('name_'.$lang,'asc')->get();
    foreach ($sections as $section) {
        $list[$section['id']] = $section['name_'.$lang];
        if ($section->subSections != '') {
            foreach ($section->subSections as $key => $value) {
                $list[$value['id']] = ' - '.$value['name_'.$lang];
            }
        }
    }
    return $list;
}

function getSettingValue($key)
{
    $value = '';
    $setting =   App\Models\Settings::where('key',$key)->first();
    if ($setting != '') {
        $value = $setting['value'];
    }
    return $value;
}

function getSettingImageLink($key)
{
    $link = '';
    $setting =   App\Models\Settings::where('key',$key)->first();
    if ($setting != '') {
        if ($setting['value'] != '') {
            $link = asset('uploads/settings/'.$setting['value']);
        }
    }
    return $link;
}

function getSettingImageValue($key)
{
    $value = '';
    if (getSettingImageLink($key) != '') {
        $value .= '<div class="row"><div class="col-12">';
        $value .= '<span class="avatar mb-2">';
        $value .= '<img class="round" src="'.getSettingImageLink($key).'" alt="avatar" height="90" width="90">';
        $value .= '</span>';
        $value .= '</div>';
        $value .= '<div class="col-12">';
        $value .= '<a href="'.route('admin.settings.deletePhoto',['key'=>$key]).'"';
        $value .= ' class="btn btn-danger btn-sm">'.trans("common.delete").'</a>';
        $value .= '</div></div>';
    }
    return $value;
}

function checkUserForApi($lang, $user_id)
{
    if ($lang == '') {
        $resArr = [
            'status' => 'faild',
            'message' => trans('api.pleaseSendLangCode'),
            'data' => []
        ];
        return response()->json($resArr);
    }
    $user =   App\Models\User::find($user_id);
    if ($user == '') {
        return response()->json([
            'status' => 'faild',
            'message' => trans('api.thisUserDoesNotExist'),
            'data' => []
        ]);
    }

    return true;
}

function salesStatistics7Days()
{
    $date = \Carbon\Carbon::today()->subDays(7);
    $date7before = new \Carbon\Carbon($date);
    $date7before = $date7before->subDays(7);
    $ClientsCount =   App\Models\User::where('role', '3')->where('created_at', '>=', $date)->count();

    return [
        'ClientsCount' => number_format($ClientsCount),
    ];
}

function getTaxesTypesList()
{
    $TaxTypes =   App\Models\TaxTypes::orderBy('name','asc')->get();
    $list = [];
    foreach ($TaxTypes as $key => $value) {
        $list[$value['value']] = $value['name'].' '.$value['value'].' %';
    }
    return $list;
}

function branchesList()
{
    $branches =   App\Models\Branches::orderBy('name','asc')->pluck('name','id')->all();
    return $branches;
}

function branchesArrayList()
{
    $branches = App\Models\Branches::orderBy('name','asc')->get();
    return $branches;
}
function expensesTypesArrayList()
{
    $ExpensesTypes = App\Models\ExpensesTypes::orderBy('name','asc')->get();
    return $ExpensesTypes;
}
function salariesTypesArrayList()
{
    $ExpensesTypes = App\Models\AccountTree::find(481)->subs;
    return $ExpensesTypes;
}
function getExpensesAccountForTypesList()
{
    $accounts = App\Models\AccountTree::where('mainAcc_id',getSettingValue('expenses_main_acc_id'))
                                        ->where('id','!=',getSettingValue('salaries_main_acc_id'))
                                        ->orderBy('account_name','asc')->pluck('account_name','id')->all();
    return $accounts;
}
function managementsList()
{
    $managements =   App\Models\Managements::orderBy('name','asc')->pluck('name','id')->all();
    return $managements;
}
function jobsList()
{
    $jobs =   App\Models\Jobs::orderBy('name','asc')->pluck('name','id')->all();
    return $jobs;
}

function safesList()
{
    $safes = [];
    if (userCan('expenses_view') || userCan('employees_account_pay_salary')) {
        $safes =   App\Models\SafesBanks::orderBy('Title','asc')->pluck('Title','id')->all();
    } elseif (userCan('expenses_view_branch')) {
        $safes =   App\Models\SafesBanks::where('branch_id',auth()->user()->branch_id)->orderBy('Title','asc')->pluck('Title','id')->all();
    }
    return $safes;
}
function agentsList()
{
    $agents =   App\Models\User::where('status','Active')->orderBy('name','asc')->pluck('name','id')->all();
    return ['None' => 'تابع للشركة', 'agents' => 'وكلاء البيع'] + $agents;
}
function clientSourceList()
{
    $sources =   App\Models\ClientSources::orderBy('name','asc')->pluck('name','id')->all();
    return $sources;
}
function clientPersonalityList()
{
    $list = [
        'A' => 'عميل راقي',
        'V' => 'عميل عصبي',
        'G' => 'عميل متفاهم',
        'O' => 'عميل متردد'
    ];
    return $list;
}
function servicesList()
{
    $services =   App\Models\Services::orderBy('name','asc')->pluck('name','id')->all();
    return $services;
}
function serviceRenewalsList()
{
    $list = [
        '0' => 'تدفع مرة واحده',
        '1' => 'تجديد شهرياً',
        '3' => 'تجديد كل ثلاث أشهر',
        '6' => 'تجديد نصف سنوي',
        '12' => 'تجديد سنوي',
        '24' => 'تجديد كل سنتين'
    ];
    return $list;
}
function agentsListForSearch($role_id)
{
    $agents = [];
    if (auth()->user()->role == '1') {
        $agents =   App\Models\User::where('status','Active')->where('role',$role_id)->orderBy('name','asc')->pluck('name','id')->all();
    }elseif (userCan('followups_view_branch')) {
        $agents =   App\Models\User::where('status','Active')->where('role',$role_id)->where('branch_id',auth()->user()->id)
                                                    ->orderBy('name','asc')
                                                    ->pluck('name','id')
                                                    ->all();
    }elseif (userCan('followups_view_team')) {
        $agents = [auth()->user()->id => auth()->user()->name] +   App\Models\User::where('status','Active')->where('role',$role_id)
                                                                        ->where('leader',auth()->user()->id)
                                                                        ->orderBy('name','asc')
                                                                        ->pluck('name','id')
                                                                        ->all();
    }
    return $agents;
}
function agentsVisitList()
{
    $agents =   App\Models\User::where('status','Active')->orderBy('name','asc')->pluck('name','id')->all();
    if (userCan('clients_view_team')) {
        $agents = [auth()->user()->id => auth()->user()->name] +   App\Models\User::where('status','Active')
                                                                        ->where('leader',auth()->user()->id)
                                                                        ->orderBy('name','asc')
                                                                        ->pluck('name','id')
                                                                        ->all();
    }
    if (userCan('clients_view_branch')) {
        $agents =   App\Models\User::where('status','Active')->where('branch_id',auth()->user()->id)
                                                    ->orderBy('name','asc')
                                                    ->pluck('name','id')
                                                    ->all();
    }
    return $agents;
}
function clientsList()
{
    if (userCan('clients_view')) {
        $agents =   App\Models\Clients::orderBy('Name','asc')->pluck('Name','id')->all();
    } elseif (userCan('clients_view_branch')) {
        $agents =   App\Models\Clients::where('branch_id',auth()->user()->branch_id)->orderBy('Name','asc')->pluck('Name','id')->all();
    } elseif (userCan('clients_view_team')) {
        $teamMembers = [];
        $teamMembers[] = auth()->user()->id;
        $myTeam =   App\Models\User::where('status','Active')->where('leader',auth()->user()->id)->get();
        foreach ($myTeam as $myTeamKey => $myTeamV) {
            $teamMembers[] = $myTeamV['id'];
        }
        $agents =   App\Models\Clients::whereIn('UID',$teamMembers)->orderBy('Name','asc')->pluck('Name','id')->all();
    } else {
        $agents =   App\Models\Clients::where('UID',auth()->user()->id)->orderBy('Name','asc')->pluck('Name','id')->all();
    }
    return $agents;
}
function clientStatusArray($lang = 'ar')
{
    $list = [
        'ar' => [
            'purchased_elsewhere' => 'تم الشراء من مكان اخر',
            'under_follow_up' => 'تحت المتابعة',
            'wrong_contact_number' => 'رقم تواصل خاطيء',
            'no_response_yet' => 'لم يتم الرد بعد',
            'evaluated' => 'تم التقييم',
        ],
        'en' => [
            'purchased_elsewhere' => 'تم الشراء من مكان اخر',
            'under_follow_up' => 'تحت المتابعة',
            'wrong_contact_number' => 'رقم تواصل خاطيء',
            'no_response_yet' => 'لم يتم الرد بعد',
            'evaluated' => 'تم التقييم',
        ]
    ];
    return $list[$lang];
}
function clientClassArray()
{
    $list = [
        'A+' => 'A+',
        'A' => 'A',
        'B' => 'B',
        'C' => 'C'
    ];
    return $list;
}

function projectsTypesList($lang)
{
    $list = [
        'ar' => [
            'housing' => 'سكني',
            'commercial' => 'تجاري',
            'Administrative' => 'إداري',
            'all' => 'شامل'
        ],
        'en' => [
            'housing' => 'سكني',
            'commercial' => 'تجاري',
            'Administrative' => 'إداري',
            'all' => 'شامل'
        ]
    ];
    return $list[$lang];
}
function unitsTypesList($lang)
{
    $list = [
        'ar' => [
            'Land' => 'أرض',
            'Floor' => 'شقة',
            'House' => 'منزل',
            'Villa' => 'فيلا',
            'Shop' => 'محل',
            'Studio' => 'ستديو',
            'Shalie' => 'شاليه'
        ],
        'en' => [
            'Land' => 'أرض',
            'Floor' => 'شقة',
            'House' => 'منزل',
            'Villa' => 'فيلا',
            'Shop' => 'محل',
            'Studio' => 'ستديو',
            'Shalie' => 'شاليه'
        ]
    ];
    return $list[$lang];
}

function systemMainSections()
{
    $systemMainSections = [
        'settings' => 'settings',
        'users' => 'users',
        'roles' => 'roles',
        'managements' => 'managements',
        'jobs' => 'jobs',
        'jobs_evaluations' => 'jobs_evaluations',
        'employees_evaluations' => 'employees_evaluations',
        'userAccounts' => 'userAccounts',
        'attendance' => 'attendance',
        'accounts' => 'accounts',
        'safes' => 'safes',
        // 'money_transfeers' => 'money_transfeers',
        'expensesTypes' => 'expensesTypes',
        'expenses' => 'expenses',
        'invoices' => 'invoices',
        'branches' => 'branches',
        // 'services' => 'services',
        'clients' => 'clients',
        // 'contracts' => 'contracts',
        // 'payments' => 'payments',
        'followups' => 'followups',
        'reports' => 'reports',
        'homeStats' => 'homeStats',
    ];
    return $systemMainSections;
}


function getPermissions($role = null)
{

    $roleData = '';
    if ($role != null) {
        $roleData =   App\Models\roles::find($role);
    }

    $permissionsArr = [];
    foreach (systemMainSections() as $section) {
        $permissionsArr[$section] = [
            'name' => trans('common.'.$section),
            'permissions' => []
        ];
        $settingPermissions =   App\Models\permissions::where('group',$section)->get();
        foreach ($settingPermissions as $permission) {
            $hasIt = 0;
            if ($roleData != '') {
                if ($roleData->hasPermission($permission['id']) == 1) {
                    $hasIt = 1;
                }
            }
            $permissionsArr[$section]['permissions'][] = [
                'id' => $permission['id'],
                'can' => $permission['can'],
                'name' => $permission['name_'.session()->get('Lang')],
                'hasIt' => $hasIt
            ];
        }
    }
    return $permissionsArr;
}

function monthArray($lang = 'ar')
{
    $arr = [
        'ar' => [
            '01' => '01 يناير',
            '02' => '02 فبراير',
            '03' => '03 مارس',
            '04' => '04 أبريل',
            '05' => '05 مايو',
            '06' => '06 يونيو',
            '07' => '07 يوليو',
            '08' => '08 أغسطس',
            '09' => '09 سبتمبر',
            '10' => '10 أكتوبر',
            '11' => '11 نوفمبر',
            '12' => '12 ديسمبر',
        ]
    ];
    return $arr[$lang];
}
function yearArray()
{
    $cunrrentYear = date('Y');
    $firstYear = 2020;
    $arr = [];
    for ($i=$cunrrentYear; $i >= $firstYear; $i--) {
        $arr[$i] = $i;
    }
    return $arr;
}
function employeeStatusArray($lang)
{
    $arr = [
        'ar' => [
            'Active' => 'موظف مفعل',
            'Archive' => 'موظف معطل'
        ]
    ];
    return $arr[$lang];
}
function expensesTypes($lang)
{
    $list = [
        'ar' => [
            'withdrawal' => 'مسحوبات',
            'transfeerToAnother' => 'نقل إلى خزينة',
            'contract' => 'مصروفات تعاقد'
        ],
        'en' => [
            'withdrawal' => 'Withdrawal',
            'transfeerToAnother' => 'نقل إلى خزينة',
            'contract' => 'مصروفات تعاقد'
        ]
    ];
    $types =   App\Models\ExpensesTypes::orderBy('name','asc')->pluck('name','id')->all();
    return $types;
}
function revenuesTypes($lang)
{
    $list = [
        'ar' => [
            'revenues' => 'إيرادات',
            'contract' => 'تعاقد',
            'deposits' => 'إيداعات',
            'contract_inAdvance' => 'مقدم تعاقد',
            'contract_payment' => 'دفعة مالية',
            'transfeerFromAnother' => 'نقل من خزينة'
        ],
        'en' => [
            'revenues' => 'إيرادات',
            'contract' => 'contract',
            'deposits' => 'إيداعات',
            'contract_inAdvance' => 'مقدم تعاقد',
            'contract_payment' => 'دفعة مالية',
            'transfeerFromAnother' => 'نقل من خزينة'
        ]
    ];
    return $list[$lang];
}

function refferalList($lang)
{
    $list = [
        'ar' => [
            'facebookPage' => 'صفحة فيس بوك',
            'facebookAds' => 'إعلانات فيس بوك',
            'linkedinPage' => 'صفحة لينكد ان',
            'linkedinAds' => 'اعلانات لينكد ان',
            'googleSearch' => 'محرك بحث جوجل',
            'googleAds' => 'اعلانات جوجل',
            'teamReferral' => 'علاقات فريق العمل',
            'managmentReferral' => 'علاقات الإدارة',
            'searching' => 'بحث عشوائي'
        ],
        'en' => [
            'facebookPage' => 'صفحة فيس بوك',
            'facebookAds' => 'إعلانات فيس بوك',
            'linkedinPage' => 'صفحة لينكد ان',
            'linkedinAds' => 'اعلانات لينكد ان',
            'googleSearch' => 'محرك بحث جوجل',
            'googleAds' => 'اعلانات جوجل',
            'teamReferral' => 'علاقات فريق العمل',
            'managmentReferral' => 'علاقات الإدارة',
            'searching' => 'بحث عشوائي'
        ]
    ];
    return $list[$lang];
}

function followUpTypeList($lang)
{
    $list = [
        'ar' => [
            'Mail' => 'بريد إلكتروني',
            'Call' => 'إتصال هاتفي',
            'InVisit' => 'زياره بمقر الشركة',
            'OutVisit' => 'زياره بمقر العميل',
            'onlineMeeting' => 'إجتماع أونلاين',
            'whatsApp' => 'عبر واتساب',
            'facebook' => 'عبر فيس بوك'
        ],
        'en' => [
            'Mail' => 'بريد إلكتروني',
            'Call' => 'إتصال هاتفي',
            'InVisit' => 'زياره بمقر الشركة',
            'OutVisit' => 'زياره بمقر العميل',
            'onlineMeeting' => 'إجتماع أونلاين',
            'whatsApp' => 'عبر واتساب',
            'facebook' => 'عبر فيس بوك'
        ]
    ];
    return $list[$lang];
}
function whoIsContactingList($lang)
{
    $list = [
        'ar' => [
            'Company' => 'ممثل الشركة',
            'Client' => 'العميل'
        ],
        'en' => [
            'Company' => 'ممثل الشركة',
            'Client' => 'العميل'
        ]
    ];
    return $list[$lang];
}
function contractStatusList($lang = 'ar')
{
    $list = [
        'ar' => [
            'new' => 'جديد',
            'inProgress' => 'جاري العمل',
            'done' => 'تم الإنتهاء والتسليم',
            'cancel' => 'تم الإلغاء',
            'waitingDeliver' => 'فى انتظار التسليم',
            'onHold' => 'موقوف مؤقتاً'
        ],
        'en' => [
            'new' => 'جديد',
            'inProgress' => 'جاري العمل',
            'done' => 'تم الإنتهاء والتسليم',
            'cancel' => 'تم الإلغاء',
            'waitingDeliver' => 'فى انتظار التسليم',
            'onHold' => 'موقوف مؤقتاً'
        ]
    ];
    return $list[$lang];
}
function contractPaymentStatusList($lang)
{
    $list = [
        'ar' => [
            'noPayment' => 'بدون أي مدفوعات',
            'partialPayment' => 'مدفوع جزئياً',
            'donePayment' => 'مدفوع كاملاً'
        ],
        'en' => [
            'noPayment' => 'بدون أي مدفوعات',
            'partialPayment' => 'مدفوع جزئياً',
            'donePayment' => 'مدفوع كاملاً'
        ]
    ];
    return $list[$lang];
}




function thisMonthDays()
{
    $year = date('Y');
    $month = date('m');

    $dayCount = cal_days_in_month(CAL_GREGORIAN,$month,$year);
    $days = [];
    for ($i = 1; $i <= $dayCount; $i++)
    {
        $days[] = $year."-".$month."-".str_pad($i, 2, "0", STR_PAD_LEFT);
    }
    return $days;
}

function thisPeriodDays($fromDate,$toDate)
{
    $aryRange = [];

    $iDateFrom = mktime(1, 0, 0, substr($fromDate, 5, 2), substr($fromDate, 8, 2), substr($fromDate, 0, 4));
    $iDateTo = mktime(1, 0, 0, substr($toDate, 5, 2), substr($toDate, 8, 2), substr($toDate, 0, 4));

    if ($iDateTo >= $iDateFrom) {
        array_push($aryRange, date('Y-m-d', $iDateFrom)); // first entry
        while ($iDateFrom<$iDateTo) {
            $iDateFrom += 86400; // add 24 hours
            array_push($aryRange, date('Y-m-d', $iDateFrom));
        }
    }
    return $aryRange;
}

function yesNoSelectOptions() {
    $list = [
        'no' => 'لا',
        'yes' => 'نعم'
    ];
    return $list;
}

function plusMinusSelectOptions() {
    $list = [
        '+' => 'جمع',
        '-' => 'طرح'
    ];
    return $list;
}

function getProductsList($cate = null) {
    $allProducts = App\Models\Product::where('available','>',0)->orderBy('id','desc');
    if ($cate != null) {
        $allProducts = $allProducts->where('category_id',$cate)->get();
    } else {
        $allProducts = $allProducts->get();
    }

    $productsList = [];
    foreach ($allProducts as $key => $value) {
        $html = '';
        $html .= $value['title'];
        if ($value['code'] != '') {
            $html .= ' - '.$value['code'];
        }
        $productsList[$value['id']] = $html;
    }

    return $productsList;

}


function categoriesList()
{
    return App\Models\Category::orderBy('id','asc')->pluck('name','id')->all();
}

function getCategoriesList($type = 'normal')
{
    $list = App\Models\Category::orderBy('id','desc');
    if ($type == 'select') {
        $list = $list->pluck('name','id')->all();
    }

    return $list->get();
}

function paymentMethods()
{
    return [
        'cash' => 'كاش',
        'bank' => 'فيزا/ماستر كارد',
        'wallet' => 'فودافون / موبينيل / اتصالات / وي كاش',
        'partener' => 'جاري الشركاء'
    ];
}

function supliersList()
{
    $suppliers = App\Models\Supplier::orderBy('id','asc')->pluck('CompanyName','id')->all();
    return $suppliers;
}

function createProductCode($product_id,$branch_id) {
    $the_product = App\Models\Product::find($product_id);

    $branch_code = str_pad($branch_id, 3, "0", STR_PAD_LEFT);
    $category_code = str_pad($the_product->category_id, 3, "0", STR_PAD_LEFT);
    $product_code = str_pad($product_id, 6, "0", STR_PAD_LEFT);

    $code = $branch_code.'.'.$category_code.'.'.$product_code;

    $the_product->standard_code = $code;
    $the_product->update();
}

function increaseProductAmount($product_id,$branch_id,$amount) {
    $product = App\Models\Product::find($product_id);
    $the_amount_row = $product->amounts()->where('branch_id',$branch_id)->first();
    if ($the_amount_row != '') {
        $the_amount_row->amount = $the_amount_row->amount + $amount;
        $the_amount_row->update();
    } else {
        $product->amounts()->create([
            'branch_id' => $branch_id,
            'amount' => $amount
        ]);
    }
}

function decreaseProductAmount($product_id,$branch_id,$amount) {
    $product = App\Models\Product::find($product_id);
    $the_amount_row = $product->amounts()->where('branch_id',$branch_id)->first();
    if ($the_amount_row != '') {
        $the_amount_row->amount = $the_amount_row->amount - $amount;
        $the_amount_row->update();
    }
}

function checkProductInBranch($product_id,$branch_id) {
    $amount = 0;
    $product = App\Models\Product::find($product_id);
    $the_amount_row = $product->amounts()->where('branch_id',$branch_id)->first();
    if ($the_amount_row != '') {
        $amount = $the_amount_row->amount;
    }
    return $amount;
}



function getProductShortageReport($productID , $date ){
    $BackProducts     = App\Models\RentalDay::where(['ProductID'=>$productID , 'BackDate'=>$date ])->count();
    $DeliverdProducts = App\Models\RentalDay::where(['ProductID'=>$productID , 'DeliverDate'=>$date ])->count();
    return [
        'BackProducts' =>$BackProducts,
        'DeliverdProducts' =>$DeliverdProducts,
    ];
}


function getAvailableEmployeesList()
{
    $employees = App\Models\User::where('status','Active')->orderBy('name','asc')->pluck('name','id')->all();
    return $employees;
}



function createInvoiceLog($invoice_id,$type,$column_affected,$prev_value,$new_value,$notes = null)
{
    $safes = App\Models\InvoiceLog::create([
        'invoice_id' => $invoice_id,
        'type' => $type,
        'column_affected' => $column_affected,
        'prev_value' => $prev_value ?? '0',
        'new_value' => $new_value,
        'notes' => $notes,
        'user_id' => auth()->user()->id
    ]);
}
function checkForInvoiceUpdatedData($request,$invoice)
{
    foreach ($request as $key => $value) {
        if (!is_array($value) && !in_array($key,['_method','_token'])) {
            if ($invoice[$key] != $value) {
                createInvoiceLog($invoice->id,$invoice->Type,$key,$invoice[$key],$value,'');
            }
        }
    }
}

function columnArabicName($col = null)
{
    $name = '';
    if ($col == 'DeliverDate') {
        $name = 'تاريخ التسليم';
    }
    if ($col == 'WeddingDate') {
        $name = 'تاريخ الفرح';
    }
    if ($col == 'BackDate') {
        $name = 'تاريخ الاسترداد';
    }
    if ($col == 'Notes') {
        $name = 'الملاحظات';
    }
    if ($col == 'Discount') {
        $name = 'الخصم';
    }
    if ($col == 'position') {
        $name = 'مكان الفاتورة';
    }
    if ($col == 'SleeveLength') {
        $name = 'طول الكم';
    }
    if ($col == 'AlZand') {
        $name = 'الزند';
    }
    if ($col == 'ShoulderWidth') {
        $name = 'عرض الكتف';
    }
    if ($col == 'Chest') {
        $name = 'الصدر';
    }
    if ($col == 'Bracelets') {
        $name = 'الأساور';
    }
    if ($col == 'Central') {
        $name = 'الوسط';
    }
    if ($col == 'ChestLength') {
        $name = 'طول الصدر';
    }
    if ($col == 'Corsage') {
        $name = 'الكورساج';
    }
    if ($col == 'TotalLength') {
        $name = 'الطول الكلي';
    }
    if ($col == 'Back') {
        $name = 'الهنش';
    }
    if ($col == 'DressSize') {
        $name = 'مقاس الفستان';
    }
    if ($col == 'insurance_amount') {
        $name = 'مقاس الفستان';
    }
    if ($col == 'product') {
        $name = 'المنتج';
    }
    if ($col == 'price') {
        $name = 'السعر';
    }
    return $name;
}

function positionSelectOptions($invoice_id = null) {
    $list = [
        'casher' => 'الكاشير',
        'warshaPinding' => 'في الورشة',
        'warshaOut' => 'تم الاستلام من الورشة'
    ];
    if ($invoice_id != null) {
        $invoice = Invoice::find($invoice_id);
        if ($invoice->totalAfterTaxes == $invoice->paymentsTotals()['total_paid']) {
            $list['client'] = 'تم تسليم العميل';
            $list['store'] = 'تم الاسترداد';
        }
    }
    return $list;
}

function getBranchDetails($branch_id) {
    $branch = Branches::find($branch_id);
    if ($branch == '') {
        return ['id'=>'','name'=>'فرع محذوف'];
    }
    return $branch;
}
