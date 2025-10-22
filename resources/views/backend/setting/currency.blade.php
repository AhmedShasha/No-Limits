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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.currencies')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.settings')}}</li>
                                    <li class="breadcrumb-item active">{{__('backend.cards.currency_manager')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="content-body">
                <section id="dashboard-ecommerce">

                    <div class="row match-height">
                        <div class="col-lg-12 col-12">
                            <div class="card card-company-table">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover" id="currencies">
                                            <thead>
                                            <tr>
                                                <th>{{__('backend.tables.header.currency')}}</th>
                                                <th>{{__('backend.tables.header.currency_countries')}}</th>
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
                </section>


            </div>
        </div>
    </div>
    <!-- END: Content-->
@endsection


@section('js_after_app')
    <script>
        let dt = $('#currencies');
        dt.DataTable({
            paging: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{route('setting.currency')}}',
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
                    data: 'currency',
                    render: function (data) {
                        return `
                                    <div class="d-flex align-items-center">
                                            <span class="badge badge-light-success">${data}</span>
                                    </div>
                                `
                    }
                },
                {
                    data: 'countries',
                    render: function (data) {
                        let countries = [];
                        // let colors = ['primary', 'danger', 'secondary', 'warning', 'success', 'info'];
                        let colors = ['danger'];
                        data.map(function (item) {
                            countries.push(`<span style="padding: 5px; margin-bottom: 9px" class="badge badge-light-${colors[Math.floor(Math.random() * colors.length)]}">${item.name}</span>`);
                        });
                        return `
                              <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-50">
                                            <img src="/${data[0].flag}" alt="Avatar" width="38" height="38">
                                        </div>
                                        <div>
                                                ${countries.join(' ')}
                                         </div>
                                    </div>
                            `
                    },
                },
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
            ]
        });




        function activation(id) {
            callApi('put', "{{route('setting.currency.update')}}", {id: id}).then(function (response) {
                response.status ? success(response.message) : error(response.message);
                $('#currencies').DataTable().ajax.reload();
            })
        }
        </script>
    @endsection