<div class="modal fade text-md-start" id="alternative{{$user->id}}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-edit-user">
        <div class="modal-content">
            <div class="modal-header bg-transparent">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-5 px-sm-5 pt-50">
                <div class="text-center mb-2">
                    <h1 class="mb-1">{{trans('common.alternative')}}</h1>
                    <p>{{$user->name}}</p>
                </div>
                {{Form::open(['url'=>route('admin.AddAlternative',$user->id), 'id'=>'AddPermissionForm', 'class'=>'row
                gy-1 pt-75'])}}
                <div class="col-12 col-md-3">
                    <label class="form-label" for="day">{{trans('common.date')}}</label>
                    {{Form::date('day','',['id'=>'day', 'class'=>'form-control',])}}
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label" for="price">{{trans('common.price')}}</label>
                    {{Form::number('price','',['id'=>'price', 'class'=>'form-control','required'])}}
                </div>
                
                <div class="col-12 col-md-3">
                    <label class="form-label" for="isPaid">{{trans('common.isPaid')}}</label>
                    <div class="form-check form-check-success form-switch">
                        {{Form::checkbox('isPaid','1',false,['id'=>'isPaid', 'class'=>'form-check-input'])}}
                        <label class="form-check-label" for="isPaid"></label>
                    </div>
                </div>


                <div class="col-12 col-md-12">
                    <label class="form-label" for="reason">{{trans('common.Reason')}}</label>
                    {{Form::textarea('reason','',['id'=>'reason', 'class'=>'form-control','rows'=>'3'])}}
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