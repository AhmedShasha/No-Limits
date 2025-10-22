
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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.product_setup')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('attributes.index')}}">{{__('backend.pages.attributes')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.edit_attribute')}}</li>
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
                                <form id="myForm" method="post" action="{{route('attributes.update', $attribute->id)}}">
                                    @csrf
                                    @method('put')
                                    <div class="row g-1">
                                        @include('backend.shared.errors')
                                        @foreach($languages as $language)
                                            <div class="col-md-12 col-12 position-relative">
                                                <label class="form-label" for="item-{{$language->code}}">{{__('backend.attribute.name_in')}} <span class="badge badge-light-danger">{{$language->native}}</span></label>
                                                <input type="text" class="form-control" id="item-{{$language->code}}" name="name[{{$language->code}}]" placeholder="{{__('backend.enter_attribute_name_in') . ' ' . $language->native}}" value="{{$attribute->getTranslation('name', $language->code)}}" required />
                                            </div>
                                        @endforeach
                                    </div>
                                </form>
</div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <!-- END: Content-->
@endsection



