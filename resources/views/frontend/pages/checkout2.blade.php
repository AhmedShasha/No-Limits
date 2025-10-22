@extends('frontend.layouts.master')

@section('content')
    <div class="axil-checkout-area axil-section-gap">
        <div class="container">
            <form id="checkoutForm" action="{{route('pay.offer', $offer->id)}}" method="post">
                @csrf

                <input type="hidden" id="recaptcha_token" name="recaptcha">

                <div class="row">
                    <div class="col-lg-6">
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
                                            <td> {{$item['name']}}
                                                <span class="quantity">x{{$item['quantity']}}</span></td>
                                            <td>
                                                {{money_with_currency($item['price'])}}
                                            </td>
                                        </tr>
                                    @endforeach


                                    <tr class="order-subtotal">
                                        <td>{{__('frontend.checkout_sub_total')}}</td>
                                        <td>{{$subTotal}}</td>
                                    </tr>
                                    <tr class="order-subtotal">
                                        <td>{{__('frontend.checkout_tax')}}</td>
                                        <td>{{$tax}}</td>
                                    </tr>
{{--                                    <tr class="order-subtotal" id="cod_tax"  style="display: none">--}}
{{--                                        <td>{{__('frontend.checkout_cod_tax')}}</td>--}}
{{--                                        <td>{{$cod_vat}}</td>--}}
{{--                                    </tr>--}}
                                    <tr class="order-subtotal" id="discount">
                                        <td>{{__('frontend.checkout_discount')}}</td>
                                        <td>{{$discount}}</td>
                                    </tr>
                                    <tr class="order-subtotal">
                                        <td>{{__('frontend.checkout_shipping')}}</td>
                                        <td>{{$shipping}}</td>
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
    </script>
@endsection
