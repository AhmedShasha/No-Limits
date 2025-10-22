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
                            <li class="axil-breadcrumb-item active" aria-current="page">{{__('frontend.pages.privacy_policy')}}</li>
                        </ul>
                        <h1 class="title">{{__('frontend.privacy_policy_title')}}</h1>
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

    <!-- Start Privacy Policy Area  -->
    <div class="axil-privacy-area axil-section-gap">
        <div class="container">
            <div class="row">
                <div class="col-lg-10">
                    <div class="axil-privacy-policy">
                        <span class="policy-published">{{__('frontend.privacy_policy_published_date')}}</span>

                        @for($i = 0; $i < config('frontend.privacy.total', 0); $i++)
                        <h4 class="title">{{__('frontend.privacy.title_' . $i)}}</h4>
                        <p>{{__('frontend.privacy.description_' . $i)}}</p>
                         @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Privacy Policy Area  -->
@endsection


@section('service-area')
    @include('frontend.shared.service-area')
@endsection
