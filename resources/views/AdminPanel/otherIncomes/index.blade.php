@extends('Layouts.master')

@section('title')
    لوحة التحكم | إيرادات أخرى
@endsection

@section('content')
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <!-- BreadCrumb -->
            <div class="content-header row">
                @include('Layouts.breadcrumb')

                @if (userCan(['Admin','add_other_income']))
                    <div class="content-header-right col-md-6 mb-2">
                        <a href="{{route('otherIncomes.create')}}" class="btn btn-sm btn-primary pull-left mr-1">إضافة فاتورة إيرادات أخرى</a>
                    </div>
                @endif
            </div>

            <div class="content-body">
                <div class="row"  >
                    <div class="col-12">
                        <div class="card">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                                        <th scope="col" class="text-nowrap">التاريخ</th>
                                        <th scope="col" class="text-nowrap">رقم الفاتورة</th>
                                        <!-- <th scope="col" class="text-nowrap"> العميل</th> -->
                                        <th scope="col" class="text-nowrap">الموظف</th>
                                        @if (userCan(['Admin', 'view_invoice_details' ,'edit_invoice', 'delete_invoice']))
                                            <th scope="col" class="text-nowrap">أدوات</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $X = 1; ?>
                                    @foreach ($otherIncomes as $otherIncome)
                                    <tr>
                                        <td class="text-nowrap"><?php echo $X; $X++; ?></td>
                                        <td class="text-nowrap">{{$otherIncome->InvoiceDate}}</td>
                                        <td class="text-nowrap">{{$otherIncome->id}}</td>
                                        {{-- <td class="text-nowrap">
                                            <?php
                                                // $client = App\Client::where('id', $otherIncome->ClientID)->first();
                                            ?>
                                            @if($client)
                                                {{$client->name}}
                                            @else
                                            <span class="text-danger">تم حذف العميل</span>
                                            @endif

                                        </td> --}}
                                        <td class="text-nowrap">
                                            <?php
                                                $emoloyee = App\Models\User::where('id', $otherIncome->EmployeeID)->first();
                                            ?>
                                            {{$emoloyee->name}}
                                        </td>
                                        @if (userCan(['Admin', 'view_invoice_details' ,'edit_invoice', 'delete_invoice']))
                                            <td>
                                                <div class="dropdown">
                                                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow waves-effect waves-float waves-light" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                                                    </button>
                                                    <div class="dropdown-menu" style="">
                                                        @if (userCan(['Admin', 'view_other_income_details']))
                                                            <a class="dropdown-item" href="{{route('otherIncomes.show', $otherIncome->id)}}">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-activity"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                                                <span>عرض تفاصيل الفاتورة</span>
                                                            </a>
                                                        @endif
                                                        @if (userCan(['Admin','edit_other_income']))
                                                            <a class="dropdown-item" href="{{route('otherIncomes.edit', $otherIncome->id)}}">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 me-50"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path></svg>
                                                                <span>تعديل</span>
                                                            </a>
                                                        @endif
                                                        @if (userCan(['Admin','delete_other_income']))
                                                            <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#exampleModal{{$otherIncome->id}}">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash me-50"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                                                <span>حذف</span>
                                                            </a>
                                                        @endif
                                                    </div>
                                                    <!-- Modal -->
                                                    <div class="modal fade" id="exampleModal{{$otherIncome->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">تأكيد الحذف</h5>
                                                            </div>
                                                            <div class="modal-body">
                                                                هل أنت متأكد من حذف الفاتورة
                                                            </div>
                                                            <div class="modal-footer">
                                                                <form action="{{route('otherIncomes.destroy', $otherIncome->id)}}" method="post">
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
                                        @endif
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {{ $otherIncomes->links() }}
            </div>
        </div>
    </div>
@endsection


