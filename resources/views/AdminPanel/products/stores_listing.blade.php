@extends('AdminPanel.layouts.master')
@section('content')


    <!-- Bordered table start -->
    <div class="row" id="table-bordered">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{$title}}</h4>
                </div>
                <div class="card-body">
                    <div class="tree-container" id="store-tree">
                        <div class="tree-title">Branch</div>
                        <ul class="branch-list">
                            @foreach($branches as $store)
                                <li>
                                    <span class="store-name" data-store-id="{{ $store->id }}">{{ $store->name }}</span>
                                    <ul class="categories"></ul>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <style>
        #store-tree ul {
            list-style-type: none;
        }

        #store-tree li {
            margin: 5px 0;
        }

        #store-tree a {
            text-decoration: none;
            color: #333;
        }

        #store-tree a:hover {
            text-decoration: underline;
        }
    </style>
@stop

@section('scripts')
    <script>
        $(document).ready(function() {
            // When a store is clicked
            $('.store-name').on('click', function() {
                const storeId = $(this).data('store-id');
                const categoryList = $(this).siblings('.categories');

                // Fetch categories via AJAX
                $.ajax({
                    url: `{{url('/')}}/AdminPanel/get-categories/${storeId}`,
                    method: 'GET',
                    success: function(categories) {
                        categoryList.empty();
                        categories.forEach(category => {
                            categoryList.append(
                                `<li>
                                    <span class="category-name" data-category-id="${category.id}">${category.name}</span>
                                    <ul class="products"></ul>
                                </li>`
                            );
                        });
                    }
                });
            });

            // When a category is clicked
            $(document).on('click', '.category-name', function() {
                // Start from the clicked element (this)
                let currentElement = this;

                // Traverse up to find the closest 'li' that contains the 'store-name' class
                while (currentElement && !$(currentElement).find('.store-name').length) {
                    currentElement = currentElement.parentNode;
                }

                // Now find the store-name element within the identified li
                const storeId = $(currentElement).find('.store-name').data('store-id');
                const categoryId = $(this).data('category-id');
                const productList = $(this).siblings('.products');

                // Fetch products via AJAX
                $.ajax({
                    url: `{{url('/')}}/AdminPanel/get-products/${storeId}/${categoryId}`,
                    method: 'GET',
                    success: function(products) {
                        productList.empty();
                        products.forEach(product => {
                            productList.append(`<li>${product.title} - ${product.code}</li>`);
                        });
                    }
                });
            });
        });
    </script>
    <style>
        .tree-container {
            margin: 20px;
        }

        .tree-title {
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 1.2em;
        }

        .branch-list, .categories, .products {
            list-style-type: none;
            padding-left: 20px; /* Indentation for nested lists */
        }

        .branch-list > li, .categories > li, .products > li {
            margin-bottom: 10px;
        }

        .store-name, .category-name {
            cursor: pointer;
            font-size: 1em;
            color: #333;
        }

        .store-name:hover, .category-name:hover {
            text-decoration: underline;
        }

        ul.products {
            margin-top: 10px;
        }
    </style>
@stop
