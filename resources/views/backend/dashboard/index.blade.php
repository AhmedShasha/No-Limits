@extends('backend.layouts.master')

@section('content')
    <!-- BEGIN: Content-->
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="content-header-title float-start mb-0">{{__('backend.dashboard')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.home')}}</a>
                                    </li>
                                    <li class="breadcrumb-item active">{{__('backend.statistics')}}
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                        <div class="dropdown">
                            <button class="btn-icon btn btn-primary btn-round btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i data-feather="grid"></i></button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="{{route('products.index')}}">
                                    <i class="me-1" data-feather="check-square"></i>
                                    <span class="align-middle">{{__('backend.sidebar.product')}}</span>
                                </a>
                                <a class="dropdown-item" href="{{route('category.index')}}">
                                    <i class="me-1" data-feather="check-square"></i>
                                    <span class="align-middle">{{__('backend.sidebar.category')}}</span>
                                </a>
                                <a class="dropdown-item" href="{{route('brand.index')}}">
                                    <i class="me-1" data-feather="check-square"></i>
                                    <span class="align-middle">{{__('backend.sidebar.brand')}}</span>
                                </a>
                                <a class="dropdown-item" href="{{route('tag.index')}}">
                                    <i class="me-1" data-feather="check-square"></i>
                                    <span class="align-middle">{{__('backend.sidebar.tag')}}</span>
                                </a>
                                <a class="dropdown-item" href="{{route('vendors.index')}}">
                                    <i class="me-1" data-feather="check-square"></i>
                                    <span class="align-middle">{{__('backend.sidebar.show_all_vendors')}}</span>
                                </a>
                                <a class="dropdown-item" href="{{route('users.index')}}">
                                    <i class="me-1" data-feather="check-square"></i>
                                    <span class="align-middle">{{__('backend.sidebar.show_all_clients')}}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <section id="dashboard-ecomerce">
                    <div class="row match-height">
                        <!-- Statistics Card -->
                        <div class="col-xl-12 col-md-6 col-12">
                            <div class="card card-statistics">
                                <div class="card-header">
                                    <h4 class="card-title">{{__('backend.statistics')}}</h4>
                                    <div class="d-flex align-items-center">
                                    </div>
                                </div>
                                <div class="card-body statistics-body">
                                    <div class="row">
                                        <div class="col-xl-3 col-sm-6 col-12 mb-2 mb-xl-0">
                                            <div class="d-flex flex-row">
                                                <div class="avatar bg-light-primary me-2">
                                                    <div class="avatar-content">
                                                        <i data-feather="trending-up" class="avatar-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="my-auto">
                                                    <h4 class="fw-bolder mb-0">{{$orders}}</h4>
                                                    <p class="card-text font-small-3 mb-0">{{__('backend.sidebar.show_all_orders')}}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-sm-6 col-12 mb-2 mb-xl-0">
                                            <div class="d-flex flex-row">
                                                <div class="avatar bg-light-primary me-2">
                                                    <div class="avatar-content">
                                                        <i data-feather="trending-up" class="avatar-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="my-auto">
                                                    <h4 class="fw-bolder mb-0">{{$dayOrders}}</h4>
                                                    <p class="card-text font-small-3 mb-0">{{__('backend.sidebar.show_daily_orders')}}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-sm-6 col-12 mb-2 mb-xl-0">
                                            <div class="d-flex flex-row">
                                                <div class="avatar bg-light-info me-2">
                                                    <div class="avatar-content">
                                                        <i data-feather="user" class="avatar-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="my-auto">
                                                    <h4 class="fw-bolder mb-0">{{$users + $vendors}}</h4>
                                                    <p class="card-text font-small-3 mb-0">{{__('backend.users')}}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-sm-6 col-12 mb-2 mb-sm-0">
                                            <div class="d-flex flex-row">
                                                <div class="avatar bg-light-danger me-2">
                                                    <div class="avatar-content">
                                                        <i data-feather="box" class="avatar-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="my-auto">
                                                    <h4 class="fw-bolder mb-0">{{$products}}</h4>
                                                    <p class="card-text font-small-3 mb-0">{{__('backend.sidebar.product')}}</p>
                                                </div>
                                            </div>
                                        </div>
                                        @foreach($total as $currency => $value)
                                            <div class="col-xl-3 col-sm-6 col-12">
                                                <div class="d-flex flex-row">
                                                    <div class="avatar bg-light-success me-2">
                                                        <div class="avatar-content">
                                                            <i data-feather="dollar-sign" class="avatar-icon"></i>
                                                        </div>
                                                    </div>
                                                    <div class="my-auto">

                                                        <h4 class="fw-bolder mb-0">{{$value}}</h4>
                                                        <p class="card-text font-small-3 mb-0">{{__('backend.sales')}}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--/ Statistics Card -->
                    </div>

                </section>
            </div>
        </div>
    </div>
    <!-- END: Content-->
@endsection
