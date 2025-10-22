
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
                                    <li class="breadcrumb-item active">{{__('backend.pages.show_all_coupons')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                        <a class="btn btn-primary" href="{{route('coupons.create')}}"><i data-feather='plus-square'></i> {{__('backend.buttons.add_new_coupon')}}</a>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <x-dt
                    :hasMultiDelete="false"
                    :hasExport="true"
                    :exportTypes="['excel', 'print']"
                    :exportOptions="[0,1,2,3,4,5,6,7,8,9,10,11]"
                    :hasTrash="false"
                    :paging="false"
                    :showNEntries="false"
                    :searching="false"
                    :customSearch="true"
                    :classList="['table-responsive']"
                    :paginationItems="$coupons"
                >
                    <x-slot name="header">
                        <tr>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.id')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.coupon')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.discount')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.discount_type')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.usages_limit')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.usages_count')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.marketer')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.marketer_commission')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.is_active')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.include_all_products')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.include_all_categories')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.expiration_date')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.created_at')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.action')}}</th>
                        </tr>
                    </x-slot>
                    <x-slot name="body">
                        @foreach($coupons as $coupon)
                            <tr>
                                <td class="text-nowrap">{{$coupon->id}}</td>
                                <td class="text-nowrap">{{$coupon->code}}</td>
                                <td class="text-nowrap">{{$coupon->discount}}</td>
                                <td class="text-nowrap">{{$coupon->discount_type}}</td>
                                <td class="text-nowrap">{{$coupon->usage_limit}}</td>
                                <td class="text-nowrap">{{$coupon->usages_count}}</td>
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


                                <td class="text-nowrap">
                                    @if($coupon->is_active)
                                        <span style="display: none">1</span>
                                        <i class="text-success" data-feather="check-circle"></i>
                                    @else
                                        <span style="display: none">0</span>
                                        <i class="text-danger" data-feather="x-circle"></i>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    @if($coupon->include_all_products)
                                        <span style="display: none">1</span>
                                        <i class="text-success" data-feather="check-circle"></i>
                                    @else
                                        <span style="display: none">0</span>
                                        <i class="text-danger" data-feather="x-circle"></i>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    @if($coupon->include_all_categories)
                                        <span style="display: none">1</span>
                                        <i class="text-success" data-feather="check-circle"></i>
                                    @else
                                        <span style="display: none">0</span>
                                        <i class="text-danger" data-feather="x-circle"></i>
                                    @endif
                                </td>
                                <td class="text-nowrap">{{$coupon->expires_at->format(standard_date_format())}}</td>
                                <td class="text-nowrap">{{$coupon->created_at->format(standard_date_format())}}</td>
                                <td class="text-nowrap">
                                    <a href="{{route('coupons.edit', $coupon->id)}}" class="btn btn-sm btn-success"><i data-feather="edit"></i> {{__('backend.buttons.edit')}}</a>
                                    <a href="{{route('coupons.show', $coupon->id)}}" class="btn btn-sm btn-warning"><i data-feather="eye"></i> {{__('backend.buttons.coupon_usages')}}</a>
                                    <button onclick="deleteModel('{{route('coupons.destroy', $coupon->id)}}', true)" class="btn btn-sm btn-danger"><i data-feather="trash"></i> {{__('backend.buttons.delete')}}</button>
                                </td>
                            </tr>
                        @endforeach
                    </x-slot>
                </x-dt>

            </div>
        </div>
    </div>
    <!-- END: Content-->
@endsection

