<!DOCTYPE html>
<html class="loading"  lang="{{app()->getLocale()}}" data-textdirection="{{LaravelLocalization::getCurrentLocaleDirection()}}">
<!-- BEGIN: Head-->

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
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/forms/select/select2.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/extensions/toastr.min.css')}}">
    @yield('css_before_core')
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/charts/apexcharts.css')}}">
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
        <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection() .'/core/menu/menu-types/vertical-menu.min.css')}}">

    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection().'/plugins/extensions/ext-component-toastr.min.css')}}">


    <!-- END: Page CSS-->
    @yield('css_before_custom')

    <!-- BEGIN: Custom CSS-->
    @if(\Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocaleDirection() === 'rtl')
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-rtl/custom-rtl.css')}}">
    @endif
    <!-- END: Custom CSS-->
    @yield('css_after_custom')

    @if(LaravelLocalization::getCurrentLocaleDirection() === 'ltr')
        <style>
            div.table-responsive>div.dataTables_wrapper>div.row{
                margin-left: 10px;margin-right: 10px!important;
            }
            label{
                float: left!important;
            }
            .dataTables_filter{
                float: right !important;
            }
            #dt_wrapper > div:nth-child(4) > div:nth-child(1){
                width: 48% !important;
                margin-left: 10px!important;
            }
            #dt_length{
                width: 48% !important;
                margin-left: 10px!important;
            }
        </style>
    @endif

    <style>
        *{
            font-family: "Cairo", sans-serif!important;
            font-style: bold;
        }
    </style>

</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="vertical-layout vertical-menu-modern  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="">

<!-- BEGIN: Header-->
<nav class="header-navbar navbar navbar-expand-lg align-items-center floating-nav navbar-light navbar-shadow container-xxl">
    <div class="navbar-container d-flex content">
        <div class="bookmark-wrapper d-flex align-items-center">
            <ul class="nav navbar-nav d-xl-none">
                <li class="nav-item"><a class="nav-link menu-toggle" href="#"><i class="ficon" data-feather="menu"></i></a></li>
            </ul>
            <ul class="nav navbar-nav bookmark-icons">
{{--                <li class="nav-item d-none d-lg-block"><a class="nav-link" href="app-email.html" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Email"><i class="ficon" data-feather="mail"></i></a></li>--}}
{{--                <li class="nav-item d-none d-lg-block"><a class="nav-link" href="app-chat.html" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Chat"><i class="ficon" data-feather="message-square"></i></a></li>--}}
{{--                <li class="nav-item d-none d-lg-block"><a class="nav-link" href="app-calendar.html" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Calendar"><i class="ficon" data-feather="calendar"></i></a></li>--}}
{{--                <li class="nav-item d-none d-lg-block"><a class="nav-link" href="app-todo.html" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Todo"><i class="ficon" data-feather="check-square"></i></a></li>--}}
            </ul>
        </div>
        <ul class="nav navbar-nav align-items-center ms-auto">
            <li class="nav-item dropdown dropdown-language">
                <a class="nav-link dropdown-toggle" id="dropdown-flag" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="flag-icon flag-icon-{{ current_locale_flag() }}"></i>
                    <span class="selected-language">{{ native_language_name() }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdown-flag">
                    @foreach($locales as $locale)
                        <a  class="dropdown-item" rel="alternate" hreflang="{{ $locale->code }}" href="{{ LaravelLocalization::getLocalizedURL($locale->code, null, [], true) }}">
                            <i class="flag-icon flag-icon-{{$locale->flag}}"></i>
                            {{$locale->native}}
                        </a>
                    @endforeach
                </div>
            </li>
            <li class="nav-item d-none d-lg-block"><a class="nav-link nav-link-style"><i class="ficon" data-feather="moon"></i></a></li>
            <li class="nav-item dropdown dropdown-notification me-25"><a class="nav-link" href="#" data-bs-toggle="dropdown"><i class="ficon" data-feather="bell"></i><span class="badge rounded-pill bg-danger badge-up">{{$notifications_count}}</span></a>
                <ul class="dropdown-menu dropdown-menu-media dropdown-menu-end">
                    <li class="dropdown-menu-header">
                        <div class="dropdown-header d-flex">
                            <h4 class="notification-title mb-0 me-auto">{{__('backend.notifications.notifications_title')}}</h4>
                            <div class="badge rounded-pill badge-light-primary">{{__('backend.notifications.notifications_new_title', ['count' => $notifications_count])}}</div>
                        </div>
                    </li>
                    <li class="scrollable-container media-list">
                        @forelse($notifications as $notification)
                            @if(str($notification->type)->contains('NewClientRegisteredNotification'))
                                <a class="d-flex" href="{{route($notification->data['route'], $notification->id)}}">
                                    <div class="list-item d-flex align-items-start">
                                        <div class="me-1">
                                            <div class="avatar bg-light-danger">
                                                <div class="avatar-content"> {{-- <i class="avatar-icon" data-feather="user-plus"></i> --}} {{alias_name($notification->data['name'])}}</div>
                                            </div>
                                        </div>
                                        <div class="list-item-body flex-grow-1">
                                            <p class="media-heading"><span class="fw-bolder">{{__('backend.notifications.new_client')}} 🎉</span>{{$notification->data['name']}}</p>
                                            <small class="notification-text"> {!! __($notification->data['message']) !!}</small>
                                        </div>
                                    </div>
                                </a>
                            @elseif(str($notification->type)->contains('RenewHostNotification'))
                                <a class="d-flex" href="javascript:void(0)">
                                    <div class="list-item d-flex align-items-start">
                                        <div class="me-1">
                                            <div class="avatar bg-light-danger">
                                                <div class="avatar-content"><i class="avatar-icon" data-feather="alert-triangle"></i></div>
                                            </div>
                                        </div>
                                        <div class="list-item-body flex-grow-1">
                                            <p class="media-heading">
                                                <span class="fw-bolder">{{__($notification->data['alert'])}}</p>
                                            <small class="notification-text">{{$notification->data['message']}}</small>
                                        </div>
                                    </div></a>
                                 @elseif(str($notification->type)->contains('ContactUsMessageNotification') || str($notification->type)->contains('NewReviewNotification') || str($notification->type)->contains('NewOrderNotification') || str($notification->type)->contains('PayoutStatusChangedNotification'))
                                    <a class="d-flex" href="{{route($notification->data['route'], $notification->id)}}">
                                        <div class="list-item d-flex align-items-start">
                                            <div class="me-1">
                                                @if(str($notification->type)->contains('PayoutStatusChangedNotification'))
                                                    <div class="avatar bg-light-{{$notification->data['type'] ?? 'success'}}">
                                                        <div class="avatar-content"><i class="avatar-icon" data-feather="dollar-sign"></i></div>
                                                    </div>
                                                @else
                                                    <div class="avatar bg-light-success">
                                                        <div class="avatar-content"><i class="avatar-icon" data-feather="message-square"></i></div>
                                                    </div>
                                                @endif

                                            </div>
                                            <div class="list-item-body flex-grow-1">
                                                <p class="media-heading">
                                                    <span class="fw-bolder">{{__($notification->data['alert'])}}</p>
                                                <small class="notification-text">{{$notification->data['message']}}</small>
                                            </div>
                                            <span style="padding: 10px" class="notification-text">
                                            <i data-feather='clock'></i>
                                            {{$notification->created_at->diffForHumans()}}
                                        </span>
                                        </div>

                                    </a>

                          @endif
                        @empty
                        <li class="scrollable-container media-list">
                            <div class="list-item d-flex align-items-start">
                                <div class="list-item-body flex-grow-1">
                                    <p class="media-heading">
                                        <small>{{__('backend.notifications.no_notifications')}}</small>
                                    </p>
                                </div>
                            </div>
                        </li>
                        @endforelse
                    </li>
                    @if($notifications_count)
                    <li class="dropdown-menu-footer"><a class="btn btn-primary w-100" href="{{route('notification.read.all')}}">{{__('backend.notifications.read_all_notifications_title')}}</a></li>
                    @endif
                </ul>
            </li>
            <li class="nav-item dropdown dropdown-user"><a class="nav-link dropdown-toggle dropdown-user-link" id="dropdown-user" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <div class="user-nav d-sm-flex d-none"><span class="user-name fw-bolder">{{ucwords(auth('admin')->user()->username)}}</span><span class="user-status">{{ucwords(auth('admin')->user()->role->name)}}</span></div><span class="avatar"><img class="round" src="{{backend_assets('images/default-user.png')}}" alt="avatar" height="40" width="40"><span class="avatar-status-online"></span></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdown-user">
                    <a class="dropdown-item" href="{{route('admin.profile')}}">
                        <i class="me-50" data-feather="user"></i> {{__('backend.profile')}}</a>
{{--                    <a class="dropdown-item" href="app-email.html">--}}
{{--                        <i class="me-50" data-feather="mail"></i><!-- Inbox--></a>--}}
{{--                    <a class="dropdown-item" href="app-todo.html">--}}
{{--                        <i class="me-50" data-feather="check-square"></i> Task</a>--}}
{{--                    <a class="dropdown-item" href="app-chat.html">--}}
{{--                        <i class="me-50" data-feather="message-square"></i> Chats</a>--}}
                    <div class="dropdown-divider"></div>
                    @if(!auth('admin')->user()->isMarketer)
                        <a class="dropdown-item" href="{{route('setting.general')}}">
                            <i class="me-50" data-feather="settings"></i> {{__('backend.sidebar.settings')}}
                        </a>
                    @endif
                    <a class="dropdown-item" href="javascript:void(0)" onclick="document.getElementById('logoutForm').submit()">
                        <i class="me-50" data-feather="power"></i> {{__('backend.logout')}}
                    </a>
                    <form action="{{route('backend.logout')}}" method="post" id="logoutForm"> @csrf </form>
                </div>
            </li>
        </ul>
    </div>
</nav>
