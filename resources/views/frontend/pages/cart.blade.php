@extends('frontend.layouts.master')
@section('content')
    <!-- Start Cart Area  -->
    <div class="axil-product-cart-area axil-section-gap">
        <div class="container">
            <div class="axil-product-cart-wrap">
                <div class="product-table-heading">
                    <h4 class="title">{{__('frontend.cart_your_cart')}}</h4>
                    <a href="{{route('cart.remove', 'all')}}" class="cart-clear">{{__('frontend.cart_clear_all')}}</a>
                </div>
                <div class="table-responsive">
                    <table class="table axil-product-table axil-cart-table mb--40">
                        <thead>
                        <tr>
                            <th scope="col" class="product-remove"></th>
                            <th scope="col" class="product-thumbnail">{{__('frontend.cart_product')}}</th>
                            <th scope="col" class="product-title"></th>
                            <th scope="col" class="product-title">{{__('frontend.cart_quantity')}}</th>
                            <th scope="col" class="product-price">{{__('frontend.cart_price')}}</th>
                            {{--                            <th scope="col" class="product-quantity">{{__('frontend.cart_has_variant')}}</th>--}}
                            <th scope="col" class="product-subtotal">{{__('frontend.cart_variants')}}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($items as $item)
                            <tr>
                                <td class="product-remove"><a href="{{route('cart.remove', $item->code)}}" class="remove-wishlist"><i class="fal fa-times"></i></a></td>
                                <td class="product-thumbnail"><a href="{{route('product.details', $item->code)}}"><img src="{{$item->feature_image}}" alt="{{$item->name}}"></a></td>
                                <td class="product-title"><a href="{{route('product.details', $item->code)}}">{{$item->name}}
                                        <span class="title-highlighter highlighter-primary" @if(!$item->hasImpact) style="display: none" @endif>
                                            <i class="far fa-tags"></i>
                                            <span id="put-discount-here-{{$item->id}}">@if($item->hasImpact) discount {{$item->discount}} % @endif</span>
                                        </span>
                                    </a></td>
                                <td class="product-quantity" data-title="Qty">
                                    <div class="pro-qty">
                                        <input type="number" class="quantity-input" onchange="changeQuantity('{{$item->id}}', this.value)" value="{{session('cart')[$item->id]['qty']}}">
                                    </div>
                                </td>

                                @if ($item->isStandAloneProduct() || $item->isSimple())
                                    @if($item->isFlashSaleActive())
                                        <td>
                                            <span class="product-price flash-sale-old-price" data-title="Price">{{$item->FrontendPrice}}</span>
                                            <br>
                                            <span class="product-price current-price" data-title="Price">{{$item->displayed_price_after_sale}}</span>
                                        </td>
                                    @else
                                        <td class="product-price" data-title="Price">{{$item->frontendPrice}}</td>
                                    @endif
                                @else
                                    @php
                                    $unitPrice = optional($item->childs->first())->childPrice(false);
                                    $price = $item->applyFlashSale($unitPrice);
                                    $price = sprintf('%s %s', isRtl() ? $price : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $price);

                                     @endphp
                                    <td class="product-price" data-title="Price">{{$price}}</td>
                                @endif
                                {{--                                <td class="product-price">--}}
                                {{--                                @if(!$item->isSimple())--}}
                                {{--                                    <i class="fas fa-sharp fa-solid fa-check-circle text-success"></i>--}}
                                {{--                                @else--}}
                                {{--                                    <i class="fas fa-sharp fa-solid fa-times-circle text-danger"></i>--}}
                                {{--                                @endif--}}
                                {{--                                </td>--}}
                                @if($item->isSimple())
                                    <td class="product-subtotal"></td>
                                @else
                                    <td class="product-subtotal">
                                        @foreach(optional($item->childs->first())->_attributes ?? [] as $attr)
                                            <span class="title-highlighter highlighter-primary">
                                            <i class="far fa-tags"></i>
                                             {{$attr->option->attribute->name}} - {{$attr->option->name}}
                                        </span>
                                        @endforeach
                                    </td>
                                @endif



                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="cart-update-btn-area">
                            <div class="input-group product-cupon newsletter-form">
                                <input  placeholder="{{__('frontend.apply_coupon')}}" value="{{session('cart.coupon.code', '')}}" id="coupon_code" type="text">
                                <div class="product-cupon-btn">
                                    <button type="button" id="apply_coupon_code" onclick="applyCoupon()" class="axil-btn btn-outline">{{__('frontend.apply')}}</button>
                                </div>
                            </div>
                            <span class="text-danger error d-none" id="show-coupon-validation-error">{{__('frontend.invalid_coupon')}}</span>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-7 offset-xl-7 offset-lg-5">
                        <div class="axil-order-summery mt--30">
                            <h5 class="title mb--20">{{__('frontend.cart_order_summary')}}</h5>
                            <div class="summery-table-wrap">
                                <table class="table summery-table mb--30">
                                    <tbody>
                                    <tr class="order-subtotal">
                                        <td>{{__('frontend.cart_sub_total')}}</td>
                                        <td id="put-subtotal-here">{{$subTotal}}</td>
                                    </tr>
                                    <tr class="order-tax">
                                        <td>{{__('frontend.cart_tax')}}</td>
                                        <td id="put-tax-here">{{$tax}}</td>
                                    </tr>
                                    <tr class="order-shipping">
                                        <td>{{__('frontend.cart_shipping')}}</td>
                                        <td>
                                            <div class="input-group">
                                                {{--                                                <input type="radio" id="radio1" name="shipping" checked>--}}
                                                <label id="put-shipping-here" for="radio1">{{$shipping}}</label>
                                            </div>
                                            {{--                                            --}}{{--                                            <div class="input-group">--}}
                                            {{--                                            --}}{{--                                                <input type="radio" id="radio1" name="shipping" checked>--}}
                                            {{--                                            --}}{{--                                                <label for="radio1">Free Shippping</label>--}}
                                            {{--                                            --}}{{--                                            </div>--}}
                                            {{--                                            --}}{{--                                            <div class="input-group">--}}
                                            {{--                                            --}}{{--                                                <input type="radio" id="radio2" name="shipping">--}}
                                            {{--                                            --}}{{--                                                <label for="radio2">Local: $35.00</label>--}}
                                            {{--                                            --}}{{--                                            </div>--}}
                                            {{--                                            --}}{{--                                            <div class="input-group">--}}
                                            {{--                                            --}}{{--                                                <input type="radio" id="radio3" name="shipping">--}}
                                            {{--                                            --}}{{--                                                <label for="radio3">Flat rate: $12.00</label>--}}
                                            {{--                                            --}}{{--                                            </div>--}}
                                        </td>
                                    </tr>


                                    <tr class="order-tax d-none" id="coupon-details">
                                        <td>{{__('frontend.coupon_discount')}}</td>
                                        <td id="put-coupon-here"></td>
                                    </tr>

                                    <tr class="order-total">
                                        <td>{{__('frontend.cart_total')}}</td>
                                        <td id="put-total-here" class="order-total-amount">{{$total}}</td>
                                    </tr>
                                    @if(strlen($cod_vat) > 10)
                                        <tr class="order-tax">
                                            <td colspan="2" id="put-cod_tax-here">{{$cod_vat}}</td>
                                        </tr>
                                    @endif

                                    </tbody>
                                </table>
                            </div>

                            <a href="{{route('checkout')}}" class="axil-btn btn-bg-primary checkout-btn">{{__('frontend.process_to_checkout')}}</a>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
    <!-- End Cart Area  -->
@endsection
@section('js')
    <script>
        let couponAlreadyApplied = false;
        function cancelCoupon(withError = false) {
            couponAlreadyApplied = false;

            if(withError){
                $('#show-coupon-validation-error').removeClass('d-none')
                $('#coupon_code').attr('disabled', false)
            }else{
                $('#coupon_code').val('').attr('disabled', false)
            }
            $('#apply_coupon_code').attr('disabled', false)
            $('#coupon-details').addClass('d-none')
            $('#put-coupon-here').html('')

            fetch('{{route('coupon.cancel')}}', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector("meta[name='XSRF']").getAttribute("content"),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                }
            }).then(res => res.json()).then(data => {
                if(data.is_valid){
                    $('#put-tax-here').html(data.tax)
                    $('#put-total-here').html(data.total)
                    $('#put-subtotal-here').html(data.subTotal)
                }else{
                    document.location.reload();
                }
            }).catch(err => {document.location.reload();})
        }

        function applyCoupon(enforceApply = false, withError = true){
            let coupon = $('#coupon_code').val();
            if(coupon && coupon.length > 0 && (!couponAlreadyApplied || enforceApply)){
                fetch('{{route('coupon.apply')}}', {
                    method: 'POST',
                    body: JSON.stringify({
                        coupon: coupon
                    }),
                    headers:{
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector("meta[name='XSRF']").getAttribute("content"),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    }
                }).then(res => res.json()).then(data => {
                    if(data.is_valid){
                        couponAlreadyApplied = true;
                        $('#show-coupon-validation-error').addClass('d-none')
                        $('#coupon-details').removeClass('d-none')
                        $('#put-coupon-here').html(`${data.total_discount} <button class="axil-btn btn-bg-primary" style="padding: 2px 2px; margin: 0px 10px; width: 50%; " onclick="cancelCoupon()"> <i class="fa fa-trash"></i></button>`);
                        $('#put-subtotal-here').html(data.old_subtotal)
                        $('#put-total-here').html(data.total)
                        $('#put-tax-here').html(data.new_tax)
                        $('#coupon_code').attr('disabled', true)
                        $('#apply_coupon_code').attr('disabled', true)
                    }else{
                        cancelCoupon(withError)
                    }
                }).catch(err => {cancelCoupon()})
            }else{
                $('#show-coupon-validation-error').removeClass('d-none')
            }
        }

        function changeQuantity(baseProductId, qty, cancelCoupon = false){
            const formData = new FormData();
            formData.append('_token', $('meta[name=XSRF]').attr('content'));
            formData.append('quantity', qty);
            fetch('{{route('product.pricing.quantity.change', 'id')}}'.replace('id', baseProductId + (cancelCoupon ? '?no-coupon=1' : '')), {
                method: 'POST',
                header: {
                    'Accept': 'application/json',
                },
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if(data.isValid){
                        $('#put-cod_tax-here').html(data.cod_vat)
                        $('#put-tax-here').html(data.tax)
                        $('#put-total-here').html(data.total)
                        $('#put-subtotal-here').html(data.subTotal)
                        $('#put-shipping-here').html(data.shipping)
                        if(data.has_impact){
                            $('#put-discount-here-'+ baseProductId).html(`discount ${data.discount} %`).parent().css('display', 'unset')
                        }else{
                            $('#put-discount-here-'+ baseProductId).html(``).parent().css('display', 'none')
                        }
                        if(!cancelCoupon){
                            applyCoupon(true);
                        }
                    }else{
                        document.location.reload();
                    }
                })
                .catch(err => console.log(err))
        }

        @if(session()->has('cart.coupon.id') && session()->has('cart.coupon.code'))
            applyCoupon(false, false);
        @endif
    </script>
@endsection
