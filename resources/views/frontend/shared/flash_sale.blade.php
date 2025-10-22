
<!-- Start Best Sellers Product Area  -->
<div class="axil-best-seller-product-area bg-color-white axil-section-gap pb--0">
    <div class="container">
        <div class="product-area pb--50">
            <div class="d-md-flex align-items-end flash-sale-section">
                <div class="section-title-wrapper">
                    <span class="title-highlighter highlighter-primary"><i class="far fa-shopping-basket"></i> {{__('frontend.today')}}</span>
                    <h2 class="title">{{__('frontend.flash_deals')}}</h2>
                </div>
                <div class="sale-countdown countdown"></div>
            </div>
            <div class="new-arrivals-product-activation-2 slick-layout-wrapper--15 axil-slick-arrow arrow-top-slide product-slide-mobile">

                @foreach($sale['flashSaleProducts'] as $product)
                    <div class="slick-single-layout text-center">
                        <div class="axil-product product-style-three">
                            <div class="thumbnail">
                                <a href="{{route('product.details', $product->code)}}">
                                    <img data-sal="fade" data-sal-delay="400" data-sal-duration="1500"  src="{{$product->feature_image}}" alt="{{$product->name}} image">
                                </a>

                                @if($product->isFlashSaleActive())
                                    <div class="label-block label-right">
                                        <div class="product-badget">{{$product->flash_sale_amount}}</div>
                                    </div>
                                @endif

                                <div class="product-hover-action">
                                    <ul class="cart-action">
                                        <li class="quickview"><a href="#" data-bs-toggle="modal" onclick="getProductInfoForModal('{{$product->code}}')" data-bs-target1="#quick-view-modal"><i class="far fa-eye"></i></a></li>
                                        <li class="select-option"><a href="{{route('product.details', $product->code)}}">{{__('frontend.select_option')}}</a></li>
                                        <li class="wishlist"><a href="{{route('wishlist.add', $product->code)}}"><i class="far fa-heart"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="product-content">
                                <div class="inner">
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

                @endforeach
            </div>
        </div>
    </div>
</div>
<!-- End  Best Sellers Product Area  -->

