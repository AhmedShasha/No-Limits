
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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.marketers')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('marketers.index')}}">{{__('backend.pages.marketers')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.show_all_marketers')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                </div>
            </div>
            <div class="content-body">
                <section id="card-navigation">
                    <div class="col-md-12">
                        <div class="card text-center mb-3">
                            <div class="card-body">
                                @include('backend.shared.errors')
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>{{__('backend.tables.id')}}</th>
                                        <th>{{__('backend.tables.name')}}</th>
                                        <th>{{__('backend.tables.email')}}</th>
                                        <th>{{__('backend.tables.wallet')}}</th>
                                        <th>{{__('backend.tables.total_commissions')}}</th>
                                        <th>{{__('backend.tables.unpaid')}}</th>
                                        <th>{{__('backend.tables.is_approved')}}</th>
                                        <th>{{__('backend.tables.is_verified')}}</th>
                                        <th>{{__('backend.tables.action')}}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($marketers as $marketer)
                                    <tr>
                                        <td>{{$marketer->id}}</td>
                                        <td>{{$marketer->username}}</td>
                                        <td>{{$marketer->email}}</td>
                                        <td>{{$marketer->wallet_sum_amount ?? 0}} <span class="badge badge-light-success">EGP</span></td>
                                        <td>{{$marketer->commissions_sum_commission ?? 0}} <span class="badge badge-light-primary">EGP</span></td>
                                        <td>{{($marketer->commissions_sum_commission ?? 0) - ($marketer->wallet_sum_amount ?? 0)}} <span class="badge badge-light-danger">EGP</span></td>
                                        <td>
                                            @if($marketer->is_approved)
                                                <i class="text-success" data-feather="check-circle"></i>
                                            @else
                                                <i class="text-danger" data-feather="x-circle"></i>
                                            @endif
                                        </td>
                                        <td>
                                            @if($marketer->hasVerifiedEmail())
                                                <i class="text-success" data-feather="check-circle"></i>
                                            @else
                                                <i class="text-danger" data-feather="x-circle"></i>
                                            @endif
                                        </td>
                                        <td>
                                            <button onclick="updateForm('{{route('marketers.update', $marketer->id)}}')" class="btn btn-sm btn-success"><i data-feather='edit'></i> {{__('backend.buttons.change_approving_status')}}</button>
                                            <a href="{{route('marketers.show', $marketer->id)}}" class="btn btn-sm btn-warning"><i data-feather="eye"></i> {{__('backend.buttons.show')}}</a>
                                            <button onclick="deleteModel('{{route('marketers.destroy', $marketer->id)}}')" class="btn btn-sm btn-danger"><i data-feather="trash"></i> {{__('backend.buttons.delete')}}</button>
                                        </td>
                                    </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <!-- END: Content-->
@endsection


