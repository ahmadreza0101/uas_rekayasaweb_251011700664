<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    @include('partials.header')

    <div class="container py-4 flex-grow-1">
        @include('partials.alerts')
        {{ $slot }}
    </div>

    @include('partials.footer')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: 'toast-top-right',
            timeOut: 3000
        };
    </script>
    @if(session('success'))
        <script>toastr.success('{{ session('success') }}');</script>
    @endif
    @if(session('error'))
        <script>toastr.error('{{ session('error') }}');</script>
    @endif
    @if(session('warning'))
        <script>toastr.warning('{{ session('warning') }}');</script>
    @endif
    @if(session('info'))
        <script>toastr.info('{{ session('info') }}');</script>
    @endif
</body>
</html>
