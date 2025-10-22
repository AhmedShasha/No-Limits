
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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.roles')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('role.index')}}">{{__('backend.pages.roles')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.edit_role')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                        <button class="btn btn-success" onclick="document.getElementById('myForm').submit()"><i data-feather='save'></i> {{__('backend.buttons.save')}}</button>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <section id="card-navigation">
                    <div class="col-md-12">

                        <div class="card text-center mb-3">

                            <div class="card-body">
                                <form id="myForm" method="post" action="{{route('role.update', $role->id)}}">
                                    @csrf
                                    @method('put')
                                    <div class="row g-1">
                                        @include('backend.shared.errors')

                                        <div class="col-md-12 col-12 mb-3 position-relative">
                                            <label class="form-label" for="roleName">{{__('backend.role.name')}}</label>
                                            <input type="text" class="form-control" id="roleName" name="name" placeholder="{{__('backend.enter_role_name')}}" value="{{$role->name}}" required />
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="table-responsive">
                                            <table class="table table-flush-spacing">
                                                <tbody>
                                                <tr>
                                                    <td class="text-nowrap fw-bolder">
                                                        {{__('backend.tables.administrator_access')}}
                                                        <span data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="{{__('backend.notes.allow_full_access_to_system')}}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-info"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                      </span>
                                                    </td>
                                                    <td>
                                                        <div class="form-check form-switch" style="padding-right: 60px">
                                                            <input type="checkbox" class="form-check-input" id="fullAccess">
                                                            <label class="form-check-label" for="customSwitch1"><b>{{__('backend.tables.full_access')}}</b></label>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @foreach($permissionsGroups as $model => $permissions)
                                                    <tr>
                                                        <td class="text-nowrap fw-bolder">{{__("backend.$model.management")}}</td>
                                                        <td>
                                                            <div class="d-flex">
                                                                @foreach($permissions as $permission)
                                                                    <div class="form-check form-switch" style="padding-right: 60px">
                                                                        <input type="checkbox" name="permissions[]"  value="{{$permission['permission']->id}}" @if(in_array($permission['permission']->id, $rolePermissions)) checked @endif class="form-check-input permissions" id="permission{{$permission['permission']->id}}">
                                                                        <label class="form-check-label" for="permissions{{$permission['permission']->id}}"><b>
                                                                                {{__('backend.permissions.' . $permission['alias'])}}
                                                                            </b></label>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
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

@section('js_after_app')
    <script>
        $('.permissions').on('change', function () {
            $('#fullAccess').each(function () { this.checked = false; });
        });

        $('#fullAccess').on('change', function () {
            let isChecked = $(this).is(':checked');
            $('.permissions').each(function () { this.checked = isChecked; });
        });

    </script>
@endsection

