@extends('backend.layouts.auth')

@section('content')
    <!-- Login basic -->
    <div class="card mb-0">
        <div class="card-body">
            <a href="{{url('/')}}" class="brand-logo">
                <img src="{{setting('dashboard_logo')}}" width="160px">
            </a>

            <h4 class="card-title mb-1">{{ __('Reset Password') }} 👋</h4>
            <p class="card-text mb-2">Please sign-in to your account and start the adventure</p>
            @error('email')
            <div class="alert alert-danger mt-1 alert-validation-msg" role="alert">
                <div class="alert-body d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-info me-50"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                    <span>{{$message}}</span>
                </div>
            </div>
            @enderror
            @error('password')
            <div class="alert alert-danger mt-1 alert-validation-msg" role="alert">
                <div class="alert-body d-flex align-items-center">
                    <i data-feather="info" class="me-50"></i>
                    <span>{{$message}}</span>
                </div>
            </div>
            @enderror


            <form class="auth-login-form mt-2" action="{{route('backend.password.update')}}" method="POST" autocomplete="off" novalidate>
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-1">
                    <label for="email" class="form-label">Email</label>
                    <input
                            type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            id="email"
                            value="{{ $email ?? old('email') }}"
                            name="email"
                            placeholder="john@example.com"
                            aria-describedby="email"
                            tabindex="1"
                            autocomplete="email"
                            required
                            autofocus
                    />

                </div>

                <div class="mb-1">
                    <div class="d-flex justify-content-between">
                        <label class="form-label" for="password">Password</label>
                    </div>
                    <div class="input-group input-group-merge form-password-toggle">
                        <input
                                type="password"
                                class="form-control form-control-merge @error('password') is-invalid @enderror"
                                id="password"
                                name="password"
                                tabindex="2"
                                required
                                autocomplete="new-password"
                                aria-describedby="password"
                        />

                        <span class="input-group-text cursor-pointer"><i data-feather="eye"></i></span>
                    </div>
                </div>

                <div class="mb-1">
                    <div class="d-flex justify-content-between">
                        <label class="form-label" for="password-confirm">Confirm Password</label>
                    </div>
                    <div class="input-group input-group-merge form-password-toggle">
                        <input
                                type="password"
                                class="form-control form-control-merge"
                                id="password-confirm"
                                name="password_confirmation"
                                tabindex="2"
                                required
                                autocomplete="new-password"
                                aria-describedby="password"
                        />

                        <span class="input-group-text cursor-pointer"><i data-feather="eye"></i></span>
                    </div>
                </div>

                <button class="btn btn-primary w-100" tabindex="4">Reset</button>
            </form>
        </div>
    </div>
    <!-- /Login basic -->
@endsection
