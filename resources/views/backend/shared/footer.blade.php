</div>

<div class="sidenav-overlay"></div>
<div class="drag-target"></div>

<!-- BEGIN: Footer-->
<footer class="footer footer-static footer-light">
    @include('backend.shared.author')
</footer>
<button class="btn btn-primary btn-icon scroll-top" type="button"><i data-feather="arrow-up"></i></button>
<!-- END: Footer-->

<!-- BEGIN: Vendor JS-->
<script src="{{backend_assets('vendors/js/vendors.min.js')}}"></script>
<script src="{{backend_assets('vendors/js/extensions/toastr.min.js')}}"></script>
<!-- BEGIN Vendor JS-->

@yield('js_before_app')

<!-- BEGIN: Theme JS-->
<script src="{{backend_assets('vendors/js/forms/select/select2.full.min.js')}}"></script>
<script src="{{backend_assets('js/core/app-menu.js')}}"></script>
<script src="{{backend_assets('js/core/app.js')}}"></script>
<script src="{{backend_assets('js/scripts/customizer.min.js')}}"></script>
<script type="text/javascript" src="{{url('assets/toast/toasty.min.js')}}"></script>
<script src="{{backend_assets('js/scripts.js')}}"></script>
<script src="{{backend_assets('js/scripts/extensions/ext-component-toastr.min.js')}}"></script>
<!-- END: Theme JS-->
<script>

    $(window).on('load',  function(){
        if (feather) {
            feather.replace({ width: 14, height: 14 });
        }
    })
    function copyLink(link)
    {
        navigator.clipboard.writeText(link)
            .then(() => {
                success('Link Copied Successfully!')
            })
            .catch((err) => {
                success('Failed To Copy The Link!')
            });
    }
    function search(key, value)
    {
        let params = new URLSearchParams(document.location.search);
        params.set(key, value)
        document.location.href = document.location.origin + document.location.pathname + '?' + params.toString()
    }


</script>
@yield('delete-model')
@yield('js_after_app')
@if(session('success_message'))
    <script>
        success('{{session('success_message')}}')
    </script>
@endif
@if(session('error_message'))
    <script>
        error('{{session('error_message')}}')
    </script>
    @endif
    </body>
    <!-- END: Body-->
    </html>
