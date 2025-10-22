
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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.vendors')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('vendors.index')}}">{{__('backend.pages.vendors')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.show_all_vendors')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                    </div>
                </div>
            </div>
            <div class="content-body">
                <x-dt
                :hasMultiDelete="false"
                :hasExport="true"
                :exportTypes="['excel', 'print']"
                :exportOptions="[0,1,2,3,4]"
                :hasTrash="false"
                :paging="false"
                :showNEntries="false"
                :searching="false"
                :customSearch="true"
                :paginationItems="$vendors"
                >
                    <x-slot name="header">
                        <tr>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.id')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.name')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.phone')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.code')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.email')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.has_active_email')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.vendor_approved_status')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.created_at')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.action')}}</th>
                        </tr>
                    </x-slot>
                    <x-slot name="body">
                        @foreach($vendors as $vendor)
                            <tr>
                                <td class="text-nowrap">{{$vendor->id}}</td>
                                <td class="text-nowrap">{{$vendor->name}}</td>
                                <td class="text-nowrap">{{$vendor->phone}}</td>
                                <td class="text-nowrap">{{$vendor->code}}</td>
                                <td class="text-nowrap">{{$vendor->email}}</td>
                                <td class="text-nowrap">
                                    @if($vendor->hasVerifiedEmail())
                                        <span style="display: none">1</span>
                                        <i class="text-success" data-feather="check-circle"></i>
                                    @else
                                        <span style="display: none">0</span>
                                        <i class="text-danger" data-feather="x-circle"></i>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    @if($vendor->is_approved)
                                        <span style="display: none">1</span>
                                        <i class="text-success" data-feather="check-circle"></i>
                                    @else
                                        <span style="display: none">0</span>
                                        <i class="text-danger" data-feather="x-circle"></i>
                                    @endif
                                </td>
                                <td class="text-nowrap">{{$vendor->created_at->format(standard_date_format())}}</td>
                                <td class="text-nowrap">
                                    <button data-bs-target="#vendorDocs{{$vendor->id}}" data-bs-toggle="modal" class="btn btn-sm btn-info"><i data-feather="info"></i> {{__('backend.buttons.show')}}</button>
                                    <a href="javascript:void(0)" onclick="updateForm('{{route('vendors.update', $vendor->id)}}')" class="btn btn-sm btn-primary"><i data-feather='check-circle'></i> {{__('backend.buttons.approve')}}</a>
                                    <button onclick="deleteModel('{{route('vendors.destroy', $vendor->id)}}', true)" class="btn btn-sm btn-danger"><i data-feather="trash"></i> {{__('backend.buttons.delete')}}</button>
                                </td>
                            </tr>
                            <div class="modal fade" id="vendorDocs{{$vendor->id}}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered modal-edit-user">
                                    <div class="modal-content">
                                        <div class="modal-header bg-transparent">
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body pb-5 px-sm-5 pt-50">
                                            <div class="text-center mb-2">
                                                <h1 class="mb-1">{{__('backend.vendor_docs')}}</h1>
                                                <p>
                                                    @foreach($vendor->media as $item)
                                                            <embed src="{{$item->getUrl()}}" width="100%" height="600" type='{{$item->mime_type}}'>
                                                    @endforeach
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </x-slot>
                </x-dt>

            </div>
        </div>
    </div>
    <!-- END: Content-->
@endsection

