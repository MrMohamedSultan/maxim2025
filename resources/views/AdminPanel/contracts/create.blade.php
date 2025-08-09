
<div class="modal fade text-md-start" id="createContract" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-edit-user">
        <div class="modal-content">
            <div class="modal-header bg-transparent">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-5 px-sm-5 pt-50">
                <div class="text-center mb-2">
                    <h1 class="mb-1">{{trans('common.CreateNewContract')}}</h1>
                </div>
                {{Form::open(['url'=>route('admin.contracts.store'), 'id'=>'createContractForm', 'class'=>'row gy-1 pt-75','files'=>'true'])}}
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="name">اسم المشروع</label>
                        {{Form::text('name','',['id'=>'name', 'class'=>'form-control','required'])}}
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="contractDate">تاريخ التوقيع</label>
                        {{Form::date('contractDate',date('Y-m-d'),['id'=>'contractDate', 'class'=>'form-control','required'])}}
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="ClientID">العميل</label>
                        {{Form::select('ClientID',[''=>'اختر العميل'] + clientsList(),isset($clientData) ? $clientData->id : '',['id'=>'ClientID', 'class'=>'form-control selectpicker','data-live-search'=>'true','required'])}}
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="AgentID">موظف المبيعات</label>
                        {{Form::select('AgentID',agentsList(),'None',['id'=>'AgentID', 'class'=>'form-control selectpicker','data-live-search'=>'true'])}}
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="contractWorkDays">أيام العمل</label>
                        {{Form::number('contractWorkDays','',['id'=>'contractWorkDays', 'class'=>'form-control','required'])}}
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="contractEndDate">ميعاد التسليم</label>
                        {{Form::date('contractEndDate','',['id'=>'contractEndDate', 'class'=>'form-control','required'])}}
                    </div>
                    
                    <div class="row pt-1">
                        <div class="col-12">
                            <div class="divider">
                                <div class="divider-text">خدمات التعاقد</div>
                            </div>
                        </div>
                        <div class="repeatableContractServicess col-sm-12">
                            <div class="row mb-1">
                                <div class="col-12 col-sm-3">
                                    <label class="form-label" for="service_id">الخدمة</label>
                                    {{Form::select('service_id[]',servicesList(),'',['id'=>'service_id','class'=>'form-select','required'])}}
                                </div>

                                <div class="col-12 col-md-3">
                                    <label class="form-label" for="service_price">السعر</label>
                                    {{Form::number('service_price[]','',['id'=>'service_price', 'onkeyup'=>'calculateTotal()', 'class'=>'form-control','required'])}}
                                </div>
                                <div class="col-12 col-md-3">
                                    <label class="form-label" for="service_renewal">دورة الدفع</label>
                                    {{Form::select('service_renewal[]',serviceRenewalsList(),'',['id'=>'service_renewal', 'class'=>'form-control','required'])}}
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mt-2">
                            <span class="add_ContractServices btn btn-sm btn-info">خدمة إضافية</span>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="divider">
                                <div class="divider-text">الدفعات المالية</div>
                            </div>
                        </div>
                        
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="Total">إجمالي التعاقد</label>
                            {{Form::number('Total','',['id'=>'Total', 'class'=>'form-control','required'])}}
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="paid">المدفوع</label>
                            {{Form::number('paid','0',['id'=>'paid', 'class'=>'form-control'])}}
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="SafeID">الخزينة</label>
                            {{Form::select('SafeID',safesList(),'',['id'=>'SafeID', 'class'=>'form-control'])}}
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="Notes">تفاصيل</label>
                        {{Form::textarea('Notes','',['id'=>'Notes', 'class'=>'form-control editor_ar'])}}
                    </div>
                    <div class="divider">
                        <div class="divider-text">{{trans('common.files')}}</div>
                    </div>

                    <div class="row d-flex justify-content-center">
                        <div class="col-md-12 text-center">
                            <label class="form-label" for="Attachments">{{trans('common.attachment')}}</label>
                            <div class="file-loading"> 
                                <input class="files" name="Files[]" type="file" id="Attachments" multiple>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 text-center mt-2 pt-50">
                        <button type="submit" class="btn btn-primary me-1">{{trans('common.Save changes')}}</button>
                        <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal" aria-label="Close">
                            {{trans('common.Cancel')}}
                        </button>
                    </div>
                {{Form::close()}}
            </div>
        </div>
    </div>
</div>


@section('scripts')
    <script type="text/template" id="RepeatContractServicesTPL">
        <div class="More row mb-1">
            <div class="col-12 col-sm-3">
                <label class="form-label" for="service_id">الخدمة</label>
                {{Form::select('service_id[]',servicesList(),'',['id'=>'service_id','class'=>'form-select','required'])}}
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label" for="service_price">السعر</label>
                {{Form::number('service_price[]','',['id'=>'service_price', 'onkeyup'=>'calculateTotal()', 'class'=>'form-control','required'])}}
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label" for="service_renewal">دورة الدفع</label>
                {{Form::select('service_renewal[]',serviceRenewalsList(),'',['id'=>'service_renewal', 'class'=>'form-control','required'])}}
            </div>
            <div class="col-1 col-md-2 mt-2">
                <span class="delete btn btn-icon btn-danger btn-block">
                    {{trans('common.delete')}}
                </span>
            </div>
        </div>
    </script>
    <script type="text/javascript">
        $(document).ready(function() {

            var max_fields              = 50;
            var ContractServices_wrapper   = $(".repeatableContractServicess");
            var add_ContractServices       = $(".add_ContractServices");
            var RepeatContractServicesTPL  = $("#RepeatContractServicesTPL").html();


            var x = 1;
            $(add_ContractServices).click(function(e){
                e.preventDefault();
                if(x < max_fields){
                    x++;
                    $(ContractServices_wrapper).append(RepeatContractServicesTPL); //add input box
                }else{
                    alert('You Reached the limits')
                }
            });

            $(ContractServices_wrapper).on("click",".delete", function(e){
                e.preventDefault(); $(this).closest('.More').remove(); x--;
            });


        });

        function calculateTotal() {
            var arr = document.getElementsByName('service_price[]');
            var tot=0;
            for(var i=0;i<arr.length;i++){
                if(parseInt(arr[i].value))
                    tot += parseInt(arr[i].value);
            }
            if (tot > 0) {
                document.getElementById('Total').value = tot;
            } else {
                document.getElementById('Total').value = 0;
            }
        }
    </script>
@stop
