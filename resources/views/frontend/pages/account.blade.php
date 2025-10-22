@extends('frontend.layouts.master')

@section('content')

    <!-- Start Breadcrumb Area  -->
    <div class="axil-breadcrumb-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-8">
                    <div class="inner">
                        <ul class="axil-breadcrumb">
                            <li class="axil-breadcrumb-item"><a href="{{route('home')}}">{{__('frontend.pages.home')}}</a></li>
                            <li class="separator"></li>
                            <li class="axil-breadcrumb-item active" aria-current="page">{{__('frontend.pages.account')}}</li>
                        </ul>
                        <h1 class="title">{{__('frontend.my_account_title')}}</h1>
                    </div>
                </div>
                <div class="col-lg-6 col-md-4">
                    <div class="inner">
                        <div class="bradcrumb-thumb">
                            <img src="{{frontend_assets_image('contact.png')}}" style="width: 120px" alt="{{setting('website_name')}}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb Area  -->

    <!-- Start My Account Area  -->
    <div class="axil-dashboard-area axil-section-gap">
        <div class="container">
            <div class="axil-dashboard-warp">
                <div class="axil-dashboard-author">
                    <div class="media">
                        <div class="thumbnail">
                            <img src="{{frontend_assets_image('user-profile.png')}}" style="width: 120px" alt="{{$me->name}}">
                        </div>
                        <div class="media-body">
                            <h5 class="title mb-0">{{$me->name}}</h5>
                            <span class="joining-date">{{__('frontend.my_account_opening_time', ['time' => $me->created_at->format('M Y')])}}</span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-3 col-md-4">
                        <aside class="axil-dashboard-aside">
                            <nav class="axil-dashboard-nav">
                                <div class="nav nav-tabs" role="tablist">
                                    <a class="nav-item nav-link active" data-bs-toggle="tab" href="#nav-account" role="tab" aria-selected="false"><i class="fas fa-user"></i>{{__('frontend.my_account_details')}} </a>
                                    <a class="nav-item nav-link" data-bs-toggle="tab" href="#nav-address" role="tab" aria-selected="false"><i class="fas fa-home"></i>{{__('frontend.my_account_address')}}</a>
                                    <a class="nav-item nav-link " data-bs-toggle="tab" href="#nav-orders" role="tab" aria-selected="false"><i class="fas fa-shopping-basket"></i>{{__('frontend.my_account_orders')}}</a>
                                    @auth('vendor')
                                    <a class="nav-item nav-link " data-bs-toggle="tab" href="#nav-vendor" role="tab" aria-selected="false"><i class="fas fa-file-alt"></i>{{__('frontend.my_account_vendor')}}</a>
                                    @endauth
                                    <a class="nav-item nav-link" href="javascript:void(0)" onclick="document.getElementById('logout-form').submit()"><i class="fal fa-sign-out"></i>{{__('frontend.my_account_logout')}}</a>
                                    @auth('web')
                                    <form style="display: none"  id="logout-form" method="post" action="{{route('user.logout')}}"> @csrf </form>
                                    @endauth
                                    @auth('vendor')
                                        <form style="display: none"  id="logout-form" method="post" action="{{route('vendor.logout')}}"> @csrf </form>
                                    @endauth
                                </div>
                            </nav>
                        </aside>
                    </div>
                    <div class="col-xl-9 col-md-8">
                        @if(session()->has('success'))
                            <div class="alert alert-success">
                                {{session('success')}}
                            </div>
                        @endif
                            @if(session()->has('error'))
                                <div class="alert alert-danger">
                                    {{session('error')}}
                                </div>
                            @endif
                        <div class="tab-content">
                            @foreach($orders as $order)
                            <div class="modal fade quick-view-product " id="quick-view-modal-{{$order->id}}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">{{__('frontend.order_details', ['order' => $order->id])}}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                                <i class="far fa-times"></i>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="single-product-thumb">
                                                <div class="row">
                                                    <div class="col-lg-12 mb--40">
                                                        <table class="table">
                                                            <thead>
                                                            <tr>
                                                                <th>{{__('frontend.order_details_id')}}</th>
                                                                <th>{{__('frontend.order_details_product')}}</th>
                                                                <th>{{__('frontend.order_details_quantity')}}</th>
                                                                <th>{{__('frontend.order_details_unit_price')}}</th>
                                                                <th>{{__('frontend.order_details_options')}}</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach($order->items as $item)
                                                                <tr>
                                                                    <td>{{$item->id}}</td>
                                                                    <td>{{$item->baseProduct()->name}}</td>
                                                                    <td>{{$item->quantity}}</td>
                                                                    <td>{{$item->unit_price}}</td>
                                                                    @if($item->baseProduct()->isSimple())
                                                                        <td></td>
                                                                    @else
                                                                        <td class="product-subtotal">
                                                                            @foreach($item->product->_attributes as $attr)
                                                                                <span class="title-highlighter highlighter-primary">
                                                                                <i class="far fa-tags"></i>
                                                                                  {{$attr->option->attribute->name}} - {{$attr->option->name}}
                                                                                </span>
                                                                            @endforeach
                                                                        </td>
                                                                        @endif
                                                                </tr>
                                                            @endforeach

                                                            </tbody>
                                                        </table>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            <div class="tab-pane fade  @if(session()->has('isOrder')) show active @endif" id="nav-orders" role="tabpanel">
                                <div class="axil-dashboard-order">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                            <tr>
                                                <th scope="col">{{__('frontend.order_number')}}</th>
                                                <th scope="col">{{__('frontend.order_date')}}</th>
                                                <th scope="col">{{__('frontend.order_status')}}</th>
                                                <th scope="col">{{__('frontend.order_discount')}}</th>
                                                <th scope="col">{{__('frontend.order_tax')}}</th>
                                                <th scope="col">{{__('frontend.order_shipping')}}</th>
                                                <th scope="col">{{__('frontend.order_sub_total')}}</th>
                                                <th scope="col">{{__('frontend.order_total')}}</th>
                                                <th scope="col">{{__('frontend.order_currency')}}</th>
                                                <th scope="col">{{__('frontend.order_payment_method')}}</th>
                                                <th scope="col">{{__('frontend.order_action')}}</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($orders as $order)
                                                <tr>
                                                    <th scope="row">#{{$order->id}}</th>
                                                    <td>{{$order->created_at}}</td>
                                                    <td>{{$order->status}}</td>
                                                    <td>{{$order->discount}}</td>
                                                    <td>{{$order->tax}}</td>
                                                    <td>{{$order->shipping_amount}}</td>
                                                    <td>{{$order->amount}}</td>
                                                    <td>{!! __('frontend.order_items_for', ['amount' => $order->payment->amount, 'count' => $order->items_count]) !!}</td>
                                                    <td>{{$order->currency->currency}}</td>
                                                    <td>{{$order->payment->payment_method}}</td>
                                                    <td><a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view-modal-{{$order->id}}" class="axil-btn view-btn">{{__('frontend.view_details')}}</a></td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="text-center pt--20">
                                        {!! $orders->appends($_GET)->links('pagination.no-limit') !!}
                                    </div>
                                </div>
                            </div>

                                @auth('vendor')
                            <div class="tab-pane fade" id="nav-vendor" role="tabpanel">
                                <div class="axil-dashboard-address">
                                    <p class="notice-text">{{__('frontend.my_account_vendor_title')}}</p>
                                    <div class="row row--30">
                                        <div class="col-lg-12">
                                            <div class="address-info mb--40">
                                                <div class="addrss-header d-flex align-items-center justify-content-between">
                                                    <h4 class="title mb-0">{{__('frontend.my_account_vendor_docs')}}</h4>
                                                </div>
                                                <form class="address-details" method="post" action="{{route('update.vendor.docs')}}" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('put')
                                                    <div class="form-group">
                                                        <label>{{__('frontend.my_account_vendor_code')}}</label>
                                                        <input type="text" name="code" value="{{$me->code}}" class="form-control" >
                                                        @error('code')
                                                        <span class="text-danger">{{$message}}</span>
                                                        @enderror
                                                    </div>
                                                        <div class="mb-3">
                                                            <label for="formFile" class="form-label">{{__('frontend.my_account_upload_doc')}}</label>
                                                            <input accept="image/png,image/jpg,image/jpeg,application/pdf"  class="form-control" multiple name="docs[]" type="file" id="formFile">
                                                        </div>

                                                    <div class="form-group mb--0">
                                                        <input type="submit" class="axil-btn" value="{{__('frontend.save')}}">
                                                    </div>

                                                </form>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="axil-dashboard-order">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                            <tr>
                                                <th scope="col">{{__('frontend.my_account_doc_file')}}</th>
                                                <th scope="col">{{__('frontend.my_account_doc_uploaded_at')}}</th>
                                                <th scope="col">{{__('frontend.my_account_action')}}</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($me->media as $doc)
                                                <tr>
                                                    <th>
                                                        <i class="fas fa-link"></i>
                                                        <a href="{{$doc->getUrl()}}" target="_blank">{{__('frontend.my_account_open_doc')}}</a>
{{--                                                        <embed  src="{{$doc->getUrl()}}" style="object-fit: contain" width="100%" height="300" type='{{$doc->mime_type}}'>--}}
                                                    </th>

                                                    <td>{{$doc->created_at}}</td>
                                                    <td><a href="javascript:void(0)"  onclick="document.getElementById('doc-{{$doc->id}}').submit()" class="axil-btn view-btn">{{__('frontend.delete')}}</a></td>
                                                    <form id="doc-{{$doc->id}}" action="{{route('delete.vendor.docs', $doc->id)}}" method="post"> @csrf @method('delete')</form>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                                @endauth
                            <div class="tab-pane fade" id="nav-address" role="tabpanel">
                                <div class="axil-dashboard-address">
                                    <p class="notice-text">{{__('frontend.my_account_address_title')}}</p>
                                    <div class="row row--30">
                                        <div class="col-lg-12">
                                            <div class="address-info mb--40">
                                                <div class="addrss-header d-flex align-items-center justify-content-between">
                                                    <h4 class="title mb-0">{{__('frontend.my_account_shipping_address')}}</h4>
                                                </div>
                                                <form class="address-details" method="post" action="{{route('account.address')}}">
                                                    @csrf
                                                    @method('put')
                                                    <div class="form-group">
                                                        <label> {{__('frontend.my_account_shipping_country')}}</label>
                                                        <select name="country" class="select2">
                                                            @foreach($countries as $country)
                                                                <option @if($country->name == $me->shipping('country')) selected @endif value="{{$country->name}}">{{$country->name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label> {{__('frontend.my_account_shipping_city')}}</label>
                                                        <input type="text" name="city" value="{{$me->shipping('city')}}" class="form-control" >
                                                    </div>
                                                    <div class="form-group">
                                                        <label> {{__('frontend.my_account_shipping_phone')}}</label>
                                                        <input type="tel" name="phone" value="{{$me->shipping('phone')}}" class="form-control" >
                                                    </div>
                                                    <div class="form-group">
                                                        <label> {{__('frontend.my_account_shipping_address1')}}</label>
                                                        <input type="text" name="address1" value="{{$me->shipping('address1')}}" class="form-control" >
                                                    </div>
                                                    <div class="form-group">
                                                        <label> {{__('frontend.my_account_shipping_address2')}}</label>
                                                        <input type="text" name="address2" value="{{$me->shipping('address2')}}" class="form-control" >
                                                    </div>

                                                    <div class="form-group mb--0">
                                                        <input type="submit" class="axil-btn" value="{{__('frontend.save')}}">
                                                    </div>

                                                </form>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade @if(!session()->has('isOrder')) show active @endif" id="nav-account" role="tabpanel">
                                <div class="col-lg-9">
                                    <div class="axil-dashboard-account">
                                        <form class="account-details-form" method="post" action="{{route('account.update')}}">
                                            @csrf
                                            @method('put')
                                            <div class="row">
                                                <div class="form-group">
                                                    <label> {{__('frontend.my_account_name')}}</label>
                                                    <input type="text" name="name" value="{{old('name', $me->name)}}" placeholder="Annie Mario" class="form-control">
                                                    @error('name')
                                                    <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="form-group">
                                                    <label> {{__('frontend.my_account_email')}}</label>
                                                    <input type="email" name="email" value="{{old('email', $me->email)}}"  placeholder="annie@example.com" class="form-control" >
                                                    @error('email')
                                                    <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="form-group">
                                                    <label> {{__('frontend.my_account_phone')}}</label>
                                                    <input type="text" placeholder="1234 567890" name="phone" value="{{old('phone', $me->phone)}}" class="form-control" >
                                                    @error('phone')
                                                    <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-12">
                                                    <h5 class="title">{{__('frontend.my_account_change_password_title')}}</h5>
                                                    <div class="form-group">
                                                        <label>{{__('frontend.my_account_password')}}</label>
                                                        <input type="password" class="form-control" name="old_password">
                                                        @error('old_password')
                                                        <span class="text-danger">{{$message}}</span>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label>{{__('frontend.my_account_new_password')}}</label>
                                                        <input type="password" class="form-control" name="password">
                                                        @error('password')
                                                        <span class="text-danger">{{$message}}</span>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label>{{__('frontend.my_account_confirm_new_password')}}</label>
                                                        <input type="password" class="form-control" name="password_confirmation">
                                                    </div>
                                                    <div class="form-group mb--0">
                                                        <input type="submit" class="axil-btn" value="{{__('frontend.save')}}">
                                                    </div>
                                                </div>
                                            </div>

                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End My Account Area  -->

@endsection

@section('service-area')
    @include('frontend.shared.service-area')
@endsection
