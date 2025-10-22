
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
                                    <li class="breadcrumb-item"><a href="{{route('attributes.index')}}">{{__('backend.pages.attributes')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.show_all_trashed_attributes')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                        <a class="btn btn-primary" href="{{route('attributes.create')}}"><i data-feather="plus-square"></i> {{__('backend.buttons.add_new_attribute')}}</a>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <x-dt
                :hasForceDelete="true"
                :hasRestore="true"
                :hasExport="true"
                :exportTypes="['excel', 'print']"
                :exportOptions="[1,2,3,4]"
                :multiDeleteRouteName="route('attributes.force-delete-bulk')"
                :restoreRouteName="route('attributes.restore-bulk')"
                >
                    <x-slot name="header">
                        <tr>
                            <th></th>
                            <th>{{__('backend.tables.id')}}</th>
                            <th>{{__('backend.tables.name')}}</th>
                            <th>{{__('backend.tables.created_at')}}</th>
                            <th>{{__('backend.tables.deleted_at')}}</th>
                            <th>{{__('backend.tables.action')}}</th>
                        </tr>
                    </x-slot>
                    <x-slot name="body">
                        @foreach($attributes as $item)
                            <tr data-id="{{$item->id}}">
                                <td></td>
                                <td>{{$item->id}}</td>
                                <td>{{$item->name}}</td>
                                <td>{{$item->created_at}}</td>
                                <td>{{$item->deleted_at}}</td>
                                <td>
                                    <button onclick="restoreModel('{{route('attributes.restore', $item->id)}}')" class="btn btn-sm btn-success"><i data-feather="refresh-cw"></i> {{__('backend.buttons.restore_item')}}</button>
                                    <button onclick="deleteModel('{{route('attributes.force-delete', $item->id)}}')" class="btn btn-sm btn-danger"><i data-feather="trash"></i> {{__('backend.buttons.force_delete')}}</button>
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

