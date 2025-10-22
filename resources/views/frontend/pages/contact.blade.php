@extends('frontend.layouts.master')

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
                        <li class="axil-breadcrumb-item active" aria-current="page">{{__('frontend.pages.contact')}}</li>
                    </ul>
                    <h1 class="title">{{__('frontend.contact_us_title')}}</h1>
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

<!-- Start Contact Area  -->
<div class="axil-contact-page-area axil-section-gap">
    <div class="container">
        <div class="axil-contact-page">
            <div class="row row--30">
                <div class="col-lg-8">
                    <div class="contact-form">
                        @if(session()->has('contactResponse'))
                            <div class="alert alert-{{session('contactResponse.type')}}">
                                {{session('contactResponse.message')}}
                            </div>
                        @endif
                        <h3 class="title mb--10">{{__('frontend.contact_us_welcome_message')}}</h3>
{{--                        <p>{{__('frontend.contact_us_welcome_description')}}</p>--}}
                        <form id="contact-form" method="post" action="{{route('contact')}}" class="axil-contact-form1">
                            @csrf
                            <input type="hidden" name="recaptcha" id="recaptcha_token">
                            <div class="row row--10">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="contact-name">{{__('frontend.contact_us_name')}} <span>*</span></label>
                                        <input type="text" name="name" value="{{old('name')}}" id="contact-name">
                                        @error('name')
                                        <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="contact-phone">{{__('frontend.contact_us_phone')}} <span>*</span></label>
                                        <input type="text" name="phone" value="{{old('phone')}}" id="contact-phone">
                                        @error('phone')
                                        <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="contact-email">{{__('frontend.contact_us_email')}} <span>*</span></label>
                                        <input type="email" name="email" value="{{old('email')}}" id="contact-email">
                                        @error('email')
                                        <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="contact-message">{{__('frontend.contact_us_message')}}</label>
                                        <textarea name="message" id="contact-message" cols="1" rows="2">{{old('message')}}</textarea>
                                        @error('message')
                                        <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </form>
                            <div class="col-12">
                                <div class="form-group mb--0">
                                    <button
                                        data-sitekey="{{config('services.recaptcha.key')}}"
                                        data-callback='onSubmit'
                                        data-action='submit'
                                        name="submit" type="submit" id="submit" class="axil-btn btn-bg-primary g-recaptcha">{{__('frontend.contact_us_send_message')}}</button>
                                </div>
                            </div>

                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="contact-location mb--40">
                        <h4 class="title mb--20">{{__('frontend.contact_us_our_store')}}</h4>
                        <span class="address mb--10">{!! @json_decode(setting('street'), true)[app()->getLocale()] !!}</span>
                        <span class="phone">{{__('frontend.contact_us_our_store_phone')}}: {!! setting('phone') !!}</span>
                        <span class="email">{{__('frontend.contact_us_our_store_email')}}: {{setting('sales_email')}}</span>
                    </div>


{{--                    <div class="contact-career mb--40">--}}
{{--                        <h4 class="title mb--20">Careers</h4>--}}
{{--                        <p>Instead of buying six things, one that you really like.</p>--}}
{{--                    </div>--}}
                    <div class="opening-hour">
                        <h4 class="title mb--20">{{__('frontend.contact_us_our_store_opening_hours')}}:</h4>
                        <p>Saturday to Wednesday: 10am - 6pm
                            <br> Holidays: Thursday & Friday
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Start Google Map Area  -->
        <div class="axil-google-map-wrap axil-section-gap pb--0">
            <div class="mapouter">
                <div class="gmap_canvas">
                    <iframe width="1080" height="500" id="gmap_canvas" src="https://maps.google.com/maps?q={{sprintf('%s,%s', setting('lat'), setting('long'))}}&t=&z=13&ie=UTF8&iwloc=&output=embed"></iframe>
                </div>
            </div>
        </div>
        <!-- End Google Map Area  -->
    </div>
</div>
<!-- End Contact Area  -->
@endsection


@section('service-area')
    @include('frontend.shared.service-area')
@endsection

@include('frontend.shared.recaptcha', [
    'formIdentifier' => 'contact-form'
])
