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
                        <li class="axil-breadcrumb-item active" aria-current="page">{{__('frontend.terms_title')}}</li>
                    </ul>
                    {{-- <h1 class="title">{{__('frontend.terms_title')}}</h1> --}}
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

<!-- Start Return Policy Area  -->
<div class="axil-privacy-area axil-section-gap">
    <div class="container mt-4">
        <h2 class="text-center">{{ __('frontend.terms_title') }}</h2>
        
        <div class="mt-4">
            <h4>{{ __('frontend.terms.term_1') }}</h4>
            <ul>
                <li>{{ __('frontend.terms.term_1_options_1') }}</li>
                <li>{{ __('frontend.terms.term_1_options_2') }}</li>
            </ul>
        </div>
    
        <div class="mt-4">
            <h4>{{ __('frontend.terms.term_2') }}</h4>
            <ul>
                <li>{{ __('frontend.terms.term_2_options_1') }}</li>
                <li>{{ __('frontend.terms.term_2_options_2') }}</li>
                <li>{{ __('frontend.terms.term_2_options_3') }}</li>
                <li><strong>{{ __('frontend.terms.term_2_more_details') }}</strong></li>
            </ul>
        </div>
    
        <div class="mt-4">
            <h4>{{ __('frontend.terms.term_3') }}</h4>
            <p><strong>{{ __('frontend.terms.term_3_title') }}</strong></p>
            <ul>
                <li>{{ __('frontend.terms.term_3_options_1') }}</li>
                <li>{{ __('frontend.terms.term_3_options_2') }}</li>
                <li>{{ __('frontend.terms.term_3_options_3') }}</li>
                <li>{{ __('frontend.terms.term_3_options_4') }}</li>
            </ul>
        </div>
    
        <div class="mt-4">
            <h4>{{ __('frontend.terms.term_4') }}</h4>
            <ul>
                <li>{{ __('frontend.terms.term_4_options_1') }}</li>
                <li>{{ __('frontend.terms.term_4_options_2') }}</li>
                <li>{{ __('frontend.terms.term_4_options_3') }}</li>
                <li>{{ __('frontend.terms.term_4_options_4') }}</li>
                <li>{{ __('frontend.terms.term_4_options_5') }}</li>
            </ul>
        </div>

        <div class="mt-4">
            <h5>{{ __('frontend.terms.term_4_more_details') }}</h5>
           
        </div>
    </div>
    
</div>
<!-- End Return Policy Area  -->
@endsection

@section('service-area')
    @include('frontend.shared.service-area')
@endsection
