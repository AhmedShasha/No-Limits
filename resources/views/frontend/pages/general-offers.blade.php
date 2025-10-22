@extends('frontend.layouts.master')
@section('content')


    <!-- Start Wishlist Area  -->
    <div class="axil-wishlist-area axil-section-gap">
        <div class="container">
            <div class="product-table-heading">
                <h4 class="title">{{__('frontend.offers_content')}}</h4>
            </div>
            <div class="table-responsive">
                <table class="table axil-product-table axil-wishlist-table">
                    <thead>
                    <tr>
                        <th scope="col" class="product-remove">{{__('frontend.offers_item_image')}}</th>
                        <th scope="col" class="product-remove">{{__('frontend.offers_item_name')}}</th>
                        <th scope="col" class="product-remove">{{__('frontend.offers_item_quantity')}}</th>
                        <th scope="col" class="product-remove">{{__('frontend.offers_item_unit_price')}}</th>
                        <th scope="col" class="product-remove">{{__('frontend.offers_add_item_to_cart')}}</th>
                        <th scope="col" class="product-add-cart"></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($offer->items as $item)
                        <tr>
                                <td class="product-thumbnail"><a href="{{route('product.details', $item->product->code)}}"><img src="{{$item->product->feature_image}}" alt="{{$item->product->name}}"></a></td>
                                <td class="product-title"><a href="{{route('product.details', $item->product->code)}}">{{$item->product->name}}</a></td>
                                <td class="product-price" data-title="Price">{{$item->quantity}}</td>
                            <td>
                                <div class="product-price-variant">
                                @if($item->product->isFlashSaleActive())
                                    <span class="price old-price flash-sale-old-price">{{$item->product->FrontendPrice}}</span>
                                      <br>
                                    <span class="price current-price">{{$item->product->displayed_price_after_sale}}</span>
                                @else
                                    <span class="price current-price">{{$item->product->FrontendPrice}}</span>
                                @endif
                                </div>

                            </td>

                                <td class="product-add-cart"><a href="{{route('cart.add', ['product' => $item->product->code, 'qty' => $item->quantity])}}" class="axil-btn btn-outline">{{__('frontend.offers_add_item_to_cart')}}</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- End Wishlist Area  -->

@endsection

@section('service-area')
    @include('frontend.shared.service-area')
@endsection
