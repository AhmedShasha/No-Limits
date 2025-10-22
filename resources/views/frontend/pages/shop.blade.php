@extends('frontend.layouts.master')

@section('css')
    <style>
        .category-select .single-select{
            padding-right: 65px!important;
        }
        .tree {
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .tree ul {
            margin: 0;
            padding: 0;
            list-style: none;
            margin-left: 1em;
            position: relative;
        }
        .tree ul ul {
            margin-left: 0.5em;
        }
        .tree li {
            margin: 0;
            padding: 0 1em;
            line-height: 18px;
            color: #369;
            font-weight: 700;
            position: relative;
        }
        .tree li .expand {
            display: block;
        }
        .tree li .collapse {
            display: none;
        }
        .tree li a {
            text-decoration: none;
            color: #369;
        }
        .tree li button {
            text-decoration: none;
            color: #369;
            border: none;
            background: transparent;
            margin: 0px 0px 0px 0px;
            padding: 0px 0px 0px 0px;
            outline: 0;
        }
        .tree li button:active {
            text-decoration: none;
            color: #369;
            border: none;
            background: transparent;
            margin: 0px 0px 0px 0px;
            padding: 0px 0px 0px 0px;
            outline: 0;
        }
        .tree li button:focus {
            text-decoration: none;
            color: #369;
            border: none;
            background: transparent;
            margin: 0px 0px 0px 0px;
            padding: 0px 0px 0px 0px;
            outline: 0;
        }
        .indicator {
            margin-right: 5px;
        }
        .tree li ul {
            margin-inline-start: 10px !important;
            margin-top: 10px;
        }
        .branch span.titlee{
            font-size: 18px;
            color: black;
        }
        .branch .icon{
            transform: rotate(45deg) !important;
            margin-inline-end:4px ;
        }
        .branch.active .icon{
            transform: rotate(0) !important;
        }

    </style>
@endsection

@section('content')

    <!-- Start Breadcrumb Area  -->
    <div class="axil-breadcrumb-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-8">
                    <div class="inner">
                        <ul class="axil-breadcrumb">
                            <li class="axil-breadcrumb-item"><a href="{{route('home')}}">{{__('frontend.pages.home')}}</a></li>
                            <li class="separator"></li>
                            <li class="axil-breadcrumb-item active" aria-current="page">{{__('frontend.pages.shop')}}</li>
                        </ul>
                        <h1 class="title">{{__('frontend.shop_explore_all_products')}}</h1>
                    </div>
                </div>
                <div class="col-lg-6 col-md-4">
                    <div class="inner">
                        <div class="bradcrumb-thumb">
                            <img src="{{frontend_assets_image('contact.png')}}" style="width: 120px" alt="{{setting('website_name')}}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb Area  -->

    <!-- Start Shop Area  -->
    <div class="axil-shop-area axil-section-gap bg-color-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="axil-shop-sidebar">
                        <div class="d-lg-none">
                            <button class="sidebar-close filter-close-btn"><i class="fas fa-times"></i></button>
                        </div>
                        <div class="toggle-list product-categories active">
                            <h6 class="title">{{__('frontend.categories')}}</h6>
                            <div class="shop-submenu">
{{--                                <ul id="tree1" class="tree ">--}}
{{--                                    @foreach($categories as $category)--}}
{{--                                    <li>--}}
{{--                                        <span class="d-flex g-2 titlee align-items-center">--}}
{{--                                            <div class="icon">--}}
{{--                                                <svg width="18px" height="18px" viewBox="0 0 1024 1024" class="icon" version="1.1" xmlns="http://www.w3.org/2000/svg" fill="#000000">--}}
{{--                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>--}}
{{--                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>--}}
{{--                                                    <g id="SVGRepo_iconCarrier">--}}
{{--                                                        <path d="M903.232 256l56.768 50.432L512 768 64 306.432 120.768 256 512 659.072z" fill="#000000"></path>--}}
{{--                                                    </g>--}}
{{--                                                </svg>--}}
{{--                                             </div>--}}
{{--                                            {{$category->name}}--}}
{{--                                        </span>--}}
{{--                                        <ul>--}}
{{--                                            @foreach($category->subCategories as $subCategory)--}}
{{--                                                <li class="{{request('category', 0) == $subCategory->id ? 'current-cat' : '' }}">--}}
{{--                                                    <a href="{{route('shop', [...request()->query(), 'category' => $subCategory->id])}}">{{$subCategory->name}}</a>--}}
{{--                                                </li>--}}
{{--                                            @endforeach--}}
{{--                                        </ul>--}}
{{--                                    </li>--}}
{{--                                    @endforeach--}}
{{--                                </ul>--}}
                                <ul>
                                <li class="{{request('category', 0) == 0 ? 'current-cat' : '' }}">
                                    <a href="{{request()->fullUrlWithoutQuery('category')}}">{{__('frontend.all')}}</a>
                                </li>
                                @foreach($categories as $category)
{{--                                    <li class="{{request('category', 0) == $category->id ? 'current-cat' : '' }}">--}}
                                        <span style="cursor: default;font-weight: bold">{{$category->name}}</span>
                                        <ul >
                                            @foreach($category->subCategories as $subCategory)
                                                <li class="{{request('category', 0) == $subCategory->id ? 'current-cat' : '' }}">
                                                    <a href="{{route('shop', [...request()->query(), 'category' => $subCategory->id, 'page' => 1])}}">{{$subCategory->name}}</a>
                                                </li>
                                            @endforeach
                                        </ul>
{{--                                    </li>--}}

                                @endforeach
{{--                                </ul>--}}
                            </div>
                        </div>

                        <div class="toggle-list product-price-range active">
                            <h6 class="title">{{__('frontend.price')}}</h6>
                            <div class="shop-submenu">
                                {{-- <ul>--}}
                                {{-- <li class="chosen"><a href="#">30</a></li>--}}
                                {{-- <li><a href="#">5000</a></li>--}}
                                {{-- </ul>--}}
                                <form action="#" class="mt--25">
                                    <div id="slider-range"></div>
                                    <div class="flex-center mt--20">
                                        <span class="input-range">{{__('frontend.price2')}} </span>
                                        <input type="text" id="amount"  class="amount-range" readonly>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <button onclick="document.location.href='{{route('shop')}}'" class="axil-btn btn-bg-primary">{{__('frontend.reset_all')}}</button>
                    </div>
                    <!-- End .axil-shop-sidebar -->
                </div>
                <div class="col-lg-9">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="axil-shop-top mb--40">
                                <div class="category-select align-items-center justify-content-lg-end justify-content-between">
                                    <!-- Start Single Select  -->
                                    <span class="filter-results"> {{__('frontend.showing_count_of_total_results', ['first' => $products->firstItem(), 'last' => $products->lastItem(), 'total' => $products->total()])}}</span>
                                    <select class="single-select" onchange="sortProducts(this.value)">
                                        <option {{request('sort') === 'time-desc'  ? 'selected' : ''}} value="time-desc">  {{__('frontend.sort_by_latest')}}</option>
                                        <option {{request('sort') === 'time-asc'   ? 'selected' : ''}} value="time-asc">   {{__('frontend.sort_by_oldest')}}</option>
                                        <option {{request('sort') === 'name-desc'  ? 'selected' : ''}} value="name-desc">  {{__('frontend.sort_by_name_desc')}}</option>
                                        <option {{request('sort') === 'name-asc'   ? 'selected' : ''}} value="name-asc">   {{__('frontend.sort_by_name_asc')}}</option>
                                        <option {{request('sort') === 'price-asc'  ? 'selected' : ''}} value="price-asc">  {{__('frontend.sort_by_lowest_price')}} </option>
                                        <option {{request('sort') === 'price-desc' ? 'selected' : ''}} value="price-desc">  {{__('frontend.sort_by_highest_price')}} </option>
                                    </select>
                                    <!-- End Single Select  -->
                                </div>
                                <div class="d-lg-none">
                                    <button class="product-filter-mobile filter-toggle"><i class="fas fa-filter"></i> {{__('frontend.filter')}}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End .row -->
                    <div class="row row--15">
                        @forelse($products as $product)
                            <div class="col-xl-4 col-sm-6">
                            <div class="axil-product product-style-one mb--30">
                                <div class="thumbnail">
                                    <a href="{{route('product.details', $product->code)}}">
                                        <img src="{{$product->feature_image}}" alt="{{$product->name}}">
                                    </a>
                                    @if($product->isFlashSaleActive())
                                        <div class="label-block label-right">
                                            <div class="product-badget">{{$product->flash_sale_amount}}</div>
                                        </div>
                                    @endif

                                    <div class="product-hover-action">
                                        <ul class="cart-action">
                                            @if($product->is_out_of_stock)
                                                <li class="wishlist"><a href="javascript:void(0);" disabled="true"><i class="far fa-heart"></i></a></li>
                                                <li class="select-option"><a href="javascript:void(0);" disabled="true">{{__('frontend.add_item_to_cart')}}</a></li>
                                            @else
                                                <li class="wishlist"><a href="{{route('wishlist.add', $product->code)}}"><i class="far fa-heart"></i></a></li>
                                                <li class="select-option">
                                                    <a href="javascript:void(0);" 
                                                           class="add-to-cart" 
                                                           data-product-code="{{$product->code}}"
                                                           data-cart-route="{{ route('cart.add', $product->code) }}">
                                                           {{__('frontend.add_item_to_cart')}}
                                                        </a>
                                                        
                                                </li>
                                            @endif

                                            <li class="quickview"><a href="#" onclick="getProductInfoForModal('{{$product->code}}')" data-bs-toggle="modal" data-bs-target1="#quick-view-modal"><i class="far fa-eye"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="product-content">
                                    <div class="inner">
                                        <h5 class="title"><a href="{{route('product.details', $product->code)}}">{{$product->name}}</a></h5>
                                        @if($product->is_out_of_stock)
                                            <span class="text-danger">{{__('frontend.out_of_stock')}}</span>
                                        @endif
                                        <div class="product-price-variant">
                                            @if($product->isFlashSaleActive())
                                                <span class="price current-price">{{$product->displayed_price_after_sale}}</span>
                                                <span class="price old-price">{{$product->FrontendPrice}}</span>
                                            @else
                                                <span class="price current-price">{{$product->FrontendPrice}}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                            <p>{{__('frontend.no_items_founded')}}</p>
                        @endforelse

                    </div>

                    <div class="text-center pt--20">
                        {!! $products->appends($_GET)->links('pagination.no-limit') !!}
                        <br>
                    </div>
                </div>
            </div>
        </div>
        <!-- End .container -->
    </div>
    <!-- End Shop Area  -->


    <div class="modal fade quick-view-product " id="quick-view-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i
                            class="far fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="single-product-thumb">
                        <div class="row">
                            <div class="col-lg-7 mb--40">
                                <div class="row">
                                    <div class="col-lg-10 order-lg-2">
                                        <div id="put-images-here"
                                             class="single-product-thumbnail product-large-thumbnail axil-product thumbnail-badge zoom-gallery modal-image-lg">
                                        </div>
                                    </div>
                                    <div class="col-lg-2 order-lg-1" style="display: none">
                                        <div class="product-small-thumb small-thumb-wrapper modal-image-sm" id="put-images-th-here">

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5 mb--40">
                                <div class="single-product-content">
                                    <div class="inner">
                                        <div class="product-rating">
                                            <div class="star-rating" id="put-rate-here">
                                            </div>
                                            <div class="review-link">
                                                <a href="javascript:void(0)" id="put-total_reviews_here"></a>
                                            </div>
                                        </div>
                                        <h3 class="product-title" id="put-name-here"></h3>
                                        <div class="product-price-variant">
                                            <span class="price old-price flash-sale-old-price" id="put-old-price-here"></span>
                                            <span class="price-amount" id="put-price-here"></span>
                                        </div>

                                        <p class="description" id="put-description-here"></p>
                                        <span class="text-danger" id="put-error-here"></span>

                                        <div class="product-variations-wrapper" id="put-variants-here"></div>

                                        <!-- Start Product Action Wrapper  -->
                                        <div class="product-action-wrapper d-flex-center">

                                            <!-- Start Product Action  -->
                                            <ul class="product-action d-flex-center mb--0">
                                                <li class="add-to-cart"><a href="" id="put-cart-link" class="axil-btn btn-bg-primary">{{__('frontend.add_item_to_cart')}}</a></li>
                                                <li class="wishlist"><a href="" id="put-wishlist-link" class="axil-btn wishlist-btn"><i class="far fa-heart"></i></a>
                                                </li>
                                            </ul>
                                            <!-- End Product Action  -->

                                        </div>
                                        <!-- End Product Action Wrapper  -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('service-area')
    @include('frontend.shared.service-area')
@endsection

@section('js')
    <script>
        let activeAttributes = {};

        function getProductInfoForModal(productCode) {
            $('#put-error-here').html('')
            fetch('{{route('product.info', 'code')}}'.replace('code', productCode), {
                header: {
                    'Accept': 'application/json',
                }
            })
                .then(res => res.json())
                .then(data => {
                    if(data.data){
                        let cartLink = '{{route('cart.add', 'code')}}'.replace('code', productCode)
                        let wishlistLink = '{{route('wishlist.add', 'code')}}'.replace('code', productCode)

                        if(data.data.has_sale){
                            $('#put-old-price-here').html(data.data.price)
                            $('#put-price-here').html(data.data.price_after_sale)
                        }else{
                            $('#put-price-here').html(data.data.price)
                        }

                        $('#put-name-here').html(data.data.name)
                        $('#put-description-here').html(data.data.description)
                        if(data.data.count > 0){
                            $('#put-rate-here').html(data.data.reviews_avg_full + data.data.reviews_avg_half + data.data.reviews_avg_empty)
                            $('#put-total_reviews_here').html(data.data.count_reviews)
                        }

                        if(data.data.is_out_of_stock){
                            $('#put-cart-link').attr('href', '#').addClass('d-none')
                            $('#put-wishlist-link').attr('href', '#').addClass('d-none')
                        }else{
                            $('#put-cart-link').attr('href', cartLink).removeClass('d-none')
                            $('#put-wishlist-link').attr('href', wishlistLink).removeClass('d-none')
                        }


                        let html = '';
                        data.data.variants.forEach(item => {
                            if(item.isColor){
                                html+= drawColor(item.name, item.options)
                            }else{
                                html+= drawAttributes(item.name, item.options)
                            }
                        })

                        $('#put-variants-here').html(html)


                        $('.product-small-thumb').slick('slickRemove', null, null, true);
                        $('.product-large-thumbnail').slick('slickRemove', null, null, true);

                        data.data.images.forEach(image => {
                            if(image.status){
                                $('.product-large-thumbnail').slick('slickAdd', drawImage(image.url));
                                $('.product-small-thumb').slick('slickAdd', drawThImage(image.url));
                            }
                        })
                        data.data.childImages.forEach(image => {
                            if(image.status){
                                $('.product-large-thumbnail').slick('slickAdd', drawImage(image.url, true));
                                $('.product-small-thumb').slick('slickAdd', drawThImage(image.url, true));
                            }
                        })

                        $('.product-large-thumbnail').slick('refresh');
                        $('.product-small-thumb').slick('refresh');
                        // $('.product-small-thumb').slick('refresh');
                        // $('.product-large-thumbnail').slick('refresh');

                        $('#quick-view-modal').modal('show')
                    }
                })
                .catch(err => console.log(err))
        }

        function drawColor(name, options) {
            let html = ` <div class="product-variation"><h6 class="title">${name}</h6><div class="color-variant-wrapper"><ul class="color-variant mt--0">`;
           let items = [];
            options.forEach(item => {
                if (item.isDefault){
                    key = 'attr-' + item.attributeId
                    activeAttributes[key] = item.optionId;
                }
                if(!items.includes(item.optionId)){
                    html+=` <li id="__attr_${item.optionId}" onclick="getPrice(${item.optionId}, ${item.attributeId}, ${item.baseProductId})"  class="color-extra-01 ${item.isDefault ? 'active' : ''}"><span  style="border-color: ${item.isDefault ? item.value : '#F6F7FB'}"><span class="color" style="background: ${item.value}"></span></span></li>`;
                    items.push(item.optionId)
                }
            });
            html+= `</div></ul></div>`

            return html;
        }

        function getPrice(idToMakeActive, attributeId, baseProduct) {
            let newActiveAttributes = {...activeAttributes};
            newActiveAttributes['attr-' + attributeId] = idToMakeActive
            console.log(activeAttributes, newActiveAttributes)


            const formData = new FormData();
            formData.append('_token', $('meta[name=XSRF]').attr('content'));
            formData.append('options', Object.values(newActiveAttributes));
            fetch('{{route('product.pricing', 'id')}}'.replace('id', baseProduct), {
                method: 'POST',
                header: {
                    'Accept': 'application/json',
                },
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if(data.data){

                        $('#put-error-here').html('')

                        $('#__attr_' + activeAttributes['attr-' + attributeId]).removeClass('active')
                        $('#__attr_' + idToMakeActive).addClass('active')
                        activeAttributes['attr-' + attributeId] = idToMakeActive

                        if(data.data.has_sale){
                            $('#put-old-price-here').html(data.data.price)
                            $('#put-price-here').html(data.data.price_after_sale)
                        }else{
                            $('#put-price-here').html(data.data.price)
                        }


                        $('div.small-thumb-img.child-slider').each((index, child) => {
                            $('.product-small-thumb').slick('slickRemove',  $(child).attr('data-slick-index'));
                            $(child).remove()
                        })

                        $('div.thumbnail.child-slider').each((index, child) => {
                            $('.product-large-thumbnail').slick('slickRemove', $(child).attr('data-slick-index'));
                            $(child).remove()
                        })


                        data.data.images.forEach(image => {
                            if(image.status){
                                $('.product-large-thumbnail').slick('slickAdd', drawImage(image.url, true));
                                $('.product-small-thumb').slick('slickAdd', drawThImage(image.url, true));
                            }
                        })

                        $('.product-large-thumbnail').slick('refresh');
                        $('.product-small-thumb').slick('refresh');
                    }else{
                        $('#__attr_' + activeAttributes['attr-' + attributeId]).removeClass('active')
                        $('#__attr_' + idToMakeActive).addClass('active')
                        activeAttributes['attr-' + attributeId] = idToMakeActive
                        $('#put-error-here').html('{{__('frontend.not_available')}}')
                        //alert('invalid / product with this prop is not found' + Object.values(newActiveAttributes))
                    }
                })
                .catch(err => console.log(err))

        }

        function drawAttributes(name, options) {
            let html = ` <div class="product-variation"><h6 class="title" style="margin-left:10px">${name}</h6><ul class="range-variant">`;
            let items = [];
            options.forEach(item => {
                if (item.isDefault){
                    key = 'attr-' + item.attributeId
                    activeAttributes[key] = item.optionId;
                }

                if(!items.includes(item.optionId)){
                    html+=` <li id="__attr_${item.optionId}" onclick="getPrice(${item.optionId}, ${item.attributeId}, ${item.baseProductId})" class="${item.isDefault ? 'active' : ''}">${item.value}</li>`
                    items.push(item.optionId)
                }
            });
            html+= `</ul></div>`

            return html;
        }

        function drawImage(url, isChild = false) {
            return `
                  <div class="thumbnail ${isChild ? 'child-slider' : 'main-slider-lg'}">
                    <img src="${url}" alt="Product Images">
                    <div class="label-block label-right">
                        <div class="product-badget" style="display: none"></div>
                    </div>
                    <div class="product-quick-view position-view">
                        <a href="${url}" class="popup-zoom">
                            <i class="far fa-search-plus"></i>
                        </a>
                    </div>
                </div>
            `
        }

        function drawThImage(url, isChild = false) {
            return `
            <div class="small-thumb-img ${isChild ? 'child-slider' : 'main-slider-sm'}">
                <img src="${url}" alt="thumb image">
            </div>
            `
        }

       function sortProducts(by){
            let params = new URLSearchParams(document.location.search);
            params.set('sort', by)
           document.location.href = document.location.origin + document.location.pathname + '?' + params.toString()
       }
    </script>
    <script>
        // Get all the tree nodes
        var tree = document.getElementById("tree1");
        if(tree){
            tree.querySelectorAll("ul").forEach(function(el,key,parent){
                var elm =  el.parentNode;
                elm.classList.add("branch");

                var x = document.createElement("i");
                x.classList.add("indicator");
                x.classList.add("bi-folder-plus");
                elm.insertBefore(x, elm.firstChild);
                el.classList.add("collapse");
                elm.addEventListener("click", function(event)
                {
                    if (elm === event.target || elm === event.target.parentNode){

                        if(el.classList.contains('collapse')){
                            elm.classList.toggle("active");
                            el.classList.add("expand");
                            el.classList.remove("collapse");
                            x.classList.remove("bi-folder-plus");
                            x.classList.add("bi-folder-minus");
                        }else{
                            elm.classList.toggle("active");
                            el.classList.add("collapse");
                            el.classList.remove("expand");
                            x.classList.remove("bi-folder-minus");
                            x.classList.add("bi-folder-plus");
                        }
                    }
                },false);
            });
        }
    </script>
@endsection
