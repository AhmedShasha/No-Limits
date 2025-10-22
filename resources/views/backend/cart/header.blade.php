<!DOCTYPE html>
<html class="loading"  lang="{{app()->getLocale()}}" data-textdirection="{{LaravelLocalization::getCurrentLocaleDirection()}}">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="author" content="Hatem Mohamed">
    <meta name="csrf" content="{{csrf_token()}}">
    <title>{{env('APP_NAME')}}</title>
    <link rel="apple-touch-icon" href="{{backend_assets('images/ico/apple-icon-120.png')}}">
    <link rel="shortcut icon" type="image/x-icon" href="{{backend_assets('images/ico/favicon.ico')}}">
{{--    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;1,400;1,500;1,600" rel="stylesheet">--}}
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/vendors-'. LaravelLocalization::getCurrentLocaleDirection() .'.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/forms/select/select2.min.css')}}">
    <!-- END: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/extensions/toastr.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection().'/plugins/extensions/ext-component-toastr.min.css')}}">

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection().'/bootstrap.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection().'/bootstrap-extended.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection().'/colors.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection().'/components.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection().'/themes/dark-layout.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection().'/themes/bordered-layout.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection().'/themes/semi-dark-layout.css')}}">
    <!-- BEGIN: Page CSS-->

    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection() .'/core/menu/menu-types/vertical-menu.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection() .'/plugins/forms/pickers/form-flat-pickr.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection() .'/pages/app-invoice.min.css')}}">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    @if(\Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocaleDirection() === 'rtl')
        <link rel="stylesheet" type="text/css" href="{{backend_assets('css-rtl/custom-rtl.css')}}">
    @endif
    <!-- END: Custom CSS-->

    @stack('css_styles')
    <style>
        *{
            font-family: "Cairo", sans-serif!important;
            font-style: bold;
        }
    </style>
</head>
<!-- END: Head-->
