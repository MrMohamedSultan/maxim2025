<?php

namespace App\Http\Controllers\admin\products;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Models\Asset;
use App\Models\AssetDepreciationInstallments;
use App\Models\AccountTree;
use App\Models\SafesBanks;
use App\Models\Operation;
use App\Models\Entry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::orderBy('id', 'desc')->paginate(25);
        return view('AdminPanel.assets.index', [
            'title' => 'إدارة الأصول',
            'active' => 'assets',
            'assets' => $assets,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'إدارة الأصول'
                ]
            ],
        ]);
    }
    public function create()
    {
        return view('AdminPanel.assets.create', [
            'title' => 'إدارة الأصول',
            'active' => 'assets',
            'breadcrumbs' => [
                [
                    'url' => route('admin.assets.index'),
                    'text' => 'إدارة الأصول'
                ],
                [
                    'url' => '',
                    'text' => 'أصل جديد'
                ]
            ],
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required',
            'main_acc_id' => 'required|integer',
            'number' => 'required',
            'buying_date' => 'required|date',
            'ready_to_use_date' => 'required|date',
            'historical_value' => 'required|numeric',
            'consumption_years' => 'required|integer',
            // Add other validation rules here...
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput($request->all());
        }
        $data = $request->except(['_token','paymentMethod','safe_id']);

        $asset = Asset::create($data);

        $the_main_account = AccountTree::find($request->main_acc_id);
        $new_account = AccountTree::create([
            'mainAcc_id' => $request->main_acc_id,
            'account_name' => $asset->name,
            'accountType' => 'Credit',
            'linked_id' => $asset->id,
            'branch_id' => $asset->branch_id,
            'account_code' => sprintf("%d%02d", $the_main_account->account_code, $asset->number),
            'type' => 'assets'
        ]);

        // /**
        //  * تسجيل عملية الشراء
        //  */
        // //Insert into operations
        // $operation = Operation::create([
        //     'comment' => 'تسجيل قيد الاعتراف بالأصل: '.$asset->name,
        //     'date' => $request->buying_date,
        //     'linked_id' => $asset->id,
        //     'type' => 'assets_new',
        //     'settlement' => 0
        // ]);

        // //Insert into entries
        // $details = [
        //     'operation_id' => $operation->id,
        //     'debit' => $request->historical_value,
        //     'account_tree_id' => $request->main_acc_id,
        //     'branch_id' => $request->branch_id,
        //     'notes' => 'تسجيل قيد الاعتراف بالأصل: '.$asset->name
        // ];
        // Entry::create($details);

        // if ($request->paymentMethod == 'partener') {
        //     $creditAccount = $request->safe_id;
        // } else {
        //     $safe = SafesBanks::find($request->safe_id);
        //     $creditAccount = $safe->account->id;
        // }
        // $details = [
        //     'operation_id' => $operation->id,
        //     'credit' => $request->historical_value,
        //     'account_tree_id' => $creditAccount,
        //     'branch_id' => $request->branch_id,
        //     'notes' => 'تسجيل قيد الاعتراف بالأصل: '.$asset->name
        // ];
        // Entry::create($details);


        return redirect()->route('admin.assets.index')->with(['success' => 'تم إنشاء الأصل بنجاح']);
    }

    public function details($id)
    {
        $asset = Asset::find($id);
        return view('AdminPanel.assets.details', [
            'title' => 'إدارة الأصول',
            'active' => 'assets',
            'asset' => $asset,
            'breadcrumbs' => [
                [
                    'url' => route('admin.assets.index'),
                    'text' => 'إدارة الأصول'
                ],
                [
                    'url' => route('admin.assets.report'),
                    'text' => 'تقرير إهلاكات الأصول'
                ],
                [
                    'url' => '',
                    'text' => 'تقرير الأصل: '.$asset->name
                ]
            ],
        ]);
    }
    public function edit($id)
    {
        $asset = Asset::find($id);
        return view('AdminPanel.assets.edit', [
            'title' => 'إدارة الأصول',
            'active' => 'assets',
            'asset' => $asset,
            'breadcrumbs' => [
                [
                    'url' => route('admin.assets.index'),
                    'text' => 'إدارة الأصول'
                ],
                [
                    'url' => '',
                    'text' => 'تعديل الأصل: '.$asset->name
                ]
            ],
        ]);
    }
    public function update(Request $request, $id)
    {
        $asset = Asset::findOrFail($id);

        $rules = [
            'name' => 'required',
            'main_acc_id' => 'required|integer',
            'number' => 'required',
            'buying_date' => 'required|date',
            'ready_to_use_date' => 'required|date',
            'historical_value' => 'required|numeric',
            'consumption_years' => 'required|integer',
            // Add other validation rules here...
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput($request->all());
        }

        $asset->update($request->all());
        if ($asset->account != '') {
            $the_main_account = AccountTree::find($request->main_acc_id);
            $asset->account->update([
                'mainAcc_id' => $request->main_acc_id,
                'account_name' => $asset->name,
                'branch_id' => $asset->branch_id,
                'account_code' => sprintf("%d%02d", $the_main_account->account_code, $asset->number),
            ]);
        } else {
            $the_main_account = AccountTree::find($request->main_acc_id);
            $new_account = AccountTree::create([
                'mainAcc_id' => $request->main_acc_id,
                'account_name' => $asset->name,
                'accountType' => 'Credit',
                'linked_id' => $asset->id,
                'branch_id' => $asset->branch_id,
                'account_code' => sprintf("%d%02d", $the_main_account->account_code, $asset->number),
                'type' => 'assets'
            ]);
        }

        return redirect()->route('admin.assets.index')->with(['success' => 'تم تعديل الأصل بنجاح']);
    }

    public function delete($id)
    {
        $asset = Asset::findOrFail($id);
        if ($asset->account != '') {
            $asset->account()->delete();
        }
        if ($asset->operations()->count() > 0) {
            foreach ($asset->operations as $operation) {
                foreach ($operation->entries as $entry) {
                    $entry->delete();
                }
                $operation->delete();
            }
        }
        if ($asset->depreciationInstallments()->count() > 0) {
            $asset->depreciationInstallments()->delete();
        }
        if ($asset->delete()) {
            return response()->json($id);
        }
        return response()->json("false");
    }
    public function report()
    {
        $accountTrees = AccountTree::has('assets')
            ->with('assets')
            ->get();
        return view('AdminPanel.assets.report', [
            'title' => 'إهلاكات الأصول',
            'active' => 'AssetsReport',
            'accountTrees' => $accountTrees,
            'breadcrumbs' => [
                [
                    'url' => route('admin.assets.index'),
                    'text' => 'إدارة الأصول'
                ],
                [
                    'url' => '',
                    'text' => 'تقرير الإهلاكات'
                ]
            ],
        ]);
    }

    public function registerDepreciations() {
        // Get all depreciable assets
        $assets = Asset::where('historical_value', '>', 0)
            ->where('consumable_value', '>', 0)
            ->get();

        foreach ($assets as $asset) {
            // Calculate the depreciation value for this month
            $currentDate = Carbon::now();
            $readyToUseDate = Carbon::parse($asset->ready_to_use_date);

            // Get current month and year
            $currentMonth = $currentDate->format('m');
            $currentYear = $currentDate->format('Y');

            // Only depreciate if the asset's ready_to_use_date is in the past
            if ($currentDate->greaterThanOrEqualTo($readyToUseDate)) {
                $remainingValue = $asset->historical_value - $asset->waste_value;

                // If the remaining value is positive, continue depreciation
                if ($remainingValue > 0) {
                    // Check if the installment for this month and year already exists
                    $existingInstallment = AssetDepreciationInstallments::where('asset_id', $asset->id)
                        ->where('month', $currentMonth)
                        ->where('year', $currentYear)
                        ->first();

                    // If installment doesn't exist, proceed with depreciation
                    if (!$existingInstallment) {
                        $monthlyDepreciation = $asset->depreciation_value_monthly;

                        // Ensure depreciation value doesn't go below the waste_value
                        $newValueAfterDepreciation = $remainingValue - $monthlyDepreciation;
                        if ($newValueAfterDepreciation < $asset->waste_value) {
                            $monthlyDepreciation = $remainingValue - $asset->waste_value;
                        }

                        if ($asset->depreciation_expense_acc_id == '' || $asset->depreciation_complex_acc_id == '') {
                            continue;
                        }

                        // Store this month's depreciation in the AssetDepreciationInstallments model
                        AssetDepreciationInstallments::create([
                            'asset_id' => $asset->id,
                            'asset_main_acc_id' => $asset->main_acc_id, // Assuming `main_acc_id` is in the Asset model
                            'amount' => $monthlyDepreciation,
                            'month' => $currentMonth,
                            'year' => $currentYear,
                            'branch' => $asset->branch_id, // Assuming `branch_id` is in the Asset model
                        ]);


                        /**
                         * تسجيل الإهلاك الشهري للأصل
                         */
                        //Insert into operations
                        $operation = Operation::create([
                            'comment' => 'تسجيل قيد الإهلاك الشهري للأصل: '.$asset->name.' لشهر '. $currentMonth . ' لسنة '. $currentMonth,
                            'date' => date('Y-m-d'),
                            'linked_id' => $asset->id,
                            'type' => 'assets_depreciation_installment',
                            'settlement' => 0
                        ]);

                        //Insert into entries
                        $details = [
                            'operation_id' => $operation->id,
                            'debit' => $monthlyDepreciation,
                            'account_tree_id' => $asset->depreciation_expense_acc_id,
                            'branch_id' => $asset->branch_id,
                            'notes' => 'تسجيل قيد الإهلاك الشهري للأصل: '.$asset->name.' لشهر '. $currentMonth . ' لسنة '. $currentMonth
                        ];
                        Entry::create($details);

                        $details = [
                            'operation_id' => $operation->id,
                            'credit' => $monthlyDepreciation,
                            'account_tree_id' => $asset->depreciation_complex_acc_id,
                            'branch_id' => $asset->branch_id,
                            'notes' => 'تسجيل قيد الإهلاك الشهري للأصل: '.$asset->name.' لشهر '. $currentMonth . ' لسنة '. $currentMonth
                        ];
                        Entry::create($details);


                    }
                }
            }
        }

        return redirect()->route('admin.assets.report')->with(['success' => 'تم تسجيل كافة إهلاكات الشهر بنجاح']);
    }

    public function settleUpDepreciations() {
        // Get all depreciable assets
        $assets = Asset::where('historical_value', '>', 0)
            ->where('consumable_value', '>', 0)
            ->get();

        foreach ($assets as $asset) {
            // Calculate the depreciation value for this month
            $currentDate = Carbon::now();
            $readyToUseDate = Carbon::parse($asset->ready_to_use_date);

            // Get current month and year
            $currentMonth = $currentDate->format('m');
            $currentYear = $currentDate->format('Y');

            // Only depreciate if the asset's ready_to_use_date is in the past
            if ($currentDate->greaterThanOrEqualTo($readyToUseDate)) {
                // Get the sum of all depreciation installments for the current year
                $yearlyDepreciationSum = AssetDepreciationInstallments::where('asset_id', $asset->id)
                    ->where('year', $currentYear)
                    ->sum('amount');

                // Proceed only if the yearly depreciation sum is greater than 0
                if ($yearlyDepreciationSum > 0) {
                    if ($asset->depreciation_expense_acc_id == '' || $asset->depreciation_complex_acc_id == '') {
                        continue;
                    }

                    /**
                     * تسوية الإهلاك السنوي للأصل
                     */
                    //Insert into operations
                    $operation = Operation::create([
                        'comment' => 'تسوية قيد الإهلاك السنوي للأصل: ' . $asset->name . ' لشهر ' . $currentMonth . ' لسنة ' . $currentYear,
                        'date' => date('Y-m-d'),
                        'linked_id' => $asset->id,
                        'type' => 'assets_depreciation_installment',
                        'settlement' => 0
                    ]);

                    //Insert into entries (debit)
                    $details = [
                        'operation_id' => $operation->id,
                        'debit' => $yearlyDepreciationSum,
                        'account_tree_id' => $asset->depreciation_complex_acc_id,
                        'branch_id' => $asset->branch_id,
                        'notes' => 'تسوية قيد الإهلاك السنوي للأصل: ' . $asset->name . ' لشهر ' . $currentMonth . ' لسنة ' . $currentYear
                    ];
                    Entry::create($details);

                    //Insert into entries (credit)
                    $details = [
                        'operation_id' => $operation->id,
                        'credit' => $yearlyDepreciationSum,
                        'account_tree_id' => $asset->main_acc_id,
                        'branch_id' => $asset->branch_id,
                        'notes' => 'تسوية قيد الإهلاك السنوي للأصل: ' . $asset->name . ' لشهر ' . $currentMonth . ' لسنة ' . $currentYear
                    ];
                    Entry::create($details);
                }
            }
        }
        return redirect()->route('admin.assets.report')->with(['success' => 'تم تسوية كافة إهلاكات السنة بنجاح']);
    }
}
