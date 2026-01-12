<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="shortcut icon" type="image/x-icon" href="/assets/favicon.ico" />

    <link href="https://fonts.googleapis.com/css?family=Roboto:400,100,100italic,300,300italic,400italic,500,500italic,700italic,700,900,900italic" rel="stylesheet">

    <!-- STYLESHEETS -->
    <style type="text/css">
            [fuse-cloak],
            .fuse-cloak {
                display: none !important;
            }
        </style>
    <!-- Icons.css -->
    <link type="text/css" rel="stylesheet" href="/assets/icons/fuse-icon-font/style.css">
    <!-- Animate.css -->
    <link type="text/css" rel="stylesheet" href="/assets/vendor/animate.css/animate.min.css">
    <!-- PNotify -->
    <link type="text/css" rel="stylesheet" href="/assets/vendor/pnotify/pnotify.custom.min.css">
    <!-- Nvd3 - D3 Charts -->
    <link type="text/css" rel="stylesheet" href="/assets/vendor/nvd3/build/nv.d3.min.css" />
    <!-- Fuse Html -->
    <link type="text/css" rel="stylesheet" href="/assets/vendor/fuse-html/fuse-html.min.css" />
    <!-- Main CSS -->
    <link type="text/css" rel="stylesheet" href="/assets/css/main.css">
    <link type="text/css" rel="stylesheet" href="/css/app.css">
    
    <!-- Styles -->
    <!-- <link href="{{ asset('css/app.css') }}" rel="stylesheet"> -->
    <!-- / STYLESHEETS -->

    <!-- JAVASCRIPT -->
    <!-- jQuery -->
    <script type="text/javascript" src="/assets/vendor/bootstrap/jquery.slim.min.js"></script>
    <!-- Mobile Detect -->
    <script type="text/javascript" src="/assets/vendor/mobile-detect/mobile-detect.min.js"></script>
    <!-- Popper.js -->
    <script type="text/javascript" src="/assets/vendor/popper.js/index.js"></script>
    <!-- Bootstrap -->
    <script type="text/javascript" src="/assets/vendor/bootstrap/bootstrap.min.js"></script>
    <!-- Nvd3 - D3 Charts -->
    <script type="text/javascript" src="/assets/vendor/d3/d3.min.js"></script>
    <script type="text/javascript" src="/assets/vendor/nvd3/build/nv.d3.min.js"></script>
    <!-- Data tables -->
    <!-- PNotify -->
    <script type="text/javascript" src="/assets/vendor/pnotify/pnotify.custom.min.js"></script>
    <!-- Fuse Html -->
    <script type="text/javascript" src="/assets/vendor/fuse-html/fuse-html.min.js"></script>
    <!-- Main JS -->
    <script src="/js/manifest.js"></script>
    <script src="/js/vendor.js"></script>
    <script src="/js/app.js"></script>

    
    <!-- / JAVASCRIPT -->
</head>

<body class="layout layout-vertical layout-left-navigation layout-below-toolbar">
    <main>
        <div id="wrapper">
            
            <!-- SIDEBAR -->
            @include('layouts.sidebar')
            <!-- / SIDEBAR -->

            <div class="content-wrapper">

                <!-- TOOLBAR -->
                @include('layouts.toolbar')
                <!-- / TOOLBAR -->
                
                <div class="content flex-column custom-scrollbar">

                    <!-- CONTENT -->
                    @yield('content')
                    <!-- / CONTENT -->
                    @include('sweet::alert')

                </div>
                	
            </div>

        </div>
    </main>
</body>

</html>