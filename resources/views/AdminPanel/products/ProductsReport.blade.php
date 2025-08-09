@extends('AdminPanel.layouts.master')
@section('content')

            <section id="multiple-column-form">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">بحث عن طريق:</h4>
                            </div>
                            <div class="card-body">
                                <form method="GET" action="{{ route('ProductsShortage.report') }}" class="form">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="first-name-column"> إسم الصنف:</label>
                                                <input type="text" class="form-control" placeholder="إسم الصنف" name="title" value="{{ isset($_GET['title']) ? $_GET['title'] : ''}}"/>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="first-name-column"> كود الصنف:</label>
                                                <input type="text" class="form-control" placeholder="كود الصنف" name="code" value="{{ isset($_GET['code']) ? $_GET['code'] : ''}}"/>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="last-name-column"> اليوم:</label>
                                                <input type="date" id="date_picker" class="form-control" placeholder="اليوم" name="date" value="{{ isset($_GET['date']) ? $_GET['date'] : ''}}"/>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <button type="submit" class="form-control btn btn-primary mr-1">بحث</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Responsive tables start -->
            <div class="row" id="table-responsive">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">المنتجات وتاريخ الحجز والتسليم</h4>
                        </div>
                        <div class="card-body">
                            <p class="card-text">
                                يظهر لك الآن العجز وعدد القطع للتسليم والإسترداد خلال 30 يوماً مقبلين ويمكنك إختيار فترة أخرى أبعد من ذلك من خلال محرك البحث بالأعلى مع العلم انه لا يمكنك البحث عن تواريخ سابقة
                            </p>
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                    <tr class="text-center">
                                        <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                                        <th scope="col" class="text-nowrap">إسم الصنف</th>
                                        @foreach( $dates as $date )
                                        <th scope="col" class="text-nowrap">{{ $date }}</th>
                                        @endforeach
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $X = 1; ?>
                                    @foreach ($products as $product)
                                    <tr class="text-center">
                                        <td><?php echo $X; $X++; ?></td>
                                        <td scope="col" class="text-nowrap">
                                        {{$product->title}} - {{$product->code}} <br>
                                        <?php
                                            $available = $product->available;
                                            $paidUnderDeliver = App\Models\InvoiceProduct::where(['ProductID'=>$product->id ,'isDelivered'=>'no'])->count();
                                        ?>
                                        المتاح فى المخزن : {{$available}} <br>
                                        مباع تحت التسليم  : {{$paidUnderDeliver}}
                                        </td>
                                        @foreach( $dates as $date )
                                        <?php
                                            $data = getProductShortageReport($product->id , $date);
                                            $available += $data['BackProducts'];
                                            $available -= $data['DeliverdProducts'];
                                            $style = '';
                                            if ($available < 0) {
                                            $style = 'style="background-color:red;color:#fff;"';
                                            } elseif ($available == 0) {
                                            $style = 'style="background-color:orange;color:#fff;"';
                                            }

                                            if($data['BackProducts'] > 0){
                                            $BackProductsColor = 'success';
                                            }else{
                                            $BackProductsColor = 'secondary';
                                            }

                                            if($data['DeliverdProducts'] > 0){
                                            $DeliverdProductsColor = 'danger';
                                            }else{
                                            $DeliverdProductsColor = 'secondary';
                                            }

                                        ?>
                                        <td {!!$style!!}>
                                            <div class="text-center bg-gradient-{{$BackProductsColor}} rounded text-white d-flex align-items-center justify-content-center mr-1 ml-50 my-1 shadow">
                                            <span><i data-feather='arrow-right'></i> {{$data['BackProducts']}}</span>
                                            </div>
                                            <div class="text-center bg-gradient-{{$DeliverdProductsColor}} rounded text-white d-flex align-items-center justify-content-center mr-1 ml-50 my-1 shadow">
                                            <span><i data-feather='arrow-left'></i> {{$data['DeliverdProducts']}}</span>
                                            </div>

                                            متاح: {!! $available !!}
                                        </td>
                                        @endforeach
                                    </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            {{ $products->links() }}
                        </div>
                    </div>
                </div>
            </div>
            <!-- Responsive tables end -->



@stop



    @section('scripts')
      <script language="javascript">
        var today = new Date();
        var dd = String(today.getDate()).padStart(2, '0');
        var mm = String(today.getMonth() + 1).padStart(2, '0');
        var yyyy = today.getFullYear();

        today = yyyy + '-' + mm + '-' + dd;
        $('#date_picker').attr('min',today);
      </script>
    @stop



