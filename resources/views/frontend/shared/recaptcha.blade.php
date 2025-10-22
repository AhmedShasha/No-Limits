
@push('js_scripts')
    <script src="https://www.google.com/recaptcha/api.js?render={{config('services.recaptcha.key')}}"></script>
    <script>
        function onSubmit(token) {
            $('#recaptcha_token').val(token)
            $('#{{$formIdentifier}}').submit();
        }
    </script>
@endpush
