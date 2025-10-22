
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
                                    <li class="breadcrumb-item active">{{__('backend.pages.details')}}</li>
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
                <section id="card-navigation">
                    <div class="row">
                        <div class="col-md-12">

                            <div class="card text-center mb-3">

                                <div class="card-body">
                                    <form id="myForm">
                                        <div class="row g-1">
                                            <div class="col-md-4 col-4 position-relative">
                                                <label class="form-label" for="username">{{__('backend.admin.username')}}</label>
                                                <input type="text"  readonly class="form-control" id="username" name="username" placeholder="{{__('backend.enter_admin_username')}}" value="{{$marketer->username}}" required />
                                            </div>
                                            <div class="col-md-4 col-4 position-relative">
                                                <label class="form-label" for="phone">{{__('backend.admin.phone')}}</label>
                                                <input type="text"  readonly class="form-control" id="phone" name="phone" placeholder="{{__('backend.enter_admin_phone')}}" value="{{$marketer->phone}}" required />
                                            </div>

                                            <div class="col-md-4 col-4 position-relative">
                                                <label class="form-label" for="email">{{__('backend.admin.email')}}</label>
                                                <input type="email" readonly class="form-control" id="email" name="email" placeholder="{{__('backend.enter_admin_email')}}" value="{{$marketer->email}}" required />
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="card table-responsive">
                                <div class="card-header">
                                    <h4 class="card-title">
                                        {{__('backend.tables.orders_commissions')}}
                                    </h4>
                                </div>
                                <div class="card-body">
                                    <table class="datatables-basic table table-responsive">
                                        <thead>
                                            <tr>
                                                <th scope="col" class="text-nowrap">{{__('backend.tables.id')}}</th>
                                                <th scope="col" class="text-nowrap">{{__('backend.tables.coupon')}}</th>
                                                <th scope="col" class="text-nowrap">{{__('backend.tables.order_id')}}</th>
                                                <th scope="col" class="text-nowrap">{{__('backend.tables.customer_name')}}</th>
                                                <th scope="col" class="text-nowrap">{{__('backend.tables.commission')}}</th>
                                                {{--                                <th scope="col" class="text-nowrap">{{__('backend.tables.is_paid')}}</th>--}}
                                                <th scope="col" class="text-nowrap">{{__('backend.tables.created_at')}}</th>
                                                {{--                                <th scope="col" class="text-nowrap">{{__('backend.tables.action')}}</th>--}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($items as $item)
                                            <tr>
                                                <td class="text-nowrap">{{$item->id}}</td>
                                                <td class="text-nowrap">{{$item->coupon->code}}</td>
                                                <td class="text-nowrap">{{$item->order->id}}</td>
                                                <td class="text-nowrap">{{$item->customer->name}}</td>
                                                <td class="text-nowrap">{{$item->commission}}</td>
                                                {{--                                    <td class="text-nowrap">--}}
                                                {{--                                        @if($item->is_paid)--}}
                                                {{--                                            <span style="display: none">1</span>--}}
                                                {{--                                            <i class="text-success" data-feather="check-circle"></i>--}}
                                                {{--                                        @else--}}
                                                {{--                                            <span style="display: none">0</span>--}}
                                                {{--                                            <i class="text-danger" data-feather="x-circle"></i>--}}
                                                {{--                                        @endif--}}
                                                {{--                                    </td>--}}
                                                <td class="text-nowrap">{{$item->created_at->format(standard_date_format())}}</td>
                                                {{--                                    <td class="text-nowrap">--}}
                                                {{--                                        <a href="{{route('coupons.edit', $coupon->id)}}" class="btn btn-sm btn-success"><i data-feather="edit"></i> {{__('backend.buttons.edit')}}</a>--}}
                                                {{--                                        <a href="{{route('coupons.show', $coupon->id)}}" class="btn btn-sm btn-warning"><i data-feather="eye"></i> {{__('backend.buttons.coupon_usages')}}</a>--}}
                                                {{--                                        <button onclick="deleteModel('{{route('coupons.destroy', $coupon->id)}}', true)" class="btn btn-sm btn-danger"><i data-feather="trash"></i> {{__('backend.buttons.delete')}}</button>--}}
                                                {{--                                    </td>--}}
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                @if(!is_null($items))
                                    {!! $items->appends(request()->except('usagePage'))->render('backend.shared.paginator') !!}
                                @endif
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="card table-responsive">
                                <div class="card-header">
                                    <h4 class="card-title">
                                        {{__('backend.tables.payouts')}}
                                    </h4>
                                </div>
                                <div class="card-body">
                                    <table class="datatables-basic table table-responsive">
                                        <thead>
                                            <tr>
                                                <th scope="col" class="text-nowrap">{{__('backend.tables.id')}}</th>
                                                <th scope="col" class="text-nowrap">{{__('backend.tables.amount')}}</th>
                                                <th scope="col" class="text-nowrap">{{__('backend.tables.currency')}}</th>
                                                <th scope="col" class="text-nowrap">{{__('backend.tables.status')}}</th>
                                                <th scope="col" class="text-nowrap">{{__('backend.tables.method')}}</th>
                                                <th scope="col" class="text-nowrap">{{__('backend.tables.payout_at')}}</th>
                                                <th scope="col" class="text-nowrap">{{__('backend.tables.created_at')}}</th>
                                                <th scope="col" class="text-nowrap">{{__('backend.tables.created_by')}}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($payouts as $payout)
                                            <tr>
                                                <td class="text-nowrap">{{$payout->id}}</td>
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
                                                <td class="text-nowrap">{{$payout->payout_at}}</td>
                                                <td class="text-nowrap">{{$item->created_at->format(standard_date_format())}}</td>
                                                <td class="text-nowrap">{{$payout->user->full_name}}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                @if(!is_null($payouts))
                                    {!! $payouts->appends(request()->except('payoutPage'))->render('backend.shared.paginator') !!}
                                @endif
                            </div>
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>
    <!-- END: Content-->
@endsection

@section('js_after_app')
    <script>

    </script>
@endsection

