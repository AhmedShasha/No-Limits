@extends('frontend.layouts.master')

@section('content')

    <div class="axil-checkout-area axil-section-gap">
        <div class="container">

            <form id="checkoutForm" action="{{route('pay')}}" method="post">
                @csrf
                <input type="hidden" id="recaptcha_token" name="recaptcha">
                <div class="row">
                    <div class="col-lg-6">
{{--                        <div class="axil-checkout-notice">--}}
{{--                            <div class="axil-toggle-box">--}}
{{--                                <div class="toggle-bar"><i class="fas fa-user"></i> Returning customer? <a href="javascript:void(0)" class="toggle-btn">Click here to login <i class="fas fa-angle-down"></i></a>--}}
{{--                                </div>--}}
{{--                                <div class="axil-checkout-login toggle-open">--}}
{{--                                    <p>If you didn't Logged in, Please Log in first.</p>--}}
{{--                                    <div class="signin-box">--}}
{{--                                        <div class="form-group">--}}
{{--                                            <label>Email</label>--}}
{{--                                            <input type="email" class="form-control" name="email">--}}
{{--                                        </div>--}}
{{--                                        <div class="form-group">--}}
{{--                                            <label>Password</label>--}}
{{--                                            <input type="password" class="form-control" name="password">--}}
{{--                                        </div>--}}
{{--                                        <div class="form-group mb--0">--}}
{{--                                            <button type="submit" class="axil-btn btn-bg-primary submit-btn">Sign In</button>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                        <div class="axil-checkout-billing">
                            <h4 class="title mb--40">{{__('frontend.checkout_shipping_details')}}</h4>
                            <div class="form-group">
                                <label>{{__('frontend.checkout_shipping_country')}}<span>*</span></label>
                                <select id="Region" name="country">
                                    @foreach($countries as $country)
                                        <option value="{{$country->name}}" @if($country->name === old('country', $me->shipping('country'))) selected @endif>{{$country->name}}</option>
                                    @endforeach
                                </select>
                                @error('country')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label> {{__('frontend.checkout_shipping_street_address')}}<span>*</span></label>
                                <input type="text" id="address1" name="address1" class="mb--15" value="{{old('address1', $me->shipping('address1'))}}">
                                <input type="text" id="address2" name="address2" value="{{old('address2', $me->shipping('address2'))}}">
                                @error('address1')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>{{__('frontend.checkout_shipping_city')}} <span>*</span></label>
                                <input type="text" id="town" name="city" value="{{old('city', $me->shipping('city'))}}">
                                @error('city')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>{{__('frontend.checkout_shipping_phone')}} <span>*</span></label>
                                <input type="tel" id="phone" name="phone" value="{{old('phone', $me->shipping('phone'))}}">
                                @error('phone')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>{{__('frontend.checkout_shipping_note')}}</label>
                                <textarea id="notes" rows="2" name="note">{{old('note', $me->shipping('note'))}}</textarea>
                                @error('note')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <div class="row align-items-center">
                                    <div class="col-md-10" style="padding: 0px 15px">
                                        <label for="coupon_code" class="form-label">{{__('frontend.coupon_code')}}</label>
                                        <input
                                            type="text"
                                            id="coupon_code"
                                            name="coupon"
                                            class="form-control"
                                            placeholder="{{__('frontend.apply_coupon')}}"
                                            value="{{session('cart.coupon.code', '')}}">
                                    </div>
                                    <div class="col-md-2 newsletter-form" style="padding: unset!important;">
                                        <button
                                            id="apply_coupon_code"
                                            type="button"
                                            onclick="applyCoupon()"
                                            class="axil-btn btn-bg-primary1 checkout-btn1">
                                            {{__('frontend.apply')}}
                                        </button>
                                    </div>
                                </div>
                                <span class="text-danger error d-none" id="show-coupon-validation-error">{{__('frontend.invalid_coupon')}}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">

                        @error('method')
                        <div class="alert alert-success">
                            {{$message}}
                        </div>
                        @enderror
                        @if(session()->has('success'))
                            <div class="alert alert-success">
                                {{session('success')}}
                            </div>
                        @endif
                        @if(session()->has('error'))
                            <div class="alert alert-danger">
                                {{session('error')}}
                            </div>
                        @endif
                        <div class="axil-order-summery order-checkout-summery">
                            <h5 class="title mb--20">{{__('frontend.checkout_your_order')}}</h5>
                            <div class="summery-table-wrap">
                                <table class="table summery-table">
                                    <thead>
                                    <tr>
                                        <th>{{__('frontend.checkout_product')}}</th>
                                        <th>{{__('frontend.checkout_sub_total')}}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($items as $item)
                                        <tr class="order-product">
                                            <td>
                                                @if(is_null($item->parent_id))
                                                    {{$item->name}}
                                                    @else
                                                    {{$item->parentProduct->name}}
                                                @endif
                                                <span class="quantity">x{{$item->total_quantity}}</span></td>
                                            <td id="put-product-price-here-{{$item->id}}">
                                                {{money_with_currency($item->price_with_quantity)}}
                                            </td>
                                        </tr>
                                    @endforeach


                                    <tr class="order-subtotal">
                                        <td>{{__('frontend.checkout_sub_total')}}</td>
                                        <td id="put-subtotal-here">{{$subTotal}}</td>
                                    </tr>
                                    <tr class="order-subtotal">
                                        <td>{{__('frontend.checkout_tax')}}</td>
                                        <td id="put-tax-here">{{$tax}}</td>
                                    </tr>
{{--                                    <tr class="order-subtotal" id="cod_tax"  style="display: none">--}}
{{--                                        <td>{{__('frontend.checkout_cod_tax')}}</td>--}}
{{--                                        <td>{{$cod_vat}}</td>--}}
{{--                                    </tr>--}}
                                    <tr class="order-subtotal">
                                        <td>{{__('frontend.checkout_shipping')}}</td>
                                        <td>{{$shipping}}</td>
                                    </tr>
                                    <tr class="order-tax d-none" id="coupon-details">
                                        <td>{{__('frontend.coupon_discount')}}</td>
                                        <td id="put-coupon-here"></td>
                                    </tr>

                                    <tr class="order-total">
                                        <td>{{__('frontend.checkout_total')}}</td>
                                        <td class="order-total-amount" id="total_value">{{$total}}</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="order-payment-method">

                                @foreach(country_payment_method() as $method => $alias)
                                    <div class="single-payment">
                                        <div class="input-group">
                                            <input onchange="isCod('{{$method}}')" class="payment_method_identifier" type="radio" @if(old('method', 'cod') === $method) checked @endif id="radio-{{$method}}" name="method" value="{{$method}}">
                                            <label for="radio-{{$method}}">{{$alias}}</label>
                                        </div>
                                    </div>
                                @endforeach

                            </div>
                            <button
                                data-sitekey="{{config('services.recaptcha.key')}}"
                                data-callback='onSubmit'
                                data-action='submit'
                                type="submit" class="axil-btn btn-bg-primary checkout-btn g-recaptcha" id="checkout-btn-submit">{{__('frontend.cart_process_to_checkout')}}</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection


@section('service-area')
    @include('frontend.shared.service-area')
@endsection

@section('js')
    <script src="https://www.google.com/recaptcha/api.js?render={{config('services.recaptcha.key')}}"></script>
    <script>
        $(document).ready(function (){
            if($('.payment_method_identifier:checked').val()){
                $('#cod_tax').css('display', 'contents')
                $('#total_value').html('{{$total_with_cod}}')
                $('#checkout-btn-submit').html('{{__('frontend.cart_process_to_complete_order')}}')
            }else{
                $('#cod_tax').css('display', 'none')
                $('#total_value').html('{{$total}}')
                $('#checkout-btn-submit').html('{{__('frontend.cart_process_to_checkout')}}')
            }
        })

        function isCod(method){
            if (method === 'cod'){
                {{--
                $('#cod_tax').css('display', 'contents')
                $('#total_value').html('{{$total_with_cod}}')
                --}}
                $('#checkout-btn-submit').html('{{__('frontend.cart_process_to_complete_order')}}')
            }else{
                {{--
                $('#cod_tax').css('display', 'none')
                $('#total_value').html('{{$total}}')
                --}}
                $('#checkout-btn-submit').html('{{__('frontend.cart_process_to_checkout')}}')
            }
        }
    </script>

    <script>
        function onSubmit(token) {
            $('#recaptcha_token').val(token)
            $('#checkoutForm').submit();
        }

        let couponAlreadyApplied = false;

        function cancelCoupon(withError = false) {
            couponAlreadyApplied = false;

            if(withError){
                $('#show-coupon-validation-error').removeClass('d-none')
                $('#coupon_code').attr('readonly', false)
            }else{
                $('#coupon_code').val('').attr('readonly', false)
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
                    $('#total_value').html(data.total)
                    $('#put-tax-here').html(data.tax)
                    $('#put-subtotal-here').html(data.subTotal)
                    if (typeof data.prices === "object" && data.prices !== null) {
                        Object.entries(data.prices).forEach(([key, value]) => {
                            $(`#put-product-price-here-${key}`).html(value.price)
                        });
                    }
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
                        $('#total_value').html(data.total)
                        $('#put-tax-here').html(data.new_tax)
                        $('#put-subtotal-here').html(data.old_subtotal)
                        $('#apply_coupon_code').attr('disabled', true)
                        $('#coupon_code').attr('readonly', true)
                        if (typeof data.prices === "object" && data.prices !== null) {
                            Object.entries(data.prices).forEach(([key, value]) => {
                                $(`#put-product-price-here-${key}`).html(value.price)
                            });
                        }
                    }else{
                        cancelCoupon(withError);
                    }
                }).catch(err => { cancelCoupon() })
            }
        }

        @if(session()->has('cart.coupon.id') && session()->has('cart.coupon.code'))
            applyCoupon(false, false);
        @endif
    </script>
@endsection
