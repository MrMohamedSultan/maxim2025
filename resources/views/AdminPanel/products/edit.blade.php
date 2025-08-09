@extends('AdminPanel.layouts.master')
@section('content')
    <div class="card">
        <div class="card-body">
            {{Form::open(['url'=>route('admin.products.update' , $product->id),'class'=>'form-validate','files'=>'true'])}}
                @method('PUT')
                @csrf
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-1">
                            <label class="form-label" for="title">إسم الصنف:</label>
                            <input type="text" class="form-control" placeholder="إسم الصنف" value="{{ $product->title }}"  name="title" id="title" />
                            @error('title')
                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-1">
                            <label class="form-label" for="code">كود الصنف:</label>
                            <input type="text" class="form-control" placeholder="كود الصنف" value="{{ $product->code }}"  name="code" id="code" />
                            @error('code')
                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                            @enderror
                        </div>
                    </div>

                    <div class="clearfix"></div>

                    <div class="col-md-3">
                        <div class="mb-1">
                            <label class="form-label" for="rental"> القسم:</label>
                            <?php
                                $categories = App\Models\Category::orderBy('id','asc')->get();
                            ?>
                            <select class="select2 form-control form-control-lg" data-live-search="true" id="role" name="category">
                                <option value="" selected>حدد القسم</option>
                                @foreach ($categories as $category)
                                    <option {{ $category->id == $product->category_id ? "selected" : "" }} value="{{$category->id}}">{{$category->name}}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="mb-1">
                            <label class="form-label" for="WholeSale">سعر الشراء:</label>
                            <input type="text" class="form-control" placeholder="سعر الشراء" value="{{ $product->WholeSale }}"  name="WholeSale" id="WholeSale" />
                            @error('WholeSale')
                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="mb-1">
                            <label class="form-label" for="price">سعر البيع:</label>
                            <input type="text" class="form-control" placeholder="سعر البيع" value="{{ $product->price }}"  name="price" id="price" />
                            @error('price')
                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="mb-1">
                            <label class="form-label" for="offer">سعر البيع بعد الخصم:</label>
                            <input type="text" class="form-control" placeholder="سعر البيع" value="{{ $product->offer }}"  name="offer" id="offer" />
                            @error('offer')
                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="mb-1">
                            <label class="form-label" for="rental">سعر التأجير:</label>
                            <input type="text" class="form-control" placeholder="سعر التأجير" value="{{ $product->rental }}"  name="rental" id="rental" />
                            @error('rental')
                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="mb-1">
                            <label class="form-label" for="type">نوع الصنف:</label>
                            {!! Form::select('type', [
                                'store' => 'مادة مستودعية',
                                'service' => 'مادة خدمية'
                            ], $product->type, ['class'=>'selectpicker form-control']) !!}
                            @error('type')
                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="mb-1">
                            <label class="form-label" for="rental1_price">سعر أول لبسه:</label>
                            <input type="number" class="form-control" value="{{ $product->rental1_price }}"  name="rental1_price" id="rental1_price" />
                            @error('rental1_price')
                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-1">
                            <label class="form-label" for="rental2_price">سعر تاني لبسه:</label>
                            <input type="number" class="form-control" value="{{ $product->rental2_price }}"  name="rental2_price" id="rental2_price" />
                            @error('rental2_price')
                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-1">
                            <label class="form-label" for="max_discount">الخصم المسموح به:</label>
                            <input type="number" class="form-control" value="{{ $product->max_discount }}"  name="max_discount" id="max_discount" />
                            @error('max_discount')
                                <strong class="alert alert-danger" role="alert">{{ $message }}</strong>
                            @enderror
                        </div>
                    </div>


                    <div class="divider">
                        <div class="divider-text">{{trans('common.files')}}</div>
                    </div>

                    <div class="row d-flex justify-content-center">
                        <div class="col-md-12 text-center">
                            <label class="form-label" for="Attachments">{{trans('common.attachment')}}</label>
                            @if($product->Attachments != '')
                                <div class="row mb-2">
                                    {!!$product->attachmentsHtml()!!}
                                </div>
                            @endif
                            <div class="file-loading">
                                <input class="files" name="Attachments[]" type="file" multiple>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 d-flex flex-sm-row flex-column mt-2">
                        <button type="submit" class="btn btn-primary mb-1 mb-sm-0 me-0 me-sm-1">حفظ</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
