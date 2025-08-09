
@extends('AdminPanel.layouts.master')
@section('content')


<!-- Bordered table start -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{$title}}</h4>
                </div>
                <div class="card-body">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                                <th scope="col" class="text-nowrap">التاريخ</th>
                                <th scope="col" class="text-nowrap">رقم الفاتورة</th>
                                <th scope="col" class="text-nowrap">المنتجات</th>
                                <th scope="col" class="text-nowrap">أدوات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $X = 1;?>
                            @foreach ($otherPurchases as $purchase)
                            <tr>
                                <td class="text-nowrap"><?php echo $X; $X++; ?></td>
                                <td class="text-nowrap">
                                    <b>{{$purchase->recieve_date}}</b>
                                </td>
                                <td class="text-nowrap">{{$purchase->id}}</td>
                                <td class="text-nowrap">
                                    @foreach ($purchase->otherPurchaseProducts as $Product)
                                        {{ $Product->productName }} <br>
                                    @endforeach
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow waves-effect waves-float waves-light" data-bs-toggle="dropdown" aria-expanded="false">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                                        </button>
                                        <div class="dropdown-menu" style="">
                                            @if (userCan(['Admin','view_other_purchase_details']))
                                                <a class="dropdown-item" href="{{route('admin.otherPurchases.show', $purchase->id)}}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-activity"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                                    <span>عرض تفاصيل الفاتورة</span>
                                                </a>
                                            @endif
                                            {{-- @if (userCan('Admin','edit_user'))
                                                <a class="dropdown-item" href="{{route('purchases.edit', $purchase->id)}}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 me-50"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path></svg>
                                                    <span>تعديل</span>
                                                </a>
                                            @endif --}}
                                            @if (userCan(['Admin','delete_other_purchase']))
                                                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#exampleModal{{$purchase->id}}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash me-50"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                                    <span>حذف</span>
                                                </a>
                                            @endif
                                        </div>
                                        <!-- Modal -->
                                        <div class="modal fade" id="exampleModal{{$purchase->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">تأكيد الحذف</h5>
                                                </div>
                                                <div class="modal-body">
                                                    هل أنت متأكد من حذف الفاتورة
                                                </div>
                                                <div class="modal-footer">
                                                    <form action="{{route('admin.otherPurchases.destroy', $purchase->id)}}" method="post">
                                                        @method('DELETE')
                                                        @csrf
                                                        <button type="submit" class="btn btn-primary">تأكيد الحذف</button>
                                                    </form>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $otherPurchases->links() }}
                </div>
            </div>
        </div>
    </div>
@stop


@section('page_buttons')
    @if (userCan(['Admin','add_other_purchase']))
        <a href="{{route('admin.otherPurchases.create')}}" class="btn btn-sm btn-primary pull-left mr-1"> إضافة فاتورة مشتريات أخرى </a>
    @endif
@stop
