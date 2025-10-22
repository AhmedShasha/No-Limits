<!DOCTYPE html>
<html class="loading"  lang="{{app()->getLocale()}}" data-textdirection="{{LaravelLocalization::getCurrentLocaleDirection()}}">
<!-- BEGIN: Head-->
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,user-scalable=0,minimal-ui">
    <meta name="author" content="">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf" content="{{csrf_token()}}">
    <title>Dash</title>
    <link rel="apple-touch-icon" href="{{backend_assets('images/ico/apple-icon-120.png')}}">
    <link rel="shortcut icon" type="image/x-icon" href="{{backend_assets('images/ico/favicon.ico')}}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;1,400;1,500;1,600" rel="stylesheet">


    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/vendors-'. LaravelLocalization::getCurrentLocaleDirection() .'.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/extensions/toastr.min.css')}}">
    @yield('css_after_core')
    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection().'/bootstrap.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection().'/bootstrap-extended.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection().'/colors.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection().'/components.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection().'/themes/dark-layout.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection().'/themes/bordered-layout.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection().'/themes/semi-dark-layout.css')}}">
    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'. LaravelLocalization::getCurrentLocaleDirection() .'/core/menu/menu-types/vertical-menu.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection().'/plugins/forms/form-validation.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection().'/pages/authentication.css')}}">

    <!-- END: Page CSS-->
    @yield('css_before_custom')

<!-- BEGIN: Custom CSS-->
    @if(\Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocaleDirection() === 'rtl')
        <link rel="stylesheet" type="text/css" href="{{backend_assets('css-rtl/custom-rtl.css')}}">
    @endif
<!-- END: Custom CSS-->
    @yield('css_after_custom')
</head>
<!-- END: Head-->

<!-- BEGIN: Body-->
<body class="vertical-layout vertical-menu-modern blank-page navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="blank-page">
<!-- BEGIN: Content-->
<div class="app-content content ">
    <div class="content-overlay"></div>
    <div class="header-navbar-shadow"></div>
    <div class="content-wrapper">
        <div class="content-header row">
        </div>
        <div class="content-body"><div class="auth-wrapper auth-basic px-2">
                <div class="auth-inner my-2" style="max-width: 650px">
                  @yield('content')
                </div>
            </div>

        </div>
    </div>
</div>
<!-- END: Content-->

<script src="{{backend_assets('vendors/js/vendors.min.js')}}"></script>
<script src="{{backend_assets('vendors/js/forms/validation/jquery.validate.min.js')}}"></script>
<script src="{{backend_assets('js/core/app-menu.min.js')}}"></script>
<script src="{{backend_assets('js/core/app.min.js')}}"></script>
<script src="{{backend_assets('js/scripts/extensions/ext-component-toastr.min.js')}}"></script>
<script src="{{backend_assets('js/scripts/pages/auth-login.js')}}"></script>
<script>
    $(window).on('load',  function(){
        if (feather) {
            feather.replace({ width: 14, height: 14 });
        }
    })
</script>
</body>
<!-- END: Body-->
</html>
