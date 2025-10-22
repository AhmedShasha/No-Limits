@extends('backend.layouts.auth')

@section('content')
    <!-- Login basic -->
    <div class="card mb-0">
        <div class="card-body">
            <a href="{{url('/')}}" class="brand-logo">
                <img src="{{setting('dashboard_logo')}}" width="160px">
            </a>

            <h4 class="card-title mb-1">Welcome to {{setting('website_name')}}! 👋</h4>
            <p class="card-text mb-2">Please sign-in to your account and start the adventure</p>

            @if(session('auth_error'))
                <span class="text-danger" role="alert">
                    <strong>{{session('auth_error')}}</strong>
                </span>
            @endif
            <form class="auth-login-form mt-2" action="{{route('backend.login')}}" method="POST" autocomplete="off" novalidate>
                @csrf
                <div class="mb-1">
                    <label for="email" class="form-label">Email</label>
                    <input
                            type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            id="email"
                            value="{{ old('email') }}"
                            name="email"
                            placeholder="john@example.com"
                            aria-describedby="email"
                            tabindex="1"
                            autocomplete="false"
                            required
                            autofocus
                    />
                    @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>

                <div class="mb-1">
                    <div class="d-flex justify-content-between">
                        <label class="form-label" for="login-password">Password</label>
                        @if (Route::has('backend.password.request'))
                            <a href="{{ route('backend.password.request') }}">
                                <small>{{ __('Forgot Your Password?') }}</small>
                            </a>
                        @endif

                    </div>
                    <div class="input-group input-group-merge form-password-toggle">
                        <input
                                type="password"
                                class="form-control form-control-merge @error('password') is-invalid @enderror"
                                id="password"
                                name="password"
                                tabindex="2"
                                placeholder=""
                                required
                                autocomplete="false"
                                aria-describedby="password"
                        />
                        @error('password')
                        <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                        <span class="input-group-text cursor-pointer"><i data-feather="eye"></i></span>
                    </div>
                </div>
                <div class="mb-1">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember" tabindex="3" {{ old('remember') ? 'checked' : '' }} />
                        <label class="form-check-label" for="remember"> Remember Me </label>
                    </div>
                </div>
                <button class="btn btn-primary w-100" tabindex="4">Sign in</button>
            </form>
        </div>
    </div>
    <!-- /Login basic -->
    @endsection
