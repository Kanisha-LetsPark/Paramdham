<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>

    <link rel="stylesheet" href="{{ asset('register/assets/css/bootstrap.min.css') }}">

    @yield('styles')

</head>

<body class="bg-light">

    <div class="container">
        @yield('content')
    </div>

    <script src="{{ asset('register/assets/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('register/assets/js/bootstrap.min.js') }}"></script>

    <script src="{{ asset('register/assets/dist/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('register/assets/dist/additional-methods.min.js') }}"></script>

    <script src="{{ asset('assets/sweetalert.min.js') }}"></script>

    @yield('scripts')

</body>
</html>