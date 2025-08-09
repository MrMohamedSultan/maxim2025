@if(!userCan(['Admin']))
    <h5 class="mb-1">
        الموظف:
        <input type="hidden" name="EmployeeID[]" value="{{auth()->user()->id}}">
        {{auth()->user()->name}}
    </h5>
@else
    <div class="row mb-1 employeesContainer">
        <div class="col-3">
            {{Form::select('EmployeeID[]',
                                getAvailableEmployeesList(),
                                auth()->user()->id,
                                ['class'=>'selectpicker form-control form-control-sm','data-live-search'=>'true','required'])}}
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="mb-1">
                <span class="add_new_employee btn btn-success btn-sm">موظف أخر</span>
            </div>
        </div>
    </div>
@endif

@section('scripts')

<script type="text/template" id="RepeatAddEmployeeTPL">
    <div class="More col-3">
        {{Form::select('EmployeeID[]',
                            getAvailableEmployeesList(),
                            auth()->user()->id,
                            ['class'=>'selectpicker form-control form-control-sm','data-live-search'=>'true','required'])}}
        <span class="delete btn btn-danger btn-sm" class="form-control">
            ×
        </span>
    </div>
</script>

<script type="text/javascript">
    $(document).ready(function () {
        var max_fields = 50;
        var wrapper = $(".employeesContainer");
        var add_employee_button = $(".add_new_employee");
        var RepeatOpponentTPL = $("#RepeatAddEmployeeTPL").html();

        var x = 1;
        $(add_employee_button).click(function (e) {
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
@stop
