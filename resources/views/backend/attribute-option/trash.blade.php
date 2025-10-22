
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
                                    <li class="breadcrumb-item"><a href="{{route('attribute-options.index')}}">{{__('backend.pages.attribute_options')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.show_all_trashed_attribute_options')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                        <a class="btn btn-primary" href="{{route('attribute-options.create')}}"><i data-feather="plus-square"></i> {{__('backend.buttons.add_new_attribute_option')}}</a>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <x-dt
                :hasForceDelete="true"
                :hasRestore="true"
                :hasExport="true"
                :exportTypes="['excel', 'print']"
                :exportOptions="[1,2,3,4,5]"
                :multiDeleteRouteName="route('attribute-options.force-delete-bulk')"
                :restoreRouteName="route('attribute-options.restore-bulk')"
                >
                    <x-slot name="header">
                        <tr>
                            <th></th>
                            <th>{{__('backend.tables.id')}}</th>
                            <th>{{__('backend.tables.attribute')}}</th>
                            <th>{{__('backend.tables.value')}}</th>
                            <th>{{__('backend.tables.created_at')}}</th>
                            <th>{{__('backend.tables.deleted_at')}}</th>
                            <th>{{__('backend.tables.action')}}</th>
                        </tr>
                    </x-slot>
                    <x-slot name="body">
                    @php $colors = ['warning', 'danger']; $pointer = 0; @endphp
                    @foreach($attributes as $attributeId => $options)
                        @foreach($options as $option)
                                <tr data-id="{{$option->id}}">
                                    <td></td>
                                    <td>{{$option->id}}</td>
                                    <td><span class="badge badge-light-{{$colors[$pointer]}}">{{$option->attribute->name}}</span></td>
                                    <td><span class="badge badge-light-{{$colors[$pointer]}}">{{$option->name}}</span></td>
                                    <td>{{$option->created_at}}</td>
                                    <td>{{$option->deleted_at}}</td>
                                    <td>
                                        <button onclick="restoreModel('{{route('attribute-options.restore', $option->id)}}')" class="btn btn-sm btn-success"><i data-feather="refresh-cw"></i> {{__('backend.buttons.restore_item')}}</button>
                                        <button onclick="deleteModel('{{route('attribute-options.force-delete', $option->id)}}')" class="btn btn-sm btn-danger"><i data-feather="trash"></i> {{__('backend.buttons.force_delete')}}</button>
                                    </td>
                                </tr>
                            @endforeach
                            @php $pointer = ($pointer + 1 === count($colors) ? 0 : $pointer+1);@endphp
                        @endforeach
                    </x-slot>
                </x-dt>


            </div>
        </div>
    </div>
    <!-- END: Content-->
@endsection

