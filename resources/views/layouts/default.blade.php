<!DOCTYPE html>
<!--[if IE 8]>
<html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js">
    <head>
        <meta charset="utf-8">

        <title>Booking System - @yield('title')</title>

        <meta name="description" content="Booking System">
        <meta name="author" content="pixelcave">
        <meta name="robots" content="noindex, nofollow">

        <meta name="viewport" content="width=device-width,initial-scale=1">

        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Icons -->
        <!-- The following icons can be replaced with your own, they are used by desktop and mobile browsers -->
        <link rel="shortcut icon" href="{{ asset('uadmin/img/favicon.ico') }}">
        <link rel="apple-touch-icon" href="{{ asset('uadmin/img/icon57.png') }}" sizes="57x57">
        <link rel="apple-touch-icon" href="{{ asset('uadmin/img/icon72.png') }}" sizes="72x72">
        <link rel="apple-touch-icon" href="{{ asset('uadmin/img/icon76.png') }}" sizes="76x76">
        <link rel="apple-touch-icon" href="{{ asset('uadmin/img/icon114.png') }}" sizes="114x114">
        <link rel="apple-touch-icon" href="{{ asset('uadmin/img/icon120.png') }}" sizes="120x120">
        <link rel="apple-touch-icon" href="{{ asset('uadmin/img/icon144.png') }}" sizes="144x144">
        <link rel="apple-touch-icon" href="{{ asset('uadmin/img/icon152.png') }}" sizes="152x152">
        <!-- END Icons -->

        <!-- Stylesheets -->
        <!-- Bootstrap is included in its original form, unaltered -->
        <link rel="stylesheet" href="{{ asset('uadmin/css/bootstrap.css') }}">
    </head>
    <body>
        <!-- Page Container -->
        <div id="page-container">
            <div id="inner-container"
                @yield('content')
            </div>

        </div>
        <!-- Include Jquery library from Google's CDN but if something goes wrong get Jquery from local file (Remove 'http:' if you have SSL) -->
        <script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
        <!-- Bootstrap.js -->
        <script src="{{ asset('uadmin/js/vendor/bootstrap.min.js') }}"></script>

        @stack('scripts')
    </body>
</html>
