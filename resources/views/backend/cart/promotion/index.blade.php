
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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.promotions')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('promotions.index')}}">{{__('backend.pages.promotions')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.show_all_promotions')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                        <a class="btn btn-primary" href="{{route('promotions.create')}}"><i data-feather="plus-square"></i> {{__('backend.buttons.add_new_promotion')}}</a>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <x-dt
                    :hasMultiDelete="false"
                    :hasExport="false"
                    :exportTypes="['excel', 'print']"
                    :exportOptions="[1,2,3]"
                    :hasTrash="false"
                    :paging="false"
                    :showNEntries="false"
                    :searching="true"
                    :customSearch="false"
                >
                    <x-slot name="header">
                        <tr>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.id')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.invoice_number')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.status')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.is_valid')}}</th>
                            {{--                            <th scope="col" class="text-nowrap">{{__('backend.tables.usage_count')}}</th>--}}
                            <th scope="col" class="text-nowrap">{{__('backend.tables.tax')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.discount')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.expire_at')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.created_at')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.action')}}</th>
                        </tr>
                    </x-slot>
                    <x-slot name="body">
                        @foreach($items as $item)
                            <tr>
                                <td class="text-nowrap">{{$item->id}}</td>
                                <td class="text-nowrap">{{$item->invoice_number}}</td>
                                <td class="text-nowrap">
                                    @if($item->isActive())
                                        <span style="display: none">1</span>
                                        <i class="text-success" data-feather="check-circle"></i>
                                    @else
                                        <span style="display: none">0</span>
                                        <i class="text-danger" data-feather="x-circle"></i>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    @if($item->isValid())
                                        <i class="text-success" data-feather="check-circle"></i>
                                        <span>{{__('backend.yes')}}</span>
                                    @else
                                        <i class="text-danger" data-feather="x-circle"></i>
                                        <span>{{__('backend.no')}}</span>
                                    @endif
                                </td>
                                {{--                                <td class="text-nowrap">{{$item->usage_count}}</td>--}}
                                <td class="text-nowrap">{!! $item->aliasTax !!}</td>
                                <td class="text-nowrap">{!! $item->aliasDiscount !!}</td>
                                <td class="text-nowrap">{{$item->expire_at}}</td>
                                <td class="text-nowrap">{{$item->created_at}}</td>
                                <td class="text-nowrap">
                                    <button class="btn btn-sm btn-outline-info" onclick="copyLink('{{route('offers', $item->invoice_number)}}')"><i data-feather="external-link"></i> {{__('backend.buttons.copy')}}</button>
                                    <a href="{{route('promotions.show', $item->id)}}" class="btn btn-sm btn-info"><i data-feather="info"></i> {{__('backend.buttons.show')}}</a>
                                    <a href="{{route('promotions.edit', $item->id)}}" class="btn btn-sm btn-success"><i data-feather="edit"></i> {{__('backend.buttons.edit')}}</a>
                                    <button onclick="deleteModel('{{route('promotions.destroy', $item->id)}}', true)" class="btn btn-sm btn-danger"><i data-feather="trash"></i> {{__('backend.buttons.delete')}}</button>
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
