@extends('backend.layouts.auth')

@section('content')
    <!-- Login basic -->
    <div class="card mb-0">
        <div class="card-body">
            <a href="{{url('/')}}" class="brand-logo">
                <img src="{{setting('dashboard_logo')}}" width="160px">
            </a>

            <h4 class="card-title mb-1">{{ __('Enter Your Account Email') }} 👋</h4>
            @if (session('status'))
                <div class="alert alert-success mt-1 alert-validation-msg" role="alert">
                    <div class="alert-body d-flex align-items-center">
                        <i data-feather="check-circle" class="me-50"></i>
                        <span> {{session('status')}} </span>
                    </div>
                </div>
            @endif

            <form class="auth-login-form mt-2" action="{{ route('backend.password.email')  }}" method="POST">
                @csrf
                <div class="mb-1">
                    <label for="email" class="form-label">Email</label>
                    <input
                            type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            id="email"
                            value="{{ old('email') }}"
                            name="email"
                            aria-describedby="email"
                            tabindex="1"
                            autocomplete="email"
                            required
                            autofocus
                    />
                    @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>

                <button class="btn btn-primary w-100" tabindex="4">{{ __('click here to request another') }}</button>
            </form>


            <p class="card-text mt-2">
                <a class="btn btn-danger" href="{{ route('backend.login') }}">
                    {{ __('Login') }}
                    <i data-feather="log-in" class="me-50"></i>
                </a>
            </p>
        </div>
    </div>
    <!-- /Login basic -->
    @endsection
