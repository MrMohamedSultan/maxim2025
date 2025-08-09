
<script>
    var last_level_accounts_link = '{{route("accountTrees.getSubAcountList",["type"=>"lastLevel"])}}';
    function formatItem (item) {
        // console.log(item);
        if (!item.id) {
        return item.text;
        }
        var $item = $(
        '<span>' +item.text+ '</span>'
        );
        return $item;
    }

    function selectAccountFromTreeLastLevel(text) {
        $("."+text).select2({
            minimumInputLength: 1,
            templateResult: formatItem, //this is for append country flag.
            ajax: {
                url: last_level_accounts_link,
                dataType: 'json',
                type: "GET",
                data: function (params) {
                    return {
                        q: params.term, // search term
                        page: params.page
                    };
                },
                processResults: function (data) {
                    return {
                        results: $.map(data, function (item) {
                            return {
                                text: item.name,
                                id: item.id
                            }
                        })
                    };
                }

            }
        });
    }
    $(function(){
        selectAccountFromTreeLastLevel('entires-accounts-ajax');
    });

    var link_account = '{{route("accountTrees.getSubAcountList")}}';

    function selectAccountFromTree(text) {
        $("."+text).select2({
            minimumInputLength: 1,
            templateResult: formatItem, //this is for append country flag.
            ajax: {
                url: link_account,
                dataType: 'json',
                type: "GET",
                data: function (params) {
                    return {
                        q: params.term, // search term
                        page: params.page
                    };
                },
                processResults: function (data) {
                    return {
                        results: $.map(data, function (item) {
                            return {
                                text: item.name,
                                id: item.id
                            }
                        })
                    };
                }

            }
        });
    }
    $(function(){
        selectAccountFromTree('select2-data-ajax');
    });









    var link = '{{route("admin.products.getAjaxList")}}';

    function selectProduct(text,branch_id) {
        $("."+text).select2({
            minimumInputLength: 1,
            templateResult: formatItem, //this is for append country flag.
            ajax: {
                url: link,
                dataType: 'json',
                type: "GET",
                data: function (params) {
                    var cate_id = '{{isset($_GET["cate"]) ? $_GET["cate"] : ""}}';
                    var voucherType = $('#voucherType').val();

                    if (voucherType != 'transfeer') {
                        var branch_id = $('#branch_id').val();
                    } else {
                        var branch_id = $('#request_branch').val();
                    }

                    return {
                        q: params.term, // search term
                        branch_id: branch_id,
                        cate_id: cate_id,
                        voucherType: voucherType,
                        page: params.page
                    };
                },
                processResults: function (data) {
                    return {
                        results: $.map(data, function (item) {
                            return {
                                text: item.name,
                                id: item.id
                            }
                        })
                    };
                }

            }
        });
    }
    $(function(){
        var branch_id = $('#branch_id').val();
        selectProduct('select2-products-ajax',branch_id);
    });

</script>
