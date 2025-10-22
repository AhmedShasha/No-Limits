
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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.coupon_usages')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('coupons.index')}}">{{__('backend.pages.coupon_usages')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.details')}}</li>
                                    <li class="breadcrumb-item active">
                                          <span class="badge badge-light-warning">
                                            {{$coupon->code}}
                                        </span>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <x-dt
                    :hasMultiDelete="false"
                    :hasExport="true"
                    :exportTypes="['excel', 'print']"
                    :exportOptions="[0,1,2,3,4,5,6,7,8,9,10]"
                    :hasTrash="false"
                    :paging="false"
                    :showNEntries="false"
                    :searching="true"
                    :customSearch="false"
                    :classList="['table-responsive']"
                    :paginationItems="$couponUsages"
                >
                    <x-slot name="header">
                        <tr>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.id')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.coupon')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.discount')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.discount_type')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.usages_limit')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.marketer')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.marketer_commission')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.order_id')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.customer_name')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.order_amount')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.created_at')}}</th>
                        </tr>
                    </x-slot>
                    <x-slot name="body">
                        @foreach($couponUsages as $item)
                            <tr>
                                <td class="text-nowrap">{{$item->id}}</td>
                                <td class="text-nowrap">{{$coupon->code}}</td>
                                <td class="text-nowrap">{{$coupon->discount}}</td>
                                <td class="text-nowrap">{{$coupon->discount_type}}</td>
                                <td class="text-nowrap">{{$coupon->usage_limit}}</td>
                                @if($coupon->marketer)
                                    <td class="text-nowrap">
                                        <span style="display: none">{{$coupon->marketer?->uername}}</span>
                                        {{$coupon->marketer?->username}}
                                    </td>
                                    <td class="text-nowrap">
                                        <span style="display: none">{{$coupon->marketer_commission}}</span>
                                        {{$coupon->marketer_commission}} %
                                    </td>
                                @else
                                    <td class="text-nowrap">-</td>
                                    <td class="text-nowrap">-</td>
                                @endif

                                <td class="text-nowrap"><a target="_blank" href="{{route('orders.show', $item->order->id)}}">{{$item->order->id}}</a></td>
                                <td class="text-nowrap">{{$item->customer->name}}</td>
                                <td class="text-nowrap">{{$item->order->amount}} {{$item->order->currency->currency}}</td>
                                <td class="text-nowrap">{{$item->created_at->format(standard_date_format())}}</td>
                            </tr>
                        @endforeach
                    </x-slot>
                </x-dt>

            </div>

        </div>
    </div>
    <!-- END: Content-->
@endsection

@section('js_after_app')
    <script>

    </script>
@endsection

