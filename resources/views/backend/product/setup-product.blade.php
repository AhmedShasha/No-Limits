@extends('backend.layouts.master')
@section('css_before_core')
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/editors/quill/katex.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/editors/quill/monokai-sublime.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/editors/quill/quill.snow.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/forms/wizard/bs-stepper.min.css')}}">
@endsection
@section('css_before_custom')
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection() .'/core/menu/menu-types/vertical-menu.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection() .'/plugins/forms/form-quill-editor.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection() .'/plugins/forms/form-validation.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection() .'/plugins/forms/form-wizard.min.css')}}">
    <style>
        .ql-editor {
            {{--text-align: {{LaravelLocalization::getCurrentLocaleDirection() === 'rtl' ? 'right' : 'left'}};--}}
        }
    </style>
@endsection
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
                                    <li class="breadcrumb-item"><a href="{{route('products.index')}}">{{__('backend.pages.products')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.add_new_product')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
{{--                        <button class="btn btn-success" onclick="document.getElementById('myForm').submit()"><i data-feather="save"></i> {{__('backend.buttons.save')}}</button>--}}
                    </div>
                </div>
            </div>
            <div class="content-body">
                @include('backend.shared.errors')
                <section class="horizontal-wizard">
                    <div class="bs-stepper horizontal-wizard-example">
                        <div class="bs-stepper-header" role="tablist">
                            <div class="step" data-target="#account-details" role="tab" id="account-details-trigger">
                                <button type="button" class="step-trigger">
                                    <span class="bs-stepper-box">1</span>
                                    <span class="bs-stepper-label">
            <span class="bs-stepper-title">{{__('backend.product_information_step')}}</span>
{{--            <span class="bs-stepper-subtitle">Setup Product Information</span>--}}
          </span>
                                </button>
                            </div>
                            <div class="line">
                                <i data-feather="chevron-right" class="font-medium-2"></i>
                            </div>
                            <div class="step" data-target="#social-links" role="tab" id="social-links-trigger">
                                <button type="button" class="step-trigger">
                                    <span class="bs-stepper-box">2</span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title">{{__('backend.product_description_step')}}</span>
{{--                                        <span class="bs-stepper-subtitle">Product Description</span>--}}
                                    </span>
                                </button>
                            </div>
                            <div class="line">
                                <i data-feather="chevron-right" class="font-medium-2"></i>
                            </div>
                            <div class="step" data-target="#personal-info" role="tab" id="personal-info-trigger">
                                <button type="button" class="step-trigger">
                                    <span class="bs-stepper-box">3</span>
                                    <span class="bs-stepper-label">
            <span class="bs-stepper-title">{{__('backend.product_variants_step')}}</span>
{{--            <span class="bs-stepper-subtitle">Product Variants</span>--}}
          </span>
                                </button>
                            </div>
                            <div class="line">
                                <i data-feather="chevron-right" style="display: none" class="font-medium-2"></i>
                            </div>
                            <div class="step" style="display: none" data-target="#address-step" role="tab" id="address-step-trigger">
                                <button type="button" class="step-trigger">
                                    <span class="bs-stepper-box">4</span>
                                    <span class="bs-stepper-label">
            <span class="bs-stepper-title">{{__('backend.product_tax_step')}}</span>
{{--            <span class="bs-stepper-subtitle">Tax According To Each Currency</span>--}}
          </span>
                                </button>
                            </div>
                        </div>
                        <form id="mainForm" style="display: none;visibility: hidden" action="{{route('product-setup.store')}}"  method="post" enctype="multipart/form-data">
                            @csrf
                        </form>

                        <div class="bs-stepper-content">
                            <div id="account-details" class="content" role="tabpanel" aria-labelledby="account-details-trigger">
{{--                                <div class="content-header">--}}
{{--                                    <h5 class="mb-0">Product Base Information</h5>--}}
{{--                                    <small class="text-muted">Enter Base Product Details.</small>--}}
{{--                                </div>--}}
                                <form class="inner-form">
                                    <div class="row">
                                        <div class="mb-1 col-md-6">
                                                <label class="form-label" for="sku">{{__('backend.product_sku')}}</label>
                                                <input type="text" name="sku" value="{{old('sku')}}" id="sku" class="form-control"  placeholder="{{__('backend.enter_') . __('backend.product_sku')}}" />
                                        </div>

                                        <div class="mb-1 col-md-6">
                                                <label class="form-label" for="tags">{{__('backend.product_tags')}}</label>
                                                <select class="select2 w-100" multiple="multiple" name="tags[]" id="tags">
                                                    @foreach($tags as $tagId => $tagName)
                                                        <option value="{{$tagId}}" @if(in_array($tagId, old('tags', []))) selected @endif>{{$tagName}}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="category">{{__('backend.product_category')}}</label>
                                            <select class="select2 w-100" name="category" id="category">
                                                @foreach($categories as $category)
                                                    <optgroup label="{{$category->name}}">
                                                        @foreach($category->subCategories as $subCategory)
                                                            <option value="{{$subCategory->id}}" @if(old('category', null) == $subCategory->id) selected @endif>{{$subCategory->name}}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="brand">{{__('backend.product_brand')}}</label>
                                            <select class="select2 w-100" name="brand" id="brand">
                                                @foreach($brands as $brandId => $brandName)
                                                    <option value="{{$brandId}}" @if(old('brand', null) == $brandId) selected @endif>{{$brandName}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-1 col-md-12">
                                            <label class="form-label" for="video_url">{{__('backend.product_video_url')}}</label>
                                            <input type="url" name="video_url" value="{{old('video_url')}}" id="video_url" class="form-control"  placeholder="{{__('backend.enter_') . __('backend.product_video_url')}}" />
                                        </div>

                                        <div class="col-8 mb-2">
                                            <div class="border rounded p-2">
                                                <h4 class="mb-1">{{__('backend.product_feature_image')}}</h4>
                                                <div class="d-flex flex-column flex-md-row">
                                                    <img
                                                        src="{{backend_assets('images/slider/03.jpg')}}"
                                                        id="blog-feature-image"
                                                        class="rounded me-2 mb-1 mb-md-0"
                                                        width="170"
                                                        height="110"
                                                        alt="Blog Featured Image"
                                                    />
                                                    <div class="featured-info">
{{--                                                        <small class="text-muted">Required image resolution 800x400, image size 10mb.</small>--}}
                                                        <p class="my-50">
                                                            <a href="javascript:void(0)" id="blog-image-text"></a>
                                                        </p>
                                                        <div class="d-inline-block">
                                                            <input class="form-control" name="feature_image" type="file" id="blogCustomFile" onchange="preview(this)" accept="image/*" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-1 col-md-4">
                                            <div class="row">

                                                <div class="mb-1 col-md-12">
                                                    <div class="form-check form-check-danger form-switch">
                                                        <input type="checkbox" class="form-check-input" @if(old('is_best', false)) checked @endif name="is_best" id="is_best">
                                                        <label class="form-check-label" for="is_best">{{__('backend.product_is_best')}}</label>
                                                    </div>
                                                </div>
                                                <div class="mb-1 col-md-12">
                                                    <div class="form-check form-check-success form-switch">
                                                        <input type="checkbox" class="form-check-input" name="is_visible" @if(old('is_visible', true)) checked @endif  id="is_visible">
                                                        <label class="form-check-label" for="is_visible">{{__('backend.product_is_visible')}}</label>
                                                    </div>
                                                </div>
                                                <div class="mb-1 col-md-12" style="display: none">
                                                    <div class="form-check form-check-success form-switch">
                                                        <input type="checkbox" class="form-check-input" name="quantity_is_important"  @if(old('quantity_is_important', false)) checked @endif  id="quantity_is_important">
                                                        <label class="form-check-label" for="quantity_is_important">{{__('backend.product_quantity_is_important')}}</label>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>


                                    </div>
                                </form>
                                <div class="d-flex justify-content-between">
                                    <button class="btn btn-outline-secondary btn-prev" disabled>
                                        <i data-feather="arrow-left" class="align-middle me-sm-25 me-0"></i>
                                        <span class="align-middle d-sm-inline-block d-none">{{__('backend.previous')}}</span>
                                    </button>
                                    <button class="btn btn-primary btn-next">
                                        <span class="align-middle d-sm-inline-block d-none">{{__('backend.next')}}</span>
                                        <i data-feather="arrow-right" class="align-middle ms-sm-25 ms-0"></i>
                                    </button>
                                </div>
                            </div>
                            <div id="social-links" class="content" role="tabpanel" aria-labelledby="social-links-trigger">
{{--                                <div class="content-header">--}}
{{--                                    <h5 class="mb-0">Product Info</h5>--}}
{{--                                    <small>Enter Product Name And Details.</small>--}}
{{--                                </div>--}}
                                <form class="inner-form">
                                    <div class="row">
                                        @foreach($languages as $language)
                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="name-{{$language->code}}">{{__('backend.enter_').__('backend.product_name_in')}} <span class="badge badge-light-danger">{{$language->native}}</span></label>
                                            <input
                                                type="text"
                                                id="name-{{$language->code}}"
                                                name="name[{{$language->code}}]"
                                                class="form-control"
                                                value="{{old('name')[$language->code] ?? ''}}"
                                                placeholder="{{__('backend.enter_').__('backend.product_name_in') . ' ' . $language->native}} "
                                            />
                                        </div>
                                        @endforeach
                                    </div>
                                    <div class="row">
                                        @foreach($languages as $index => $language)
                                            <label class="form-label" for="description-{{$language->code}}">{{__('backend.enter_').__('backend.product_description_in')}} <span class="badge badge-light-danger">{{$language->native}}</span></label>
                                        <div class="mb-1 col-md-12">
                                            <div id="full-wrapper{{$index}}">
                                                <div id="full-container{{$index}}" data-name="description[{{$language->code}}]">
                                                    <div class="editor">
                                                        {!! old('description')[$language->code] ?? '' !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </form>
                                <div class="d-flex justify-content-between">
                                    <button class="btn btn-primary btn-prev">
                                        <i data-feather="arrow-left" class="align-middle me-sm-25 me-0"></i>
                                        <span class="align-middle d-sm-inline-block d-none">{{__('backend.previous')}}</span>
                                    </button>
                                    <button class="btn btn-primary btn-next">
                                        <span class="align-middle d-sm-inline-block d-none">{{__('backend.next')}}</span>
                                        <i data-feather="arrow-right" class="align-middle ms-sm-25 ms-0"></i>
                                    </button>
                                </div>
                            </div>
                            <div id="personal-info" class="content" role="tabpanel" aria-labelledby="personal-info-trigger">
{{--                                <div class="content-header">--}}
{{--                                    <h5 class="mb-0">Product Variant Configurations</h5>--}}
{{--                                    <small>Enter The Attributes Of Each Product.</small>--}}
{{--                                </div>--}}
                                <form class="inner-form">
                                    <div class="row">
                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="type">{{__('backend.product_type')}}</label>
                                            <select class="select2 w-100" name="type" id="type">
                                                <option value="simple" @selected(old('type', 'simple') === 'simple')>{{__('backend.simple_product')}}</option>
                                                <option value="composite" @selected(old('type', 'simple') === 'composite')>{{__('backend.composite_product')}}</option>
                                            </select>
                                        </div>
                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="variants">{{__('backend.product_variants')}}</label>
                                            <select class="select2 w-100" name="variants[]" id="variants" multiple="multiple">
                                                @foreach($attributes as $attributeId => $attributeName)
                                                    <option value="{{$attributeId}}"  @if(in_array($attributeId, old('variants', []))) selected @endif >{{$attributeName}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </form>
                                <div class="d-flex justify-content-between">
                                    <button class="btn btn-primary btn-prev">
                                        <i data-feather="arrow-left" class="align-middle me-sm-25 me-0"></i>
                                        <span class="align-middle d-sm-inline-block d-none">{{__('backend.previous')}}</span>
                                    </button>
{{--                                    <button class="btn btn-primary btn-next">--}}
{{--                                        <span class="align-middle d-sm-inline-block d-none">{{__('backend.next')}}</span>--}}
{{--                                        <i data-feather="arrow-right" class="align-middle ms-sm-25 ms-0"></i>--}}
{{--                                    </button>--}}
                                    <button class="btn btn-success btn-submit">{{__('backend.buttons.save')}}</button>

                                </div>
                            </div>
                            <div id="address-step" style="display: none" class="content" role="tabpanel" aria-labelledby="address-step-trigger">
{{--                                <div class="content-header">--}}
{{--                                    <h5 class="mb-0">Tax Configurations</h5>--}}
{{--                                    <small>Enter Tax Rate Related To Each Country.</small>--}}
{{--                                </div>--}}
                                <form class="inner-form">
                                    @foreach($countries as $country)
                                        @foreach($country->currencies as $currency)
                                            <div class="row">
                                            <div class="mb-1 col-md-4">
                                                <label class="form-label" for="country">{{__('backend.product_country')}}</label>
                                                <input
                                                    disabled
                                                    type="text"
                                                    id="country"
                                                    class="form-control"
                                                    value="{{$country->name}}"
                                                />
                                            </div>
                                            <div class="mb-1 col-md-4">
                                                <label class="form-label" for="currency">{{__('backend.product_currency')}}</label>
                                                <input
                                                    disabled
                                                    type="text"
                                                    id="currency"
                                                    class="form-control"
                                                    value="{{$currency->currency}}"
                                                />
                                            </div>
                                            <div class="mb-1 col-md-4">
{{--                                                <label class="form-label" for="vat">Tax Rate</label>--}}
                                                <label class="form-label" for="vat">{{__('backend.product_tax_rate')}}</label>
                                                <input
                                                    min="0"
                                                    max="100"
                                                    type="number"
                                                    id="vat"
                                                    class="form-control"
                                                    name="vat[{{$country->id}}][{{$currency->id}}]"
                                                    value="{{old('vat', [])[$country->id][$currency->id] ?? 0}}"
                                                />
                                            </div>

                                        </div>
                                        @endforeach
                                    @endforeach
                                </form>
                                <div class="d-flex justify-content-between">
                                    <button class="btn btn-primary btn-prev">
                                        <i data-feather="arrow-left" class="align-middle me-sm-25 me-0"></i>
                                        <span class="align-middle d-sm-inline-block d-none">{{__('backend.previous')}}</span>
                                    </button>
                                    <button class="btn btn-success btn-submit">{{__('backend.buttons.save')}}</button>
                                </div>

                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <!-- END: Content-->
        @endsection
        @section('js_before_app')
            <script src="{{backend_assets('vendors/js/editors/quill/katex.min.js')}}"></script>
            <script src="{{backend_assets('vendors/js/editors/quill/highlight.min.js')}}"></script>
            <script src="{{backend_assets('vendors/js/editors/quill/quill.min.js')}}"></script>
            <script src="{{backend_assets('vendors/js/forms/wizard/bs-stepper.min.js')}}"></script>
            <script src="{{backend_assets('vendors/js/forms/validation/jquery.validate.min.js')}}"></script>
    @endsection
    @section('js_after_app')
    <script>

        $(function () {
            'use strict';
            var bsStepper = document.querySelectorAll('.bs-stepper'),
                select = $('.select2'),
                horizontalWizard = document.querySelector('.horizontal-wizard-example');

            // Adds crossed class
            if (typeof bsStepper !== undefined && bsStepper !== null) {
                for (var el = 0; el < bsStepper.length; ++el) {
                    bsStepper[el].addEventListener('show.bs-stepper', function (event) {
                        var index = event.detail.indexStep;
                        var numberOfSteps = $(event.target).find('.step').length - 1;
                        var line = $(event.target).find('.step');

                        // The first for loop is for increasing the steps,
                        // the second is for turning them off when going back
                        // and the third with the if statement because the last line
                        // can't seem to turn off when I press the first item. ¯\_(ツ)_/¯

                        for (var i = 0; i < index; i++) {
                            line[i].classList.add('crossed');

                            for (var j = index; j < numberOfSteps; j++) {
                                line[j].classList.remove('crossed');
                            }
                        }
                        if (event.detail.to == 0) {
                            for (var k = index; k < numberOfSteps; k++) {
                                line[k].classList.remove('crossed');
                            }
                            line[0].classList.remove('crossed');
                        }
                    });
                }
            }
            // // select2
            select.each(function () {
                var $this = $(this);
                $this.wrap('<div class="position-relative"></div>');
                $this.select2({
                    placeholder: 'Select value',
                    dropdownParent: $this.parent()
                });
            });

            if (typeof horizontalWizard !== undefined && horizontalWizard !== null) {
                var numberedStepper = new Stepper(horizontalWizard),
                    $form = $(horizontalWizard).find('.bs-stepper-content form');
                $.validator.setDefaults({ignore: ":hidden:not(#tags, #variants)"});
                $.validator.addMethod("editor", function(value, element) {
                    console.log(value);
                }, "Please enter an even number.");

                let rules = {
                    sku: {
                        required: true
                    },
                    category: {
                        required: true
                    },
                    type: {
                        required: true
                    },
                    brand: {
                        required: true
                    },
                    'tags[]': {
                        required: true,
                    },
                    'variants[]': {
                        required: true,
                    },
                }
                let messages = {
                    sku: {
                        required: '{{__("validation.required", ['attribute' => __("validation.attributes.sku")])}}',
                    },
                    category: {
                        required: '{{__("validation.required", ['attribute' => __("validation.attributes.category")])}}',
                    },
                    type: {
                        required: '{{__("validation.required", ['attribute' => __("validation.attributes.type")])}}',
                    },
                    brand: {
                        required: '{{__("validation.required", ['attribute' => __("validation.attributes.brand")])}}',
                    },
                    'variants[]': {
                        required: '{{__("validation.required", ['attribute' => __("validation.attributes.variants")])}}',
                    },
                    'tags[]': {
                        required: '{{__("validation.required", ['attribute' => __("validation.attributes.tags")])}}',
                    }
                }

                @foreach($languages as $index => $language)
                    rules['name[{{$language->code}}]'] = {required: true}
                    messages['name[{{$language->code}}]'] = { required: '{{__("validation.required", ['attribute' => __("validation.attributes.name." . $language->code)])}}'}
                @endforeach
                @foreach($countries as $country)
                @foreach($country->currencies as $currency)
                    rules['vat[{{$currency->currency}}]'] = {required: true, min:0}
                    messages['vat[{{$currency->currency}}]'] = {required: '{{__("validation.required", ['attribute' => __("validation.attributes.vat." . $currency->currency)])}}'}
                @endforeach
                @endforeach

                $form.each(function () {
                    var $this = $(this);

                    $this.validate({
                        rules: rules,
                        messages: messages,
                        errorPlacement: function(error, element)
                        {
                            // error.insertAfter( element );
                        },
                    });
                });

                $(horizontalWizard)
                    .find('.btn-next')
                    .each(function () {
                        $(this).on('click', function (e) {
                            var isValid = $(this).parent().siblings('form').valid();
                            if (isValid) {
                                numberedStepper.next();
                            } else {
                                e.preventDefault();
                            }
                        });
                    });

                $(horizontalWizard)
                    .find('.btn-prev')
                    .on('click', function () {
                        numberedStepper.previous();
                    });

                $(horizontalWizard)
                    .find('.btn-submit')
                    .on('click', function () {
                        var isValid = $(this).parent().siblings('.bs-stepper-content form').valid();
                        if (isValid) {
                            $('.bs-stepper-content form input').each(function (index,item){
                                if (item.hasAttribute('name')){
                                    let newItem = $(item).clone()
                                    newItem.appendTo('#mainForm')
                                }
                            });
                            $('.editor').each(function (index,item){
                                let newItem = $('<textarea>').attr({
                                    'name': $(item).parent().data('name')
                                });
                                newItem.html($(item).children().first().html());
                                $('#mainForm').append(newItem)
                            });
                            $('.bs-stepper-content form select').each(function (index,item){
                                if (item.hasAttribute('name')){
                                    const selectedOptions = $(item).select2("data");
                                    let newItem = $('<select>').attr({
                                        'name': $(item).attr('name'),
                                        'multiple': $(item).attr('multiple')
                                    });
                                    const selectedTexts = selectedOptions.map(function(option) {
                                        console.log(option)
                                        let newOption = $('<option>').attr({
                                            selected: true
                                        }).val(option.id)
                                        newItem.append(newOption)
                                    });
                                    newItem.appendTo('#mainForm')
                                }
                            });
                            $('#mainForm').submit();
                        }
                    });
            }
        });

        $('#brand').select2();

        $('#category').select2();

        $('#tags').select2();

        @foreach($languages as $index => $language)
        renderTextAreaEditor('#full-container{{$index}} .editor')
        @endforeach

        function preview(event){
            let newItem = $(event).clone()
            document.getElementById('mainForm').append(newItem)
            let file = event.files[0];
            let reader = new FileReader();
            reader.onload = function (){
               document.getElementById('blog-feature-image').src = reader.result
               document.getElementById('blog-image-text').innerHTML = file.name
            }

            reader.readAsDataURL(file)
        }

    </script>
    @endsection
