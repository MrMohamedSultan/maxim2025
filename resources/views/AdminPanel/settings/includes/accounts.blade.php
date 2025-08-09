<!-- form -->
<div class="row">
    <div class="col-md-3 mb-1">
        <label class="form-label">الحساب الرئيسي لجاري الشركاء</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="parteners_main_acc_id">
                @if (getSettingValue('parteners_main_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('parteners_main_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('parteners_main_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>
    <div class="col-md-3 mb-1">
        <label class="form-label">الحساب الرئيسي لرأس المال</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="capital_main_acc_id">
                @if (getSettingValue('capital_main_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('capital_main_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('capital_main_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>
    <div class="col-md-3 mb-1">
        <label class="form-label">حساب المصروفات الرئيسي</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="expenses_main_acc_id">
                @if (getSettingValue('expenses_main_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('expenses_main_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('expenses_main_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>
    <div class="col-md-3 mb-1">
        <label class="form-label">حساب الرواتب الرئيسي</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="salaries_main_acc_id">
                @if (getSettingValue('salaries_main_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('salaries_main_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('salaries_main_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>
    <div class="col-12"><hr></div>
    <div class="col-md-3 mb-1">
        <label class="form-label">الحساب الرئيسي لنقدية</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="all_safes_acc_id">
                @if (getSettingValue('all_safes_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('all_safes_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('all_safes_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>
    <div class="col-md-3 mb-1">
        <label class="form-label">الحساب الرئيسي للخزينة النقدية</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="cash_safe_main_acc_id">
                @if (getSettingValue('cash_safe_main_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('cash_safe_main_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('cash_safe_main_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>
    <div class="col-md-3 mb-1">
        <label class="form-label">الحساب الرئيسي للحسابات البنكية</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="banks_main_acc_id">
                @if (getSettingValue('banks_main_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('banks_main_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('banks_main_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>
    <div class="col-md-3 mb-1">
        <label class="form-label">الحساب الرئيسي للمحافظ الإلكترونية</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="wallets_main_acc_id">
                @if (getSettingValue('wallets_main_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('wallets_main_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('wallets_main_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>
    <div class="col-12"></div>

    <div class="col-md-3 mb-1">
        <label class="form-label">الحساب الرئيسي للعملاء</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="clients_main_acc_id">
                @if (getSettingValue('clients_main_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('clients_main_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('clients_main_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>

    <div class="col-md-3 mb-1">
        <label class="form-label">الحساب الرئيسي عملاء البيع</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="sale_clients_acc_id">
                @if (getSettingValue('sale_clients_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('sale_clients_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('sale_clients_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>

    <div class="col-md-3 mb-1">
        <label class="form-label">الحساب الرئيسي لعملاء التأجير</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="rent_clients_acc_id">
                @if (getSettingValue('rent_clients_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('rent_clients_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('rent_clients_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>

    <div class="col-md-3 mb-1">
        <label class="form-label">الحساب الرئيسي لعملاء used</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="used_clients_acc_id">
                @if (getSettingValue('used_clients_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('used_clients_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('used_clients_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>
    <div class="col-12"></div>

    <div class="col-md-3 mb-1">
        <label class="form-label">الحساب الرئيسي للمخزون</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="products_main_acc_id">
                @if (getSettingValue('products_main_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('products_main_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('products_main_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>
    <div class="col-md-3 mb-1">
        <label class="form-label">الحساب الرئيسي لإهلاك الفساتين</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="rent_cost_main_acc_id">
                @if (getSettingValue('rent_cost_main_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('rent_cost_main_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('rent_cost_main_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>
    <div class="col-md-3 mb-1">
        <label class="form-label">الحساب الرئيسي لتكلفة البيع</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="sales_cost_main_acc_id">
                @if (getSettingValue('sales_cost_main_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('sales_cost_main_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('sales_cost_main_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>
    <div class="col-md-3 mb-1">
        <label class="form-label">الحساب الرئيسي لإيراد البيع</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="sales_revenue_main_acc_id">
                @if (getSettingValue('sales_revenue_main_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('sales_revenue_main_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('sales_revenue_main_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>
    <div class="col-md-3 mb-1">
        <label class="form-label">الحساب الرئيسي لإيراد التأجير</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="rent_revenue_main_acc_id">
                @if (getSettingValue('rent_revenue_main_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('rent_revenue_main_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('rent_revenue_main_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>
    <div class="col-md-3 mb-1">
        <label class="form-label">الحساب الرئيسي لمردودات البيع</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="sales_return_main_acc_id">
                @if (getSettingValue('sales_return_main_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('sales_return_main_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('sales_return_main_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>
    <div class="col-md-3 mb-1">
        <label class="form-label">الحساب الرئيسي لمردودات التأجير</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="rent_return_main_acc_id">
                @if (getSettingValue('rent_return_main_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('rent_return_main_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('rent_return_main_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>
    <div class="col-md-3 mb-1">
        <label class="form-label">حساب الخصم المسموح به</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="client_discount_main_acc_id">
                @if (getSettingValue('client_discount_main_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('client_discount_main_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('client_discount_main_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>
    <div class="col-md-3 mb-1">
        <label class="form-label">الحساب الرئيسي للموردين</label>
        <div class="mb-1">
            <select class="select2-data-ajax form-select" name="suppliers_main_acc_id">
                @if (getSettingValue('suppliers_main_acc_id') != '')
                    <?php $account = App\Models\AccountTree::find(getSettingValue('suppliers_main_acc_id')); ?>
                    @if ($account != '')
                        <option value="{{getSettingValue('suppliers_main_acc_id')}}" selected="selected">
                            {{$account->account_name}}
                        </option>
                    @endif
                @endif
            </select>
        </div>
    </div>
</div>
