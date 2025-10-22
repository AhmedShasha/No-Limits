@extends('backend.layouts.auth')

@section('content')
    <!-- Login basic -->
    <div class="card mb-0">
        <div class="card-body">
            <a href="{{url('/')}}" class="brand-logo">
                <img src="{{setting('dashboard_logo')}}" width="160px">
            </a>

            <h4 class="card-title mb-1">{{ __('If you did not receive the email') }} 👋</h4>
            <p class="card-text mb-2">
                {{ __('Before proceeding, please check your email for a verification link.') }}
            </p>

            @if (session('resent'))
                <div class="alert alert-success mt-1 alert-validation-msg" role="alert">
                    <div class="alert-body d-flex align-items-center">
                        <i data-feather="check-circle" class="me-50"></i>
                        <span>  {{ __('A fresh verification link has been sent to your email address.') }} </span>
                    </div>
                </div>
            @endif

            <form class="auth-login-form mt-2" action="{{route('backend.verification.resend')}}" method="POST">
                @csrf
                <button class="btn btn-primary w-100" tabindex="4">{{ __('click here to request another') }}</button>
            </form>


            <p class="card-text mt-2">
                <a class="btn btn-danger" href="{{ route('backend.logout') }}"
                    onclick="event.preventDefault();
                                                         document.getElementById('logout-form').submit();">
                    {{ __('Logout') }}
                    <i data-feather="log-out" class="me-50"></i>

                </a>
            </p>
            <form id="logout-form" action="{{ route('backend.logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </div>
    <!-- /Login basic -->
    @endsection
