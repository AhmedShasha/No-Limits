
@extends('backend.layouts.master')

@section('css_before_core')
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/tables/datatable/dataTables.bootstrap5.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/tables/datatable/responsive.bootstrap5.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/tables/datatable/buttons.bootstrap5.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/tables/datatable/rowGroup.bootstrap5.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
@endsection
@section('css_before_custom')
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/file-uploaders/dropzone.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('css-'.LaravelLocalization::getCurrentLocaleDirection() .'/core/menu/menu-types/vertical-menu.min.css')}}">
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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.slider')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.slider')}}</li>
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
                                <a href="javascript:void(0)" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#addNewImage" ><i data-feather="plus-square"></i> {{__('backend.buttons.upload')}}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <section id="card-navigation">
                    <div class="col-md-12">
                        <div class="card text-center mb-3">
                            <div class="card-body">
                                <table class="table" id="slider">
                                    <thead>
                                    <tr>
                                        <th class="text-nowrap">{{__('backend.tables.header.id')}}</th>
                                        <th class="text-nowrap">{{__('backend.tables.header.image')}}</th>
                                        <th class="text-nowrap">{{__('backend.tables.header.status')}}</th>
                                        <th class="text-nowrap">{{__('backend.tables.header.title')}}</th>
                                        <th class="text-nowrap">{{__('backend.tables.header.change_order')}}</th>
                                        <th class="text-nowrap">{{__('backend.tables.header.active')}}</th>
                                        <th class="text-nowrap">{{__('backend.tables.header.action')}}</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </section>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addNewImage" tabindex="-1" aria-labelledby="addNewImage" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-transparent">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-5 px-sm-4 mx-50">
                    <h3 class="address-subtitle  mb-2 pb-75">
                        <i data-feather='wind'></i>
                        {{__('backend.upload_slider_images')}}
                    </h3>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="mb-1">
                                        <label class="form-label" for="basicSelect">{{__('backend.tables.header.title')}}</label>
                                        <input type="text" class="form-control" onchange="resetTitle(this.value)">
                                    </div>
                                    <form action="{{route('setting.slider.store')}}" enctype="multipart/form-data" method="post" class="dropzone dropzone-area" id="dpz">
                                        @csrf
                                        <input type="hidden" name="title" id="image-title" value="">
                                        <div class="dz-message">{{__('backend.dropzone_message')}}</div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
@endsection
@section('js_after_app')
    <script src="{{backend_assets('vendors/js/file-uploaders/dropzone.min.js')}}"></script>
    <script>
        $(document).ready(function () {
            let dt = $('#slider');
            let locale = @json(app()->getLocale())

            dt.DataTable({
                paging: true,
                searching:false,
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{route('setting.slider.listing')}}',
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
                        render: function (data, type, row) {
                            let obj = JSON.parse(data.title)
                            if (typeof obj === 'object' && obj !== null) {
                                return `
                                    <div class="form-group ">
                                            <input type="text" value="${obj[locale] ?? ''}" onblur="changeTitle(${row.id}, this)" class="form-control form-control-sm" >
                                     </div>`
                            }else{
                                return `
                                    <div class="form-group ">
                                            <input type="text" value="" onkeyup="changeTitle(${row.id}, this)" class="form-control form-control-sm" >
                                     </div>
                                `
                            }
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
                $('#slider').DataTable().ajax.reload();
            })
        }

        function changeTitle(id, event) {
            callApi('put', "{{route('images.update.title')}}", {id: id, title: event.value}).then(function (response) {
                response.status ? success(response.message) : error(response.message);
                $('#slider').DataTable().ajax.reload();
            })
        }

        function changeOrder(id, event) {
            callApi('put', "{{route('images.update.order')}}", {id: id, order: event.value}).then(function (response) {
                response.status ? success(response.message) : error(response.message);
                $('#slider').DataTable().ajax.reload();
            })
        }

        function removeImage(id) {
            callApi('delete', "{{route('products.delete.image')}}", {id: id}).then(function (response) {
                response.status ? success(response.message) : error(response.message);
                $('#slider').DataTable().ajax.reload();
            })
        }

        function resetTitle(title) {
            $('#image-title').val(title);
        }

        $('#addNewImage').on('hidden.bs.modal', function (e) {
            $('#slider').DataTable().ajax.reload();
        })
    </script>
@endsection

