@extends('frontend.layouts.master')
@section('content')


    <!-- Start Wishlist Area  -->
    <div class="axil-wishlist-area axil-section-gap">
        <div class="container">
            <div class="product-table-heading">
                <h4 class="title">{{__('frontend.promotion_end_at', ['date' => $offer->expire_date])}}</h4>
            </div>
            <div class="table-responsive">
                <table class="table axil-product-table axil-wishlist-table">
                    <thead>
                    <tr>
                        <th scope="col" class="product-remove">{{__('frontend.offers_item_image')}}</th>
                        <th scope="col" class="product-thumbnail">{{__('frontend.offers_item_name')}}</th>
                        <th scope="col" class="product-title">{{__('frontend.offers_item_quantity')}}</th>
                        <th scope="col" class="product-price">{{__('frontend.offers_item_unit_price')}}</th>
                        <th scope="col" class="product-stock-status">{{__('frontend.offers_item_options')}}</th>
                        <th scope="col" class="product-add-cart"></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($offer->items as $item)
                        <tr>
                            @if(is_null($item->product->parent_id))
                                <td class="product-thumbnail"><a href="{{route('product.details', $item->product->code)}}"><img src="{{$item->product->feature_image}}" alt="{{$item->product->name}}"></a></td>
                                <td class="product-title"><a href="{{route('product.details', $item->product->code)}}">{{$item->product->name}}</a></td>
                                <td class="product-price" data-title="Price">{{$item->quantity}}</td>
                                <td class="product-price" data-title="Price">{{$item->product->frontendPrice}}</td>
                                <td class="product-subtotal"></td>
                            @else
                                <td class="product-thumbnail"><a href="{{route('product.details', $item->product->parentProduct->code)}}"><img src="{{$item->product->parentProduct->feature_image}}" alt="{{$item->product->name}}"></a></td>
                                <td class="product-title"><a href="{{route('product.details', $item->product->parentProduct->code)}}">{{$item->product->parentProduct->name}}</a></td>
                                <td class="product-price" data-title="Price">{{$item->quantity}}</td>
                                <td class="product-price" data-title="Price">
                                    @if($item->product->isSimple())
                                        {{$item->product->parentProduct->frontendPrice}}
                                    @else
                                        {{$item->product->childPrice()}}
                                    @endif
                                </td>
                                <td class="product-subtotal">
                                    @foreach($item->product->_attributes as $attr)
                                        <span class="title-highlighter highlighter-primary">
                                            <i class="far fa-tags"></i>
                                             {{$attr->option->attribute->name}} - {{$attr->option->name}}
                                        </span>
                                    @endforeach
                                </td>
                            @endif
                        </tr>
                    @endforeach
                    <tr>
                        <td>{{__('frontend.checkout_tax')}}</td>
                        <td>{{__('frontend.checkout_discount')}}</td>
                        <td>{{__('frontend.checkout_sub_total')}}</td>
                        <td>{{__('frontend.checkout_total')}}</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>{{$offer->tax_formatted}}</td>
                        <td>{{$offer->discount_formatted}}</td>
                        <td>{{money_with_currency($subTotal)}}</td>
                        <td>{{money_with_currency($total)}}</td>
                        <td class="product-add-cart"><a href="{{route('checkout.offers', $offer->id)}}" class="axil-btn btn-outline">{{__('frontend.process_checkout')}}</a></td>
                    </tr>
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
