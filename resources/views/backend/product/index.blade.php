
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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.product_setup')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('products.index')}}">{{__('backend.pages.products')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.show_all_products')}}</li>
                                </ol>
                            </div>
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
                                   {{__('backend.buttons.filter_by', ['item' => request('category', 'All Categories')])}}
                                </span>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{request()->fullUrlWithQuery(['category' => null])}}">All Categories</a>
                            @foreach($categories as $category)
                                    <a class="dropdown-item" href="{{request()->fullUrlWithQuery(['category' => $category->name, 'page' => 1])}}">{{$category->name}}</a>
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

                        <a class="btn btn-primary" href="{{route('product-setup.create')}}"><i data-feather="plus-square"></i> {{__('backend.buttons.add_new_product')}}</a>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <x-dt
                    :hasMultiDelete="true"
                    :hasExport="true"
                    :hasTrash="true"
                    :paging="false"
                    :showNEntries="false"
                    :searching="false"
                    :customSearch="true"
                    :exportTypes="['excel', 'print']"
                    :exportOptions="[1,2,3,4,5,6,7,8,9,10]"
                    :multiDeleteRouteName="route('products.delete-bulk')"
                    :trashRouteName="route('products.trash')"
                    :paginationItems="$products"
                >
                    <x-slot name="header">
                        <tr>
                            <th></th>
                            <th>{{__('backend.tables.id')}}</th>
                            <th>{{__('backend.tables.sku')}} (SKU)</th>
                            <th>{{__('backend.tables.sku')}}</th>
                            <th>{{__('backend.tables.name')}}</th>
                            <th>{{__('backend.tables.type')}}</th>
                            <th>{{__('backend.tables.category')}}</th>
                            <th>{{__('backend.tables.brand')}}</th>
                            <th>{{__('backend.tables.status')}}</th>
                            <th>{{__('backend.tables.is_best')}}</th>
                            <th class="text-nowrap">{{__('backend.tables.is_out_of_stock')}}</th>
                            <th>{{__('backend.tables.created_at')}}</th>
                            <th class="text-nowrap">{{__('backend.tables.action')}}</th>
                        </tr>
                    </x-slot>
                    <x-slot name="body">
                        @foreach($products as $item)
                            <tr data-id="{{$item->id}}">
                                <td></td>
                                <td>{{$item->id}}</td>
                                <td>{{$item->sku}}</td>
                                <td>{{$item->code}}</td>
                                <td>{{$item->name}}</td>
                                <td>{{$item->type}}</td>
                                <td>{{$item->category->name}}</td>
                                <td>{{$item->brand->name}}</td>
                                <td>
                                    @if($item->is_visible)
                                        <span style="display: none">1</span>
                                        <i class="text-success" data-feather="check-circle"></i>
                                    @else
                                        <span style="display: none">0</span>
                                        <i class="text-danger" data-feather="x-circle"></i>
                                    @endif
                                </td>
                                <td>
                                    @if($item->is_best)
                                        <span style="display: none">1</span>
                                        <i class="text-success" data-feather="check-circle"></i>
                                    @else
                                        <span style="display: none">0</span>
                                        <i class="text-danger" data-feather="x-circle"></i>
                                    @endif
                                </td>
                                <td>
                                    @if($item->is_out_of_stock)
                                        <span style="display: none">1</span>
                                        <i class="text-success" data-feather="check-circle"></i>
                                    @else
                                        <span style="display: none">0</span>
                                        <i class="text-danger" data-feather="x-circle"></i>
                                    @endif
                                </td>
                                <td>{{$item->created_at}}</td>
                                <td class="text-nowrap" >
                                    <a href="{{route('products.show', $item->id)}}" class="btn btn-sm btn-info"><i data-feather="tool"></i> {{__('backend.buttons.manage')}}</a>
                                    <button onclick="deleteModel('{{route('products.destroy', $item->id)}}')" class="btn btn-sm btn-danger"><i data-feather="trash"></i> {{__('backend.buttons.delete')}}</button>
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

