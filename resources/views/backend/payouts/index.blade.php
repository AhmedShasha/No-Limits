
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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.payouts')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('payouts.index')}}">{{__('backend.pages.payouts')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.show_all_payouts')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                        @ableTo(create_payout)
                        <a class="btn btn-primary" href="{{route('payouts.create')}}"><i data-feather='plus-square'></i> {{__('backend.buttons.add_new_payout')}}</a>
                        @endAbleTo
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
                :paginationItems="$payouts"
                >
                    <x-slot name="header">
                        <tr>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.id')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.marketer_name')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.marketer_phone')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.amount')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.currency')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.status')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.method')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.created_by')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.payout_at')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.created_at')}}</th>
                            <th scope="col" class="text-nowrap">{{__('backend.tables.action')}}</th>
                        </tr>
                    </x-slot>
                    <x-slot name="body">
                        @foreach($payouts as $payout)
                            <tr>
                                <td class="text-nowrap">{{$payout->id}}</td>
                                <td class="text-nowrap">{{$payout->marketer->username}}</td>
                                <td class="text-nowrap">{{$payout->marketer->phone}}</td>
                                <td class="text-nowrap">{{$payout->amount}}</td>
                                <td class="text-nowrap">{{$payout->currency}}</td>
                                <td class="text-nowrap">
                                    @if($payout->status == \App\Enums\PayoutStatus::PENDING->value)
                                        <span class="badge badge-light-warning">{{__('backend.payout_statuses.pending')}}</span>
                                    @elseif($payout->status === \App\Enums\PayoutStatus::APPROVED->value)
                                        <span class="badge badge-light-success">{{__('backend.payout_statuses.approved')}}</span>
                                    @else
                                        <span class="badge badge-light-danger">{{__('backend.payout_statuses.rejected')}}</span>
                                    @endif
                                </td>
                                <td class="text-nowrap">{{$payout->method}}</td>
                                <td class="text-nowrap">{{$payout->user->full_name}}</td>
                                <td class="text-nowrap">{{$payout->payout_at}}</td>
                                <td class="text-nowrap">{{$payout->created_at->format(standard_date_format())}}</td>
                                <td class="text-nowrap">
                                    <button data-bs-target="#payoutInfo{{$payout->id}}" data-bs-toggle="modal" class="btn btn-sm btn-info"><i data-feather="info"></i> {{__('backend.buttons.show')}}</button>
                                    @ableTo(create_payout)
                                    @if($payout->status === \App\Enums\PayoutStatus::PENDING->value)
                                        <a href="{{route('payouts.edit', $payout->id)}}" class="btn btn-sm btn-success"><i data-feather="edit"></i> {{__('backend.buttons.edit')}}</a>
                                    @endif
                                    @if($payout->status != \App\Enums\PayoutStatus::REJECTED->value)
                                        <button onclick="deleteModel('{{route('payouts.destroy', $payout->id)}}', true)" class="btn btn-sm btn-danger"><i data-feather="trash"></i> {{__('backend.buttons.reject')}}</button>
                                    @endif
                                    @endAbleTo
                                </td>
                            </tr>
                            <div class="modal fade" id="payoutInfo{{$payout->id}}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered modal-edit-user">
                                    <div class="modal-content">
                                        <div class="modal-header bg-transparent">
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body pb-5 px-sm-5 pt-50">
                                            <div class="text-center mb-2">
                                                <h1 class="mb-1">{{__('backend.payout_information')}}</h1>
                                            </div>
                                            <form class="row gy-1 pt-75" onsubmit="return false">
                                                <div class="col-12">
                                                    <label class="form-label" for="modalEditUserFirstName">{{__('backend.tables.notes')}}</label>
                                                    <textarea
                                                        disabled
                                                        type="text"
                                                        class="form-control"
                                                    >{{$payout->note}}</textarea>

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

