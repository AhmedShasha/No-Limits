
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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.categories')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('category.index')}}">{{__('backend.pages.categories')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.show_all_categories')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                        <a class="btn btn-primary" href="{{route('category.create')}}"><i data-feather="plus-square"></i> {{__('backend.buttons.add_new_category')}}</a>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <x-dt
                :hasMultiDelete="true"
                :hasExport="true"
                :hasTrash="true"
                :exportTypes="['excel', 'print']"
                :exportOptions="[1,2,3,4]"
                :multiDeleteRouteName="route('category.delete-bulk')"
                :trashRouteName="route('category.trash')"
                >
                    <x-slot name="header">
                        <tr>
                            <th></th>
                            <th>{{__('backend.tables.id')}}</th>
                            <th>{{__('backend.parent_category')}}</th>
                            <th>{{__('backend.tables.name')}}</th>
                            <th class="text-nowrap">{{__('backend.tables.header.image')}}</th>
                            <th>{{__('backend.tables.created_at')}}</th>
                            <th>{{__('backend.tables.action')}}</th>
                        </tr>
                    </x-slot>
                    <x-slot name="body">
                        @foreach($categories as $item)
                            <tr data-id="{{$item->id}}">
                                <td></td>
                                <td>{{$item->id}}</td>
                               @if($item->parent_id)
                                    <td>
                                        <span class="badge badge-light-warning">
                                        {{$item->parentCategory->name}}
                                        </span>
                                    </td>
                                @else
                                    <td>
                                        <span class="badge badge-light-warning">
                                            {{__('backend.not_found_category')}}
                                        </span>
                                    </td>

                               @endif
                                <td>{{$item->name}}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class=" me-50">
                                            <img src="{{$item?->media?->first()?->getUrl() ?? ''}}"  width="100" height="100">
                                        </div>
                                    </div>
                                </td>
                                <td>{{$item->created_at}}</td>
                                <td>
                                    <a href="{{route('category.edit', $item->id)}}" class="btn btn-sm btn-success"><i data-feather="edit"></i> {{__('backend.buttons.edit')}}</a>
                                    <button onclick="deleteModel('{{route('category.destroy', $item->id)}}')" class="btn btn-sm btn-danger"><i data-feather="trash"></i> {{__('backend.buttons.delete')}}</button>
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

