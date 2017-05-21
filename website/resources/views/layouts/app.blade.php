<!doctype html>
<html lang="@lang('messages.app_lang')">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@lang('messages.app_title')</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Patua+One" rel="stylesheet"> 
    <link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet"> 
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

    <!-- Styles -->
    {!! Html::style('css/main.css') !!}
</head>

<body>

    <div id="header">
        <div>
            @include('includes.header')
        </div>
    </div>

    <div class="flex">
        <div class="body-wrapper flex">
            @yield('content')
        </div>
    </div>


    <!-- Footer-->
    <footer>
        @include('includes.footer')
    </footer>
    <!-- End Footer -->

    <!-- Scripts -->
    <!-- DEBUG ONLY! -->
    {!! HTML::script('js/cssrefresh.js'); !!}
    <!--[if lt IE 10]>
        {!! HTML::script('js/flexibility.js'); !!}
    <![endif]-->
</body>
</html>
