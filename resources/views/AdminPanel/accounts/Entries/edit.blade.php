@extends('AdminPanel.layouts.master')
@section('content')
    <?php $accountsTreeList = getAccountsTreeOptionsList(); ?>
    <div class="card">
        <div class="card-body">

            <form class="kt-form p-3 " method="POST" action="{{route('entries.update',['entry'=>$operation->id])}}" enctype="multipart/form-data">
                <div class="row">
                    @method('PUT')
                    @csrf

                    <div class="col-md-6">
                        <div class="divider divider-center mb-1">
                            <div class="divider-text">
                                الجانب المدين
                            </div>
                        </div>
                        <div class="repeatableDebit col-sm-12" style="margin-bottom:0px;">
                            @foreach($operation->debits()->get() as $debitRecord)
                                <div class="More row clearfix m-b-0">
                                    <div class="col-md-9">
                                        <div class="mb-1">
                                            <label class="form-label" for="name">اختر الحساب المدين:</label>
                                            {{Form::select('DebitAcc[]',$accountsTreeList,$debitRecord['account_tree_id'],['class'=>'selectpicker form-control form-control-sm','data-live-search'=>'true'])}}
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-1">
                                            <label class="form-label" for="name">القيمة:</label>
                                            {{Form::number('DebitAmount[]',$debitRecord['debit'],['placeholder'=>'أرقام فقط','class'=>'form-control form-control-sm debit','onkeyup'=>'updateEntryTotal("debit")'])}}
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-1">
                                            <label class="form-label" for="name">بيان:</label>
                                            {{Form::textarea('DebitNotes[]',$debitRecord['notes'],['class'=>'form-control form-control-sm','rows'=>'2'])}}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <span class="add_new_debit_acc btn btn-success btn-sm">مدين آخر</span>
                        <div class="row">
                            <div class="col-12 text-center">
                                <div class="divider divider-center mb-1">
                                    <div class="divider-text">
                                        إجمالى مدين
                                    </div>
                                </div>
                                <span id="totalDebit"></span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="divider divider-center mb-1">
                            <div class="divider-text">
                                الجانب الدائن
                            </div>
                        </div>
                        <div class="repeatableCredit col-sm-12" style="margin-bottom:0px;">
                            @foreach($operation->credits()->get() as $creditRecord)
                                <div class="More row clearfix m-b-0">
                                    <div class="col-md-9">
                                        <div class="mb-1">
                                            <label class="form-label" for="name">اختر الحساب المدين:</label>
                                            {{Form::select('CreditAcc[]',$accountsTreeList,$creditRecord['account_tree_id'],['class'=>'selectpicker form-control form-control-sm','data-live-search'=>'true'])}}
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-1">
                                            <label class="form-label" for="name">القيمة:</label>
                                            {{Form::number('CreditAmount[]',$creditRecord['credit'],['placeholder'=>'أرقام فقط','class'=>'form-control form-control-sm credit','onkeyup'=>'updateEntryTotal("credit")'])}}
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-1">
                                            <label class="form-label" for="name">بيان:</label>
                                            {{Form::textarea('CreditNotes[]',$creditRecord['notes'],['class'=>'form-control form-control-sm','rows'=>'2'])}}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <span class="add_new_credit_acc btn btn-success btn-sm">دائن آخر</span>
                        <div class="row">
                            <div class="col-12 text-center">
                                <div class="divider divider-center mb-1">
                                    <div class="divider-text">
                                        إجمالى دائن
                                    </div>
                                </div>
                                <span id="totalCredit"></span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group col-3" style="margin-top:15px;">
                        <label for="date">التاريخ:</label>
                        {{Form::date('date',$operation->date,['class'=>'form-control'])}}
                        @error('date')
                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                        @enderror
                        <div class="clearfix"></div>
                    </div>
                    <div class="form-group col-3" style="margin-top:15px;">
                        <label for="settlement">نوع القيد:</label>
                        {{Form::select('settlement',[
                                                    '0' => 'قيد عادي',
                                                    '1' => 'قيد تسوية'
                                                    ],$operation->settlement,['class'=>'form-control'])}}
                    </div>
                    <div class="form-group col-12" style="margin-top:15px;">
                        <label for="comment">بيان عام للعملية:</label>
                        {{Form::text('comment',$operation->comment,['class'=>'form-control'])}}
                        @error('comment')
                            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                        @enderror
                        <div class="clearfix"></div>
                    </div>

                    <div class="form-group col-12">
                        <div class="input-group">
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary btn-sm finalButton">حفظ</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
@stop

@section('script')
    <!--begin::Page Scripts(used by this page) -->
    <script type="text/template" id="RepeatDebitTPL">
        <div class="More row">
            <div class="col-md-7">
                <div class="mb-1">
                    <label class="form-label" for="name">أختر:</label>
                    {{Form::select('DebitAcc[]',$accountsTreeList,'',['class'=>'selectpicker form-control form-control-sm','data-live-search'=>'true'])}}
                </div>
            </div>

            <div class="col-md-3">
                <div class="mb-1">
                    <label class="form-label" for="name">القيمة:</label>
                    <input type="number" class="form-control form-control-sm debit" onkeyup="updateEntryTotal('debit')" name="DebitAmount[]" id="basicInput" placeholder="أرقام فقط" />
                </div>
            </div>

            <div class="col-md-2">
                <div class="mt-2">
                    <span class="delete btn btn-danger btn-sm" class="form-control">
                        حذف
                    </span>
                </div>
            </div>
            <div class="col-md-12">
                <div class="mb-1">
                    <label class="form-label" for="name">بيان:</label>
                    {{Form::textarea('DebitNotes[]','',['class'=>'form-control form-control-sm','rows'=>'2'])}}
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </script>


    <script type="text/javascript">
        $(document).ready(function () {
            updateEntryTotal("debit");
            updateEntryTotal("credit")

            var max_fields = 50;
            var wrapper = $(".repeatableDebit");
            var add_debit_button = $(".add_new_debit_acc");
            var RepeatOpponentTPL = $("#RepeatDebitTPL").html();

            var x = 1;
            $(add_debit_button).click(function (e) {
                e.preventDefault();
                if (x < max_fields) {
                    x++;
                    $(wrapper).append(RepeatOpponentTPL); //add input box
                    $('.selectpicker').selectpicker('refresh');
                } else {
                    alert('You Reached the limits')
                }
            });

            $(wrapper).on("click", ".delete", function (e) {
                e.preventDefault();
                $(this).closest('.More').remove();
                x--;
            })

        });
    </script>


    <script type="text/template" id="RepeatCreditTPL">
        <div class="More row">
            <div class="col-md-7">
                <div class="mb-1">
                    <label class="form-label" for="name">أختر:</label>
                    {{Form::select('CreditAcc[]',$accountsTreeList,'',['class'=>'selectpicker form-control form-control-sm','data-live-search'=>'true'])}}
                </div>
            </div>

            <div class="col-md-3">
                <div class="mb-1">
                    <label class="form-label" for="name">القيمة:</label>
                    <input type="number" class="form-control form-control-sm credit" onkeyup="updateEntryTotal('credit')" name="CreditAmount[]" id="basicInput" placeholder="أرقام فقط" />
                </div>
            </div>

            <div class="col-md-2">
                <div class="mt-2">
                    <span class="delete btn btn-danger btn-sm" class="form-control">
                        حذف
                    </span>
                </div>
            </div>
            <div class="col-md-12">
                <div class="mb-1">
                    <label class="form-label" for="name">بيان:</label>
                    {{Form::textarea('CreditNotes[]','',['class'=>'form-control form-control-sm','rows'=>'2'])}}
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </script>


    <script type="text/javascript">
        $(document).ready(function () {
            var max_fields = 50;
            var wrapper = $(".repeatableCredit");
            var add_credit_button = $(".add_new_credit_acc");
            var RepeatOpponentTPL = $("#RepeatCreditTPL").html();

            var x = 1;
            $(add_credit_button).click(function (e) {
                e.preventDefault();
                if (x < max_fields) {
                    x++;
                    $(wrapper).append(RepeatOpponentTPL); //add input box
                    $('.selectpicker').selectpicker('refresh');
                } else {
                    alert('You Reached the limits')
                }
            });

            $(wrapper).on("click", ".delete", function (e) {
                e.preventDefault();
                $(this).closest('.More').remove();
                x--;
            })

        });

        function updateEntryTotal(type) {
            var totalSum = 0;
            $('.'+type).each(function(){
                if (this.value != '') {
                    totalSum += parseFloat(this.value);  // Or this.innerHTML, this.innerText
                }
            });
            if (type == 'credit') {
                document.getElementById("totalCredit").innerHTML = (totalSum).toFixed(2);
            } else {
                document.getElementById("totalDebit").innerHTML = (totalSum).toFixed(2);
            }

            if (document.getElementById("totalCredit").innerHTML === document.getElementById("totalDebit").innerHTML
                && document.getElementById("totalCredit").innerHTML > 0) {
                $(".finalButton").prop('disabled', false);
            } else {
                $(".finalButton").prop('disabled', true);
            }
        }
    </script>

@stop
