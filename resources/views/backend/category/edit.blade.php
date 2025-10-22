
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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.categories')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('category.index')}}">{{__('backend.pages.categories')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.edit_category')}}</li>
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
                                <form id="myForm" method="post" action="{{route('category.update', $category->id)}}" enctype="multipart/form-data">
                                    @csrf
                                    @method('put')
                                    <div class="row g-1">
                                        @include('backend.shared.errors')
                                        <div class="col-md-12 col-12 position-relative">
                                            <label class="form-label">{{__('backend.parent_category')}}</label>
                                            <select name="parent_id" class="form-select">
                                                <option disabled selected>{{__('backend.not_found_category')}}</option>
                                                @foreach($mainCategories as $mainCategory)
                                                    <option value="{{$mainCategory->id}}" @if($category->parent_id == $mainCategory->id) selected @endif>{{$mainCategory->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @foreach($languages as $language)
                                            <div class="col-md-12 col-12  position-relative">
                                                <label class="form-label" for="brand-{{$language->code}}">{{__('backend.category.name_in')}} <span class="badge badge-light-danger">{{$language->native}}</span></label>
                                                <input type="text" class="form-control" id="brand-{{$language->code}}" name="name[{{$language->code}}]" placeholder="{{__('backend.enter_category_name_in') . ' ' . $language->native}}" value="{{$category->getTranslation('name', $language->code)}}" required />
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="row g-1">
                                        <div class="col-md-12 col-12 mt-2">
                                            <label class="form-label">{{__('backend.category.image')}}</label>
                                            <input type="file" class="form-control"  name="file" placeholder="{{__('backend.category.image')}}" />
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
    <!-- END: Content-->
@endsection


