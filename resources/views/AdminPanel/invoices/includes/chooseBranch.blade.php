<div class="col-md-3">
    <h5>
        الفرع:
        @if(!userCan(['Admin']))
            <input type="hidden" name="branch_id" id="branch_id" value="{{auth()->user()->branch_id}}">
            {{auth()->user()->branch->name ?? '-'}}
        @else
            {!! Form::select('branch_id', branchesList(),'', ['class'=>'selectpicker form-control form-control-sm','id'=>'branch_id']) !!}
        @endif
    </h5>
</div>
