@extends('backend.layouts.master')
@section('css_before_core')
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/editors/quill/katex.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/editors/quill/monokai-sublime.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/editors/quill/quill.snow.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/tables/datatable/dataTables.bootstrap5.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/tables/datatable/responsive.bootstrap5.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/tables/datatable/buttons.bootstrap5.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/tables/datatable/rowGroup.bootstrap5.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
@endsection
@section('css_before_custom')
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/file-uploaders/dropzone.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection() .'/core/menu/menu-types/vertical-menu.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection() .'/plugins/forms/form-quill-editor.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection() .'/plugins/forms/form-file-uploader.min.css')}}">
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
                                    <li class="breadcrumb-item active">{{__('backend.pages.manage_product')}}</li>
                                    <li class="breadcrumb-item active">
                                         <span class="badge badge-light-warning">
                                            {{$product->name}}
                                        </span>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                        <div class="dropdown">
                            <button class="btn-icon btn btn-primary btn-round btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i data-feather="grid"></i></button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a href="javascript:void(0)" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#addNewVariantModal" ><i data-feather="plus-square"></i> {{__('backend.buttons.add_new_product_variant')}}</a>
                                <a href="javascript:void(0)" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#addNewImage" ><i data-feather="plus-square"></i> {{__('backend.buttons.upload')}}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <section id="basic-tabs-components">
                    <div class="row match-height">
                        <!-- Vertical Left Tabs start -->
                        <div class="col-xl-12 col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                </div>
                                <div class="card-body">
                                    <ul class="nav nav-tabs" role="tablist">
                                            @foreach($tabs as $index => $tab)
                                                <li class="nav-item">
                                                    <a
                                                            class="nav-link @if(request('tab', 'base') === strtolower($tab)) active @endif"
                                                            id="link-to-{{strtolower(str_replace(' ', '', $tab))}}"
                                                            data-bs-toggle="tab"
                                                            aria-controls="tab-{{strtolower(str_replace(' ', '', $tab))}}"
                                                            href="#tab-{{strtolower(str_replace(' ', '', $tab))}}"
                                                            role="tab"
                                                            aria-selected="true"
                                                    >{{__('backend.product_tabs.' . $tab)}}</a
                                                    >
                                                </li>
                                            @endforeach
                                        </ul>
                                    <div class="tab-content">
                                            @foreach($tabs as $index => $tab)
                                                @include('backend.product.tabs.' . $tab)
                                            @endforeach
                                        </div>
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
            <script src="{{backend_assets('vendors/js/tables/datatable/jquery.dataTables.min.js')}}"></script>
            <script src="{{backend_assets('vendors/js/tables/datatable/dataTables.bootstrap5.min.js')}}"></script>
            <script src="{{backend_assets('vendors/js/tables/datatable/dataTables.responsive.min.js')}}"></script>
            <script src="{{backend_assets('vendors/js/tables/datatable/responsive.bootstrap5.min.js')}}"></script>
            <script src="{{backend_assets('vendors/js/tables/datatable/dataTables.rowGroup.min.js')}}"></script>
            <script src="{{backend_assets('vendors/js/pickers/flatpickr/flatpickr.min.js')}}"></script>
            <script src="{{backend_assets('vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
        @endsection
        @section('js_after_app')
            <script src="{{backend_assets('vendors/js/editors/quill/katex.min.js')}}"></script>
            <script src="{{backend_assets('vendors/js/editors/quill/highlight.min.js')}}"></script>
            <script src="{{backend_assets('vendors/js/editors/quill/quill.min.js')}}"></script>
            <script src="{{backend_assets('vendors/js/file-uploaders/dropzone.min.js')}}"></script>
            <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.6.0/dist/alpine.min.js" defer></script>

            <script>
                $(document).ready(function() {

                    $((function(){"use strict";$(".invoice-repeater, .repeater-default").repeater({show:function(){$(this).slideDown(),feather&&feather.replace({width:14,height:14})},hide:function(e){confirm("Are you sure you want to delete this element?")&&$(this).slideUp(e)}})}));

                    $('#brand').select2();

                    $('#category').select2();

                    $('#tags').select2();

                    $('#variants').select2();

                    $('#type').select2();

                    $('#meta_keywords').select2({
                        tags: true
                    });
                    $('.attrib').select2({
                        tags: true
                    });
                });


                @foreach($languages as $index => $language)
                renderTextAreaEditor('#full-container{{$index}} .editor')
                @endforeach

                function preview(event){
                    let file = event.files[0];
                    let reader = new FileReader();
                    reader.onload = function (){
                        document.getElementById('blog-feature-image').src = reader.result
                        document.getElementById('blog-image-text').innerHTML = file.name
                    }
                    reader.readAsDataURL(file)
                }
                $('#descriptionForm').on('submit', function (){
                    $('.editor').each(function (index,item){
                        let newItem = $('<textarea>').attr({
                            'name': $(item).parent().data('name')
                        }).css('display', 'none');
                        newItem.html($(item).children().first().html());
                        $('#descriptionForm').append(newItem)
                    });
                })

            </script>
            <script>
                $(document).ready(function () {
                    let dt = $('#product-images');
                    dt.DataTable({
                        paging: true,
                        searching:false,
                        processing: true,
                        serverSide: true,
                        ajax: {
                            url: '{{route('products.listing.images', ['product' => $product->id])}}',
                            type: 'POST',
                            data: {
                                "_token": "{{ csrf_token() }}"
                            }
                        },
                        ordering:false,
                        displayLength: 10,
                        language: {
                            url: '{{url('assets/dt/'.app()->getLocale().'.json')}}',
                        },
                        columns: [
                            {
                                data: 'id',
                                render: function (data) {
                                    return `
                                    <div class="d-flex align-items-center">
                                            <span>${data}</span>
                                    </div>
                                `
                                }
                            },
                            {
                                data: 'file_name' ,
                                render: function (data, type, row) {
                                    return `
<!--                              <td>-->
                                    <div class="d-flex align-items-center">
                                        <div class=" me-50">
                                            <img src="/storage/${row.id}/${data}" alt="Avatar" width="100" height="100">
                                        </div>
                                    </div>
                            `
                                },
                            },
                            {
                                data: 'custom_properties',
                                render: function (data) {
                                    if(data.length === 0 || !data.status){
                                        return `<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x-circle text-danger"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>`
                                    }else{
                                        return `<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-circle text-success"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>`
                                    }
                                }
                            },
                            {
                                data: 'custom_properties',
                                render: function (data) {
                                    return `
                                    <div class="d-flex align-items-center">
                                            <span>${data.name ? data.name : '{{__('backend.the_main_product')}}'}</span>
                                    </div>
                                `
                                }

                            },
                            { data: 'order_column',
                                render: function (data, type, row) {
                                    return `
                                     <div class="form-group ">
                                            <input type="number" value="${data}" onchange="changeOrder(${row.id}, this)" class="form-control form-control-sm" >
                                     </div>
                                `
                                }
                            },
                            { data: 'id',
                                render: function (data, type, row) {
                                    return `
                                     <div class="form-check form-switch">
                                            <input type="checkbox" onchange="activation(${row.id})" class="form-check-input"  ${row.custom_properties.status ? 'checked' : ''} id="1customSwitch${row.id}">
                                            <label class="form-check-label" for="1customSwitch${row.id}"></label>
                                     </div>
                                `
                                }
                            },
                            {
                                data: 'id',
                                render: function (data, type, row) {
                                    return `<button  onclick="removeImage(${row.id})" class="btn btn-sm btn-danger">{{__('backend.buttons.delete')}}</button>`
                                }
                            }
                        ],
                    });
                });


                function activation(id) {
                    callApi('put', "{{route('images.update.status')}}", {id: id}).then(function (response) {
                        response.status ? success(response.message) : error(response.message);
                        $('#product-images').DataTable().ajax.reload();
                    })
                }

                function changeOrder(id, event) {
                    callApi('put', "{{route('images.update.order')}}", {id: id, order: event.value}).then(function (response) {
                        response.status ? success(response.message) : error(response.message);
                        $('#product-images').DataTable().ajax.reload();
                    })
                }

                function removeImage(id) {
                    callApi('delete', "{{route('products.delete.image')}}", {id: id}).then(function (response) {
                        response.status ? success(response.message) : error(response.message);
                        $('#product-images').DataTable().ajax.reload();
                    })
                }

                $('#addNewImage').on('hidden.bs.modal', function (e) {
                    $('#product-images').DataTable().ajax.reload();
                })

                function resetProduct(id) {
                    $('#image-product-id').val(id);
                    success("Uploaded Reset To Product Id : " + id)
                }
            </script>
@endsection
