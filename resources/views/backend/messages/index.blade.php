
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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.messages')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('messages.index')}}">{{__('backend.pages.messages')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.show_all_messages')}}</li>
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
                :hasExport="false"
                :exportTypes="['excel', 'print']"
                :exportOptions="[0,1,2,3,4]"
                :hasTrash="false"
                :paging="false"
                :showNEntries="false"
                :searching="false"
                :customSearch="true"
                :paginationItems="$messages"
                >
                    <x-slot name="header">
                        <tr>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.id')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.name')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.phone')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.email')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.created_at')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.action')}}</th>
                        </tr>
                    </x-slot>
                    <x-slot name="body">
                        @foreach($messages as $message)
                            <tr>
                                <td class="text-nowrap">{{$message->id}}</td>
                                <td class="text-nowrap">{{$message->name}}</td>
                                <td class="text-nowrap">{{$message->phone}}</td>
                                <td class="text-nowrap">{{$message->email}}</td>
                                <td class="text-nowrap">{{$message->created_at->format(standard_date_format())}}</td>
                                <td class="text-nowrap">
                                    <button data-bs-target="#messageInfo{{$message->id}}" data-bs-toggle="modal" class="btn btn-sm btn-info"><i data-feather="info"></i> {{__('backend.buttons.show')}}</button>
                                    <button onclick="deleteModel('{{route('messages.destroy', $message->id)}}', true)" class="btn btn-sm btn-danger"><i data-feather="trash"></i> {{__('backend.buttons.delete')}}</button>
                                </td>
                            </tr>
                            <div class="modal fade" id="messageInfo{{$message->id}}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered modal-edit-user">
                                    <div class="modal-content">
                                        <div class="modal-header bg-transparent">
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body pb-5 px-sm-5 pt-50">
                                            <div class="text-center mb-2">
                                                <h1 class="mb-1">{{__('backend.message_information')}}</h1>
                                            </div>
                                            <form class="row gy-1 pt-75" onsubmit="return false">
                                                <div class="col-12">
                                                    <label class="form-label" for="modalEditUserFirstName">{{__('backend.tables.message')}}</label>
                                                    <textarea
                                                        disabled
                                                        type="text"
                                                        class="form-control"
                                                    >{{$message->message}}</textarea>

                                                </div>
                                            </form>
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

