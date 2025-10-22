<nav class="header-navbar navbar navbar-expand-lg align-items-center floating-nav navbar-light navbar-shadow container-xxl">
    <div class="navbar-container d-flex content">
        <div class="bookmark-wrapper d-flex align-items-center">
            <ul class="nav navbar-nav d-xl-none">
                <li class="nav-item"><a class="nav-link menu-toggle" href="#"><i class="ficon" data-feather="menu"></i></a></li>
            </ul>
            <ul class="nav navbar-nav bookmark-icons">
            </ul>
        </div>
        <ul class="nav navbar-nav align-items-center ms-auto">
            <li class="nav-item dropdown dropdown-language">
                <a class="nav-link dropdown-toggle" id="dropdown-flag" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="flag-icon flag-icon-{{ current_locale_flag()}}"></i>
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
                                                <div class="avatar-content">{{alias_name($notification->data['name'])}}</div>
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
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="{{route('setting.general')}}">
                    <i class="me-50" data-feather="settings"></i> {{__('backend.sidebar.settings')}}
                </a>
                <a class="dropdown-item" href="javascript:void(0)" onclick="document.getElementById('logoutForm').submit()">
                    <i class="me-50" data-feather="power"></i> {{__('backend.logout')}}
                </a>
                <form action="{{route('backend.logout')}}" method="post" id="logoutForm"> @csrf </form>
            </div>
        </li>
        </ul>
    </div>
</nav>
