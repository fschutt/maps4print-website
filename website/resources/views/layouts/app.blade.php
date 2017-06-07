<!doctype html>
<html lang="@lang('messages.app_lang')">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('page-title') | @lang('messages.app_title_short')</title>

    @yield('styles')

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Patua+One" rel="stylesheet"> 
    <link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet"> 
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons"
          rel="stylesheet">
    <!-- Styles -->
    <link rel="stylesheet" href="{{ URL::asset('css/main.css')}}">
    <script type="text/javascript" href="{{ URL::asset('js/cssrefresh.js')}}"></script> 

    <!-- Scripts -->
    <!--[if lt IE 10]>
        <script type="text/javascript" src="{{ URL::asset('js/flexibility.js') }}"></script>
    <![endif]-->
</head>

<body>

    <!-- Header -->
    <div id="header">
        <div>
            @include('includes.header')
        </div>
    </div>
    <!-- End Header -->

    <!-- Main -->
    <main class="flex">
            @yield('content')
    </main>
    <!-- End Main -->


    <!-- Footer-->
    <footer>
        @include('includes.footer')
    </footer>
    <!-- End Footer -->

    @yield('scripts')

</body>
</html>
