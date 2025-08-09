<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AdminPanelController;
use App\Http\Controllers\admin\AdminUsersController;
use App\Http\Controllers\admin\GovernoratesController;

use App\Http\Controllers\admin\SettingsController;
use App\Http\Controllers\admin\ServicesController;
use App\Http\Controllers\admin\CitiesController;
use App\Http\Controllers\admin\BranchesController;
use App\Http\Controllers\admin\hr\EmployeesEvaluationsController;

use App\Http\Controllers\admin\hr\ManagementsController;
use App\Http\Controllers\admin\hr\JobsController;
use App\Http\Controllers\admin\hr\EvaluationsController;

use App\Http\Controllers\admin\hr\SalariesController;

use App\Http\Controllers\admin\hr\AttendanceController;
use App\Http\Controllers\admin\hr\DeductionsController;
use App\Http\Controllers\admin\hr\ManagementCategories;

use App\Http\Controllers\admin\RolesController;

use App\Http\Controllers\admin\accounts\AccountTreeController;
use App\Http\Controllers\admin\accounts\EntryController;
use App\Http\Controllers\admin\accounts\AccountsReportsController;
use App\Http\Controllers\admin\accounts\ExpensesController;
use App\Http\Controllers\admin\accounts\ExpensesTypesController;
use App\Http\Controllers\admin\accounts\PartnerController;
use App\Http\Controllers\admin\accounts\SafesController;

use App\Http\Controllers\admin\suppliers\SupplierController;
use App\Http\Controllers\admin\suppliers\PurchaseController;
// use App\Http\Controllers\admin\suppliers\OtherPurchasesController;

use App\Http\Controllers\admin\products\CategoryController;
use App\Http\Controllers\admin\products\ProductController;
use App\Http\Controllers\admin\products\AssetController;

use App\Http\Controllers\admin\sales\InvoiceController;

use App\Http\Controllers\admin\pos\PosController;

use App\Http\Controllers\admin\ClientsFollowUps\ClientSourcesController;
use App\Http\Controllers\admin\ClientsFollowUps\FollowUpsController;
use App\Http\Controllers\admin\ClientsFollowUps\ClientsController;

use App\Http\Controllers\admin\AjaxResponsesController;
use App\Http\Controllers\admin\ReportsController;

use App\Http\Controllers\admin\TaxTypesController;


Route::group(['prefix' => 'AdminPanel', 'middleware' => ['isAdmin', 'auth']], function () {
    Route::get('tax_types', [TaxTypesController::class, 'index'])->name('admin.tax_types.index');
    Route::post('tax_types', [TaxTypesController::class, 'store'])->name('admin.tax_types.store');
    Route::put('tax_types/{id}', [TaxTypesController::class, 'update'])->name('admin.tax_types.update');
    Route::get('tax_types/{id}/delete', [TaxTypesController::class, 'delete'])->name('admin.tax_types.delete');

    Route::get('/pos', [PosController::class, 'index'])->name('admin.pos.index');

    Route::get('/', [AdminPanelController::class, 'index'])->name('admin.index');
    Route::get('accountTrees/getSubAcountList', [AccountTreeController::class, 'getSubAcountList'])->name('accountTrees.getSubAcountList');
    Route::group(['prefix' => 'Reports/Accounts', 'middleware' => ['isAdmin', 'auth']], function () {
        Route::get('income_statement', [AccountsReportsController::class, 'income_statement'])->name('admin.account.reports.income_statement');
        Route::get('balance_sheet', [AccountsReportsController::class, 'balance_sheet'])->name('admin.account.reports.balance_sheet');
        Route::get('audit_balance', [AccountsReportsController::class, 'audit_balance'])->name('admin.account.reports.audit_balance');
    });
    Route::resource('accountTrees', AccountTreeController::class);
    Route::get('accountTrees/{id}/subs', [AccountTreeController::class, 'getAccountSubs'])->name('getAccountSubs');
    Route::get('accountTrees/{id}/delete', [AccountTreeController::class, 'delete'])->name('accountTrees.delete');
    Route::post('accountTrees/search', [AccountTreeController::class, 'search'])->name('accountTrees.search');
    Route::resource('entries', EntryController::class)->except(['show', 'destroy']);
    Route::get('entries/{id}/delete', [EntryController::class, 'delete'])->name('entries.delete');

    Route::resource('partners',PartnerController::class)->except(['show']);
    Route::get('partners/{id}/delete', [PartnerController::class, 'delete'])->name('partners.delete');
    Route::get('partners/{id}/newEntry',[PartnerController::class, 'newEntry'])->name('partners.entry');

    Route::get('/read-all-notifications', [AdminPanelController::class, 'readAllNotifications'] )->name('admin.notifications.readAll');
    Route::get('/notification/{id}/details', [AdminPanelController::class, 'notificationDetails'] )->name('admin.notification.details');

    Route::get('/my-salary', [AdminPanelController::class, 'mySalary'] )->name('admin.mySalary');

    Route::get('/my-profile', [AdminPanelController::class, 'EditProfile'] )->name('admin.myProfile');
    Route::post('/my-profile', [AdminPanelController::class, 'UpdateProfile'] )->name('admin.myProfile.update');
    Route::get('/my-password', [AdminPanelController::class, 'EditPassword'] )->name('admin.myPassword');
    Route::post('/my-password', [AdminPanelController::class, 'UpdatePassword'] )->name('admin.myPassword.update');
    Route::get('/notifications-settings', [AdminPanelController::class, 'EditNotificationsSettings'] )->name('admin.notificationsSettings');
    Route::post('/notifications-settings', [AdminPanelController::class, 'UpdateNotificationsSettings'] )->name('admin.notificationsSettings.update');

    Route::group(['prefix' => 'admins'], function () {
        Route::get('/', [AdminUsersController::class, 'index'])->name('admin.adminUsers');
        Route::get('/create', [AdminUsersController::class, 'create'])->name('admin.adminUsers.create');
        Route::post('/create', [AdminUsersController::class, 'store'] )->name('admin.adminUsers.store');
        Route::post('/{id}/block/{action}', [AdminUsersController::class, 'blockAction'] )->name('admin.adminUsers.block');
        Route::get('/{id}/edit', [AdminUsersController::class, 'edit'] )->name('admin.adminUsers.edit');
        Route::post('/{id}/edit', [AdminUsersController::class, 'update'] )->name('admin.adminUsers.update');
        Route::get('/{id}/hrProfile', [AdminUsersController::class, 'hrProfile'] )->name('admin.adminUsers.hrProfile');
        Route::post('/{id}/hrProfile', [AdminUsersController::class, 'updateHRProfile'] )->name('admin.adminUsers.updateHRProfile');
        Route::get('/{id}/delete', [AdminUsersController::class, 'delete'] )->name('admin.adminUsers.delete');
        Route::get('/{id}/DeletePhoto/{photo}/{X}', [AdminUsersController::class, 'DeleteuserPhoto'])->name('admin.users.deletePhoto');

        Route::group(['prefix' => '{user_id}/evaluations'], function () {
            Route::get('/', [EmployeesEvaluationsController::class, 'index'])->name('admin.evaluations.index');
            Route::post('/create', [EmployeesEvaluationsController::class, 'store'])->name('admin.evaluations.store');
            Route::post('/{id}/edit', [EmployeesEvaluationsController::class, 'update'] )->name('admin.evaluations.update');
            Route::get('/{id}/delete', [EmployeesEvaluationsController::class, 'delete'] )->name('admin.evaluations.delete');
        });
    });


    Route::group(['prefix' => 'managements'], function () {
        Route::get('/', [ManagementsController::class, 'index'])->name('admin.managements');
        Route::post('/create', [ManagementsController::class, 'store'])->name('admin.managements.store');
        Route::post('/{id}/edit', [ManagementsController::class, 'update'] )->name('admin.managements.update');
        Route::get('/{id}/delete', [ManagementsController::class, 'delete'] )->name('admin.managements.delete');

        Route::group(['prefix' => '{managements_id}/categories'], function () {
            Route::get('/', [ManagementCategories::class, 'index'])->name('admin.managements.categories');
            Route::post('/create', [ManagementCategories::class, 'store'])->name('admin.managements.categories.store');
            Route::post('/{id}/edit', [ManagementCategories::class, 'update'])->name('admin.managements.categories.update');
            Route::get('/{id}/delete', [ManagementCategories::class, 'delete'])->name('admin.managements.categories.delete');
        });
    });

    Route::group(['prefix' => 'jobs'], function () {
        Route::get('/', [JobsController::class, 'index'])->name('admin.jobs');
        Route::post('/create', [JobsController::class, 'store'])->name('admin.jobs.store');
        Route::post('/{id}/edit', [JobsController::class, 'update'])->name('admin.jobs.update');
        Route::get('/{id}/delete', [JobsController::class, 'delete'] )->name('admin.jobs.delete');

        Route::group(['prefix' => '/{job_id}/evaluations'], function () {
            Route::group(['prefix' => 'sections'], function () {
                Route::get('/', [EvaluationsController::class, 'sections_index'] )->name('admin.evaluations.sections.index');
                Route::post('/', [EvaluationsController::class, 'sections_store'] )->name('admin.evaluations.sections.store');
                Route::post('{section_id}/Edit', [EvaluationsController::class, 'sections_update'] )->name('admin.evaluations.sections.update');
                Route::get('{section_id}/Delete', [EvaluationsController::class, 'sections_delete'] )->name('admin.evaluations.sections.delete');

                Route::group(['prefix' => '/{section_id}/items'], function () {
                    Route::get('/', [EvaluationsController::class, 'index'])->name('admin.evaluations.items.index');
                    Route::post('/', [EvaluationsController::class, 'store'] )->name('admin.evaluations.items.store');
                    Route::post('{item_id}/Edit', [EvaluationsController::class, 'update'] )->name('admin.evaluations.items.update');
                    Route::get('{item_id}/Delete', [EvaluationsController::class, 'delete'] )->name('admin.evaluations.items.delete');
                });
            });
        });
    });

    Route::group(['prefix' => 'roles'], function () {


        Route::post('/CreatePermission', [RolesController::class, 'CreatePermission'] )->name('admin.CreatePermission');

        Route::get('/', [RolesController::class, 'index'])->name('admin.roles');
        Route::post('/create', [RolesController::class, 'store'] )->name('admin.roles.store');
        Route::post('/{id}/edit', [RolesController::class, 'update'] )->name('admin.roles.update');
        Route::get('/{id}/delete', [RolesController::class, 'delete'] )->name('admin.roles.delete');
    });



    Route::group(['prefix' => 'governorates'], function () {
        Route::get('/', [GovernoratesController::class, 'index'])->name('admin.governorates');
        Route::post('/create', [GovernoratesController::class, 'store'] )->name('admin.governorates.store');
        Route::post('/{governorateId}/edit', [GovernoratesController::class, 'update'] )->name('admin.governorates.update');
        Route::get('/{governorateId}/delete', [GovernoratesController::class, 'delete'])->name('admin.governorates.delete');



        Route::group(['prefix' => '{governorateId}/cities'], function () {
            Route::get('/', [CitiesController::class, 'index'])->name('admin.cities');
            Route::post('/create', [CitiesController::class, 'store'] )->name('admin.cities.store');
            Route::post('/{cityId}/edit', [CitiesController::class, 'update'] )->name('admin.cities.update');
            Route::get('/{cityId}/delete', [CitiesController::class, 'delete'] )->name('admin.cities.delete');
        });
    });

       //   [SettingsController::class, 'index']

    Route::group(['prefix' => 'settings'], function () {
        Route::get('/', [SettingsController::class, 'generalSettings'] )->name('admin.settings.general');
        Route::post('/',[ SettingsController::class, 'updateSettings'] )->name('admin.settings.update');
        Route::get('/{key}/deletePhoto', [SettingsController::class, 'deleteSettingPhoto'] )->name('admin.settings.deletePhoto');
    });


           //   [BranchesController::class, 'index']


    Route::group(['prefix' => 'branches'], function () {
        Route::get('/', [BranchesController::class, 'index'])->name('admin.branches.index');
        Route::post('/', [BranchesController::class, 'store'] )->name('admin.branches.store');
        Route::post('{id}/Edit', [BranchesController::class, 'update'] )->name('admin.branches.update');
        Route::get('{id}/Delete', [BranchesController::class, 'delete'] )->name('admin.branches.delete');
    });

    // [ServicesController::class, 'index']

    Route::group(['prefix' => 'services'], function () {
        Route::get('/', [ServicesController::class, 'index'] )->name('admin.services.index');
        Route::post('/', [ServicesController::class, 'store'] )->name('admin.services.store');
        Route::post('{id}/Edit', [ServicesController::class, 'update'] )->name('admin.services.update');
        Route::get('{id}/Delete', [ServicesController::class, 'delete'] )->name('admin.services.delete');
    });


    Route::group(['prefix' => 'SalariesControl'], function () {
        //HR Dep. -> Salaries Managment


        Route::get('/',  [SalariesController::class, 'index'] )->name('admin.salaries');
        Route::get('/{id}/Salaries',  [SalariesController::class, 'EmployeeSalary'] )->name('admin.EmployeeSalary');
        Route::post('/{id}/payOutSalary',  [SalariesController::class, 'payOutSalary'] )->name('admin.payOutSalary');
        Route::post('/payOutSalaryMass',  [SalariesController::class, 'payOutSalaryMass'] )->name('admin.payOutSalaryMass');




        Route::post('/{id}/AddPermission', [AttendanceController::class, 'AddPermission'] )->name('admin.AddPermission');
        Route::get('/{id}/DeletePermission', [AttendanceController::class, 'DeletePermission'] )->name('admin.DeletePermission');

        Route::post('/{id}/AddAlternative', [AttendanceController::class, 'AddAlternative'])->name('admin.AddAlternative');
        Route::get('/{id}/DeleteAlternative', [AttendanceController::class, 'DeleteAlternative'])->name('admin.DeleteAlternative');

        Route::post('/{id}/AddVacation', [AttendanceController::class, 'AddVacation'] )->name('admin.AddVacation');
        Route::get('/Vacations/{id}/delete', [AttendanceController::class, 'DeleteVacation'] )->name('admin.DeleteVacation');

        Route::get('/AttendanceList', [AttendanceController::class, 'index'])->name('admin.attendance');
        Route::post('/NewAttendance', [AttendanceController::class, 'SubmitNewAttendance'] )->name('admin.attendace.excel');

        //HR Dep. -> Salaries Managment -> Records




        Route::group(['prefix' => '{UID}/Attendance'], function () {

            Route::get('/{Date}/EditVacation', [AttendanceController::class, 'EmployeeEditVacation'])->name('EmployeeEditVacation');
            Route::post('/{Date}/EditVacation', [AttendanceController::class, 'EmployeePostEditVacation'])->name('EmployeePostEditVacation');
        });
       // [DeductionsController::class, 'index']
        //HR Dep. -> Salaries Managment -> Add Deduction
        Route::group(['prefix' => 'deductions'], function () {
            Route::post('/store', [DeductionsController::class, 'store'])->name('admin.deductions.store');
            Route::post('/{id}/Edit', [DeductionsController::class, 'update'])->name('admin.deductions.update');
            Route::get('/{id}/Delete', [DeductionsController::class, 'delete'])->name('admin.deductions.delete');
        });

        //test
        Route::post('/{EID}/PaySalary/{Type}',   [HRDepController::class, 'PaySalary'])->name('SalaryPay');
        Route::get('/{EID}/PaySalary/{Type}',   [HRDepController::class, 'PaySalaryRequest'])->name('SalaryPayRequest');
    });


    /**
     * Safes Control
     */
    Route::group(['prefix' => 'Safes'], function () {
        //Safes Control
        Route::get('/', [SafesController::class, 'index'])->name('admin.safes');
        Route::post('/', [SafesController::class, 'store'])->name('admin.safes.store');
        Route::post('/{id}/Edit', [SafesController::class, 'update'])->name('admin.safes.update');
        Route::get('/{id}/Delete', [SafesController::class, 'delete'])->name('admin.safes.delete');
        Route::get('/{id}/Stats', [SafesController::class, 'Stats'])->name('admin.safes.Stats');
        Route::get('/{id}/report', [SafesController::class, 'report'])->name('admin.safes.report');
        Route::post('/{id}/transfeer', [SafesController::class, 'transfeer'])->name('admin.safes.transfeer');
    });

    Route::group(['prefix' => 'moneyTransfeers'], function () {
        Route::get('/', 'admin\accounts\MoneyTransfeersController@index')->name('admin.moneyTransfeers');
        Route::post('/store', 'admin\accounts\MoneyTransfeersController@store')->name('admin.moneyTransfeers.store');
        Route::post('/{id}/Edit', 'admin\accounts\MoneyTransfeersController@update')->name('admin.moneyTransfeers.update');
        Route::get('/{id}/Delete', 'admin\accounts\MoneyTransfeersController@delete')->name('admin.moneyTransfeers.delete');
    });

    Route::group(['prefix' => 'ExpensesTypes'], function () {
        Route::get('/', [ExpensesTypesController::class, 'index'])->name('admin.expensesTypes');
        Route::post('/create', [ExpensesTypesController::class, 'store'])->name('admin.expensesTypes.store');
        Route::post('/{id}/Edit', [ExpensesTypesController::class, 'update'])->name('admin.expensesTypes.update');
        Route::get('/{id}/Delete', [ExpensesTypesController::class, 'delete'])->name('admin.expensesTypes.delete');
    });

    Route::group(['prefix' => 'expenses'], function () {
        Route::get('/', [ExpensesController::class, 'index'])->name('admin.expenses');
        Route::post('/NewExpense', [ExpensesController::class, 'store'])->name('admin.expenses.store');
        Route::post('/{id}/Edit', [ExpensesController::class, 'update'])->name('admin.expenses.update');
        Route::get('/{id}/DeletePhoto/{photo}/{X}', [ExpensesController::class, 'deletePhoto'])->name('admin.expenses.deletePhoto');
        Route::get('/{id}/Delete', [ExpensesController::class, 'delete'])->name('admin.expenses.delete');
    });
    Route::post('uploadExpenses',[ExpensesController::class, 'uploadExpenses'])->name('uploadExpenses');


    Route::get('/suppliers/{id}/delete', [SupplierController::class, 'delete'])->name('admin.suppliers.delete');
    Route::resource('suppliers',SupplierController::class,['as'=>'admin'])->except(['show']);
    Route::get('/suppliers/{id}/transactions', [SupplierController::class, 'transactions'])->name('suppliers.transactions');
    Route::post('/suppliers/{id}/paymentStore', [SupplierController::class, 'paymentStore'])->name('admin.supplier.payment.store');

    Route::group(['prefix' => 'revenues'], function () {
        Route::get('/', 'admin\accounts\RevenuesController@index')->name('admin.revenues');
        Route::post('/NewExpense', 'admin\accounts\RevenuesController@store')->name('admin.revenues.store');
        Route::post('/{id}/Edit', 'admin\accounts\RevenuesController@update')->name('admin.revenues.update');
        Route::get('/{id}/DeletePhoto/{photo}/{X}', 'admin\accounts\RevenuesController@deletePhoto')->name('admin.revenues.deletePhoto');
        Route::get('/{id}/Delete', 'admin\accounts\RevenuesController@delete')->name('admin.revenues.delete');
    });


    Route::group(['prefix' => 'contracts'], function () {
        Route::get('/', 'admin\ContractsController@index')->name('admin.contracts.index');
        Route::post('/', 'admin\ContractsController@store')->name('admin.contracts.store');
        Route::get('{id}/Edit', 'admin\ContractsController@edit')->name('admin.contracts.edit');
        Route::post('{id}/Edit', 'admin\ContractsController@update')->name('admin.contracts.update');
        Route::get('/{id}/DeletePhoto/{photo}/{X}', 'admin\ContractsController@deleteAttachment')->name('admin.contracts.deleteAttachment');
        Route::get('{id}/Delete', 'admin\ContractsController@delete')->name('admin.contracts.delete');
        Route::group(['prefix' => '{id}/payments'], function () {
            Route::get('/', 'admin\PaymentsController@index')->name('admin.payments');
            Route::post('/', 'admin\PaymentsController@store')->name('admin.payments.store');
            Route::post('{pid}/Edit', 'admin\PaymentsController@update')->name('admin.payments.update');
            Route::get('{pid}/Delete', 'admin\PaymentsController@delete')->name('admin.payments.delete');
        });
    });


    /**
     *
     * ClientsControl
     */
    Route::group(['prefix' => 'clients'], function () {
        Route::get('/', [ClientsController::class, 'index'])->name('admin.clients');
        Route::post('/store', [ClientsController::class, 'store'])->name('admin.clients.store');
        Route::post('/createExcelClient', [ClientsController::class, 'storeExcelClient'])->name('admin.clients.storeExcelClient');
        Route::post('/{id}/Edit', [ClientsController::class, 'update'])->name('admin.clients.update');
        Route::get('/{id}/status/{action}', [ClientsController::class, 'changeStatus'])->name('admin.clients.changeStatus');
        Route::get('/{id}/Delete', [ClientsController::class, 'delete'])->name('admin.clients.delete');
        Route::get('/possibleClients', [ClientsController::class, 'possibleClients'])->name('admin.possibleClients');
        Route::post('/NoAgent/changeAgent', [ClientsController::class, 'changeAgent'])->name('admin.noAgentClients.asignAgent');
    });

    Route::group(['prefix' => 'clientSources'], function () {
        Route::get('/', [ClientSourcesController::class, 'index'])->name('admin.clients.sources');
        Route::post('/', [ClientSourcesController::class, 'store'])->name('admin.clients.sources.store');
        Route::post('/{id}/Edit', [ClientSourcesController::class, 'update'])->name('admin.clients.sources.update');
        Route::get('/{id}/Delete', [ClientSourcesController::class, 'delete'])->name('admin.clients.sources.delete');
    });

    Route::group(['prefix' => 'followups'], function () {
        Route::get('/nextFollowups', [FollowUpsController::class, 'nextFollowups'])->name('admin.nextFollowups');
        Route::get('/', [FollowUpsController::class, 'index'])->name('admin.followups');
        Route::post('/NewFollowUp', [FollowUpsController::class, 'store'])->name('admin.followups.store');
        Route::get('/{id}/view', [FollowUpsController::class, 'view'])->name('admin.followups.details');
        Route::post('/{id}/Edit', [FollowUpsController::class, 'update'])->name('admin.followups.update');
        Route::get('/{id}/delete', [FollowUpsController::class, 'delete'])->name('admin.followups.delete');
    });

    Route::group(['prefix' => 'reports'], function () {
        Route::get('/userFollowUpsReport', 'admin\ReportsController@userFollowUpsReport')->name('admin.userFollowUpsReport');
        Route::get('/teamFollowUpsReport', 'admin\ReportsController@teamFollowUpsReport')->name('admin.teamFollowUpsReport');
        Route::get('/branchFollowUpsReport', 'admin\ReportsController@branchFollowUpsReport')->name('admin.branchFollowUpsReport');
        Route::get('/accountsReport', 'admin\ReportsController@accountsReport')->name('admin.accountsReport');
        Route::get('/employees_evaluations_report', 'admin\ReportsController@employees_evaluations_report')->name('admin.employees.evaluations.report');
    });

    /**
     *
     * assets routes
     *
     */
    // Specific delete route
    Route::get('assets/{id}/delete', [AssetController::class, 'delete'])->name('admin.assets.delete');
    // Specific details route
    Route::get('assets/{id}/details', [AssetController::class, 'details'])->name('admin.assets.details');

    // Resource routes for CRUD operations, except 'show'
    Route::resource('assets', AssetController::class, ['as' => 'admin'])->except('show');
    Route::get('assets/report', [AssetController::class, 'report'])->name('admin.assets.report');
    Route::get('assets/registerDepreciations', [AssetController::class, 'registerDepreciations'])->name('admin.assets.registerDepreciations');
    Route::get('assets/settleUpDepreciations', [AssetController::class, 'settleUpDepreciations'])->name('admin.assets.settleUpDepreciations');

    /**
     *
     * products
     *
     */
    Route::get('inventory_balance',[ProductController::class, 'inventory_balance'])->name('admin.inventory_balance.report');
    Route::get('inventory_movement',[ProductController::class, 'inventory_movement'])->name('admin.inventory_movement.report');
    Route::get('stores_listing',[ProductController::class, 'stores_listing'])->name('admin.stores_listing.report');
    // Route::get('/stores_listing/{id}/categories', [ProductController::class, 'getCategoriesByStore']);
    // Route::get('/stores_listing/{id}/category/{categoryId}/products', [ProductController::class, 'getStoreProducts']);
    Route::get('/get-categories/{storeId}', [ProductController::class, 'getCategoriesByStore'])->name('admin.stores_listing.getCategoriesByStore');
    Route::get('/get-products/{storeId}/{categoryId}', [ProductController::class, 'getProductsByCategoryAndStore'])->name('admin.stores_listing.getProductsByCategoryAndStore');

    Route::get('categories/{id}/delete',[CategoryController::class, 'delete'])->name('admin.categories.delete');
    Route::get('/products/getAjaxList', [ProductController::class,'getAjaxList'])->name('admin.products.getAjaxList');
    Route::get('/products/{id}/DeletePhoto/{photo}/{X}', [ProductController::class, 'deletePhoto'])->name('admin.products.deletePhoto');
    Route::resource('categories',CategoryController::class,['as'=>'admin'])->except('show');
    Route::resource('products',ProductController::class,['as'=>'admin']);
    Route::post('uploadProducts',[ProductController::class,'uploadProducts'])->name('uploadProducts');
    Route::get('/products-barcodes', [ProductController::class,'ProductsBarcodes'])->name('products.ProductsBarcodes');
    Route::get('/transfeerProducts', [ProductController::class,'transfeerProducts'])->name('products.transfeerProducts');
    Route::get('/transfeerProducts/newRequest', [ProductController::class,'transfeerProductsNewRequest'])->name('products.transfeerProducts.newRequest');
    Route::post('/transfeerProducts/newRequest', [ProductController::class,'submitTransfeerProducts'])->name('products.transfeerProducts.newRequest.submit');
    Route::post('/ajaxStoreProduct', [ProductController::class,'ajaxStoreProduct'])->name('products.ajaxStoreProduct');
    Route::get('/products-shortage', [ProductController::class,'ProductsShortage'])->name('ProductsShortage.report');


    /**
     *
     * purchases
     *
     */
    Route::resource('purchases',PurchaseController::class,['as'=>'admin'])->except(['show','edit','update']);
    Route::get('purchases/show/{id}',[PurchaseController::class,'show'])->name('admin.purchases.show');
    Route::get('purchases/{id}/print',[PurchaseController::class,'print'])->name('admin.purchases.print');
    Route::get('/purchases/{id}/DeletePhoto/{photo}/{X}', [PurchaseController::class, 'deletePhoto'])->name('admin.purchases.deletePhoto');
    Route::get('purchases/return',[PurchaseController::class,'ReturnIndex'])->name('admin.purchases.return.index');
    Route::get('purchases/{id}/return/create',[PurchaseController::class,'ReturnCreate'])->name('admin.purchases.return.create');
    Route::post('purchases/{id}/return/store',[PurchaseController::class,'ReturnStore'])->name('admin.purchases.return.store');
    Route::delete('purchases/{id}/return/destroy',[PurchaseController::class,'ReturnDestroy'])->name('admin.purchases.return.destroy');


    //purchase payments
    Route::post('purchases/storePayment/',[PurchaseController::class,'PaymentStore'])->name('admin.purchases.store.payment');
    Route::delete('purchasePayments/{id}/destroy',[PurchaseController::class,'purchasePaymentDestroy'])->name('purchasePayments.destroy');

    // Route::resource('otherPurchases',OtherPurchasesController::class,['as'=>'admin'])->except(['edit','update']);
    // Route::get('otherReturnPurchases',[OtherPurchasesController::class, 'ReturnIndex'])->name('admin.otherPurchases.return.index');
    // Route::get('otherReturnPurchases/create',[OtherPurchasesController::class, 'ReturnCreate'])->name('admin.otherPurchases.return.create');
    // Route::post('otherReturnPurchases/store',[OtherPurchasesController::class, 'ReturnStore'])->name('admin.otherPurchases.return.store');
    // Route::delete('otherReturnPurchases/{id}/destroy',[OtherPurchasesController::class, 'ReturnDestroy'])->name('admin.otherPurchases.return.destroy');
    // //other purchases payments
    // Route::post('otherPurchases/storePayment/',[OtherPurchasesController::class, 'PaymentStore'])->name('admin.otherPurchases.store.payment');
    // Route::delete('otherPurchases/{id}/destroy',[OtherPurchasesController::class, 'purchasePaymentDestroy'])->name('admin.otherPurchasePayments.destroy');

    /**
     *
     * invoices
     *
     */
    Route::get('invoicesSearch',[InvoiceController::class, 'invoicesSearch'])->name('admin.invoices.search');
    Route::post('uploadInvoices',[InvoiceController::class, 'uploadInvoices'])->name('uploadInvoices');


    // sale
    Route::resource('invoices',InvoiceController::class,['as'=>'admin'])->except(['show']);
    //sales
    Route::group(['prefix' => 'invoices/sales'], function () {
        Route::get('/sale',[InvoiceController::class, 'SaleIndex'])->name('admin.invoices.index.sale');
        Route::get('/createSale',[InvoiceController::class, 'SaleCreate'])->name('admin.invoices.create.sale');
        Route::post('/storeSale',[InvoiceController::class, 'SaleStore'])->name('admin.invoices.store.sale');
        Route::post('/storeBarcodeSale',[InvoiceController::class, 'BarcodeSaleStore'])->name('admin.invoices.store.barcodeSale');
    });
    Route::group(['prefix' => 'invoices'], function () {
        Route::get('/show/{id}', [InvoiceController::class, 'show'])->name('admin.invoices.show');
        Route::get('/printEndorsement/{id}', [InvoiceController::class, 'printEndorsement'])->name('admin.invoices.printEndorsement');
    });

    Route::get('invoices/{id}/editSale/',[InvoiceController::class, 'SaleEdit'])->name('admin.invoices.edit.sale');
    Route::get('searchProductWithBarCode/',[InvoiceController::class, 'searchProductWithBarCode'])->name('admin.invoices.store.searchProductWithBarCode');
    Route::get('invoices/{type}/{id}/print',[InvoiceController::class, 'printInvoice'])->name('admin.invoices.print');
    Route::post('invoices/updateSale/{id}',[InvoiceController::class, 'SaleUpdate'])->name('admin.invoices.update.sale');
    Route::delete('invoices/{id}/delete/',[InvoiceController::class, 'SaleDestroy'])->name('admin.invoices.destroy.sale');

    //return
    Route::get('invoices/return',[InvoiceController::class, 'ReturnIndex'])->name('admin.invoices.return.index');
    Route::get('invoices/{id}/return/create',[InvoiceController::class, 'ReturnCreate'])->name('admin.invoices.return.create');
    Route::post('invoices/{id}/return/store',[InvoiceController::class, 'ReturnStore'])->name('admin.invoices.return.store');
    Route::get('invoices/return/{id}/edit',[InvoiceController::class, 'ReturnEdit'])->name('admin.invoices.return.edit');
    Route::get('invoices/return/{id}/paymentCancel',[InvoiceController::class, 'returnPaymentCancel'])->name('admin.invoices.return.paymentCancel');
    Route::put('invoices/return/{id}/update',[InvoiceController::class, 'ReturnUpdate'])->name('admin.invoices.return.update');
    Route::delete('invoices/return/{id}/destroy/',[InvoiceController::class, 'ReturnDestroy'])->name('admin.invoices.return.destroy');

    //invoice payments
    Route::post('invoices/storePayment/',[InvoiceController::class, 'PaymentStore'])->name('admin.invoices.store.payment');
    Route::delete('invoicePayments/{id}/destroy',[InvoiceController::class, 'invoicePaymentDestroy'])->name('invoicePayments.destroy');
    Route::post('invoicePayments/{id}/transfeer',[InvoiceController::class, 'invoicePaymentTransfeer'])->name('invoicePayments.transfeer');
    Route::post('invoices/position',[InvoiceController::class, 'position'])->name('admin.invoices.position');
    Route::post('invoices/getInOutWarsha',[InvoiceController::class, 'getInOutWarsha'])->name('admin.invoices.getInOutWarsha');


    /**
     * reports
     */
    Route::group(['prefix'=>'management/reports'], function(){
        Route::get('/WarshaReport',[ReportsController::class, 'WarshaReport'])->name('admin.WarshaReport');
		Route::get('/clients', [ReportsController::class, 'clients'])->name('admin.management.reports.clients');
		Route::get('/clients/{id}', [ReportsController::class, 'clientDetails'])->name('admin.management.reports.clients.details');
		Route::get('/sales', [ReportsController::class, 'sales'])->name('admin.management.reports.sales');
        Route::get('/SalesReportExport', [ReportsController::class, 'SalesReportExport'])->name('admin.management.reports.export.sales');
		Route::get('/rent', [ReportsController::class, 'rent'])->name('admin.management.reports.rent');
		Route::get('/SalesReportExport', [ReportsController::class, 'SalesReportExport'])->name('admin.management.reports.export.sales');
		Route::get('/ClientsReportExport', [ReportsController::class, 'ClientsReportExport'])->name('admin.management.reports.export.clients');
		Route::get('/safes', [ReportsController::class, 'safes'])->name('admin.management.reports.safes');
		Route::get('/products', [ReportsController::class, 'products'])->name('admin.management.reports.products');
		Route::get('/products/delivery', [ReportsController::class, 'productsDelivery'])->name('admin.management.reports.productsDelivery');
		Route::get('/products/delivery/export', [ReportsController::class, 'productsDeliveryExport'])->name('admin.management.reports.productsDelivery.export');
    });

    Route::group(['prefix'=>'accounts/reports'], function(){
		// Route::get('/trial_balance_before', 'AccountsContoller@trialBalanceBefore')->name('accounts.reports.trial_balance_before');
		// Route::get('/income_list', 'AccountsContoller@incomeList')->name('accounts.reports.income_list');
		// Route::get('/trial_balance_after', 'AccountsContoller@trialBalanceAfter')->name('accounts.reports.trial_balance_after');
		// Route::get('/financial_statment', 'AccountsContoller@financialStatment')->name('accounts.reports.financial_statment');
		Route::get('/monthlyFullReport', [ReportsController::class, 'monthlyFullReport'])->name('admin.management.reports.monthlyFullReport');
    });

    /**
     *
     * ajax calls
     *
     */
    Route::get('/getAjaxData', [AjaxResponsesController::class, 'getAjaxData'])->name('getAjaxData');
    Route::get('/getAjaxSafesList', [AjaxResponsesController::class, 'getAjaxSafesList'])->name('getAjaxSafesList');

});
