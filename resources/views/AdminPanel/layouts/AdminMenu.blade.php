<!-- BEGIN: Main Menu-->
<div class="main-menu menu-fixed menu-dark menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row justify-content-center">
            <img src="{{getSettingImageLink('logo')}}" height="55" alt="">
            {{-- <img src="{{asset('/AdminAssets/app-assets/images/logo/logo.png')}}" height="55" /> --}}
            <!-- <li class="nav-item nav-toggle">
                <a class="nav-link modern-nav-toggle pe-0" data-bs-toggle="collapse">
                    <i class="d-block d-xl-none text-primary toggle-icon font-medium-4" data-feather="x"></i>
                    <i class="d-none d-xl-block collapse-toggle-icon font-medium-4  text-primary" data-feather="disc" data-ticon="disc"></i>
                </a>
            </li> -->
        </ul>
    </div>
    <div class="shadow-bottom"></div>
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            <li class="@if(isset($active) && $active == 'panelHome') active @endif nav-item" >
                <a class="d-flex align-items-center" href="{{route('admin.index')}}">
                    <i data-feather="home"></i>
                    <span class="menu-title text-truncate" data-i18n="{{trans('common.PanelHome')}}">
                        {{trans('common.PanelHome')}}
                    </span>
                </a>
            </li>
            @if(userCan('view_settings'))
                <li class="nav-item @if(isset($active) && $active == 'setting') active @endif">
                    <a class="d-flex align-items-center" href="{{route('admin.settings.general')}}">
                        <i data-feather='settings'></i>
                        <span class="menu-title text-truncate" data-i18n="{{trans('common.setting')}}">
                            {{trans('common.setting')}}
                        </span>
                    </a>
                </li>
            @endif
            @if(userCan('branches_view'))
                <li class="nav-item @if(isset($active) && $active == 'branches') active @endif">
                    <a class="d-flex align-items-center" href="{{route('admin.branches.index')}}">
                        <i data-feather='git-branch'></i>
                        <span class="menu-title text-truncate" data-i18n="{{trans('common.branches')}}">
                            {{trans('common.branches')}}
                        </span>
                    </a>
                </li>
            @endif
            @if(userCan('users_view') || userCan('roles_view'))
                <li class=" nav-item">
                    <a class="d-flex align-items-center" href="#">
                        <i data-feather="shield"></i>
                        <span class="menu-title text-truncate" data-i18n="{{trans('common.UsersManagment')}}">
                            {{trans('common.UsersManagment')}}
                        </span>
                    </a>
                    <ul class="menu-content">
                        @if(userCan('users_view'))
                            <li @if(isset($active) && $active == 'adminUsers') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.adminUsers')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="{{trans('common.AdminUsers')}}">
                                        {{trans('common.users')}}
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if(userCan('roles_view'))
                            <li @if(isset($active) && $active == 'roles') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.roles')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="{{trans('common.Roles')}}">
                                        {{trans('common.Roles')}}
                                    </span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif
            @if(userCan('managements_view') || userCan('jobs_view') || userCan('employees_account_view') || userCan('attendance_view'))
                <li class=" nav-item">
                    <a class="d-flex align-items-center" href="#">
                        <i data-feather='file-text'></i>
                        <span class="menu-title text-truncate" data-i18n="{{trans('common.HrDep')}}">
                            {{trans('common.HrDep')}}
                        </span>
                    </a>
                    <ul class="menu-content">
                        @if(userCan('managements_view'))
                            <li @if(isset($active) && $active == 'managements') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.managements')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="{{trans('common.managements')}}">
                                        {{trans('common.managements')}}
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if(userCan('jobs_view'))
                            <li @if(isset($active) && $active == 'jobs') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.jobs')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="{{trans('common.jobs')}}">
                                        {{trans('common.jobs')}}
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if(userCan('employees_account_view'))
                            <li @if(isset($active) && $active == 'salaries') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.salaries')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="{{trans('common.salaries')}}">
                                        {{trans('common.salaries')}}
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if(userCan('attendance_view'))
                            <li @if(isset($active) && $active == 'attendance') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.attendance')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="{{trans('common.attendance')}}">
                                        {{trans('common.attendance')}}
                                    </span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif
            @if(userCan(['safes_view','expenses_view','expenses_view_branch','revenues_view','safes_view_branch_only'.'assets_view',
            'tax_types_view','accountTrees_view','entries_view','income_statement_view','balance_sheet_view','audit_balance_view',
            'partners_view']))
                <li class=" nav-item">
                    <a class="d-flex align-items-center" href="#">
                        <i data-feather='archive'></i>
                        <span class="menu-title text-truncate" data-i18n="{{trans('common.accounts')}}">
                            {{trans('common.accounts')}}
                        </span>
                    </a>
                    <ul class="menu-content">
                        @if(userCan('assets_view'))
                            <li @if(isset($active) && $active == 'assets') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.assets.index')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="الأصول">
                                        الأصول
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if(userCan('safes_view'))
                            <li @if(isset($active) && $active == 'safes') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.safes')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="{{trans('common.safes')}}">
                                        {{trans('common.safes')}}
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if(userCan('tax_types_view'))
                            <li @if(isset($active) && $active == 'tax_types') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.tax_types.index')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="أنواع الضرائب">
                                        أنواع الضرائب
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if(userCan('accountTrees_view'))
                            <li @if(isset($active) && $active == 'accountTrees') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('accountTrees.index')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="شجرة الحسابات">
                                        شجرة الحسابات
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if(userCan('entries_view'))
                            <li @if(isset($active) && $active == 'Entries') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('entries.index')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="قيود اليومية">
                                        قيود اليومية
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if(userCan('income_statement_view'))
                            <li @if(isset($active) && $active == 'income_statement') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.account.reports.income_statement')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="قائمة الدخل">
                                        قائمة الدخل
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if(userCan('balance_sheet_view'))
                            <li @if(isset($active) && $active == 'balance_sheet') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.account.reports.balance_sheet')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="الميزانية العمومية">
                                        الميزانية العمومية
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if(userCan('audit_balance_view'))
                            <li @if(isset($active) && $active == 'audit_balance') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.account.reports.audit_balance')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="ميزان المراجعة">
                                        ميزان المراجعة
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if(userCan(['expenses_view','expenses_view_branch']))
                            <li @if(isset($active) && $active == 'expenses') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.expenses')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="{{trans('common.expenses')}}">
                                        {{trans('common.expenses')}}
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if(userCan('partners_view'))
                            <li @if(isset($active) && $active == 'partners') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('partners.index')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="الشركاء">
                                        الشركاء
                                    </span>
                                </a>
                            </li>
                        @endif

                        {{-- @if(userCan('revenues_view'))
                            <li @if(isset($active) && $active == 'revenues') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.revenues')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="{{trans('common.revenues')}}">
                                        {{trans('common.revenues')}}
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if(userCan('money_transfeers_view'))
                            <li @if(isset($active) && $active == 'moneyTransfeers') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.moneyTransfeers')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="{{trans('common.moneyTransfeers')}}">
                                        {{trans('common.moneyTransfeers')}}
                                    </span>
                                </a>
                            </li>
                        @endif --}}
                    </ul>
                </li>
            @endif



            @if (userCan(['Admin','view_suppliers', 'add_supplier', 'edit_supplier', 'delete_supplier','view_clients', 'add_client', 'edit_client', 'delete_client']))
                <li class="nav-item">
                    <a class="d-flex align-items-center" href="#">
                        <i data-feather="user"></i>
                        <span class="menu-title text-truncate" data-i18n="User">إدارة العلاقات الخارجية</span>
                    </a>
                    <ul class="menu-content">
                        @if (userCan(['Admin', 'view_suppliers','add_supplier', 'edit_supplier', 'delete_supplier']))
                            <li  @if($active == 'Suppliers') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.suppliers.index')}}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="List">إدارة الموردين</span></a>
                            </li>
                        @endif

                        {{-- @if (userCan(['Admin', 'view_Creditors','add_Creditor', 'edit_Creditor', 'delete_Creditor']))
                            <li  @if($active == 'Creditors') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('Creditors.index')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="List">
                                        إدارة الدائنون
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if (userCan(['Admin','view_clients', 'add_client', 'edit_client', 'delete_client','crm']))
                            <li  @if($active == 'Clients') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('clients.index')}}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="List">إدارة العملاء</span></a>
                            </li>
                            @if(userCan(['Admin','crm']))
                                <li  @if($active == 'ClientsCRM') class="active" @endif>
                                    <a class="d-flex align-items-center" href="{{route('crm')}}">
                                        <i data-feather="circle"></i>
                                        <span class="menu-item text-truncate" data-i18n="List">
                                            تقرير علاقات العملاء
                                        </span>
                                    </a>
                                </li>
                            @endif
                        @endif --}}

                    </ul>
                </li>
            @endif
            @if(userCan('clients_view') || userCan('clients_view_branch') || userCan('clients_view_team') || userCan('clients_view_mine_only')
                 || userCan('followups_view') || userCan('followups_view_branch') || userCan('followups_view_team') || userCan('followups_view_mine_only'))
                <li class=" nav-item">
                    <a class="d-flex align-items-center" href="#">
                        <i data-feather='users'></i>
                        <span class="menu-title text-truncate" data-i18n="{{trans('common.clients')}}">
                            {{trans('common.clients&FollowUps')}}
                        </span>
                    </a>
                    <ul class="menu-content">
                        @if(userCan('client_sources_view'))
                            <li @if(isset($active) && $active == 'clientSources') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.clients.sources')}}">
                                    <i data-feather='circle'></i>
                                    <span class="menu-item text-truncate" data-i18n="{{trans('common.clients.sources')}}">
                                        {{trans('common.clientSources')}}
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if(userCan('clients_view') || userCan('clients_view_branch') || userCan('clients_view_team') || userCan('clients_view_mine_only'))
                            <li @if(isset($active) && $active == 'clients') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.clients')}}">
                                    <i data-feather='circle'></i>
                                    <span class="menu-item text-truncate" data-i18n="{{trans('common.clients')}}">
                                        {{trans('common.currentClients')}}
                                    </span>
                                </a>
                            </li>
                            <li @if(isset($active) && $active == 'possibleClients') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.possibleClients')}}">
                                    <i data-feather='circle'></i>
                                    <span class="menu-item text-truncate" data-i18n="{{trans('common.possibleClients')}}">
                                        {{trans('common.possibleClients')}}
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if(userCan('followups_view') || userCan('followups_view_branch') || userCan('followups_view_team') || userCan('followups_view_mine_only'))
                            <li @if(isset($active) && $active == 'followups') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.followups')}}">
                                    <i data-feather='circle'></i>
                                    <span class="menu-item text-truncate" data-i18n="{{trans('common.followups')}}">
                                        {{trans('common.followups')}}
                                    </span>
                                </a>
                            </li>
                            <li @if(isset($active) && $active == 'nextFollowups') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.nextFollowups')}}">
                                    <i data-feather='circle'></i>
                                    <span class="menu-item text-truncate" data-i18n="{{trans('common.nextFollowups')}}">
                                        {{trans('common.nextFollowups')}}
                                    </span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            @if (userCan(['Admin','view_categories', 'add_category','edit_category','delete_category','view_products', 'add_product','edit_product','delete_product']))
                <li class=" nav-item"><a class="d-flex align-items-center" href="#">
                    <i data-feather="shopping-cart"></i>
                    <span class="menu-title text-truncate" data-i18n="eCommerce">إدراة الأصناف والجرد</span></a>
                    <ul class="menu-content">

                        @if (userCan(['Admin', 'stores_listing']))
                            <li  @if($active == 'ProductsReport') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.stores_listing.report')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Shop">دليل المخزن</span>
                                </a>
                            </li>
                        @endif
                        @if (userCan(['Admin', 'inventory_movement']))
                            <li  @if($active == 'ProductsReport') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.inventory_movement.report')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Shop">حركات المخزون</span>
                                </a>
                            </li>
                        @endif
                        @if (userCan(['Admin', 'inventory_balance']))
                            <li  @if($active == 'ProductsReport') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.inventory_balance.report')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Shop">ميزان المخزن</span>
                                </a>
                            </li>
                        @endif
                        @if (userCan(['Admin','view_categories', 'add_category','edit_category','delete_category']))
                            <li @if($active == 'Categories') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.categories.index')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Basic">أقسام الأصناف</span>
                                </a>
                            </li>
                        @endif

                        @if (userCan(['Admin', 'view_products', 'add_product','edit_product','delete_product']))
                            <li  @if($active == 'Products') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.products.index')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Shop">الأصناف البيعية</span>
                                </a>
                            </li>
                            <li  @if($active == 'otherProducts') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.products.index',['forsale'=>0])}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Shop">أصناف المشتريات الأخرى</span>
                                </a>
                            </li>
                            <li  @if($active == 'ProductsBarcodes') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('products.ProductsBarcodes')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Shop">طباعة الباركود</span>
                                </a>
                            </li>
                            <li  @if($active == 'transfeerProducts') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('products.transfeerProducts')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Shop">نقل الأصناف</span>
                                </a>
                            </li>
                        @endif

                        @if (userCan(['Admin', 'products_shortage_report']))
                            <li  @if($active == 'ProductsReport') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('ProductsShortage.report')}}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Shop">تقرير عجز الأصناف</span></a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif
            @if (userCan(['Admin', 'view_purchases', 'add_purchase','delete_purchase']))
                <li class=" nav-item">
                    <a class="d-flex align-items-center" href="#">
                        <i data-feather="shopping-cart"></i>
                        <span class="menu-title text-truncate" data-i18n="eCommerce">
                            إدراة المشتريات
                        </span>
                    </a>
                    <ul class="menu-content">
                        @if (userCan(['Admin', 'view_purchases', 'add_purchase','delete_purchase']))
                            <li @if($active == 'Purchases') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.purchases.index')}}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Basic">إدراة المشتريات</span></a>
                            </li>
                            <li @if($active == 'ReturnPurchases') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.purchases.return.index')}}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Basic">مرتجعات المشتريات</span></a>
                            </li>
                        @endif
                        {{-- @if (userCan(['Admin', 'view_other_purchases', 'add_other_purchase','delete_other_purchase']))
                            <li @if($active == 'OtherPurchases') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{ route('admin.otherPurchases.index') }}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Basic"> مشتريات أخري</span></a>
                            </li>
                            <li @if($active == 'ReturnOtherPurchases') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{ route('admin.otherPurchases.return.index') }}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Basic"> مرتجعات مشتريات أخري</span></a>
                            </li>
                        @endif --}}
                    </ul>
                </li>
            @endif



            @if (userCan(['Admin','view_invoice_details',
                                                    'view_invoices','invoices_view_branch','add_invoice', 'edit_invoice','delete_invoice','change_invoice_position',
                                                    'view_other_incomes', 'add_other_income','edit_other_income', 'add_other_income']))
                <li class=" nav-item"><a class="d-flex align-items-center" href="#"><i data-feather="check-circle"></i><span class="menu-title text-truncate" data-i18n="eCommerce">إدراة المبيعات والتأجير</span></a>
                    <ul class="menu-content">
                        @if (userCan(['Admin','view_invoices','invoices_view_branch']))
                            <li @if($active == 'SaleInvoices') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.invoices.index.sale')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Basic">إدارة المبيعات</span>
                                </a>
                            </li>
                        @endif
                        @if (userCan(['Admin','view_invoices','invoices_view_branch']))
                            <li @if($active == 'Invoices') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.invoices.index')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Basic">إدارة التأجير</span>
                                </a>
                            </li>
                        @endif
                        @if (userCan(['Admin','view_invoices','invoices_view_branch']))
                            <li @if($active == 'SaleRetutnInvoices') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.invoices.return.index')}}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Basic">إدارة المرتجعات</span></a>
                            </li>
                        @endif
                        {{-- @if (userCan(['Admin','view_other_incomes', 'add_other_income','edit_other_income', 'add_other_income']))
                            <li @if($active == 'OtherIncome') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{ route('otherIncomes.index') }}"><i data-feather="circle"></i><span class="menu-item text-truncate" data-i18n="Basic">إيردات أخرى</span></a>
                            </li>
                        @endif --}}
                    </ul>
                </li>
            @endif

            @if (userCan(['Admin','view_warsha_report','view_deliver_products_report_branch','view_deliver_products_report_all']))
                <li class=" nav-item">
                    <a class="d-flex align-items-center" href="#">
                        <i data-feather="check-circle"></i>
                        <span class="menu-title text-truncate" data-i18n="eCommerce">
                            التقارير
                        </span>
                    </a>
                    <ul class="menu-content">
                        @if (userCan(['Admin', 'assets_report']))
                            <li  @if($active == 'AssetsReport') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.assets.report')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Shop">إهلاكات الأصول</span>
                                </a>
                            </li>
                        @endif
                        @if (userCan(['Admin','view_warsha_report']))
                            <li @if($active == 'WarshaReport') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.WarshaReport')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Basic">
                                        تقرير الورشة
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if (userCan(['Admin','view_clients_report']))
                            <li @if($active == 'ClientsReport') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.management.reports.clients')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Basic">
                                        تقرير العملاء
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if (userCan(['Admin','view_sales_report']))
                            <li @if($active == 'SalesReport') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.management.reports.sales')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Basic">
                                        تقرير الإيجارات والمبيعات
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if (userCan(['Admin','reports_full_report_all','reports_full_report_branch']))
                            <li @if($active == 'full_monthly_report') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.management.reports.monthlyFullReport')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Basic">
                                        التقرير الشامل
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if (userCan(['Admin','view_deliver_products_report_branch','view_deliver_products_report_all']))
                            <li @if($active == 'deliver_products_report') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.management.reports.productsDelivery')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Basic">
                                        تقرير التسليمات للعملاء
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if (userCan(['Admin','safes_view_all','safes_view_branch_only']))
                            <li @if($active == 'full_safes') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.management.reports.safes')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Basic">
                                        إجمالي الخزائن
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if (userCan(['Admin','view_products_moves_report']))
                            <li @if($active == 'products_moves_report') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('admin.management.reports.products')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Basic">
                                        حركة الأصناف
                                    </span>
                                </a>
                            </li>
                        @endif
                        <?php /*
                        @if (userCan(['Admin','view_rent_report']))
                            <li @if($active == 'RentReport') class="active" @endif>
                                <a class="d-flex align-items-center" href="{{route('management.reports.rent')}}">
                                    <i data-feather="circle"></i>
                                    <span class="menu-item text-truncate" data-i18n="Basic">
                                        تقرير الإيجارات
                                    </span>
                                </a>
                            </li>
                        @endif
                        */ ?>
                    </ul>
                </li>
            @endif
            {{-- @if(userCan('services_view'))
                <li class="nav-item @if(isset($active) && $active == 'services') active @endif">
                    <a class="d-flex align-items-center" href="{{route('admin.services.index')}}">
                        <i data-feather='airplay'></i>
                        <span class="menu-title text-truncate" data-i18n="{{trans('common.services')}}">
                            {{trans('common.services')}}
                        </span>
                    </a>
                </li>
            @endif
            @if(userCan('contracts_view') || userCan('contracts_view_branch') || userCan('contracts_view_mine'))
                <li class="nav-item @if(isset($active) && $active == 'contracts') active @endif">
                    <a class="d-flex align-items-center" href="{{route('admin.contracts.index')}}">
                        <i data-feather='list'></i>
                        <span class="menu-title text-truncate" data-i18n="{{trans('common.contracts')}}">
                            {{trans('common.contracts')}}
                        </span>
                    </a>
                </li>
            @endif --}}
            {{-- <li class=" nav-item">
                <a class="d-flex align-items-center" href="#">
                    <i data-feather='layers'></i>
                    <span class="menu-title text-truncate" data-i18n="{{trans('common.reports')}}">
                        {{trans('common.reports')}}
                    </span>
                </a>
                <ul class="menu-content">
                    <li @if(isset($active) && $active == 'userFollowUpsReport') class="active" @endif>
                        <a class="d-flex align-items-center" href="{{route('admin.userFollowUpsReport')}}">
                            <i data-feather='circle'></i>
                            <span class="menu-item text-truncate" data-i18n="{{trans('common.userFollowUpsReport')}}">
                                {{trans('common.userFollowUpsReport')}}
                            </span>
                        </a>
                    </li>
                    <li @if(isset($active) && $active == 'teamFollowUpsReport') class="active" @endif>
                        <a class="d-flex align-items-center" href="{{route('admin.teamFollowUpsReport')}}">
                            <i data-feather='circle'></i>
                            <span class="menu-item text-truncate" data-i18n="{{trans('common.teamFollowUpsReport')}}">
                                {{trans('common.teamFollowUpsReport')}}
                            </span>
                        </a>
                    </li>
                    <li @if(isset($active) && $active == 'branchFollowUpsReport') class="active" @endif>
                        <a class="d-flex align-items-center" href="{{route('admin.branchFollowUpsReport')}}">
                            <i data-feather='circle'></i>
                            <span class="menu-item text-truncate" data-i18n="{{trans('common.branchFollowUpsReport')}}">
                                {{trans('common.branchFollowUpsReport')}}
                            </span>
                        </a>
                    </li>
                    <li @if(isset($active) && $active == 'employees_evaluations_report') class="active" @endif>
                        <a class="d-flex align-items-center" href="{{route('admin.employees.evaluations.report')}}">
                            <i data-feather='circle'></i>
                            <span class="menu-item text-truncate" data-i18n="{{trans('common.employees_evaluations_report')}}">
                                {{trans('common.employees_evaluations_report')}}
                            </span>
                        </a>
                    </li>
                    @if(userCan('reports_accounts_view'))
                        <li @if(isset($active) && $active == 'accountsReport') class="active" @endif>
                            <a class="d-flex align-items-center" href="{{route('admin.accountsReport')}}">
                                <i data-feather='circle'></i>
                                <span class="menu-item text-truncate" data-i18n="{{trans('common.accountsReport')}}">
                                    {{trans('common.accountsReport')}}
                                </span>
                            </a>
                        </li>
                    @endif
                </ul>
            </li> --}}
        </ul>
    </div>
</div>
<!-- END: Main Menu-->
