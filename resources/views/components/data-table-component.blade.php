@section('css_after_core')
    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/tables/datatable/dataTables.bootstrap5.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/tables/datatable/responsive.bootstrap5.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/tables/datatable/buttons.bootstrap5.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/tables/datatable/rowGroup.bootstrap5.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{backend_assets('vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
    <!-- END: Vendor CSS-->
@endsection

<!-- Basic table -->
<section id="basic-datatable">
    <div class="row">
        <div class="col-12">
           @if($customSearch)
                <form action="{{request()->url()}}" method="get">
                <div class="input-group mb-2">
                    <input type="hidden" name="sort" value="{{request('sort', 'Latest')}}">
                    <input
                            name="search"
                            value="{{request('search')}}"
                            type="text"
                            class="form-control"
                            placeholder="{{__('backend.buttons.search')}}"
                            aria-describedby="button-addon2"
                        />
                        <button class="btn btn-outline-primary" id="button-addon2" type="submit">
                            <i data-feather="search"></i> {{__('backend.buttons.search')}}
                        </button>
                </div>
                </form>
           @endif


            <div class="card table-responsive">
                @if(isset($title))
                    <div class="card-header">
                        <h4 class="card-title">{{$title ?? '5465'}}</h4>
                    </div>
                @endif
                <div class="card-body">
                    <table class="datatables-basic table {{implode(' ', $classList)}}" id="dt">
                        <thead>
                        {{$header}}
                        </thead>
                        <tbody>
                        {{$body}}
                        </tbody>
                    </table>
                </div>

                @if(!is_null($paginationItems))
                    {!! $paginationItems->appends(request()->query())->render('backend.shared.paginator') !!}
                @endif
            </div>


        </div>
    </div>
    @if($hasMultiDelete)
    <div class="offcanvas-end-example">
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEnd" aria-labelledby="offcanvasEndLabel">
            <div class="offcanvas-header">
                <h5 id="offcanvasEndLabel" class="offcanvas-title">{{__('backend.remove-selected-items-alert')}}</h5>
                <button
                        type="button"
                        class="btn-close text-reset"
                        data-bs-dismiss="offcanvas"
                        aria-label="Close"
                ></button>
            </div>
            <div class="offcanvas-body my-auto mx-0 flex-grow-0">
                <p class="text-center">
                    @if(in_array('forceDelete', get_class_methods(request()->route()->getControllerClass())))
                        {{__('backend.remove-selected-items-message')}}
                    @else
                        {{__('backend.alert.force_delete_bulk_message')}}
                    @endif
                </p>
                <button type="button" class="btn btn-danger mb-1 d-grid w-100" onclick="remove()">{{__('backend.buttons.sure')}}</button>
                <button type="button" class="btn btn-outline-secondary d-grid w-100" data-bs-dismiss="offcanvas">
                    {{__('backend.buttons.cancel')}}
                </button>
            </div>
        </div>
    </div>
    <form action="{{$multiDeleteRouteName}}" id="multi-delete-ids" method="POST">
        @csrf @method('delete')
        <input type="hidden"  id="deletedIds" name="deletedIds" value="" required>
    </form>
    @endif
    @if($hasRestore)
        <div class="offcanvas-end-example">
            <div class="offcanvas offcanvas-end" tabindex="-1" id="restore" aria-labelledby="restoreSelected">
                <div class="offcanvas-header">
                    <h5 id="restoreSelected" class="offcanvas-title">{{__('backend.alert.restore-selected-items')}}</h5>
                    <button
                            type="button"
                            class="btn-close text-reset"
                            data-bs-dismiss="offcanvas"
                            aria-label="Close"
                    ></button>
                </div>
                <div class="offcanvas-body my-auto mx-0 flex-grow-0">
                    <p class="text-center">
                        {{__('backend.alert.restore_bulk_message')}}
                    </p>
                    <button type="button" class="btn btn-success mb-1 d-grid w-100" onclick="restore()">{{__('backend.buttons.sure')}}</button>
                    <button type="button" class="btn btn-outline-secondary d-grid w-100" data-bs-dismiss="offcanvas">
                        {{__('backend.buttons.cancel')}}
                    </button>
                </div>
            </div>
        </div>
        <form action="{{$restoreRouteName}}" id="multi-restore-ids" method="POST">
            @csrf
            <input type="hidden"  id="restoredIds" name="restoredIds" value="" required>
        </form>
    @endif
    @if($hasForceDelete)
    <div class="offcanvas-end-example">
        <div class="offcanvas offcanvas-end" tabindex="-1" id="forceDelete" aria-labelledby="forceDeleteSelected">
            <div class="offcanvas-header">
                <h5 id="forceDeleteSelected" class="offcanvas-title">{{__('backend.alert.force-delete-selected-items')}}</h5>
                <button
                        type="button"
                        class="btn-close text-reset"
                        data-bs-dismiss="offcanvas"
                        aria-label="Close"
                ></button>
            </div>
            <div class="offcanvas-body my-auto mx-0 flex-grow-0">
                <p class="text-center">
                    {{__('backend.alert.force_delete_bulk_message')}}
                </p>
                <button type="button" class="btn btn-danger mb-1 d-grid w-100" onclick="remove()">{{__('backend.buttons.sure')}}</button>
                <button type="button" class="btn btn-outline-secondary d-grid w-100" data-bs-dismiss="offcanvas">
                    {{__('backend.buttons.cancel')}}
                </button>
            </div>
        </div>
    </div>
    <form action="{{$multiDeleteRouteName}}" id="multi-delete-ids" method="POST">
        @csrf @method('delete')
        <input type="hidden"  id="deletedIds" name="deletedIds" value="" required>
    </form>
    @endif
</section>
<!--/ Basic table -->


@section('js_before_app')

    <!-- BEGIN: Page Vendor JS-->
    <script src="{{backend_assets('vendors/js/tables/datatable/jquery.dataTables.min.js')}}"></script>
    <script src="{{backend_assets('vendors/js/tables/datatable/dataTables.bootstrap5.min.js')}}"></script>
    <script src="{{backend_assets('vendors/js/tables/datatable/dataTables.responsive.min.js')}}"></script>
    <script src="{{backend_assets('vendors/js/tables/datatable/responsive.bootstrap5.min.js')}}"></script>
    <script src="{{backend_assets('vendors/js/tables/datatable/datatables.checkboxes.min.js')}}"></script>
    <script src="{{backend_assets('vendors/js/tables/datatable/datatables.buttons.min.js')}}"></script>
    <script src="{{backend_assets('vendors/js/tables/datatable/jszip.min.js')}}"></script>
    <script src="{{backend_assets('vendors/js/tables/datatable/pdfmake.min.js')}}"></script>
    <script src="{{backend_assets('vendors/js/tables/datatable/vfs_fonts.js')}}"></script>
    <script src="{{backend_assets('vendors/js/tables/datatable/buttons.html5.min.js')}}"></script>
    <script src="{{backend_assets('vendors/js/tables/datatable/buttons.print.min.js')}}"></script>
    <script src="{{backend_assets('vendors/js/tables/datatable/dataTables.rowGroup.min.js')}}"></script>
    <script src="{{backend_assets('vendors/js/pickers/flatpickr/flatpickr.min.js')}}"></script>
    <!-- END: Page Vendor JS-->
@endsection

@section('js_after_app')
    <script>
        let dt = $('#dt');
        let languages = @json($languages);

        if (dt.length) {
            let configurations = {
                stateSave: false,
                paging:@json($paging),
                info:@json($showNEntries),
                searching:@json($searching),
                columnDefs: [
                    {
                        className: 'control',
                        orderable: false,
                        responsivePriority: 2,
                        targets: 0
                    }
                ],
                order: @json($sortedColumns),
                ordering: @json($ordering),
                dom: '<"card-header border-bottom p-1"<"head-label"><"dt-action-buttons text-end"B>><"d-flex justify-content-between align-items-center mx-0 row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"d-flex justify-content-between mx-0 row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                displayLength: @json($perPage),
                lengthMenu:@json($pagingOptions),
                buttons: [],
                language: {
                    url: '{{url('assets/dt/'.app()->getLocale().'.json')}}',
                },
            };
            @if($hasMultiDelete)
            configurations.columnDefs.push({
                targets: 0,
                orderable: false,
                responsivePriority: 0,
                render: function (data, type, full, meta) {
                    return (
                        '<div class="form-check"> <input class="form-check-input dt-checkboxes" type="checkbox" value="" id="checkbox' +
                        data +
                        '" /><label class="form-check-label" for="checkbox' +
                        data +
                        '"></label></div>'
                    );
                },
                checkboxes: {
                    selectAllRender:
                        '<div class="form-check"> <input class="form-check-input" type="checkbox" value="" id="checkboxSelectAll" /><label class="form-check-label" for="checkboxSelectAll"></label></div>'
                }
            });

            configurations.buttons.push({
                text: feather.icons['trash'].toSvg({ class: 'me-50 font-small-4' }) + '{{__('backend.buttons.delete-selected')}}',
                className: 'btn btn-outline-danger me-2',
                attr: {
                    'data-bs-toggle': 'offcanvas',
                    'data-bs-target': '#offcanvasEnd',
                },
                init: function (api, node, config) {
                    $(node).removeClass('btn-secondary');
                }
            })
            @endif
            @if($hasForceDelete || $hasRestore)
            configurations.columnDefs.push({
                targets: 0,
                orderable: false,
                responsivePriority: 0,
                render: function (data, type, full, meta) {
                    return (
                        '<div class="form-check"> <input class="form-check-input dt-checkboxes" type="checkbox" value="" id="checkbox' +
                        data +
                        '" /><label class="form-check-label" for="checkbox' +
                        data +
                        '"></label></div>'
                    );
                },
                checkboxes: {
                    selectAllRender:
                        '<div class="form-check"> <input class="form-check-input" type="checkbox" value="" id="checkboxSelectAll" /><label class="form-check-label" for="checkboxSelectAll"></label></div>'
                }
            });
            @endif
            @if($hasForceDelete)
            configurations.buttons.push({
                text: feather.icons['trash'].toSvg({ class: 'font-small-4 me-50' }) + "{{__('backend.buttons.delete-selected')}}",
                className: 'btn btn-outline-danger me-2',
                attr: {
                    'data-bs-toggle': 'offcanvas',
                    'data-bs-target': '#forceDelete',
                },
                init: function (api, node, config) {
                    $(node).removeClass('btn-secondary');
                }
            });
            @endif
            @if($hasRestore)
            configurations.buttons.push({
                text: feather.icons['refresh-cw'].toSvg({ class: 'font-small-4 me-50' }) + "{{__('backend.buttons.restore-selected')}}",
                className: 'btn btn-outline-success me-2',
                attr: {
                    'data-bs-toggle': 'offcanvas',
                    'data-bs-target': '#restore',
                },
                init: function (api, node, config) {
                    $(node).removeClass('btn-secondary');
                }
            });
            @endif
            @if($hasTrash)
            configurations.buttons.push({
                text: feather.icons['trash-2'].toSvg({ class: 'font-small-4 me-50' }) + "{{__('backend.buttons.trash')}}",
                className: 'btn btn-outline-warning me-2',
                attr: {
                    'onclick':"document.location.href='{{$trashRouteName}}'"
                }
            });

            @endif

            @if($hasExport)
            configurations.buttons.push({
                    extend: 'collection',
                    className: 'btn btn-outline-secondary dropdown-toggle me-2',
                    text: feather.icons['share'].toSvg({ class: 'font-small-4 me-50' }) + "{{__('backend.data_table_export')}}",
                    buttons: [
                            @if(in_array('print', $exportTypes))
                        {
                            extend: 'print',
                            text: feather.icons['printer'].toSvg({ class: 'font-small-4 me-50' }) + "{{__('backend.data_table_print')}}",
                            className: 'dropdown-item',
                            exportOptions: { columns: @json($exportOptions) }
                        },
                            @endif
                            @if(in_array('csv', $exportTypes))
                        {
                            extend: 'csv',
                            text: feather.icons['file-text'].toSvg({ class: 'font-small-4 me-50' }) + "{{__('backend.data_table_csv')}}",
                            className: 'dropdown-item',
                            exportOptions: { columns: @json($exportOptions) }
                        },
                            @endif
                            @if(in_array('excel', $exportTypes))
                        {
                            extend: 'excel',
                            text: feather.icons['file'].toSvg({ class: 'font-small-4 me-50' }) + "{{__('backend.data_table_excel')}}",
                            className: 'dropdown-item',
                            exportOptions: { columns: @json($exportOptions) }
                        },
                            @endif
                            @if(in_array('pdf', $exportTypes))
                        {
                            extend: 'pdf',
                            text: feather.icons['clipboard'].toSvg({ class: 'font-small-4 me-50' }) + "{{__('backend.data_table_pdf')}}",
                            className: 'dropdown-item',
                            exportOptions: { columns: @json($exportOptions) }
                        },
                            @endif
                            @if(in_array('copy', $exportTypes))
                        {
                            extend: 'copy',
                            text: feather.icons['copy'].toSvg({ class: 'font-small-4 me-50' }) + "{{__('backend.data_table_copy')}}",
                            className: 'dropdown-item',
                            exportOptions: { columns: @json($exportOptions) }
                        }
                        @endif
                    ],
                    init: function (api, node, config) {
                        $(node).removeClass('btn-secondary');
                        $(node).parent().removeClass('btn-group');
                        setTimeout(function () {
                            $(node).closest('.dt-buttons').removeClass('btn-group').addClass('d-inline-flex');
                        }, 50);
                    }
                });
            @endif
            @if($hasLanguage)
            let languagesAsHtml = '';
                languages.forEach(function (item) {
                    let route = "{{route('setting.translation', ':id')}}";
                    route = route.replace(':id', item.code);
                    console.log(route)
                    languagesAsHtml+=`<a class="dropdown-item" onclick="document.location.href='${route}'">${item.native}</a>`;
                });
            configurations.buttons.push({
                text: '<div class="btn-group">\n' +
                    '              <button type="button" class="btn btn-success waves-effect waves-float waves-light">Language</button>\n' +
                    '              <button type="button" class="btn btn-success dropdown-toggle dropdown-toggle-split waves-effect waves-float waves-light" data-bs-toggle="dropdown" aria-expanded="false">\n' +
                    '                <span class="visually-hidden"></span>\n' +
                    '              </button>\n' +
                    '              <div class="dropdown-menu dropdown-menu-end">\n' + languagesAsHtml + '</div></div>',
                className: 'btn',
                attr: {}
            });
            @endif

            let dt_basic = dt.DataTable(configurations);
            $('div.head-label').html('<h6 class="mb-0">DataTable with Buttons</h6>');
        }

        function remove() {
            let deletedIds = [];
            $('table tbody input[type="checkbox"]').each(function(index, item){
                if ($(item).is(':checked') && parseInt($(item).closest('tr').data('id')) > 0) {
                    deletedIds.push($(item).closest('tr').data('id'));
                }
            });

            if (deletedIds.length > 0) {
                $('#deletedIds').val(deletedIds.join(','))
                $('#multi-delete-ids').submit();
            }else{
                error('{{__("backend.no-items-selected")}}')
            }
        }

        function restore() {
            let restoredIds = [];
            $('table tbody input[type="checkbox"]').each(function(index, item){
                if ($(item).is(':checked') && parseInt($(item).closest('tr').data('id')) > 0) {
                    restoredIds.push($(item).closest('tr').data('id'));
                }
            });

            if (restoredIds.length > 0) {
                $('#restoredIds').val(restoredIds.join(','))
                $('#multi-restore-ids').submit();
            }else{
                error('{{__("backend.no-items-selected")}}')
            }
        }
    </script>
@endsection
