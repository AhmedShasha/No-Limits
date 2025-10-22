<!doctype html>
<html class="no-js" lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ setting('website_name') }}</title>
    <meta name="robots" content="noindex, follow" />
    <meta name="XSRF" content="{{ csrf_token() }}" />
    <meta name="currency" content="{{ currency_symbol(active_currency()->currency) }}" />
    <meta name="description" content="{{ setting('website_description') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon"
        href="{{ frontend_assets_image('Vector Smart Object no limits.png') }}">

    <!-- CSS
    ============================================ -->

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ frontend_assets('css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ frontend_assets('css/vendor/font-awesome.css') }}">
    <link rel="stylesheet" href="{{ frontend_assets('css/vendor/flaticon/flaticon.css') }}">
    <link rel="stylesheet" href="{{ frontend_assets('css/vendor/slick.css') }}">
    <link rel="stylesheet" href="{{ frontend_assets('css/vendor/slick-theme.css') }}">
    <link rel="stylesheet" href="{{ frontend_assets('css/vendor/jquery-ui.min.css') }}">
    <link rel="stylesheet" href="{{ frontend_assets('css/vendor/sal.css') }}">
    <link rel="stylesheet" href="{{ frontend_assets('css/vendor/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ frontend_assets('css/vendor/base.css') }}">
    {{--    @if (LaravelLocalization::getCurrentLocaleDirection() === 'rtl') --}}
    {{--        <link rel="stylesheet" href="{{frontend_assets('css/style.css')}}"> --}}
    {{--    @endif --}}
    @if (LaravelLocalization::getCurrentLocaleDirection() === 'rtl')
        <link rel="stylesheet" href="{{ asset('assets/frontend/ltr/css/style.css') }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300&family=IBM+Plex+Sans+Arabic&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ frontend_assets('css/style.css') }}">
    <link rel="stylesheet" href="{{ frontend_assets('css/custom.css') }}">
    @yield('css')
    <style>
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .h1,
        .h2,
        .h3,
        .h4,
        .h5,
        .h6,
        *,
        body {
            font-family: 'Cairo', sans-serif;
            font-family: 'IBM Plex Sans Arabic', sans-serif;
        }

        .axil-shop-sidebar .product-categories ul {
            margin: -3px 15px !important;
        }

        .login-btn-edit {
            padding: 7px 7px !important;
        }

        .color-variant li.color-extra-01.active span,
        .range-variant li.active {
            /*border-color: #070606;*/
            border-color: #941f9a !important;
        }

        .color-variant li>span {
            width: 44px;
            height: 44px;
        }

        .single-product-content .inner .product-variation .color-variant li>span .color {
            width: 75%;
            height: 75%;
        }

        .slick-slider {
            display: table;
            table-layout: fixed;
            width: 100%;
        }

        /*.slick-list.draggable{*/
        /*    height: unset!important;*/
        /*}*/
        .modal-1 a {
            color: #941f9a;
        }

        .modal-1 a.active,
        .modal-1 a:active {
            border-color: #941f9a;
            background: #941f9a;
            color: #fff;
        }

        .comment-list {
            overflow-y: scroll;
            height: 450px !important;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .comment-list::-webkit-scrollbar {
            display: none;
        }

        @media screen and (max-width: 768px) {
            .sticky-container {
                display: none;
            }
        }

        .sticky-container {
            padding: 0px;
            margin: 0px;
            position: fixed;
            right: -130px;
            bottom: 45%;
            width: 210px;
            z-index: 1100;
        }

        .sticky li {
            list-style-type: none;
            background-color: transparent;
            color: #3a3a3a;
            height: 43px;
            padding: 0px;
            margin: 0px 0px 1px 0px;
            -webkit-transition: all 0.25s ease-in-out;
            -moz-transition: all 0.25s ease-in-out;
            -o-transition: all 0.25s ease-in-out;
            transition: all 0.25s ease-in-out;
            cursor: pointer;
        }

        .sticky li:hover {
            margin-left: -5px;
        }

        .sticky li img {
            float: left;
            margin: 5px 4px;
            margin-right: 5px;
        }

        .sticky li p {
            padding-top: 5px;
            margin: 0px;
            line-height: 16px;
            font-size: 11px;
        }

        .sticky li p a {
            text-decoration: none;
            color: #2C3539 !important;
        }

        .sticky li p a:hover {
            text-decoration: underline;
        }

        .flash-sale-old-price {
            text-decoration: line-through !important;
            opacity: 0.8;
        }
    </style>

    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-TTR7P6QL');
    </script>
    <!-- End Google Tag Manager -->
    <script>
        const flashSaleDatetime = '{{ optional($sale['flashSale'] ?? null)->end }}'
    </script>

</head>


<body class="sticky-header newsletter-popup-modal">



    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TTR7P6QL" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->


    <!--[if lte IE 9]>
<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
<![endif]-->

    <div class="sticky-container">
        <ul class="sticky">

            <li>
                <a href="{{ setting_social('facebook') }}" target="_blank">
                    <img src="/social-images/_facebook.png" width="32" height="32">
                </a>
            </li>
            <li>
                <a href="https://m.me/103504879131095" target="_blank">
                    <img src="/social-images/_messenger.png" width="32" height="32">
                </a>
            </li>
            <li>
                <a href="https://api.whatsapp.com/send?phone={{ setting('phone') }}&amp;text=Hello" target="_blank">
                    <img src="/social-images/_whatsapp.png" width="32" height="32">
                </a>
            </li>
            <li>
                <a href="{{ setting_social('youtube') }}" target="_blank">
                    <img src="/social-images/_youtube.png" width="32" height="32">
                </a>
            </li>
        </ul>
    </div>



    <a href="#top" class="back-to-top" id="backto-top"><i class="fal fa-arrow-up"></i></a>
    <header class="header axil-header header-style-5">

        <!-- Start Mainmenu Area  -->
        <div id="axil-sticky-placeholder"></div>
        <div class="axil-mainmenu">
            <div class="container">
                <div class="header-navbar">
                    <div class="header-brand">
                        <a href="{{ route('home') }}" class="logo logo-dark">
                            <img style="height: 50px ;" src="{{ setting('website_logo') }}"
                                alt="{{ setting('website_name') }}">
                        </a>
                        <a href="{{ route('home') }}" class="logo logo-light">
                            <img src="{{ setting('website_logo') }}">
                        </a>
                    </div>
                    <div class="header-main-nav">
                        <!-- Start Mainmanu Nav -->
                        <nav class="mainmenu-nav">
                            <button class="mobile-close-btn mobile-nav-toggler"><i class="fas fa-times"></i></button>
                            <div class="mobile-nav-brand">
                                <a href="{{ route('home') }}" class="logo">
                                    <img style="height: 50px ;" src="{{ setting('website_logo') }}"
                                        alt="{{ setting('website_name') }}">
                                </a>
                            </div>
                            <ul class="mainmenu">
                                <li class="menu-item-has-children">
                                    <a href="{{ route('home') }}">{{ __('frontend.pages.home') }}</a>

                                </li>
                                <li class="menu-item-has-children">
                                    <a href="{{ route('shop') }}">{{ __('frontend.pages.shop') }}</a>

                                </li>

                                <li><a href="{{ route('about') }}">{{ __('frontend.pages.about_us') }}</a></li>

                                <li><a href="{{ route('contact') }}">{{ __('frontend.pages.contact') }}</a></li>

                                {{--                            <li> --}}
                                {{--                                <div class="dropdown" > --}}
                                {{--                                    <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" --}}
                                {{--                                            style=" --}}
                                {{--                                    font-weight: 700; --}}
                                {{--                                    font-size: 15px; --}}
                                {{--                                    font-family: var(--font-primary); --}}
                                {{--                                    background-color: transparent"> --}}
                                {{--                                        {{active_currency()->currency}} --}}
                                {{--                                    </button> --}}
                                {{--                                    <ul class="dropdown-menu" style="transform: translate(49px, 20px) !important;"> --}}
                                {{--                                        @foreach ($currencies as $currency) --}}
                                {{--                                            <li> --}}
                                {{--                                                <a class="dropdown-item" href="{{route('currency', $currency->id)}}"> --}}
                                {{--                                                 <span> --}}
                                {{--                                                        {{$currency->currency}} --}}
                                {{--                                                 </span> --}}

                                {{--                                                    <img style="width: 16px;height: 16px" src="/{{$currency->defaultCountry()?->flag}}" alt="{{$currency->defaultCountry()?->name}}"> --}}
                                {{--                                                </a> --}}
                                {{--                                            </li> --}}
                                {{--                                        @endforeach --}}

                                {{--                                    </ul> --}}
                                {{--                                </div> --}}
                                {{--                            </li> --}}
                            </ul>
                        </nav>
                        <!-- End Mainmanu Nav -->
                    </div>
                    <div class="header-action">
                        <ul class="action-list">
                            <li class="axil-search d-xl-block d-none">
                                <input type="search" class="placeholder product-search-input" name="search2"
                                    id="search2" value="" maxlength="128"
                                    placeholder="{{ __('frontend.search_title') }}" autocomplete="off">
                                <button type="submit" class="icon wooc-btn-search">
                                    <i class="flaticon-magnifying-glass"></i>
                                </button>
                            </li>
                            <li class="axil-search d-xl-none d-block">
                                <a href="javascript:void(0)" class="header-search-icon" title="Search">
                                    <i class="flaticon-magnifying-glass"></i>
                                </a>
                            </li>
                            <li class="wishlist">
                                <a href="{{ route('wishlist') }}">
                                    <i class="flaticon-heart"></i>
                                </a>
                            </li>
                            <li class="shopping-cart">
                                <a href="#" class="cart-dropdown-btn">
                                    <span class="cart-count">{{ $cart->count() }}</span>
                                    <i class="flaticon-shopping-cart"></i>
                                </a>
                            </li>
                            <li>
                                <div class="dropdown" style="width:30px">
                                    <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                        aria-expanded="false"
                                        style="
                             font-weight: 700;
                             font-size: 15px;
                             font-family: var(--font-primary);



                             background-color: transparent">
                                        <img src="{{ frontend_assets_image(sprintf('%s/%s.png', 'flags', app()->getLocale())) }}"
                                            alt="">

                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <span style="padding: 10px!important;">
                                                {{ __('frontend.language_title') }}
                                            </span>
                                        </li>
                                        @foreach ($locales as $locale)
                                            <li>
                                                <a class="dropdown-item" rel="alternate"
                                                    hreflang="{{ $locale->code }}"
                                                    href="{{ LaravelLocalization::getLocalizedURL($locale->code, null, [], true) }}">
                                                    {{ $locale->native }}
                                                    <img src="{{ frontend_assets_image(sprintf('%s/%s.png', 'flags', $locale->code)) }}"
                                                        alt="">

                                                </a>
                                            </li>
                                        @endforeach
                                        <hr class="divider"
                                            style="height: 1px;background: black;margin-bottom: unset">
                                        <li>
                                            <span style="padding: 10px!important;">
                                                {{ __('frontend.country_title') }}
                                            </span>
                                        </li>
                                        @foreach ($currencies as $currency)
                                            <li>
                                                <a class="dropdown-item"
                                                    href="{{ route('currency', $currency->id) }}">
                                                    <span>
                                                        {{ $currency->currency }}
                                                    </span>

                                                    <img style="width: 16px;height: 16px"
                                                        src="/{{ $currency->defaultCountry()?->flag }}"
                                                        alt="{{ $currency->defaultCountry()?->name }}">
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>



                            @if (is_null(request()->user()) && is_null(request()->user('vendor')))
                                <a href="{{ route('user.login') }}" class="login-btn-edit">
                                    {{ __('frontend.pages.login') }}
                                    {{--                                <i class="fa fa-sign-in"></i> --}}

                                </a>
                            @else
                                <a href="{{ route('account') }}" class="login-btn-edit">
                                    {{ __('frontend.pages.account_title') }}
                                    {{--                                <i class="fa fa-user-alt"></i> --}}
                                </a>
                            @endif
                            <!-- if not logged in -->

                            <!-- else -->

                            <!-- <li class="my-account">
                            <a href="javascript:void(0)">
                                <i class="flaticon-person"></i>
                            </a>
                            </li> -->

                            <li class="axil-mobile-toggle">
                                <button class="menu-btn mobile-nav-toggler">
                                    <i class="flaticon-menu-2"></i>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Mainmenu Area -->
    </header>

    <main class="main-wrapper">
        @yield('content')
    </main>


    @yield('service-area')
    <!-- Start Footer Area  -->
    <footer class="axil-footer-area footer-style-2">
        <!-- Start Footer Top Area  -->
        <div class="footer-top separator-top">
            <div class="container">
                <div class="row">
                    <!-- Start Single Widget  -->
                    <div class="col-lg-3 col-sm-6">
                        <div class="axil-footer-widget">
                            <h5 class="widget-title">{{ __('frontend.pages.support') }}</h5>
                            <!-- <div class="logo mb--30">
                        <a href="index.html">
                            <img class="light-logo" src="../images/logo/logo.png" alt="Logo Images">
                        </a>
                    </div> -->
                            <div class="inner">
                                <p>
                                    {{--                                {!! setting('street') !!} --}}
                                </p>
                                <ul class="support-list-item">
                                    <li>
                                        <i class="fal fa-map-marker-alt"></i>
                                        {!! @json_decode(setting('street'), true)[app()->getLocale()] !!}
                                    </li>
                                    <li><a href="mailto:{{ setting('sales_email') }}"><i
                                                class="fal fa-envelope-open"></i>
                                            {{ setting('sales_email') }}
                                        </a></li>
                                    <li>
                                        <a href="tel:{{ setting('sales_1') }}"><i class="fal fa-phone-alt"></i>
                                            {{ __('backend.setting.sales_1') }} {{ setting('sales_1') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a href="tel:{{ setting('sales_2') }}"><i class="fal fa-phone-alt"></i>
                                            {{ __('backend.setting.sales_2') }} {{ setting('sales_2') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a href="tel:{{ setting('support') }}"><i class="fal fa-phone-alt"></i>
                                            {{ __('backend.setting.support') }} {{ setting('support') }}
                                        </a>
                                    </li>
                                    <!-- <li><i class="fal fa-map-marker-alt"></i> 685 Market Street,  <br> Las Vegas, LA 95820, <br> United States.</li> -->
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Widget  -->
                    <!-- Start Single Widget  -->
                    <div class="col-lg-3 col-sm-6">
                        <div class="axil-footer-widget">
                            <h5 class="widget-title">{{ __('frontend.pages.account_title') }}</h5>
                            <div class="inner">
                                <ul>
                                    @auth('web')
                                        <li><a href="{{ route('account') }}">{{ __('frontend.pages.account') }}</a></li>
                                    @endauth
                                    @auth('vendor')
                                        <li><a href="{{ route('account') }}">{{ __('frontend.pages.account') }}</a></li>
                                    @endauth

                                    @guest('web')
                                        <li><a
                                                href="{{ route('user.register') }}">{{ __('frontend.pages.user_sign_up') }}</a>
                                        </li>
                                    @endguest
                                    @guest('vendor')
                                        <li><a
                                                href="{{ route('vendor.register') }}">{{ __('frontend.pages.vendor_sign_up') }}</a>
                                        </li>
                                    @endguest

                                    <li><a href="{{ route('cart') }}">{{ __('frontend.pages.cart') }}</a></li>
                                    <li><a href="{{ route('wishlist') }}">{{ __('frontend.pages.wishlist') }}</a>
                                    </li>
                                    <li><a href="{{ route('shop') }}">{{ __('frontend.pages.shop') }}</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Widget  -->
                    <!-- Start Single Widget  -->
                    <div class="col-lg-3 col-sm-6">
                        <div class="axil-footer-widget">
                            <h5 class="widget-title">{{ __('frontend.quick_link') }}</h5>
                            <div class="inner">
                                <ul>
                                    <li><a href="{{ route('policy') }}">{{ __('frontend.pages.privacy_policy') }}</a>
                                    </li>
                                    <li><a href="{{ route('terms') }}">{{ __('frontend.pages.terms') }}</a></li>
                                    <li><a href="{{ route('contact') }}">{{ __('frontend.pages.contact') }}</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Widget  -->
                    <!-- Start Single Widget  -->
                    <div class="col-lg-3 col-sm-6">
                        <div class="axil-footer-widget">
                            <h5 class="widget-title">{{ __('frontend.our_social') }}</h5>
                            <div class="inner">

                                <div class="social-share">
                                    <a href="{{ setting_social('facebook') }}" target="_blank"><i
                                            class="fab fa-facebook-f"></i></a>
                                    <a href="{{ setting_social('instagram') }}" target="_blank"><i
                                            class="fab fa-instagram"></i></a>
                                    <a href="{{ setting_social('twitter') }}" target="_blank"><i
                                            class="fab fa-twitter"></i></a>
                                    <a href="{{ setting_social('youtube') }}" target="_blank"><i
                                            class="fab fa-youtube"></i></a>
                                    <a href="{{ setting_social('linkedin') }}" target="_blank"><i
                                            class="fab fa-linkedin"></i></a>
                                    <a href="{{ setting_social('tiktok') }}" target="_blank">
                                        {{--                                    <i class="fab fa-tiktok"></i> --}}
                                        <svg xmlns="http://www.w3.org/2000/svg" height="1em"
                                            viewBox="0 0 448 512"><!--! Font Awesome Free 6.4.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. -->
                                            <style>
                                                svg {
                                                    fill: #777777
                                                }

                                                svg:hover {
                                                    fill: #fff
                                                }
                                            </style>
                                            <path
                                                d="M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0l88,0a121.18,121.18,0,0,0,1.86,22.17h0A122.18,122.18,0,0,0,381,102.39a121.43,121.43,0,0,0,67,20.14Z" />
                                        </svg>
                                    </a>
                                </div>

                            </div>

                        </div>
                    </div>
                    <!-- End Single Widget  -->
                </div>
            </div>
        </div>
        <!-- End Footer Top Area  -->
        <!-- Start Copyright Area  -->
        <div class="copyright-area copyright-default separator-top">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-4">

                    </div>
                    <div class="col-xl-4 col-lg-12">
                        <div class="copyright-left d-flex flex-wrap justify-content-center">
                            <ul class="quick-link">
                                <li>{{ __('frontend.copy_rights', ['year' => date('Y')]) }} <a target="_blank"
                                        href="javascript:void(0)">{{ setting('website_name') }}</a>.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-12">

                    </div>
                </div>
            </div>
        </div>
        <!-- End Copyright Area  -->
    </footer>
    <!-- End Footer Area  -->

    {{-- here model --}}

    <!-- Header Search Modal End -->
    <div class="header-search-modal" id="header-search-modal">
        <button class="card-close sidebar-close"><i class="fas fa-times"></i></button>
        <div class="header-search-wrap">
            <div class="card-header">
                <form action="#" id="search-form">
                    <div class="input-group">
                        <input type="search" class="form-control" name="prod-search"
                            onkeyup="searchProduct(this.value)" id="prod-search"
                            placeholder="{{ __('frontend.search') }}">
                        <button type="submit" class="axil-btn btn-bg-primary"><i class="far fa-search"></i></button>
                    </div>
                </form>
            </div>
            <div class="card-body">
                <div class="search-result-header">
                    <h6 class="title"><span id="total-search-results"></span> {{ __('frontend.result_found') }}
                    </h6>
                    <a href="{{ route('shop') }}" id="view-all-search-results"
                        class="view-all">{{ __('frontend.view_all') }}</a>
                </div>
                <div class="psearch-results" id="put-search-results-here">
                </div>
            </div>
        </div>
    </div>
    <!-- Header Search Modal End -->


    <div class="cart-dropdown" id="cart-dropdown">
        @include('frontend.partials.cart-dropdown', ['cart' => $cart])
    </div>

    <!-- Offer Modal Start -->
    <div class="offer-popup-modal" id="offer-popup-modal">
        <div class="offer-popup-wrap">
            <div class="card-body">
                <button class="popup-close"><i class="fas fa-times"></i></button>
                <div class="content">
                    <div class="section-title-wrapper">
                        <span class="title-highlighter highlighter-primary"> <i class="far fa-shopping-basket"></i>
                            Don’t Miss!!</span>
                        <h3 class="title">Best Sales Offer<br> Grab Yours</h3>
                    </div>
                    <div class="poster-countdown countdown"></div>
                    <a href="{{ route('shop') }}"
                        class="axil-btn btn-bg-primary">{{ __('frontend.home_shop_now') }} <i
                            class="fal fa-long-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
    <div class="closeMask"></div>
    <!-- Offer Modal End -->
    <!-- JS
============================================ -->
    <!-- Modernizer JS -->
    <script src="{{ frontend_assets('js/vendor/modernizr.min.js') }}"></script>
    <!-- jQuery JS -->
    <script src="{{ frontend_assets('js/vendor/jquery.js') }}"></script>
    <!-- Bootstrap JS -->
    <script src="{{ frontend_assets('js/vendor/popper.min.js') }}"></script>
    <script src="{{ frontend_assets('js/vendor/bootstrap.min.js') }}"></script>
    <script src="{{ frontend_assets('js/vendor/slick.min.js') }}"></script>
    <script src="{{ frontend_assets('js/vendor/js.cookie.js') }}"></script>
    <script src="{{ frontend_assets('js/vendor/jquery-ui.min.js') }}"></script>
    <script src="{{ frontend_assets('js/vendor/jquery.countdown.min.js') }}"></script>
    <script src="{{ frontend_assets('js/vendor/sal.js') }}"></script>
    <script src="{{ frontend_assets('js/vendor/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ frontend_assets('js/vendor/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ frontend_assets('js/vendor/isotope.pkgd.min.js') }}"></script>
    <script src="{{ frontend_assets('js/vendor/counterup.js') }}"></script>
    <script src="{{ frontend_assets('js/vendor/waypoints.min.js') }}"></script>

    @stack('js_scripts_before_main')

    <!-- Main JS -->
    <script src="{{ frontend_assets('js/main.js') }}"></script>
    <script>
        function goTo(route) {
            document.location.href = route
        }

        $('#search-form').on('submit', function(event) {
            event.preventDefault();
            document.location.href = '/shop?q=' + $('#prod-search').val()
            return false;
        })

        function searchProduct(value) {
            let route = '{{ route('search', 'query') }}'.replace('query', value)

            let params = new URLSearchParams(document.location.search)
            params.set('q', value);

            $('#view-all-search-results').attr('href', '/shop?' + params.toString())
            let html = '';
            fetch(route)
                .then(response => response.json())
                .then(data => {
                    $('#total-search-results').html(data.total)
                    data.items.forEach(function(item) {
                        let addToCart = '{{ route('cart.add', ':query') }}'.replace(':query', item.code)
                        let addToWishlist = '{{ route('wishlist.add', ':query') }}'.replace(':query', item
                            .code)
                        let productUrl = '{{ route('product.details', ':query') }}'.replace(':query', item
                            .code)
                        let fullStars = parseInt(item.reviews_avg)
                        let halfStars = item.reviews_avg - fullStars;
                        let emptyStars = 5 - Math.ceil(item.reviews_avg)
                        let rate = ''
                        let reviewsMsg = '{{ __('frontend.reviews') }}';
                        for (i = 0; i < fullStars; i++) {
                            rate += `<i class="fas fa-star"></i>`
                        }
                        for (i = 0; i < halfStars; i++) {
                            rate += `<i class="fas fa-star-half fa-flip-horizontal"></i>`
                        }
                        for (i = 0; i < emptyStars; i++) {
                            rate += `<i class="fal fa-star"></i>`
                        }
                        html += `
                <div class="axil-product-list">
                    <div class="thumbnail">
                        <a href="${productUrl}">
                            <img width="150px" src="${item.feature_image}" alt="${item.name}">
                        </a>
                    </div>
                    <div class="product-content">
                        <div class="product-rating">
                                <span class="rating-icon">
                                   ${rate}
                                </span>
                            <span class="rating-number"><span>${item.reviews_count}</span> ${reviewsMsg}</span>
                        </div>
                        <h6 class="product-title"><a href="${productUrl}">${item.name}</a></h6>
                        <div class="product-price-variant">
                            <span class="price current-price">${item.price}</span>
                        </div>
                        <div class="product-cart">
                            <a href="${addToCart}" class="cart-btn"><i class="fal fa-shopping-cart"></i></a>
                            <a href="${addToWishlist}" class="cart-btn"><i class="fal fa-heart"></i></a>
                        </div>
                    </div>
                </div>
               `
                    })
                    $('#put-search-results-here').html(html)
                })
                .catch(error => console.error(error));
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Create toast container if it doesn't exist
            if (!document.getElementById('toast-container')) {
                const toastContainer = document.createElement('div');
                toastContainer.id = 'toast-container';
                toastContainer.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999;';
                document.body.appendChild(toastContainer);
            }

            // Get all add to cart buttons
            const addToCartButtons = document.querySelectorAll('.add-to-cart');

            addToCartButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const productCode = this.getAttribute('data-product-code');
                    const cartRoute = this.getAttribute('data-cart-route');

                    // Send AJAX GET request
                    fetch(cartRoute, {
                            method: 'GET',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            // Show success or error message
                            if (data.success) {
                                // Update cart count in the header
                                const cartCountElement = document.querySelector('.cart-count');
                                if (cartCountElement && data.cartCount !== undefined) {
                                    cartCountElement.textContent = data.cartCount;
                                }
                                updateCartDropdown();
                                // Show success message
                                showToast(data.message, 'success');
                            } else {
                                // Show error message
                                showToast(data.message, 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showToast('An error occurred', 'error');
                        });
                });
            });
            
            function updateCartDropdown() {
                fetch('/get-cart-content', {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('cart-dropdown').innerHTML = html;
                    })
                    .catch(error => {
                        console.error('Error updating cart dropdown:', error);
                    });
            }


            // Toast function
            function showToast(message, type = 'success') {
                const toast = document.createElement('div');
                toast.className = `toast toast-${type}`;
                toast.style.cssText =
                    'min-width: 250px; margin-bottom: 10px; padding: 15px; border-radius: 4px; color: white; background-color: ' +
                    (type === 'success' ? '#4CAF50' : '#F44336') + '; box-shadow: 0 2px 5px rgba(0,0,0,0.2);';
                toast.textContent = message;

                const container = document.getElementById('toast-container');
                container.appendChild(toast);

                // Remove after 3 seconds
                setTimeout(() => {
                    toast.style.opacity = '0';
                    toast.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => {
                        container.removeChild(toast);
                    }, 500);
                }, 3000);
            }
        });
    </script>
    <!-- Meta Pixel Code -->
    <script>
        ! function(f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function() {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '521200450457937');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=521200450457937&ev=PageView&noscript=1" /></noscript>
    <!-- End Meta Pixel Code -->

    @yield('js')
    @stack('js_scripts')
</body>

</html>
