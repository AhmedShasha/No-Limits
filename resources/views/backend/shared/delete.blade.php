<div class="offcanvas-end-example">
    <div class="offcanvas offcanvas-end" tabindex="-1" id="deleteModel" aria-labelledby="offcanvasEndLabel">
        <div class="offcanvas-header">
            <h5 id="offcanvasEndLabel" class="offcanvas-title">{{__('backend.alert.delete')}}</h5>
            <button
                    type="button"
                    class="btn-close text-reset"
                    data-bs-dismiss="offcanvas"
                    aria-label="Close"
            ></button>
        </div>
        <div class="offcanvas-body my-auto mx-0 flex-grow-0">
            <p class="text-center" id="put_delete_message">
                @if(request()->route()->getActionMethod() === 'trash' || request()->routeIs('setting.*') ||
                (isset(request()->route()->controller->model) && !trait_exists('Illuminate\Database\Eloquent\SoftDeletes\SoftDeletes', request()->route()->controller->model)))
                    {{__('backend.alert.force_delete_message')}}
                @else
                    {{__('backend.alert.delete_message')}}
                @endif
            </p>
            <button type="button" class="btn btn-danger mb-1 d-grid w-100" onclick="ensureDeleteItem()"> {{__('backend.buttons.sure')}}</button>
            <button type="button" class="btn btn-outline-secondary d-grid w-100" data-bs-dismiss="offcanvas">
                {{__('backend.buttons.cancel')}}
            </button>
        </div>
    </div>
</div>
<form  id="deleteModelForm" method="POST" style="display: none">
    @csrf @method('delete')
</form>
<button data-bs-toggle="offcanvas" data-bs-target="#deleteModel" id="deleteModelButton" style="display: none"></button>


<div class="offcanvas-end-example">
    <div class="offcanvas offcanvas-end" tabindex="-1" id="restoreModel" aria-labelledby="offcanvasEndLabel1">
        <div class="offcanvas-header">
            <h5 id="offcanvasEndLabel1" class="offcanvas-title">{{__('backend.alert.restore')}}</h5>
            <button
                    type="button"
                    class="btn-close text-reset"
                    data-bs-dismiss="offcanvas"
                    aria-label="Close"
            ></button>
        </div>
        <div class="offcanvas-body my-auto mx-0 flex-grow-0">
            <p class="text-center">
                    {{__('backend.alert.restore_delete_message')}}
            </p>
            <button type="button" class="btn btn-success mb-1 d-grid w-100" onclick="ensureRestoreItem()"> {{__('backend.buttons.sure')}}</button>
            <button type="button" class="btn btn-outline-secondary d-grid w-100" data-bs-dismiss="offcanvas">
                {{__('backend.buttons.cancel')}}
            </button>
        </div>
    </div>
</div>
<form  id="restoreModelForm" method="POST" style="display: none">
    @csrf
</form>
<button data-bs-toggle="offcanvas" data-bs-target="#restoreModel" id="restoreModelButton" style="display: none"></button>

<form id="updateForm" method="POST" style="display: none">
    @csrf
    @method('put')
</form>

@section('delete-model')
    <script>
        function restoreModel(route) {
            $('#restoreModelForm').attr('action', route);
            $('#restoreModelButton').click();
        }

        function updateForm(route) {
            $('#updateForm').attr('action', route).submit();
        }

        function deleteModel(route, isForce = false) {
            $('#deleteModelForm').attr('action', route);
            $('#put_delete_message').html('{{__('backend.alert.force_delete_message')}}')
            $('#deleteModelButton').click();
        }

        function ensureRestoreItem() {
            document.getElementById('restoreModelForm').submit();
        }
        function ensureDeleteItem() {
            document.getElementById('deleteModelForm').submit();
        }
    </script>
@endsection
