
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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.users')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('users.index')}}">{{__('backend.pages.users')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.show_all_users')}}</li>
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
                :paginationItems="$users"
                >
                    <x-slot name="header">
                        <tr>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.id')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.name')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.phone')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.email')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.has_active_email')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.created_at')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.action')}}</th>
                        </tr>
                    </x-slot>
                    <x-slot name="body">
                        @foreach($users as $user)
                            <tr>
                                <td class="text-nowrap">{{$user->id}}</td>
                                <td class="text-nowrap">{{$user->name}}</td>
                                <td class="text-nowrap">{{$user->phone}}</td>
                                <td class="text-nowrap">{{$user->email}}</td>
                                <td class="text-nowrap">
                                    @if($user->hasVerifiedEmail())
                                        <span style="display: none">1</span>
                                        <i class="text-success" data-feather="check-circle"></i>
                                    @else
                                        <span style="display: none">0</span>
                                        <i class="text-danger" data-feather="x-circle"></i>
                                    @endif
                                </td>
                                <td class="text-nowrap">{{$user->created_at->format(standard_date_format())}}</td>
                                <td class="text-nowrap">
                                    <button onclick="deleteModel('{{route('users.destroy', $user->id)}}', true)" class="btn btn-sm btn-danger"><i data-feather="trash"></i> {{__('backend.buttons.delete')}}</button>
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

