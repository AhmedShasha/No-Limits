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
                            <h2 class="content-header-title float-start mb-0">{{__('backend.pages.backups')}}</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('backend.pages.dashboard')}}</a></li>
                                    <li class="breadcrumb-item active">{{__('backend.pages.settings')}}</li>
                                    <li class="breadcrumb-item active">{{__('backend.cards.backup_manager')}}</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">

                        @if($hasRunningBackup)
                            <button class="btn btn-outline-primary waves-effect" type="button" disabled="">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                <span class="ms-25 align-middle">{{__('backend.processing_now')}}<span id="progress">%</span></span>
                            </button>
                           @else
                            <form action="{{route('setting.backup')}}" method="post" id="backup"> @csrf </form>
                            <button class="btn btn-primary" onclick="document.getElementById('backup').submit()">
                                <i data-feather="refresh-cw"></i>
                               {{__('backend.buttons.request_new_backup')}}
                            </button>
                        @endif

                    </div>
                </div>
            </div>
            <div class="content-body">
                <div class="card">
                        <div class="card-datatable table-responsive">
                            @error('message')
                            <div class="alert @error('type') alert-{{$message}} @enderror mt-1 alert-validation-msg" role="alert">
                                <div class="alert-body d-flex align-items-center">
                                    <i data-feather="info" class="me-50"></i>
                                    <span> {{$message}} </span>
                                </div>
                            </div>
                            @enderror
                            <table class="datatables-basic table" id="backups">
                                <thead>
                                <tr>
                                    <th>{{__('backend.tables.id')}}</th>
                                    <th>{{__('backend.tables.path')}}</th>
                                    <th>{{__('backend.tables.size')}}</th>
                                    <th>{{__('backend.tables.created_at')}}</th>
                                    <th>{{__('backend.tables.action')}}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($backups as $index => $backup)
                                    <tr>
                                        <th>{{++$index}}</th>
                                        <th>{{"storage/local/$backup"}}</th>
                                        <th>
                                            <span class="badge badge-light-warning">
                                        MB {{ceil(\Illuminate\Support\Facades\Storage::disk('local')->size($backup)/1024/1024)}}
                                            </span>
                                        </th>
                                        <th>{{substr(basename($backup), 0, 10)}}</th>
                                        <th>
                                            <button class="btn btn-danger" onclick="deleteModel('{{route('setting.backup.destroy', basename($backup))}}')"><i data-feather='trash'></i> {{__('backend.buttons.delete')}}</button>
                                            <a class="btn btn-success" href="{{route('setting.backup.download', basename($backup))}}"><i data-feather='download'></i> {{__('backend.buttons.download')}}</a>
                                        </th>
                                    </tr>
                                    @endforeach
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
        $('#backups').dataTable({
            language: {
                url: '{{url('assets/dt/'.app()->getLocale().'.json')}}',
            },
        });
        @if($hasRunningBackup)
        setInterval(progress, 10000);
        function progress() {
            callApi('GET', "{{route('setting.backup.progress', $jobId)}}").then(function (response) {
                if (response.finished){
                    success('{{__('backend.application_backup_saved_successfully')}}');
                    setTimeout(function () {
                        document.location.reload();
                    }, 2000);
                }
                else
                    document.getElementById('progress').innerHTML = response.progress + '%';
            })
        }
        @endif
    </script>
@endsection