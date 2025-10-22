
@extends('backend.layouts.master')


@section('content')
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.admins')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('admin.index')}}">{{__('backend.pages.admins')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.edit_admin')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                        <button class="btn btn-success" onclick="document.getElementById('myForm').submit()"><i data-feather='save'></i> {{__('backend.buttons.save')}}</button>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <section id="card-navigation">
                    <div class="col-md-12">

                        <div class="card text-center mb-3">

                            <div class="card-body">
                                <form id="myForm" method="post" action="{{route('admin.update', $admin->id)}}">
                                @csrf
                                    @method('put')
                                    <div class="row g-1">
                                        @include('backend.shared.errors')
                                        <div class="col-md-6 col-12 position-relative">
                                            <label class="form-label" for="username">{{__('backend.admin.username')}}</label>
                                            <input type="text" class="form-control" id="username" name="username" placeholder="{{__('backend.enter_admin_username')}}" value="{{$admin->username}}" required />
                                        </div>
                                        <div class="col-md-6 col-12 position-relative">
                                            <label class="form-label" for="role">{{__('backend.role.name')}}</label>
                                            <select class="form-select" id="role" name="role_id">
                                                <option disabled selected>__</option>
                                                @foreach($roles as $role)
                                                    <option value="{{$role->id}}" {{$admin->role_id == $role->id ? 'selected' : ''}}>{{ucwords($role->name)}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-12 col-12 position-relative">
                                            <label class="form-label" for="email">{{__('backend.admin.email')}}</label>
                                            <input type="email" class="form-control" id="email" name="email" placeholder="{{__('backend.enter_admin_email')}}" value="{{$admin->email}}" required />
                                        </div>
{{--                                        <div class="col-md-6 col-12 position-relative">--}}
{{--                                            <label class="form-label" for="password">{{__('backend.admin.password')}}</label>--}}
{{--                                            <input type="password" class="form-control" id="password" name="password" placeholder="{{__('backend.enter_admin_password')}}" value="" required />--}}
{{--                                        </div>--}}
{{--                                        <div class="col-md-6 col-12 position-relative">--}}
{{--                                            <label class="form-label" for="password_confirmation">{{__('backend.admin.password_confirmation')}}</label>--}}
{{--                                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="{{__('backend.enter_admin_password_confirmation')}}" value="" required />--}}
{{--                                        </div>--}}
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <!-- END: Content-->
@endsection

@section('js_after_app')
    <script>

    </script>
@endsection

