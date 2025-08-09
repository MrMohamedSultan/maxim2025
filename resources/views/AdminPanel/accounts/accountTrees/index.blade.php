@extends('AdminPanel.layouts.master')
@section('content')
                <div class="row"  >
                    <div class="col-12">
                        <div class="card">
                            <div >
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="text-nowrap" style="width:30px;">#</th>
                                            <th scope="col" class="text-nowrap">إسم الحساب</th>
                                            <th scope="col" class="text-nowrap text-center">الكود</th>
                                            <th scope="col" class="text-nowrap text-center">أدوات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $X = 1; ?>
                                        @foreach ($accounts as $account)
                                            <tr class="row_{{$account['id']}}">
                                                <td class="text-nowrap"><?php echo $X; $X++; ?></td>
                                                <td class="text-nowrap">{{ $account->account_name }}</td>
                                                <td class="text-nowrap text-center">{{ $account->account_code }}</td>
                                                <td class="text-nowrap text-center">
                                                    <button type="button" class="btn btn-sm btn-warning mr-1" id="sub_{{$account->id}}" onclick="loadSubAccounts('{{ $account->id }}')">
                                                        الحسابات الفرعية
                                                    </button>
                                                    <a class="btn btn-sm btn-primary mr-1" href="{{ route('accountTrees.show', $account->id) }}">
                                                        عرض الاستاذ المساعد
                                                    </a>
                                                    <a class="btn btn-sm btn-info mr-1" href="{{ route('accountTrees.edit', $account->id) }}">
                                                        تعديل
                                                    </a>
                                                    <?php $delete = route('accountTrees.delete',['id'=>$account->id]); ?>
                                                    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{$delete}}','{{$account->id}}')">
                                                        حذف
                                                    </button>

                                                    {{-- <a class="btn btn-sm btn-danger mr-1" data-bs-toggle="modal" data-bs-target="#exampleModal1">
                                                        حذف
                                                    </a>

                                                    <div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel1" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel1">تأكيد الحذف</h5>
                                                            </div>
                                                            <div class="modal-body">
                                                                هل أنت متأكد من هذا الحساب
                                                            </div>
                                                            <div class="modal-footer">
                                                                <form action="{{ route('accountTrees.destroy', $account->id) }}" method="post">
                                                                    @method('DELETE')
                                                                    @csrf
                                                                    <button type="submit" class="btn btn-primary">تأكيد الحذف</button>
                                                                </form>
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                                                            </div>
                                                            </div>
                                                        </div>
                                                    </div> --}}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>


{{-- <div class="row">
    <!-- Ajax Tree -->
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Ajax</h4>
            </div>
            <div class="card-body">
                <div id="jstree-ajax"></div>
            </div>
        </div>
    </div>
    <!--/ Ajax Tree -->
</div> --}}

@stop

@section('page_buttons')
    <a href="{{ route('accountTrees.create') }}" class="btn btn-sm btn-primary pull-left mr-1"> إضافة حساب جديد لشجرة الحسابات </a>

    <a class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#searchClientMoves">
        <i class="ficon" data-feather="search"></i>
        البحث
    </a>
    <div class="modal fade" id="searchClientMoves" tabindex="-1" aria-labelledby="searchClientMovesLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="searchLabel">مرشحات البحث</h5>
                </div>
                {{Form::open(['method'=>'POST','url'=>route('accountTrees.search')])}}
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 text-start">
                                <div class="mb-1">
                                    <label class="form-label" for="account_id">الرقم التعريفي للحساب:</label>
                                    {{Form::text('account_id','',['class'=>'form-control form-control-md'])}}
                                </div>
                            </div>
                            <div class="col-md-6 text-start">
                                <div class="mb-1">
                                    <label class="form-label" for="account_name">اسم الحساب:</label>
                                    {{Form::text('account_name','',['class'=>'form-control form-control-md'])}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">بحث</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                    </div>
                {{Form::close()}}
            </div>
        </div>
    </div>
@stop

@section('scripts')
<script>
    // var ajaxTree = $('#jstree-ajax');
    // if (ajaxTree.length) {
    //     var assetPath = '{{asset("AdminAssets/app-assets/")}}';
    //     ajaxTree.jstree({
    //     core: {
    //         data: {
    //         url: assetPath + '/data/jstree-data.json',
    //         dataType: 'json',
    //         data: function (node) {
    //             return {
    //                 id: node.id
    //             };
    //         }
    //         }
    //     },
    //     plugins: ['types', 'state'],
    //     types: {
    //             default: {
    //                 icon: 'far fa-folder'
    //             },
    //             html: {
    //                 icon: 'fab fa-html5 text-danger'
    //             },
    //             css: {
    //                 icon: 'fab fa-css3-alt text-info'
    //             },
    //             img: {
    //                 icon: 'far fa-file-image text-success'
    //             },
    //             js: {
    //                 icon: 'fab fa-node-js text-warning'
    //             }
    //         }
    //     });
    // }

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

        if (document.getElementById("totalCredit").innerHTML === document.getElementById("totalDebit").innerHTML) {
            $(".finalButton").prop('disabled', false);
        } else {
            $(".finalButton").prop('disabled', true);
        }
    }
    function loadSubAccounts(main_id) {
        var classList = document.getElementById("sub_"+main_id).classList;
        if ($( "#sub_"+main_id ).hasClass( "opened" ) === false) {
            $.ajax({    //create an ajax request to display.php
                type: "GET",
                url: "<?php echo url('/AdminPanel/accountTrees/"+main_id+"/subs'); ?>",
                dataType: "html",   //expect html to be returned
                success: function(data){
                    console.log(data);
                    $('table tbody tr.row_'+main_id).after(data);
                    $( "#sub_"+main_id ).addClass( "opened" );
                }
            });
        } else {
            $( "#sub_"+main_id+"_table" ).toggle();
        }
    }
</script>
@stop
