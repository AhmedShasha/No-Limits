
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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.commissions')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('commissions.index')}}">{{__('backend.pages.commissions')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.show_all_commissions')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                </div>
            </div>
            <div class="content-body">
                <section id="card-navigation">
                    <div class="col-md-12">
                        <div class="card text-center mb-3">
                            <div class="card-body">
                                @include('backend.shared.errors')
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th scope="col" class="text-nowrap">{{__('backend.tables.id')}}</th>
                                        <th scope="col" class="text-nowrap">{{__('backend.tables.coupon')}}</th>
                                        <th scope="col" class="text-nowrap">{{__('backend.tables.order_id')}}</th>
                                        <th scope="col" class="text-nowrap">{{__('backend.tables.customer_name')}}</th>
                                        <th scope="col" class="text-nowrap">{{__('backend.tables.commission')}}</th>
                                        <th scope="col" class="text-nowrap">{{__('backend.tables.created_at')}}</th>
                                    </tr>

                                    </thead>
                                    <tbody>
                                    @foreach($commissions as $commission)
                                    <tr>
                                        <td class="text-nowrap">{{$commission->id}}</td>
                                        <td class="text-nowrap">{{$commission->coupon->code}}</td>
                                        <td class="text-nowrap">{{$commission->order->id}}</td>
                                        <td class="text-nowrap">{{$commission->customer->name}}</td>
                                        <td class="text-nowrap">{{$commission->commission}} EGP</td>
                                        <td class="text-nowrap">{{$commission->created_at->format(standard_date_format())}}</td>
                                    </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if(!is_null($commissions))
                                {!! $commissions->appends(request()->query())->render('backend.shared.paginator') !!}
                            @endif
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <!-- END: Content-->
@endsection


