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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.coupons')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('coupons.index')}}">{{__('backend.pages.coupons')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.update_coupon')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                        <button class="btn btn-success" onclick="document.getElementById('myForm').submit()"><i data-feather="save"></i> {{__('backend.buttons.save')}}</button>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <section id="card-navigation">
                    <div class="col-md-12">
                        <div class="card text-center mb-3">

                            <div class="card-body">
                                <form id="myForm" method="post" action="{{route('coupons.update', $coupon->id)}}">
                                    @csrf
                                    @method('PUT')
                                    <div class="row g-1">
                                        @include('backend.shared.errors')
                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="code">{{__('backend.coupon_code')}}</label>
                                            <input type="text" name="code" value="{{old('code', $coupon->code)}}" id="code" class="form-control"  placeholder="{{__('backend.enter_') . __('backend.coupon_code')}}" />
                                        </div>



                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="usage_limit">{{__('backend.coupon_usage_limit')}}</label>
                                            <input type="number" name="usage_limit" value="{{old('usage_limit', $coupon->usage_limit)}}" id="usage_limit" class="form-control"  placeholder="{{__('backend.enter_') . __('backend.coupon_usage_limit')}}" />
                                        </div>

                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="discount_type">{{__('backend.coupon_discount_type')}}</label>
                                            <select class="select2 w-100"  name="discount_type" id="discount_type">
                                                <option value="fixed" @if(old('discount_type', $coupon->discount_type) === 'fixed') selected @endif>Fixed Amount</option>
                                                <option value="percentage" @if(old('discount_type', $coupon->discount_type) === 'percentage') selected @endif>Percentage</option>
                                            </select>
                                        </div>

                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="coupon_discount">{{__('backend.coupon_discount')}}</label>
                                            <input type="number" name="coupon_discount" min="0" value="{{old('coupon_discount', $coupon->discount)}}" id="coupon_discount" class="form-control"  placeholder="{{__('backend.enter_') . __('backend.coupon_discount')}}" />
                                        </div>

                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="marketer">{{__('backend.select_marketer')}}</label>
                                            <select class="select2 w-100"  name="marketer_id" id="marketer">
                                                <option value="0"  selected>--</option>
                                                @foreach($marketers as $marketer)
                                                    <option value="{{$marketer->id}}" @if($marketer->id == old('marketer_id', $coupon->marketer_id)) selected @endif>{{$marketer->username}}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="marketer_commission">{{__('backend.marketer_commission')}}</label>
                                            <input type="number" name="marketer_commission" min="0" max="100" value="{{old('marketer_commission', $coupon->marketer_commission)}}" id="marketer_commission" class="form-control" @if(!$coupon->marketer_commission) disabled @endif placeholder="{{__('backend.enter_') . __('backend.marketer_commission')}}" />
                                        </div>

                                        <div class="mb-1 col-md-12">
                                            <label class="form-label" for="expires_at">{{__('backend.coupon_expires_at')}}</label>
                                            <input type="date" min="{{date('Y-m-d')}}" name="expires_at" value="{{old('expires_at', $coupon->expires_at->format('Y-m-d'))}}" id="expires_at" class="form-control"  placeholder="{{__('backend.enter_') . __('backend.coupon_expires_at')}}" />
                                        </div>

                                        <div class="mb-1 col-md-12">
                                            <label class="form-label" for="products">{{__('backend.products')}}</label>
                                            <select class="select2 w-100" multiple="multiple" name="products[]" id="products">
                                                @foreach($products as $product)
                                                    <option value="{{$product->id}}" @if(in_array($product->id, old('products', $coupon->products->pluck('id')->toArray()))) selected @endif>{{$product->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>



                                        <div class="mb-1 col-md-12">
                                            <label class="form-label" for="categories">{{__('backend.categories')}}</label>
                                            <select class="select2 w-100" name="categories[]" multiple id="categories">
                                                @foreach($categories as $category)
                                                    <optgroup label="{{$category->name}}">
                                                        @foreach($category->subCategories as $subCategory)
                                                            <option value="{{$subCategory->id}}" @if(in_array($subCategory->id, old('categories', $coupon->categories->pluck('id')->toArray()))) selected @endif>{{$subCategory->name}}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-1 col-md-4">
                                            <div class="row">

                                                <div class="mb-1 col-md-12">
                                                    <div class="form-check form-check-success form-switch">
                                                        <input type="checkbox" class="form-check-input" name="is_active" @if(old('is_active', $coupon->is_active)) checked @endif  id="is_active">
                                                        <label class="form-check-label" for="is_active">{{__('backend.coupon_is_active')}}</label>
                                                    </div>
                                                </div>

                                                <div class="mb-1 col-md-12">
                                                    <div class="form-check form-check-success form-switch">
                                                        <input type="checkbox" class="form-check-input" name="apply_with_flash_sale" @if(old('apply_with_flash_sale', $coupon->apply_with_flash_sale)) checked @endif  id="apply_with_flash_sale">
                                                        <label class="form-check-label" for="apply_with_flash_sale">{{__('backend.coupon_apply_with_flash_sale')}}</label>
                                                        <label for="">
                                                            <span class="badge badge-light-warning">{{__('backend.coupon_flash_sale_warning')}}</span>
                                                        </label>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

@section('js_after_app')
    <script>
        $('#marketer').select2().change(function (){
            $('#marketer_commission').attr('disabled', parseInt($(this).val()) <= 0)
        });

        $('#discount_type').select2().change(function (){
            if($(this).val() === 'fixed'){
                $('#coupon_discount').removeAttribute('max')
            }else{
                $('#coupon_discount').attr('max', 100)
            }
        });

        $('#categories').select2();

        $('#products').select2();
    </script>
@endsection
