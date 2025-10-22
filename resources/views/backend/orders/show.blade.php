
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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.orders')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('orders.index')}}">{{__('backend.pages.orders')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.show_order_details')}}</li>
                                    <li class="breadcrumb-item active">
                                        <span class="badge badge-light-warning">
                                            {{$order->id}}
                                        </span>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                        <button type="button" class="btn btn-primary" onclick="window.print()">
                            <i data-feather="printer"></i> {{__('backend.buttons.print')}}
                        </button>

                    </div>
                </div>
            </div>
            <div class="content-body">
                <section id="card-navigation">
                    <div class="col-md-12">

                        <div class="card text-center mb-3">

                            <div class="card-body">
                                <div class="card-header">
                                    <h4 class="card-title">{{__('backend.order_details')}}</h4>
                                </div>
                                <form action="{{route('orders.update', $order->id)}}" method="post">
                                    @csrf
                                    @method('put')
                                <div class="row g-1">
                                        <div class="col-md-4 col-4 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.id')}}</span></label>
                                            <input type="text" class="form-control"   value="{{$order->id}}" disabled required />
                                        </div>
                                        <div class="col-md-4 col-4 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.amount')}}</span></label>
                                            <input type="text" class="form-control"   value="{{$order->amount + $order->tax + $order->shipping_amount - $order->discount}}" disabled required />
                                        </div>
                                        <div class="col-md-4 col-4 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.tax')}}</span></label>
                                            <input type="text" class="form-control" disabled value="{{$order->tax}}" required />
                                        </div>
                                        <div class="col-md-4 col-4 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.discount')}}</span></label>
                                            <input type="text" disabled class="form-control"   value="{{$order->discount}}" required />
                                        </div>
                                    <div class="col-md-4 col-4 position-relative">
                                        <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.currency')}}</span></label>
                                        <input type="text" disabled class="form-control"   value="{{$order->currency->currency}}" required />
                                    </div>
                                    <div class="col-md-4 col-4 position-relative">
                                        <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.coupon')}}</span></label>
                                        <input type="text" disabled class="form-control"  value="{{$order->coupon}}" required />
                                    </div>
                                    <div class="col-md-4 col-4 position-relative">
                                        <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.created_at')}}</span></label>
                                        <input type="text" disabled class="form-control"  value="{{$order->created_at}}" required />
                                    </div>
                                    <div class="col-md-3 col-3 position-relative">
                                        <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.updated_at')}}</span></label>
                                        <input type="text" disabled class="form-control"  value="{{$order->updated_at}}" required />
                                    </div>
                                        <div class="col-md-3 col-3 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.status')}}</span></label>
                                            <select name="status" class="form-select">
                                                @foreach(order_status() as $status => $values)
                                                 <option value="{{$status}}" @if($status === $order->status) selected @endif>{{$values['name']}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    <div class="col-md-2 col-2 position-relative">
                                        <br>
                                        <button class="btn btn-lg btn-success">{{__('backend.buttons.save')}}</button>
                                    </div>

                                </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </section>
                <section>
                    <div class="col-md-12">
                        <div class="card text-center mb-3">
                            <div class="card-body">
                               <div class="card-header">
                                   <h4 class="card-title">{{__('backend.order_items')}}</h4>
                               </div>
                                <div class="row g-1">
                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <th scope="col" class="text-nowrap">{{__('backend.tables.id')}}</th>
                                            <th scope="col" class="text-nowrap">{{__('backend.tables.quantity')}}</th>
                                            <th scope="col" class="text-nowrap">{{__('backend.tables.price')}}</th>
                                            <th scope="col" class="text-nowrap">{{__('backend.tables.product')}}</th>
                                            <th scope="col" class="text-nowrap">{{__('backend.tables.sku')}}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($order->items as $item)
                                            <tr>
                                                <td class="text-nowrap">{{$item->id}}</td>
                                                <td class="text-nowrap">{{$item->quantity}}</td>
                                                <td class="text-nowrap">{{$item->unit_price * $item->quantity}}</td>
                                                <td class="text-nowrap">
                                                    <a href="{{route('products.show', $item->baseProduct()->id)}}" target="_blank">
                                                        {{$item->baseProduct()->name}}
                                                    </a>
                                                </td>
                                                <td class="text-nowrap">
                                                    {{$item->product->sku}}
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <section>
                    <div class="col-md-12">

                        <div class="card text-center mb-3">

                            <div class="card-body">
                                <div class="card-header">
                                    <h4 class="card-title">{{__('backend.order.payment_details')}}</h4>
                                </div>
                                <form action="{{route('orders.update', $order->id)}}" method="post">
                                    @csrf
                                    @method('put')
                                    <div class="row g-1">
                                        <div class="col-md-4 col-4 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.payment_id')}}</span></label>
                                            <input type="text" class="form-control"   value="{{$order->payment->payment_id}}" disabled required />
                                        </div>
                                        <div class="col-md-4 col-4 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.transaction_id')}}</span></label>
                                            <input type="text" class="form-control"   value="{{$order->payment->transaction_id}}" disabled required />
                                        </div>
                                        <div class="col-md-4 col-4 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.invoice_id')}}</span></label>
                                            <input type="text" class="form-control" disabled value="{{$order->payment->invoice_id}}" required />
                                        </div>
                                        <div class="col-md-12 col-12 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.invoice_url')}}</span></label>
                                            <input type="text" disabled class="form-control"   value="{{$order->payment->invoice_url}}" required />
                                        </div>
                                        <div class="col-md-4 col-4 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.payment_method')}}</span></label>
                                            <input type="text" disabled class="form-control"   value="{{$order->payment->payment_method}}" required />
                                        </div>
                                        <div class="col-md-4 col-4 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.created_at')}}</span></label>
                                            <input type="text" disabled class="form-control"  value="{{$order->created_at}}" required />
                                        </div>
                                        <div class="col-md-4 col-4 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.created_at')}}</span></label>
                                            <input type="text" disabled class="form-control"  value="{{$order->updated_at}}" required />
                                        </div>
                                        @if($order->payment->payment_method === \App\Enums\PaymentMethod::CASH_ON_DELIVERY->value)
                                        <div class="col-md-4 col-4 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.payment_status')}}</span></label>
                                            <select name="payment_status" class="form-select">
                                                <option value="{{\App\Enums\PaymentStatus::PENDING->value}}" @if(\App\Enums\PaymentStatus::PENDING->value === $order->payment->status) selected @endif>{{__('backend.payment_pending_status')}}</option>
                                                <option value="{{\App\Enums\PaymentStatus::PAID->value}}" @if(\App\Enums\PaymentStatus::PAID->value === $order->payment->status) selected @endif>{{__('backend.payment_paid_status')}}</option>
                                            </select>
                                        </div>
                                            <div class="col-md-2 col-2 position-relative">
                                                <br>
                                                <button class="btn btn-lg btn-success">{{__('backend.buttons.save')}}</button>
                                            </div>
                                        @else
                                        <div class="col-md-4 col-4 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.payment_status')}}</span></label>
                                            <input type="text" disabled class="form-control"  value="{{$order->payment->status}}" required />
                                        </div>
                                        @endif
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </section>
                <section>
                    <div class="col-md-12">

                        <div class="card text-center mb-3">

                            <div class="card-body">
                                <div class="card-header">
                                    <h4 class="card-title">{{__('backend.order.customer_details')}}</h4>
                                </div>
                                <div class="row g-1">
                                    <div class="col-md-4 col-4 position-relative">
                                        <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.customer_name')}}</span></label>
                                        <input type="text" class="form-control"   value="{{$order->orderable->name}}" disabled required />
                                    </div>
                                    <div class="col-md-4 col-4 position-relative">
                                        <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.customer_email')}}</span></label>
                                        <input type="text" class="form-control"   value="{{$order->orderable->email}}" disabled required />
                                    </div>
                                    <div class="col-md-4 col-4 position-relative">
                                        <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.customer_phone')}}</span></label>
                                        <input type="text" class="form-control" disabled value="{{$order->orderable->phone}}" required />
                                    </div>
                                    <div class="col-md-4 col-4 position-relative">
                                        <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.customer_type')}}</span></label>
                                        <input type="text" disabled class="form-control"
                                               @if($order->orderable_type === \App\Models\Core\Vendor::class)
                                                   value="{{__('backend.type_vendor')}}"
                                               @else
                                                   value="{{__('backend.type_user')}}"
                                               @endif
                                               required />
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <section>
                    <div class="col-md-12">

                        <div class="card text-center mb-3">

                            <div class="card-body">
                                <div class="card-header">
                                    <h4 class="card-title">{{__('backend.order.shipping_details')}}</h4>
                                </div>
                                    <div class="row g-1">
                                        <div class="col-md-6 col-6 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.country')}}</span></label>
                                            <input type="text" class="form-control"   value="{{$order->shippingAddress['country'] ?? ''}}" disabled required />
                                        </div>
                                        <div class="col-md-6 col-6 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.city')}}</span></label>
                                            <input type="text" class="form-control"   value="{{$order->shippingAddress['city'] ?? ''}}" disabled required />
                                        </div>
                                        <div class="col-md-6 col-6 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.address1')}}</span></label>
                                            <input type="text" class="form-control" disabled value="{{$order->shippingAddress['address1'] ?? ''}}" required />
                                        </div>
                                        <div class="col-md-6 col-6 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.address2')}}</span></label>
                                            <input type="text" class="form-control" disabled value="{{$order->shippingAddress['address2'] ?? ''}}" required />
                                        </div>
                                        <div class="col-md-12 col-12 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.phone')}}</span></label>
                                            <input type="text" class="form-control" disabled value="{{$order->shippingAddress['phone'] ?? ''}}" required />
                                        </div>
                                        <div class="col-md-12 col-12 position-relative">
                                            <label class="form-label"><span class="badge badge-light-danger">{{__('backend.order.note')}}</span></label>
                                            <input type="text" class="form-control" disabled value="{{$order->shippingAddress['note'] ?? ''}}" required />
                                        </div>

                                    </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <!-- END: Content-->
@endsection

