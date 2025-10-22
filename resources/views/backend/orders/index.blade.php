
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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.orders')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('orders.index')}}">{{__('backend.pages.orders')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.show_all_orders')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="btn-group dropdown-sort">
                        <button
                            type="button"
                            class="btn btn-outline-info dropdown-toggle me-1"
                            data-bs-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                        >
                                <span class="active-sorting">
                                    <i data-feather='arrow-down-circle'></i>

                                    @if(request('sort', 'latest') === 'latest')
                                        {{__('backend.buttons.latest_sort_by')}}
                                    @else
                                        {{__('backend.buttons.oldest_sort_by')}}
                                    @endif
                                </span>
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="{{request()->fullUrlWithQuery(['sort' => 'latest'])}}">{{__('backend.buttons.latest_sort_by')}}</a>
                            <a class="dropdown-item" href="{{request()->fullUrlWithQuery(['sort' => 'oldest'])}}">{{__('backend.buttons.oldest_sort_by')}}</a>
                        </div>
                    </div>

                </div>
                <div class="content-header-right text-md-end col-md-12 col-12 d-md-block ">
                    <div class="mb-1 breadcrumb-right">
                        <div class="btn-group dropdown-sort">
                            <button
                                type="button"
                                class="btn btn-outline-info dropdown-toggle me-1"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false"
                            >
                                <span class="active-sorting">
                                    <i data-feather='arrow-down-circle'></i>
                                   {{__('backend.buttons.filter_by___', ['item' => request('method', __('backend.all'))])}}
                                </span>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{request()->fullUrlWithQuery(['method' => null])}}">{{__('backend.all')}}</a>
                                @foreach(payment_methods() as $key => $value)
                                    <a class="dropdown-item" href="{{request()->fullUrlWithQuery(['method' => $key, 'page' => 1])}}">{{$value['name']}}</a>
                                @endforeach

                            </div>
                        </div>
                        <div class="btn-group dropdown-sort">
                            <button
                                type="button"
                                class="btn btn-outline-info dropdown-toggle me-1"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false"
                            >
                                <span class="active-sorting">
                                    <i data-feather='arrow-down-circle'></i>
                                   {{__('backend.buttons.filter_by__', ['item' => request('payment', __('backend.all'))])}}
                                </span>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{request()->fullUrlWithQuery(['payment' => null])}}">{{__('backend.all')}}</a>
                                @foreach(payment_status() as $key => $value)
                                    <a class="dropdown-item" href="{{request()->fullUrlWithQuery(['payment' => $key, 'page' => 1])}}">{{$value['name']}}</a>
                                @endforeach

                            </div>
                        </div>
                        <div class="btn-group dropdown-sort">
                            <button
                                type="button"
                                class="btn btn-outline-info dropdown-toggle me-1"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false"
                            >
                                <span class="active-sorting">
                                    <i data-feather='arrow-down-circle'></i>
                                   {{__('backend.buttons.filter_by_', ['item' => request('status', __('backend.all'))])}}
                                </span>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{request()->fullUrlWithQuery(['status' => null])}}">{{__('backend.all')}}</a>
                                @foreach(order_status() as $key => $value)
                                    <a class="dropdown-item" href="{{request()->fullUrlWithQuery(['status' => $key, 'page' => 1])}}">{{$value['name']}}</a>
                                @endforeach

                            </div>
                        </div>
                        <div class="btn-group dropdown-sort">
                            <span class="badge badge-light-primary" style="line-height: 30px">
                                      From
                            </span>
                            <div class="input-group input-group-merge invoice-edit-input-group">
                                <input type="date" name="from" value="{{request('from')}}" class="form-control" onchange="search('from', this.value)" />
                            </div>
                        </div>
                        <div class="btn-group dropdown-sort">
                              <span class="badge badge-light-primary" style="line-height: 30px">
                                      To
                            </span>
                            <div class="input-group input-group-merge invoice-edit-input-group">
                                <input type="date" name="to" value="{{request('to')}}" class="form-control"  onchange="search('to', this.value)" />
                            </div>
                        </div>
                        <a class="btn btn-danger" href="{{route('orders.index')}}">{{__('backend.buttons.reset')}}</a>

                    </div>
                </div>
            </div>
            <div class="content-body">
                <x-dt
                    :hasExport="true"
                    :paging="false"
                    :showNEntries="false"
                    :searching="false"
                    :customSearch="true"
                    :exportTypes="['excel', 'print']"
                    :exportOptions="[1,2,3,4,5,6,7,8,9,10]"
                    :paginationItems="$orders"
                >
                    <x-slot name="header">
                        <tr>
                            <th></th>
                            <th>{{__('backend.tables.id')}}</th>
                            <th>{{__('backend.tables.product_count')}}</th>
                            <th>{{__('backend.tables.customer')}}</th>
                            <th>{{__('backend.tables.type')}}</th>
                            <th>{{__('backend.tables.total_price')}}</th>
                            <th>{{__('backend.tables.total_tax')}}</th>
                            <th>{{__('backend.tables.total_discount')}}</th>
                            <th>{{__('backend.tables.currency')}}</th>
                            <th>{{__('backend.tables.order_status')}}</th>
                            <th>{{__('backend.tables.payment_status')}}</th>
                            <th>{{__('backend.tables.payment_method')}}</th>
                            <th>{{__('backend.tables.created_at')}}</th>
                            <th>{{__('backend.tables.action')}}</th>
                        </tr>
                    </x-slot>
                    <x-slot name="body">
                        @foreach($orders as $item)
                            <tr data-id="{{$item->id}}">
                                <td></td>
                                <td>{{$item->id}}</td>
                                <td>{{$item->items_count}}</td>
                                <td class="text-nowrap">{{$item->orderable->name}}</td>
                                <td>{{$item->type}}</td>
                                <td>{{$item->amount + $item->tax - $item->discount}}</td>
                                <td>{{$item->tax}}</td>
                                <td>{{$item->discount}}</td>
                                <td>
                                    <span class="badge badge-light-primary">
                                       {{$item->currency->currency}}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-light-{{$item->orderStatus('color')}}">
                                        {{$item->orderStatus('name')}}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-light-{{$item->payment->paymentStatus('color')}}">
                                        {{$item->payment->paymentStatus('name')}}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge badge-light-{{$item->payment->paymentMethod('color')}}">
                                        {{$item->payment->paymentMethod('name')}}
                                    </span>
                                </td>
                                <td class="text-nowrap">{{$item->created_at}}</td>
                                <td class="text-nowrap">
                                    <a href="{{route('orders.show', $item->id)}}" class="btn btn-sm btn-warning"><i data-feather="eye"></i> {{__('backend.buttons.show')}}</a>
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
