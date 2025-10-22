@extends('frontend.layouts.master')

@section('content')
    <div class="axil-main-slider-area main-slider-style-1">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 col-sm-6">
                    <div class="main-slider-content">
                        <div class="slider-content-activation-one">
                            @foreach($slider as $item)
                                @php $lang=app()->getLocale(); @endphp
                                <div class="single-slide slick-slide" @if($loop->first) data-sal="slide-up" data-sal-delay="400"  data-sal-duration="800" @endif>
                                    <span class="subtitle"><i class="fas fa-fire"></i> {{__('frontend.home_slider_hot_deals')}}</span>
                                    <h1 class="title">{{optional(json_decode($item->getCustomProperty('title')))->$lang}}</h1>
                                    <div class="slide-action">
                                        <div class="shop-btn">
                                            <a href="{{route('shop')}}" class="axil-btn btn-bg-white"><i
                                                    class="fal fa-shopping-cart"></i>{{__('frontend.home_shop_now')}}</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 col-sm-6">
                    <div class="main-slider-large-thumb">
                        <div class="slider-thumb-activation-one axil-slick-dots">
                            @foreach($slider as $item)
                                <div class="single-slide slick-slide" @if($loop->first) data-sal="slide-up" data-sal-delay="400"  data-sal-duration="1500" @endif>
                                    <img src="{{$item->getUrl()}}" alt="Product">
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <ul class="shape-group">
            <li class="shape-1"><img src="{{frontend_assets_image('others/shape-1.png')}}" alt="Shape"></li>
            <li class="shape-2"><img src="{{frontend_assets_image('others/shape-2.png')}}" alt="Shape"></li>
        </ul>
    </div>

    <!-- Start Categorie Area  -->
    <div class="axil-categorie-area bg-color-white axil-section-gapcommon">
        <div class="container">
            <div class="section-title-wrapper">
                <span class="title-highlighter highlighter-secondary"> <i class="far fa-tags"></i> {{__("frontend.pages.categories")}}</span>
                <h2 class="title">{{__('frontend.home_browse_by_category')}}</h2>
            </div>
            <div class="categrie-product-activation-3 slick-layout-wrapper--15 axil-slick-arrow  arrow-top-slide">
                @foreach($categories as $category)
                    <div class="slick-single-layout">
                        <div class="categrie-product" data-sal="zoom-out" data-sal-delay="200" data-sal-duration="500">
                            <a href="{{route('shop', ['category' => $category->id])}}">
                                <img class="img-fluid" src="{{$category?->media?->first()?->getUrl() ?? ''}}"
                                     alt="{{$category->name}}">
                                <h6 class="cat-title">{{$category->name}}</h6>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- End Categorie Area  -->


    @if($sale['flashSale'] && $sale['flashSaleProducts']?->isNotEmpty())
        @include('frontend.shared.flash_sale')
    @endif

    <!-- Start Expolre Product Area  -->
    <div class="axil-product-area bg-color-white axil-section-gap">
        <div class="container">
            <div class="section-title-wrapper">
                    <span class="title-highlighter highlighter-primary"> <i class="far fa-shopping-basket"></i>{{__('frontend.home_our_products')}}</span>
                <h2 class="title">{{__('frontend.home_explore_our_products')}}</h2>
            </div>
            <div
                class="explore-product-activation slick-layout-wrapper slick-layout-wrapper--15 axil-slick-arrow arrow-top-slide">
                <div class="slick-single-layout">
                    <div class="row row--15">
                        @forelse($products->first() ?? [] as $product)
                            <div class="col-xl-3 col-lg-4 col-sm-6 col-12 mb--30">
                                <div class="axil-product product-style-one">
                                    <div class="thumbnail">
                                        <a href='{{route("product.details", $product->code)}}'>
                                            <img class="product-image" data-sal="zoom-out" data-sal-delay="300"
                                                 data-sal-duration="800" loading="lazy"
                                                 src="{{$product->feature_image}}" alt="{{$product->name}} image">
                                            <img class="hover-img" src="{{$product->feature_image}}"
                                                 alt="{{$product->name}} image">
                                        </a>
                                        @if($product->isFlashSaleActive())
                                            <div class="label-block label-right">
                                                <div class="product-badget">{{$product->flash_sale_amount}}</div>
                                            </div>
                                        @endif
                                        <div class="product-hover-action">
                                            <ul class="cart-action">
                                                <li class="quickview">
                                                    <a href="#" data-bs-toggle="modal" data-bs-target1="#quick-view-modal" onclick="getProductInfoForModal('{{$product->code}}')">
                                                        <i class="far fa-eye"></i>
                                                    </a>
                                                </li>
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
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="product-content">
                                        <div class="inner">
                                            @if($product->reviews_count > 0)
                                                @include('frontend.shared.rate', ['avg' => $product->reviews_avg_rate, 'count' => $product->reviews_count])
                                            @endif
                                            <h5 class="title">
                                                <a href="{{route('product.details', $product->code)}}">{{$product->name}}</a>
                                            </h5>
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
                </div>
                @if($products->count() > 1)
                    <!-- End .slick-single-layout -->
                    <div class="slick-single-layout">
                        <div class="row row--15">
                            @forelse($products->last() as $product)
                                <div class="col-xl-3 col-lg-4 col-sm-6 col-12 mb--30">
                                    <div class="axil-product product-style-one">
                                        <div class="thumbnail">
                                            <a href="{{route('product.details', $product->code)}}">
                                                <img class="product-image" src="{{$product->feature_image}}"
                                                     alt="{{$product->name}} image">
                                            </a>

                                            @if($product->isFlashSaleActive())
                                                <div class="label-block label-right">
                                                    <div class="product-badget">{{$product->flash_sale_amount}}</div>
                                                </div>
                                            @endif

                                            <div class="product-hover-action">
                                                <ul class="cart-action">
                                                    <li class="quickview"><a href="#" data-bs-toggle="modal" onclick="getProductInfoForModal('{{$product->code}}')"
                                                                             data-bs-target1="#quick-view-modal"><i
                                                                class="far fa-eye"></i></a></li>

                                                    @if($product->is_out_of_stock)
                                                        <li class="wishlist"><a href="javascript:void(0);" disabled="true"><i class="far fa-heart"></i></a></li>
                                                        <li class="select-option"><a href="javascript:void(0);" disabled="true">{{__('frontend.add_item_to_cart')}}</a></li>
                                                    @else
                                                        <li class="wishlist"><a href="{{route('wishlist.add', $product->code)}}"><i class="far fa-heart"></i></a></li>
                                                        <li class="select-option"><a href="{{route('cart.add', $product->code)}}">{{__('frontend.add_item_to_cart')}}</a></li>
                                                    @endif

                                                </ul>
                                            </div>
                                        </div>
                                        <div class="product-content">
                                            <div class="inner">
                                                @if($product->reviews_count > 0)
                                                    @include('frontend.shared.rate', ['avg' => $product->reviews_avg_rate, 'count' => $product->reviews_count])
                                                @endif
                                                <h5 class="title">
                                                    <a href="{{route('product.details', $product->code)}}">{{$product->name}}</a>
                                                </h5>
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
                    </div>
                    <!-- End .slick-single-layout -->
                @endif
            </div>
            @if(!$products->isEmpty())
                <div class="row">
                    <div class="col-lg-12 text-center mt--20 mt_sm--0">
                        <a href="{{route('shop')}}" class="axil-btn btn-bg-lighter btn-load-more">{{__('frontend.view_all_products')}}</a>
                    </div>
                </div>
            @endif

        </div>
    </div>
    <!-- End Expolre Product Area  -->

    <!-- Start Most Sold Product Area  -->
    <div class="axil-most-sold-product axil-section-gap">
        <div class="container">
            <div class="product-area pb--50">
                <div class="section-title-wrapper section-title-center">
                    <span class="title-highlighter highlighter-primary"><i class="fas fa-star"></i> {{__('frontend.most_sold')}}</span>
                    <h2 class="title">{{__('frontend.most_sold_with_app', ['app' => setting('website_name')])}}</h2>
                </div>
                <div class="row row-cols-xl-2 row-cols-1 row--15">
                    @forelse($soldProducts as $product)
                        <div class="col">
                            <div class="axil-product-list">
                                <div class="thumbnail">
                                    <a href="{{route('product.details', $product->code)}}">
                                        <img data-sal="zoom-in" data-sal-delay="100" data-sal-duration="1500"
                                             style="width: 250px"  src="{{$product->feature_image}}" alt="{{$product->name}} image">
                                    </a>

                                </div>
                                <div class="product-content">
                                    @if($product->reviews_count > 0)
                                        @include('frontend.shared.rate', ['avg' => $product->reviews_avg_rate, 'count' => $product->reviews_count])
                                    @endif
                                    <h6 class="product-title"><a href="{{route('product.details', $product->code)}}">{{$product->name}}</a></h6>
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
                                    <div class="product-cart">
                                        @if($product->is_out_of_stock)
                                            <a href="javascript:void(0);" disabled="true" class="cart-btn"><i class="fal fa-shopping-cart"></i></a>
                                            <a href="javascript:void(0);" disabled="true" class="cart-btn"><i class="fal fa-heart"></i></a>
                                        @else
                                            <a href="javascript:void(0);" class="add-to-cart cart-btn"
                                                data-product-code="{{ $product->code }}" 
                                                data-cart-route="{{ route('cart.add', $product->code) }}">
                                                <i class="fal fa-shopping-cart"></i>
                                            </a>
                                            <a href="{{route('wishlist.add', $product->code)}}" class="cart-btn"><i class="fal fa-heart"></i></a>
                                        @endif


                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p>{{__('frontend.no_items_founded')}}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <!-- End Most Sold Product Area  -->



    <!-- Start Why Choose Area  -->
    <div class="axil-why-choose-area pb--50 pb_sm--30">
        <div class="container">
            <div class="section-title-wrapper section-title-center">
                <span class="title-highlighter highlighter-secondary"><i class="fal fa-thumbs-up"></i>{{__('frontend.why_us.title')}}</span>
                <h2 class="title">{{__('frontend.why_us.description')}}</h2>
            </div>
            <div class="row row-cols-xl-5 row-cols-lg-4 row-cols-md-3 row-cols-sm-2 row-cols-1 row--20">
                <div class="col">
                    <div class="service-box">
                        <div class="icon">
                            <img src="{{frontend_assets_image('icons/service6.png')}}" alt="Service">
                        </div>
                        <h6 class="title">{{__('frontend.why_us.reason_1')}}</h6>
                    </div>
                </div>
                <div class="col">
                    <div class="service-box">
                        <div class="icon">
                            <img src="{{frontend_assets_image('icons/service7.png')}}" alt="Service">
                        </div>
                        <h6 class="title">{{__('frontend.why_us.reason_2')}}</h6>
                    </div>
                </div>
                <div class="col">
                    <div class="service-box">
                        <div class="icon">
                            <img src="{{frontend_assets_image('icons/service8.png')}}" alt="Service">
                        </div>
                        <h6 class="title">{{__('frontend.why_us.reason_3')}}</h6>
                    </div>
                </div>
                <div class="col">
                    <div class="service-box">
                        <div class="icon">
                            <img src="{{frontend_assets_image('icons/service9.png')}}" alt="Service">
                        </div>
                        <h6 class="title">{{__('frontend.why_us.reason_4')}}</h6>
                    </div>
                </div>
                <div class="col">
                    <div class="service-box">
                        <div class="icon">
                            <img src="{{frontend_assets_image('icons/service10.png')}}" alt="Service">
                        </div>
                        <h6 class="title">{{__('frontend.why_us.reason_5')}}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Why Choose Area  -->

    <div class="modal fade quick-view-product " id="quick-view-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i
                            class="far fa-times"></i></button>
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
                        ;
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

                        $('#quick-view-modal').modal('show')
                    }
                })
                .catch(err => console.log(err))
        }

        function drawColor(name, options) {
            let html = ` <div class="product-variation"><h6 class="title">${name}:</h6><div class="color-variant-wrapper"><ul class="color-variant mt--0">`;
            let items = [];
            options.forEach(item => {
                if (item.isDefault){
                    key = 'attr-' + item.attributeId
                    activeAttributes[key] = item.optionId;
                }

                if(!items.includes(item.optionId)){
                    html+=` <li id="__attr_${item.optionId}" onclick="getPrice(${item.optionId}, ${item.attributeId}, ${item.baseProductId})"  class="color-extra-01 ${item.isDefault ? 'active' : ''}"><span  style="border-color: ${item.isDefault ? item.value : '#F6F7FB'}"><span class="color" style="background: ${item.value}"></span></span></li>`
                    items.push(item.optionId)
                }
            });
            html+= `</div></ul></div>`

            return html;
        }

        function getPrice(idToMakeActive, attributeId, baseProduct) {
            let newActiveAttributes = {...activeAttributes};
            newActiveAttributes['attr-' + attributeId] = idToMakeActive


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

                        $('.product-large-thumbnail').slick('setPosition');
                        $('.product-small-thumb').slick('setPosition');

                    }else{
                        $('#__attr_' + activeAttributes['attr-' + attributeId]).removeClass('active')
                        $('#__attr_' + idToMakeActive).addClass('active')
                        activeAttributes['attr-' + attributeId] = idToMakeActive
                        $('#put-error-here').html('{{__('frontend.not_available')}}')
                    }
                })
                .catch(err => console.log(err))

        }

        function drawAttributes(name, options) {
            let html = ` <div class="product-variation"><h6 class="title">${name}:</h6><ul class="range-variant">`;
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

    </script>
@endsection
