@extends('frontend.layouts.master')
@section('css')

    <style>
        .color-variant li > span{
            border: 2px solid #acacac!important;
        }
    </style>

@endsection
@section('content')
    <!-- Start Shop Area  -->
    <div class="axil-single-product-area axil-section-gap pb--0 bg-color-white">
        <div class="single-product-thumb mb--40">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7 mb--40">
                        <div class="row">
                            <div class="col-lg-10 order-lg-2">
                                <div class="single-product-thumbnail-wrap zoom-gallery">
                                    <div class="single-product-thumbnail product-large-thumbnail-3 axil-product">
                                        @foreach($images as $image)
                                            <div class="thumbnail">
                                                <a href="{{$image}}" class="popup-zoom">
                                                    <img src="{{$image}}" alt="{{$product->name}}">
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="product-quick-view position-view">
                                        <a href="{{$product->feature_image}}" class="popup-zoom">
                                            <i class="far fa-search-plus"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 order-lg-1">
                                <div class="product-small-thumb-3 small-thumb-wrapper">
                                    @if(LaravelLocalization::getCurrentLocaleDirection() === 'rtl')
                                        @foreach(array_reverse($images) as $image)
                                            <div class="small-thumb-img">
                                                <img src="{{$image}}" alt="{{$product->name}} - {{$product->sku}}">
                                            </div>
                                        @endforeach
                                        @else
                                        @foreach($images as $image)
                                            <div class="small-thumb-img">
                                                <img src="{{$image}}" alt="{{$product->name}} - {{$product->sku}}">
                                            </div>
                                        @endforeach
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 mb--40">
                        <div class="single-product-content">
                            <div class="inner">
                                <h2 class="product-title">{{$product->name}}</h2>

                                @if($product->isFlashSaleActive())
                                    <span class="price-amount current-price" id="put-base-price-here">{{$product->displayed_price_after_sale}}</span>
                                    <span class="price old-price flash-sale-old-price" id="put-old-price-here">{{$product->FrontendPrice}}</span>
                                @else
                                    <span class="price-amount" id="put-base-price-here">{{$product->frontendPrice}}</span>
                                @endif
                                @if($product->is_out_of_stock)
                                    <span class="text-danger">{{__('frontend.out_of_stock')}}</span>
                                @endif
                                @if($product->reviews_count > 0)
                                    @include('frontend.shared.rate', ['avg' => $product->reviews_avg_rate, 'count' => $product->reviews_count])
                                @endif

                                <ul class="product-meta">
                                    <li id="discount-area" style="display: none"><i class="fal fa-check"></i></li>
                                </ul>
                                <p class="description">{!! $product->description !!}</p>
                                <span class="text-danger" id="put-error-here"></span>
                                <div class="product-variations-wrapper">
                                    @foreach($variants as $variant)
                                        @if(!empty($variant['options']))
                                        @if($variant['isColor'])
                                            <!-- Start Product Variation  -->
                                            <div class="product-variation">
                                                <h6 class="title">{{$variant['name']}}</h6>
                                                <div class="color-variant-wrapper">
                                                    <ul class="color-variant">
                                                        @foreach($variant['options'] as  $option)
                                                            <li id="___attr_{{$option['optionId']}}" onclick="changeProductPrice('{{$option['optionId']}}','{{$option['attributeId']}}', '{{$option['baseProductId']}}')" class="color-extra-01 @if($option['isDefault']) active @endif"><span><span class="color" style="background: {{'#'.$option['value']}}"></span></span></li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                            <!-- End Product Variation  -->
                                            @else
                                            <div class="product-variation product-size-variation">
                                                <h6 class="title">{{$variant['name']}}</h6>
                                                <ul class="range-variant">
                                                    @foreach($variant['options'] as  $option)
                                                        <li id="___attr_{{$option['optionId']}}" onclick="changeProductPrice('{{$option['optionId']}}','{{$option['attributeId']}}', '{{$option['baseProductId']}}')"  class="@if($option['isDefault']) active @endif">{{$option['aliasName']}}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                            @endif
                                        @endif
                                    @endforeach
                                </div>

                                @if(!$product->is_out_of_stock)
                                <!-- Start Product Action Wrapper  -->
                                <div class="product-action-wrapper d-flex-center">
                                    <!-- Start Quentity Action  -->
                                    <div class="pro-qty"><input type="text"  id="__attr_quantity" onchange="changeProductPrice2(this.value)" value="{{session("cart.$product->id.qty", 1)}}"></div>
                                    <!-- End Quentity Action  -->

                                    <!-- Start Product Action  -->
                                    <ul class="product-action d-flex-center mb--0">
                                        <li class="add-to-cart"><a href="{{route('cart.add', ['product' => $product->code, 'qty' => 1, 'sku' => $defaultSku])}}" id="add-to-cart-link" class="axil-btn btn-bg-primary">{{__('frontend.add_item_to_cart')}}</a></li>
                                        <li class="wishlist"><a href="{{route('wishlist.add', $product->code)}}" class="axil-btn wishlist-btn"><i class="far fa-heart"></i></a></li>
                                    </ul>
                                    <!-- End Product Action  -->
                                </div>
                                <!-- End Product Action Wrapper  -->
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End .single-product-thumb -->

        <div class="woocommerce-tabs wc-tabs-wrapper bg-vista-white">
            <div class="container">
                <ul class="nav tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="active" id="description-tab" data-bs-toggle="tab" href="#description" role="tab" aria-controls="description" aria-selected="true">{{__('frontend.product_description')}}</a>
                    </li>
                    <li class="nav-item " role="presentation">
                        <a id="additional-info-tab" data-bs-toggle="tab" href="#additional-info" role="tab" aria-controls="additional-info" aria-selected="false">{{__('frontend.product_additional_information')}}</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a id="reviews-tab" data-bs-toggle="tab" href="#reviews" role="tab" aria-controls="reviews" aria-selected="false">{{__('frontend.product_reviews')}}</a>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="description" role="tabpanel" aria-labelledby="description-tab">
                        <div class="product-desc-wrapper">
                            <div class="row">
                                <div class="col-lg-6 mb--30">
                                    <div class="single-desc">
{{--                                        <h5 class="title">Specifications:</h5>--}}
                                        <p>{!! $product->description !!}</p>
                                    </div>
                                </div>
{{--                                <!-- End .col-lg-6 -->--}}
{{--                                <div class="col-lg-6 mb--30">--}}
{{--                                    <div class="single-desc">--}}
{{--                                        <h5 class="title">Care & Maintenance:</h5>--}}
{{--                                        <p>Use warm water to describe us as a product team that creates amazing UI/UX experiences, by crafting top-notch user experience.</p>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <!-- End .col-lg-6 -->--}}
                            </div>
                            <!-- End .row -->
                            <div class="row">
                                <div class="col-lg-12">
                                    <ul class="pro-des-features">
                                        <li class="single-features">
                                            <div class="icon">
                                                <img src="{{frontend_assets_image('product/product-thumb/icon-3.png')}}" alt="icon">
                                            </div>
                                            {{__('frontend.product_advantage_1')}}
                                        </li>
                                        <li class="single-features">
                                            <div class="icon">
                                                <img src="{{frontend_assets_image('product/product-thumb/icon-2.png')}}" alt="icon">
                                            </div>
                                            {{__('frontend.product_advantage_2')}}
                                        </li>
                                        <li class="single-features">
                                            <div class="icon">
                                                <img src="{{frontend_assets_image('product/product-thumb/icon-1.png')}}" alt="icon">
                                            </div>
                                            {{__('frontend.product_advantage_3')}}
                                        </li>
                                    </ul>
                                    <!-- End .pro-des-features -->
                                </div>
                            </div>
                            <!-- End .row -->
                        </div>
                        <!-- End .product-desc-wrapper -->
                    </div>
                    <div class="tab-pane fade" id="additional-info" role="tabpanel" aria-labelledby="additional-info-tab">
                        @if($product->comparisonTable->count() > 0)
                            <div class="product-additional-info">
                                    <div class="table-responsive">
                                    <table>
                                        <tbody>
                                            @foreach($product->comparisonTable as $row)
                                                <tr>
                                                    <th>{{$row->key}}</th>
                                                    <th>{{$row->value}}</th>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif

                        @if(!is_null($product->video_url))
                            <div class="text-center">
                                <iframe
                                    width="800"
                                    height="425"
                                    src="{{$product->video_url}}"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen>
                                </iframe>
                            </div>
                        @endif

                    </div>
                    <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
                        <div class="reviews-wrapper">
                            <div class="row">
                                <div class="col-lg-6 mb--40">
                                    <div class="axil-comment-area pro-desc-commnet-area">
                                        <h5 class="title">{{__('frontend.product_reviews_title', ['count' => $product->reviews->count()])}}</h5>
                                        <ul class="comment-list" >
                                            @foreach($product->reviews as $review)
                                                <!-- Start Single Comment  -->
                                                <li class="comment">
                                                    <div class="comment-body">
                                                        <div class="single-comment">
                                                            <div class="comment-img">
                                                                <img style="width: 60px!important;"  src="{{frontend_assets_image('user-profile.png')}}" alt="Author Images">
                                                            </div>
                                                            <div class="comment-inner">
                                                                <h6 class="commenter">
                                                                    <a class="hover-flip-item-wrapper" href="javascript:void(0)">
                                                                            <span class="hover-flip-item">
                                                                                <span data-text="Cameron Williamson">{{$review->name}}</span>
                                                                            </span>
                                                                    </a>

                                                                    <span class="commenter-rating ratiing-four-star">

                                                                           @if($review->rate >= 1)
                                                                            @for($i = 0; $i < floor($review->rate); $i++)
                                                                                <a href="javascript:void(0)"><i class="fas fa-star"></i></a>
                                                                            @endfor
                                                                        @endif
                                                                        @if($review->rate - floor($review->rate) > 0)
                                                                            <a  href="javascript:void(0)"><i class="fas fa-star-half fa-flip-horizontal"></i></a>
                                                                        @endif
                                                                       @for($i = 5; $i > ceil($review->rate); $i--)
                                                                               <a href="javascript:void(0)"><i class="fas fa-star empty-rating"></i></a>
                                                                       @endfor

                                                                        </span>
                                                                </h6>
                                                                <div class="comment-text">
                                                                    <p>“{{$review->comment}}”</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <!-- End Single Comment  -->
                                            @endforeach
                                        </ul>
                                    </div>
                                    <!-- End .axil-commnet-area -->
                                </div>
                                <!-- End .col -->
                                <div class="col-lg-6 mb--40">
                                    <!-- Start Comment Respond  -->
                                    <div class="comment-respond pro-des-commend-respond mt--0">
                                        @if(session()->has('success'))
                                        <div class="alert alert-success">
                                            <p>{{session('success')}}</p>
                                        </div>
                                        @endif
                                            @if(session()->has('error'))
                                                <div class="alert alert-danger">
                                                    <p>{{session('error')}}</p>
                                                </div>
                                            @endif
                                        <h5 class="title mb--30">{{__('frontend.product_add_review')}}</h5>
                                        <p>{{__('frontend.product_add_review_title')}}</p>
                                        <div class="rating-wrapper d-flex-center mb--40">
                                            Your Rating <span class="require">*</span>
                                            <div class="reating-inner ml--20">
                                                <a href="javascript:void(0)"><i onclick="rateIs(1)" id="rate-star-1" class="fal fa-star"></i></a>
                                                <a href="javascript:void(0)"><i onclick="rateIs(2)" id="rate-star-2" class="fal fa-star"></i></a>
                                                <a href="javascript:void(0)"><i onclick="rateIs(3)" id="rate-star-3" class="fal fa-star"></i></a>
                                                <a href="javascript:void(0)"><i onclick="rateIs(4)" id="rate-star-4" class="fal fa-star"></i></a>
                                                <a href="javascript:void(0)"><i onclick="rateIs(5)" id="rate-star-5" class="fal fa-star"></i></a>
                                            </div>
                                        </div>

                                        <form action="{{route('make.review', $product->code)}}" id="rateForm" method="post">
                                            @csrf
                                            <input type="hidden" id="recaptcha_token" name="recaptcha_token">

                                            <input type="hidden" name="rate" value="1" id="rate-value">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label>{{__('frontend.product_reviewer_notes')}}</label>
                                                        <textarea required id="comment" name="comment" placeholder="{{__('frontend.product_reviewer_comment')}}">{{old('comment')}}</textarea>
                                                        @error('comment')
                                                        <span class="text-danger">{{$message}}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label>{{__('frontend.product_reviewer_name')}} <span class="require">*</span></label>
                                                        <input id="name" value="{{old('name',  optional(request()->user())->name)}}" name="name" type="text">
                                                        @error('name')
                                                        <span class="text-danger">{{$message}}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label>{{__('frontend.product_reviewer_email')}} <span class="require">*</span> </label>
                                                        <input id="email" name="email" value="{{old('email', optional(request()->user())->email)}}" type="email">
                                                        @error('email')
                                                        <span class="text-danger">{{$message}}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                            </div>
                                        </form>
                                            <div class="col-lg-12">
                                                <div class="form-submit">
                                                    <button
                                                        data-sitekey="{{config('services.recaptcha.key')}}"
                                                        data-callback='onSubmit'
                                                        data-action='submit'
                                                        id="submit"
                                                        type="submit" class="axil-btn btn-bg-primary submit-btn  w-auto g-recaptcha">{{__('frontend.product_submit_review')}}</button>
                                                </div>
                                            </div>
                                    </div>
                                    <!-- End Comment Respond  -->
                                </div>
                                <!-- End .col -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- woocommerce-tabs -->

    </div>
    <!-- End Shop Area  -->

    <!-- Start Recently Viewed Product Area  -->
    <div class="axil-product-area bg-color-white axil-section-gap pb--50 pb_sm--30">
        <div class="container">
            <div class="section-title-wrapper">
                <span class="title-highlighter highlighter-primary"><i class="far fa-shopping-basket"></i> {{__('frontend.product_common_items')}}</span>
                <h2 class="title">{{__('frontend.product_related_items')}}</h2>
            </div>
            <div class="recent-product-activation slick-layout-wrapper--15 axil-slick-arrow arrow-top-slide">
                @forelse($relatedProducts as  $relatedProduct)
                <div class="slick-single-layout">
                    <div class="axil-product">
                        <div class="thumbnail">
                            <a href="{{route('product.details', $relatedProduct->code)}}">
                                <img src="{{$relatedProduct->feature_image}}" alt="{{$relatedProduct->name}}">
                            </a>
                            @if($relatedProduct->isFlashSaleActive())
                                <div class="label-block label-right">
                                    <div class="product-badget">{{$relatedProduct->flash_sale_amount}}</div>
                                </div>
                            @endif
                            <div class="product-hover-action">
                                <ul class="cart-action">
                                    <li class="wishlist"><a href="{{route('wishlist.add', $relatedProduct->code)}}"><i class="far fa-heart"></i></a></li>
                                    <li class="select-option"><a href="{{route('cart.add', $relatedProduct->code)}}">{{__('frontend.add_item_to_cart')}}</a></li>
                                    <li class="quickview"><a href="#" data-bs-toggle="modal"  onclick="getProductInfoForModal('{{$relatedProduct->code}}')" data-bs-target1="#quick-view-modal"><i class="far fa-eye"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="product-content">
                            <div class="inner">
                                <h5 class="title"><a href="{{route('product.details', $relatedProduct->code)}}">{{$relatedProduct->name}}</a></h5>
                                <div class="product-price-variant">
                                    @if($relatedProduct->isFlashSaleActive())
                                        <span class="price current-price">{{$relatedProduct->displayed_price_after_sale}}</span>
                                        <span class="price old-price">{{$relatedProduct->FrontendPrice}}</span>
                                    @else
                                        <span class="price current-price">{{$relatedProduct->FrontendPrice}}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                    <p>{{__('frontend.no_related_items_founded')}}</p>
                @endforelse
            </div>
        </div>
    </div>
    <!-- End Recently Viewed Product Area  -->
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
                                            <span class="price old-price flash-sale-old-price" id="put-old2-price-here"></span>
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
        function rateIs(rate){
            for (i = 1; i <= rate; i++){
                $("#rate-star-" + i).removeClass('fal').removeClass('fas').addClass('fas').css('color', '#ffca0f')
            }
            for (i = rate + 1; i <= 5; i++){
                $("#rate-star-" + i).removeClass('fal').removeClass('fas').addClass('fal').css('color', 'unset')
            }

            $('#rate-value').val(rate)
        }
    </script>
    <script>
        let activeAttributes = {};
        let activeAttributesOfCurrentProduct = @json($defaults);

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
                            $('#put-old2-price-here').html(data.data.price)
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
                        $('#put-cart-link').attr('href', cartLink)
                        $('#put-wishlist-link').attr('href', wishlistLink)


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
            options.forEach(item => {
                if (item.isDefault){
                    key = 'attr-' + item.attributeId
                    activeAttributes[key] = item.optionId;
                }
                html+=` <li id="__attr_${item.optionId}" onclick="getPrice(${item.optionId}, ${item.attributeId}, ${item.baseProductId})"  class="color-extra-01 ${item.isDefault ? 'active' : ''}"><span  style="border-color: ${item.isDefault ? item.value : 'red'}"><span class="color" style="background: ${item.value}"></span></span></li>`
            });
            html+= `</div></ul></div>`

            return html;
        }

        function getPrice(idToMakeActive, attributeId, baseProduct) {
            let newActiveAttributes = {...activeAttributes};
            newActiveAttributes['attr-' + attributeId] = idToMakeActive
            //console.log(activeAttributes, newActiveAttributes)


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
                            $('#put-old2-price-here').html(data.data.price)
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
                        $('#put-error-here').html('{{__("frontend.not_available")}}')
                        //alert('invalid / product with this prop is not found' + Object.values(newActiveAttributes))
                    }
                })
                .catch(err => console.log(err))

        }

        function drawAttributes(name, options) {
            let html = ` <div class="product-variation"><h6 class="title" style="margin-left:10px">${name}</h6><ul class="range-variant">`;
            options.forEach(item => {
                if (item.isDefault){
                    key = 'attr-' + item.attributeId
                    activeAttributes[key] = item.optionId;
                }
                html+=` <li id="__attr_${item.optionId}" onclick="getPrice(${item.optionId}, ${item.attributeId}, ${item.baseProductId})" class="${item.isDefault ? 'active' : ''}">${item.value}</li>`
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

    <script>
        function changeProductPrice(optionId, attributeId, baseProductId) {
            let quantity = $('#__attr_quantity').val() ?? 1

            let newAttributes = {...activeAttributesOfCurrentProduct};
            newAttributes['attr-' + attributeId] = optionId

            const formData = new FormData();
            formData.append('_token', $('meta[name=XSRF]').attr('content'));
            formData.append('quantity', quantity);
            formData.append('options', Object.values(newAttributes));
            fetch('{{route('product.pricing.quantity', 'id')}}'.replace('id', baseProductId), {
                method: 'POST',
                header: {
                    'Accept': 'application/json',
                },
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    $('#___attr_' + activeAttributesOfCurrentProduct['attr-' + attributeId]).removeClass('active')
                    activeAttributesOfCurrentProduct['attr-' + attributeId] = optionId
                    $('#___attr_' + optionId).addClass('active')
                    if(data.isValid){
                        let addToCartUrl = new URL($('#add-to-cart-link').attr('href'));
                        let params = new URLSearchParams(addToCartUrl.searchParams)
                        params.set('sku', data.sku)
                        $('#add-to-cart-link').attr('href', addToCartUrl.origin + addToCartUrl.pathname + '?' + params.toString()).off('click');
                        $('#put-error-here').html('')
                        $('#put-base-price-here').html(data.price)
                        if(data.has_impact){
                            $('#discount-area').css('display', 'unset').html('{{__('frontend.has_discount')}}' + data.discount)
                        }
                    }else{

                        $('#add-to-cart-link').on('click',function(event){
                            event.preventDefault();
                        });

                        $('#discount-area').css('display', 'none').html('')
                        $('#put-error-here').html('{{__("frontend.not_available")}}')
                    }
                })
                .catch(err => console.log(err))
        }


        function changeProductPrice2(qty){

            let addToCartUrl = new URL($('#add-to-cart-link').attr('href'));
            let params = new URLSearchParams(addToCartUrl.searchParams)
            params.delete('qty')
            params.set('qty', qty)
            $('#add-to-cart-link').attr('href', addToCartUrl.origin + addToCartUrl.pathname + '?' + params.toString())

            const formData = new FormData();
            formData.append('_token', $('meta[name=XSRF]').attr('content'));
            formData.append('quantity', qty);
            formData.append('options', Object.values(activeAttributesOfCurrentProduct));
            fetch('{{route('product.pricing.quantity', 'id')}}'.replace('id', '{{$product->id}}'), {
                method: 'POST',
                header: {
                    'Accept': 'application/json',
                },
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if(data.isValid){
                        $('#put-base-price-here').html(data.price)
                        $('#put-old-price-here').html(data.old_price)
                        if(data.has_impact){
                            //$('#discount-area').css('display', 'unset').html(`discount ${data.discount} %`)
                            $('#discount-area').css('display', 'unset').html('{{__('frontend.has_discount')}}' + data.discount)
                        }else{
                            $('#discount-area').css('display', 'none').html('')
                        }
                    }else{
                        $('#discount-area').css('display', 'none').html('')
                        $('#put-error-here').html('{{__("frontend.not_available")}}')
                    }
                })
                .catch(err => console.log(err))
        }

    </script>
    <script src="{{backend_assets('vendors/js/forms/validation/jquery.validate.min.js')}}"></script>
    <script src="https://www.google.com/recaptcha/api.js?render={{config('services.recaptcha.key')}}"></script>
    <script>

        $('#rateForm').validate({
            rules: {
                comment: {
                    required: true
                },
                name: {
                    required: true
                },
                email: {
                    required: true
                },
                rate: {
                    required: true
                },
            }
        });

        function onSubmit(token) {
            $('#recaptcha_token').val(token)

            $('#rateForm').submit();
        }
    </script>
@endsection
