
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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.reviews')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('reviews.index')}}">{{__('backend.pages.reviews')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.show_all_reviews')}}</li>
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
                :exportOptions="[1,2,3]"
                :hasTrash="false"
                :paging="false"
                :showNEntries="false"
                :searching="false"
                :customSearch="false"
                :paginationItems="$reviews"
                >
                    <x-slot name="header">
                        <tr>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.id')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.rate')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.product')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.status')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.is_logged_in')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.user_type')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.action')}}</th>
                        </tr>
                    </x-slot>
                    <x-slot name="body">
                        @foreach($reviews as $review)
                            <tr>
                                <td class="text-nowrap">{{$review->id}}</td>
                                <td class="text-nowrap">{{$review->rate}}</td>
                                <td class="text-nowrap"><a href="{{route('products.show', $review->product->id)}}" target="_blank">{{$review->product->name}}</a></td>
                                <td class="text-nowrap">
                                    @if($review->status)
                                        <span style="display: none">1</span>
                                        <i class="text-success" data-feather="check-circle"></i>
                                    @else
                                        <span style="display: none">0</span>
                                        <i class="text-danger" data-feather="x-circle"></i>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    @if($review->reviewer_id)
                                        <span style="display: none">1</span>
                                        <i class="text-success" data-feather="check-circle"></i>
                                    @else
                                        <span style="display: none">0</span>
                                        <i class="text-danger" data-feather="x-circle"></i>
                                    @endif
                                </td>
                                <td class="text-nowrap">{{$review->type}}</td>
                                <td class="text-nowrap">
                                    <button data-bs-target="#reviewInfo{{$review->id}}" data-bs-toggle="modal" class="btn btn-sm btn-info"><i data-feather="info"></i> {{__('backend.buttons.show')}}</button>
                                    <a href="javascript:void(0)" onclick="updateForm('{{route('reviews.update', $review->id)}}')" class="btn btn-sm btn-success"><i data-feather="edit"></i> {{__('backend.buttons.edit')}}</a>
                                    <button onclick="deleteModel('{{route('reviews.destroy', $review->id)}}', true)" class="btn btn-sm btn-danger"><i data-feather="trash"></i> {{__('backend.buttons.delete')}}</button>
                                </td>
                            </tr>
                            <div class="modal fade" id="reviewInfo{{$review->id}}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered modal-edit-user">
                                    <div class="modal-content">
                                        <div class="modal-header bg-transparent">
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body pb-5 px-sm-5 pt-50">
                                            <div class="text-center mb-2">
                                                <h1 class="mb-1">{{__('backend.review_information')}}</h1>
                                                <p>
                                                    @foreach(range(1, $review->rate) as $item)
                                                        <i class="text-danger" data-feather='star'></i>
                                                    @endforeach
                                                </p>
                                            </div>
                                            <form class="row gy-1 pt-75" onsubmit="return false">
                                                <div class="col-12">
                                                    <label class="form-label" for="modalEditUserFirstName">{{__('backend.tables.name')}}</label>
                                                    <input
                                                        disabled
                                                        type="text"
                                                        class="form-control"
                                                        value="{{$review->name}}"
                                                    />
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label" for="modalEditUserFirstName">{{__('backend.tables.email')}}</label>
                                                    <input
                                                        disabled
                                                        type="text"
                                                        class="form-control"
                                                        value="{{$review->email}}"
                                                    />
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label" for="modalEditUserFirstName">{{__('backend.tables.comment')}}</label>
                                                    <textarea
                                                        disabled
                                                        type="text"
                                                        class="form-control"
                                                    >{{$review->comment}}</textarea>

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

