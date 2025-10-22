<!doctype html>
<html class="no-js" lang="{{app()->getLocale()}}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{setting('website_name')}} || {{__('frontend.auth.reset_password')}}</title>
    <meta name="robots" content="noindex, follow" />
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{frontend_assets_image('Vector Smart Object no limits.png')}}">

    <!-- CSS
    ============================================ -->

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{frontend_assets('css/vendor/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{frontend_assets('css/vendor/font-awesome.css')}}">
    <link rel="stylesheet" href="{{frontend_assets('css/vendor/flaticon/flaticon.css')}}">
    <link rel="stylesheet" href="{{frontend_assets('css/vendor/slick.css')}}">
    <link rel="stylesheet" href="{{frontend_assets('css/vendor/slick-theme.css')}}">
    <link rel="stylesheet" href="{{frontend_assets('css/vendor/jquery-ui.min.css')}}">
    <link rel="stylesheet" href="{{frontend_assets('css/vendor/sal.css')}}">
    <link rel="stylesheet" href="{{frontend_assets('css/vendor/magnific-popup.css')}}">
    <link rel="stylesheet" href="{{frontend_assets('css/vendor/base.css')}}">
    <link rel="stylesheet" href="{{frontend_assets('css/style.css')}}">
    <link rel="stylesheet" href="{{frontend_assets('css/custom.css')}}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300&family=IBM+Plex+Sans+Arabic&display=swap" rel="stylesheet">
    <style>
        .axil-signin-banner{
            min-height: unset!important;
        }
        h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6, *, body{
            font-family: 'Cairo', sans-serif;
            font-family: 'IBM Plex Sans Arabic', sans-serif;
        }
    </style>
</head>


<body>
<div class="axil-signin-area">
    <!-- Start Header -->
    <div class="signin-header">
        <div class="row align-items-center">
            <div class="col-xl-4 col-sm-6">
            </div>
            <div class="col-md-2 d-lg-block d-none">
                <a href="/" class="back-btn"><i class="far fa-angle-left"></i></a>
            </div>
            <div class="col-xl-6 col-lg-4 col-sm-6">
                <div class="singin-header-btn">
                    <p>{{__('frontend.auth.already_member')}}</p>
                    <a href="{{route('user.login')}}" class="sign-in-btn">{{__('frontend.auth.login')}}</a>
                </div>
            </div>
        </div>
    </div>
    <!-- End Header -->

    <div class="row">
        <div class="col-xl-4 col-lg-6">
            <div class="axil-signin-banner bg_image bg_image--10">
                <h2 class="title">{{__('frontend.auth.title')}}</h2>
            </div>
        </div>
        <div class="col-lg-6 offset-xl-2">
            <div class="axil-signin-form-wrap">
                <div class="axil-signin-form">
                    <h3 class="title mb--35">{{__('frontend.auth.reset_password')}}</h3>
                    <form class="singin-form" method="post" action="{{route('user.password.update')}}" >
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="form-group">
                            <label>{{__('frontend.auth.email')}}</label>
                            <input type="email" class="form-control" name="email" value="{{ $email ?? old('email') }}">
                            @error('email')
                            <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>{{__('frontend.auth.password')}}</label>
                            <input type="password" class="form-control" name="password" value="">
                            @error('password')
                            <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>{{__('frontend.auth.confirm_password')}}</label>
                            <input type="password" class="form-control" name="password_confirmation" value="">
                            @error('password_confirmation')
                            <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="axil-btn btn-bg-primary submit-btn">{{__('frontend.auth.confirm')}}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS
============================================ -->
<!-- Modernizer JS -->
<script src="{{frontend_assets('js/vendor/modernizr.min.js')}}"></script>
<!-- jQuery JS -->
<script src="{{frontend_assets('js/vendor/jquery.js')}}"></script>
<!-- Bootstrap JS -->
<script src="{{frontend_assets('js/vendor/popper.min.js')}}"></script>
<script src="{{frontend_assets('js/vendor/bootstrap.min.js')}}"></script>
<script src="{{frontend_assets('js/vendor/slick.min.js')}}"></script>
<script src="{{frontend_assets('js/vendor/js.cookie.js')}}"></script>
<script src="{{frontend_assets('js/vendor/jquery-ui.min.js')}}"></script>
<script src="{{frontend_assets('js/vendor/jquery.countdown.min.js')}}"></script>
<script src="{{frontend_assets('js/vendor/sal.js')}}"></script>
<script src="{{frontend_assets('js/vendor/jquery.magnific-popup.min.js')}}"></script>
<script src="{{frontend_assets('js/vendor/imagesloaded.pkgd.min.js')}}"></script>
<script src="{{frontend_assets('js/vendor/isotope.pkgd.min.js')}}"></script>
<script src="{{frontend_assets('js/vendor/counterup.js')}}"></script>
<script src="{{frontend_assets('js/vendor/waypoints.min.js')}}"></script>

<!-- Main JS -->
<script src="{{frontend_assets('js/main.js')}}"></script>

</body>

</html>
