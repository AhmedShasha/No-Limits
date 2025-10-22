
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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.brands')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('brand.index')}}">{{__('backend.pages.brands')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.edit_brand')}}</li>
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
                                <form id="myForm" method="post" action="{{route('brand.update', $brand->id)}}">
                                    @csrf
                                    @method('put')
                                    <div class="row g-1">
                                        @include('backend.shared.errors')
                                        @foreach($languages as $language)
                                            <div class="col-md-12 col-12 position-relative">
                                                <label class="form-label" for="brand-{{$language->code}}">{{__('backend.brand.name_in')}} <span class="badge badge-light-danger">{{$language->native}}</span></label>
                                                <input type="text" class="form-control" id="brand-{{$language->code}}" name="name[{{$language->code}}]" placeholder="{{__('backend.enter_brand_name_in') . ' ' . $language->native}}" value="{{$brand->getTranslation('name', $language->code)}}" required />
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



