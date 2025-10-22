<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{setting('website_name')}} || {{__('frontend.auth.register')}}</title>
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
            <div class="col-md-4">
            </div>
            <div class="col-md-8">
                <div class="singin-header-btn">
                    <p>{{__('frontend.auth.already_member')}}</p>
                    <a href="{{route('vendor.login')}}" class="axil-btn btn-bg-secondary sign-up-btn">{{__('frontend.auth.login')}}</a>
                </div>
            </div>
        </div>
    </div>
    <!-- End Header -->

    <div class="row">
        <div class="col-xl-6 col-lg-6">
            <div class="axil-signin-banner bg_image bg_image--10">
                <h3 class="title">{{__('frontend.auth.title')}}</h3>
            </div>
        </div>
        <div class="col-lg-5 offset-xl-1">
            <div class="axil-signin-form-wrap">
                <div class="axil-signin-form">
                    <h3 class="title">{{__('frontend.auth.register_as_vendor')}}</h3>
                    <p class="b2">{{__('frontend.auth.register_title')}}</p>
                    <form class="singin-form" method="post" action="{{route('vendor.register.submit')}}" id="register" >
                        @csrf

                        <input type="hidden" name="recaptcha" id="recaptcha_token">

                        <div class="row">
                            <div class="col-xs-12 mb-5">
                                <div class="form-group">
                                    <label>{{__('frontend.auth.full_name')}}</label>
                                    <input type="text" class="form-control"  name="full_name" value="{{old('full_name')}}">
                                    @error('full_name')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-xs-12 mb-5">
                        <div class="form-group">
                            <label>{{__('frontend.auth.email')}}</label>
                            <input type="email" class="form-control" name="email" value="{{old('email')}}">
                            @error('email')
                            <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                            </div>

                            <div class="col-xs-12 mb-5">
                        <div class="form-group">
                            <label>{{__('frontend.auth.password')}}</label>
                            <input type="password" class="form-control" name="password" value="">
                            @error('password')
                            <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                            </div>


                            <div class="col-xs-6">
                                <div class="form-group">
                                    <label>{{__('frontend.auth.phone')}}</label>
                                    <input type="tel" class="form-control" name="phone" value="{{old('phone')}}">
                                    @error('phone')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-6 mt-5">
                                <div class="form-group">
                                    <label>{{__('frontend.auth.code')}}</label>
                                    <input type="text" class="form-control" name="code" value="{{old('code')}}">
                                    @error('code')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>


                        <div class="form-group mt-4">
                            <button
                                data-sitekey="{{config('services.recaptcha.key')}}"
                                data-callback='onSubmit'
                                data-action='submit'
                                type="submit" class="axil-btn btn-bg-primary submit-btn g-recaptcha">{{__('frontend.auth.create_account')}}</button>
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
<script src="https://www.google.com/recaptcha/api.js?render={{config('services.recaptcha.key')}}"></script>
<script>
    function onSubmit(token) {
        $('#recaptcha_token').val(token)
        $('#register').submit();
    }
</script>
</body>

</html>
