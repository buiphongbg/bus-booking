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

    <!-- Related styles of various javascript plugins -->
    <link rel="stylesheet" href="{{  asset('uadmin/css/plugins.css') }}">

    <link rel="stylesheet" href="{{  asset('plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}">

    <!-- The main stylesheet of this template. All Bootstrap overwrites are defined in here -->
    <link rel="stylesheet" href="{{ asset('uadmin/css/main.css?v=1.0.1') }}">

    <!-- Load a specific file here from css/themes/ folder to alter the default theme of the template -->

    <!-- The themes stylesheet of this template (for using specific theme color in individual elements - must included last) -->
    <link rel="stylesheet" href="{{ asset('uadmin/css/themes.css') }}">
    <!-- END Stylesheets -->
    <link rel="stylesheet" href="{{ asset('plugins/waitme/waitMe.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}?v=1.1.1">
    @stack('styles')
    <!-- Modernizr (browser feature detection library) & Respond.js (Enable responsive CSS code on browsers that don't support it, eg IE8) -->
    <script src="{{ asset('uadmin/js/vendor/modernizr-respond.min.js') }}"></script>
</head>
