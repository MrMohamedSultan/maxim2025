<!-- form -->
<div class="row">
    <div class="divider">
        <div class="divider-text">إعدادات الصور</div>
    </div>
    <div class="col-md-3 text-center">
        <label class="form-label">اللوجو الرئيسي</label>
        {!! getSettingImageValue('logo') !!}
        <div class="file-loading">
            <input class="files" name="logo" type="file">
        </div>
    </div>
    <div class="col-md-3 text-center">
        <label class="form-label">لوجو المتصفح</label>
        {!! getSettingImageValue('fav') !!}
        <div class="file-loading">
            <input class="files" name="fav" type="file">
        </div>
    </div>
    <div class="col-md-3 text-center">
        <label class="form-label">لوجو الطباعة</label>
        {!! getSettingImageValue('logo_print') !!}
        <div class="file-loading">
            <input class="files" name="logo_print" type="file">
        </div>
    </div>
    <div class="divider">
        <div class="divider-text">{{trans('common.salesSettings')}}</div>
    </div>
    <div class="col-12 col-md-3">
        <label class="form-label" for="sales_agent_role_id">{{trans('common.sales_agent_role_id')}}</label>
        {{Form::select('sales_agent_role_id',getRolesList('ar','id'),getSettingValue('sales_agent_role_id'),['id'=>'sales_agent_role_id', 'class'=>'form-select'])}}
    </div>
</div>
<!--/ form -->
