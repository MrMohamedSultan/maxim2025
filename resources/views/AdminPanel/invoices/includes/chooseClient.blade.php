<div class="row">
    <div class="col-md-12">
        <div class="mb-1">
            <label class="form-label" for="ClientID"> أختر عميل:</label>
            {{Form::select('ClientID',[''=>'اختر العميل']+clientsList(),'',['class'=>'selectpicker form-control form-control-lg','data-live-search'=>'true'])}}
            @error('ClientID')
                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="divider divider-left mb-1">
            <div class="divider-text">
                في حالة العميل الجديد
            </div>
        </div>
        <div class="mb-1">
            <label class="form-label" for="clientName"> إسم العميل:</label>
            <input type="text" class="form-control" placeholder="إسم العميل" value="{{ old('clientName') }}"  name="clientName" id="clientName" />
            @error('clientName')
                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
            @enderror
        </div>
    </div>

    <div class="col-md-12">
        <div class="mb-1">
            <label class="form-label" for="clientPhone"> هاتف العميل:</label>
            <input type="text" class="form-control" placeholder="هاتف العميل" value="{{ old('clientPhone') }}"  name="clientPhone" id="clientPhone" />
            @error('clientPhone')
                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
            @enderror
        </div>
    </div>

    <div class="col-md-12">
        <div class="mb-1">
            <label class="form-label" for="AdditionalPhone"> هاتف إضافي:</label>
            <input type="text" class="form-control" placeholder="هاتف إضافي" value="{{ old('AdditionalPhone') }}"  name="AdditionalPhone" id="AdditionalPhone" />
            @error('AdditionalPhone')
                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
            @enderror
        </div>
    </div>

    <div class="col-md-12">
        <div class="mb-1">
            <label class="form-label" for="ClientAddress"> العنوان:</label>
            <input type="text" class="form-control" placeholder="العنوان" value="{{ old('ClientAddress') }}"  name="ClientAddress" id="ClientAddress" />
            @error('ClientAddress')
                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
            @enderror
        </div>
    </div>
    <div class="col-12">
        <label class="form-label" for="ClientRefferal">{{trans('common.refferal')}}</label>
        {{Form::select('ClientRefferal',clientSourceList(),'',['id'=>'ClientRefferal', 'class'=>'form-control'])}}
        @error('ClientRefferal')
            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
        @enderror
    </div>

    <div class="col-md-12">
        <div class="mb-1">
            <label class="form-label" for="ClientMackup"> ميك اب ارتيست:</label>
            <input type="text" class="form-control" placeholder="ميك اب ارتيست" value="{{ old('ClientMackup') }}"  name="ClientMackup" id="ClientMackup" />
            @error('ClientMackup')
                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
            @enderror
        </div>
    </div>

    <div class="col-md-12">
        <div class="mb-1">
            <label class="form-label" for="ClientPhotoGrapher"> فوتوغرافر:</label>
            <input type="text" class="form-control" placeholder="فوتوغرافر" value="{{ old('ClientPhotoGrapher') }}"  name="ClientPhotoGrapher" id="ClientPhotoGrapher" />
            @error('ClientPhotoGrapher')
                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
            @enderror
        </div>
    </div>

    <div class="col-md-12">
        <div class="mb-1">
            <label class="form-label" for="birth_date"> تاريخ ميلاد العروسة:</label>
            <input type="date" class="form-control" placeholder="تاريخ ميلاد العروسة" value="{{ old('birth_date') }}"  name="birth_date" id="birth_date" />
            @error('birth_date')
                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
            @enderror
        </div>
    </div>


    <div class="col-md-12">
        <div class="mb-1">
            <label class="form-label" for="wedding_date"> تاريخ الفرح:</label>
            <input type="date" class="form-control" placeholder="تاريخ الفرح" value="{{ old('wedding_date') }}"  name="wedding_date" id="wedding_date" />
            @error('wedding_date')
                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
            @enderror
        </div>
    </div>
    <div class="col-12">
        <label class="form-label" for="personality">شخصية العميل</label>
        {{Form::select('personality',clientPersonalityList(),'',['id'=>'personality', 'class'=>'form-control'])}}
        @error('personality')
            <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
        @enderror
    </div>
</div>
