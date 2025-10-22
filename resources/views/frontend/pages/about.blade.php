
@extends('frontend.layouts.master')
@section('content')
    <div class="axil-breadcrumb-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-8">
                    <div class="inner">
                        <ul class="axil-breadcrumb">
                            <li class="axil-breadcrumb-item"><a href="{{route('home')}}">{{__('frontend.pages.home')}}</a></li>
                            <li class="separator"></li>
                            <li class="axil-breadcrumb-item active" aria-current="page">{{__('frontend.pages.about_us')}}</li>
                        </ul>
                        <h1 class="title">{{__('frontend.about_our_store')}}</h1>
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

    <!-- Start About Area  -->
    <div class="axil-about-area about-style-1 axil-section-gap ">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-4 col-lg-6">
                    <div class="about-thumbnail">
                        <div class="thumbnail">
                            <img src="{{frontend_assets_image('Vector Smart Object no limits.png')}}" alt="About Us">
                        </div>
                    </div>
                </div>
                <div class="col-xl-8 col-lg-6">
                    <div class="about-content content-right">
                        <span class="title-highlighter highlighter-primary2"> <i class="far fa-shopping-basket"></i>{{__('frontend.about_store')}}</span>
                        <h3 class="title">{{__('frontend.about_store_title')}}</h3>
                        <span class="text-heading">{{__('frontend.about_store_description_1')}}</span>
                        <div class="row">
                            <div class="col-xl-6">
                                <p>{{__('frontend.about_store_description_2')}}</p>
                            </div>
                            <div class="col-xl-6">
                                <p class="mb--0">{{__('frontend.about_store_description_3')}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End About Area  -->

    <!-- Start About Area  -->

    <!-- End About Area  -->

    <!-- Start Team Area  -->

    <!-- End Team Area  -->

    <!-- Start About Area  -->
    <div class="axil-about-area about-style-2">
        <div class="container">
            @foreach(config('frontend.about.features') as $index => $section)
                @if($index % 2 === 0)
                    <div class="row align-items-center mb--80 mb_sm--60 mb-5">
                        <div class="col-lg-5">
                            <div class="about-thumbnail">
                                <img src="{{frontend_assets_image('about/' . config("frontend.about.features.{$index}.image"))}}" alt="{{__("frontend.features.sections.0.feature_{$index}_title")}}">
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="about-content content-right">
{{--                                <span class="subtitle">{{__('frontend.features.feature_1_name')}}</span>--}}
                                <h4 class="title">{{__("frontend.features.sections.0.feature_{$index}_title")}}</h4>
                                <p>{{__("frontend.features.sections.0.feature_{$index}_description")}}</p>
{{--                                <a href="{{route('home')}}" class="axil-btn btn-outline">{{__('frontend.features.feature_1_button_title')}}</a>--}}
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="row align-items-center mt-2 mb-5">
                        <div class="col-lg-5 order-lg-2">
                            <div class="about-thumbnail">
                                <img src="{{frontend_assets_image('about/' . config("frontend.about.features.{$index}.image"))}}" alt="{{__("frontend.features.sections.0.feature_{$index}_title")}}">
                            </div>
                        </div>
                        <div class="col-lg-7 order-lg-1">
                            <div class="about-content content-left">
{{--                                <span class="subtitle">{{__('frontend.features.feature_2_name')}}</span>--}}
                                <h4 class="title">{{__("frontend.features.sections.0.feature_{$index}_title")}}</h4>
                                <p>{{__("frontend.features.sections.0.feature_{$index}_description")}}</p>
{{--                                <a href="{{route('home')}}" class="axil-btn btn-outline">{{__('frontend.features.feature_2_button_title')}}</a>--}}

                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
@endsection
