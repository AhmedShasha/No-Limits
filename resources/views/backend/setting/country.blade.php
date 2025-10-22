@extends('backend.layouts.master')

@include('backend.shared.datatable-assets')

@section('content')
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.countries')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.settings')}}</li>
                                    <li class="breadcrumb-item active">{{__('backend.cards.country_manager')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <div class="card">
                        <div class="card-datatable table-responsive">
                            <table class="datatables-basic table" id="countries">
                                <thead>
                                <tr>
                                    <th>{{__('backend.tables.header.flag')}}</th>
                                    <th>{{__('backend.tables.header.native')}}</th>
                                    <th>{{__('backend.tables.header.capital')}}</th>
                                    <th>{{__('backend.tables.header.phone_code')}}</th>
                                    <th>{{__('backend.tables.header.active')}}</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END: Content-->
@endsection


@section('js_after_app')
    <script>

        $(document).ready(function () {
            let dt = $('#countries');
            dt.DataTable({
                paging: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{route('setting.country')}}',
                    type: 'POST',
                    data: {
                        "_token": "{{ csrf_token() }}"
                    }
                },
                ordering:false,
                displayLength: 10,
                lengthMenu: [[10, 25, 50, 75, 100], [10, 25, 50, 75, 'All']],
                language: {
                    url: '{{url('assets/dt/'.app()->getLocale().'.json')}}',
                },
                columns: [
                    {
                        data: 'flag' ,
                        render: function (data, type, row) {
                            return `
                              <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-50">
                                            <img src="/${data}" alt="Avatar" width="38" height="38">
                                        </div>
                                        <div>
                                            <div class="fw-bolder">${row.name}</div>
                                            <div class="font-small-2 text-muted">${row.code}</div>
                                         </div>
                                    </div>
                            `
                        },
                    },
                    {
                        data: 'native',
                        render: function (data) {
                            return `
                                    <div class="d-flex align-items-center">
                                            <span>${data}</span>
                                    </div>
                                `
                        }
                    },
                    {
                        data: 'capital',
                        render: function (data) {
                            return `
                                    <div class="d-flex align-items-center">
                                            <span>${data}</span>
                                    </div>
                                `
                        }

                    },
                    { data: 'phone' },
                    { data: 'is_active',
                        render: function (data, type, row) {
                            return `
                                     <div class="form-check form-switch">
                                            <input type="checkbox" onchange="activation(${row.id})" class="form-check-input"  ${data ? 'checked' : ''} id="customSwitch${row.id}">
                                            <label class="form-check-label" for="customSwitch1"></label>
                                     </div>
                                `
                        }
                    }
                ],
            });
        });


        function activation(id) {
            callApi('put', "{{route('setting.country.update')}}", {id: id}).then(function (response) {
                response.status ? success(response.message) : error(response.message);
                $('#countries').DataTable().ajax.reload();
            })
        }
        </script>
@endsection
