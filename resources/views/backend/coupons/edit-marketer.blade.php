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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.coupons')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('coupons.index')}}">{{__('backend.pages.coupons')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.update_coupon')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                        <button class="btn btn-success" onclick="document.getElementById('myForm').submit()"><i data-feather="save"></i> {{__('backend.buttons.save')}}</button>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <section id="card-navigation">
                    <div class="col-md-12">
                        <div class="card text-center mb-3">

                            <div class="card-body">
                                <form id="myForm" method="post" action="{{route('coupons.update', $coupon->id)}}">
                                    @csrf
                                    @method('PUT')
                                    <div class="row g-1">
                                        @include('backend.shared.errors')
                                        <div class="mb-1 col-md-12">
                                            <label class="form-label" for="code">{{__('backend.coupon_code')}}</label>
                                            <input type="text" name="code" value="{{old('code', $coupon->code)}}" id="code" class="form-control"  placeholder="{{__('backend.enter_') . __('backend.coupon_code')}}" />
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

