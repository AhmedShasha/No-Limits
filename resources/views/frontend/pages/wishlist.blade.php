@extends('frontend.layouts.master')
@section('content')


    <!-- Start Wishlist Area  -->
    <div class="axil-wishlist-area axil-section-gap">
        <div class="container">
            <div class="product-table-heading">
                <h4 class="title">{{__('frontend.my_wishlist_title', ['app' => setting('website_name')])}}</h4>
            </div>
            <div class="table-responsive">
                <table class="table axil-product-table axil-wishlist-table">
                    <thead>
                    <tr>
                        <th scope="col" class="product-remove"></th>
                        <th scope="col" class="product-thumbnail">{{__('frontend.order_details_product')}}</th>
                        <th scope="col" class="product-title"></th>
                        <th scope="col" class="product-price">{{__('frontend.offers_item_unit_price')}}</th>
                        <th scope="col" class="product-stock-status">{{__('frontend.offers_item_options')}}</th>
                        <th scope="col" class="product-add-cart"></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td class="product-remove"><a href="{{route('wishlist.remove', $item->code)}}" class="remove-wishlist"><i class="fal fa-times"></i></a></td>
                            <td class="product-thumbnail"><a href="{{route('product.details', $item->code)}}"><img src="{{$item->feature_image}}" alt="{{$item->name}}"></a></td>
                            <td class="product-title"><a href="{{route('product.details', $item->code)}}">{{$item->name}}</a></td>
                            @if($item->isFlashSaleActive())
                               <td>
                                   <span class="product-price flash-sale-old-price">{{$item->FrontendPrice}}</span>
                                   <br>
                                   <span class="product-price current-price">{{$item->displayed_price_after_sale}}</span>
                               </td>
                            @else
                                <td class="product-price" data-title="Price">{{$item->frontendPrice}}</td>
                            @endif
{{--                            <td class="product-price">--}}
{{--                                @if(!$item->isSimple())--}}
{{--                                    <i class="fas fa-sharp fa-solid fa-check-circle text-success"></i>--}}
{{--                                @else--}}
{{--                                    <i class="fas fa-sharp fa-solid fa-times-circle text-danger"></i>--}}
{{--                                @endif--}}
{{--                            </td>--}}
                            @if($item->isSimple())
                                <td class="product-subtotal">-</td>
                            @else
                                <td class="product-subtotal">
                                    @foreach($item->def->_attributes as $attr)
                                        <span class="title-highlighter highlighter-primary">
                                            <i class="far fa-tags"></i>
                                             {{$attr->option->attribute->name}} - {{$attr->option->name}}
                                        </span>
                                    @endforeach
                                </td>
                            @endif
                            <td class="product-add-cart"><a href="{{route('cart.add', $item->code)}}" class="axil-btn btn-outline">{{__('frontend.offers_add_item_to_cart')}}</a></td>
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
