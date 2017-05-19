<!doctype html>
<html lang="@lang('messages.hero_title_heading')">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@lang('messages.app_title')</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Patua+One" rel="stylesheet" type="text/css"> 
        <link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet" type=""> 
        <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

        <!-- Styles -->
        {!! Html::style('css/main.css') !!}
        {!! Html::style('css/frontpage.css') !!}
        
        <!-- DEBUG ONLY! -->
        {!! HTML::script('js/cssrefresh.js'); !!}
    </head>

    <body>

        <div class="flex" id="main-hero">

            <!--
                @if (Route::has('login'))
                    <div class="top-right links">

                    </div>
                @endif
            -->

            <!-- Main hero section -->
            <div id="main-hero-wrapper">
                @include('includes.header')
                <div id="main-hero-content">
                    <div>
                        <h1>@lang('messages.hero_title_heading')</h1>
                        <p>@lang('messages.hero_title_desc')</h2>

                        <form>
                            <input type="text" class="input-field round-corners-all" placeholder= "@lang('messages.hero_search_text')" />
                            <div class="button-sm round-corners-all">
                                <i class="material-icons">search</i>
                            </div>
                        </form>
                    </div>

                    <img class="mask-img hero-shadow" src="http://test.gregorcapuder.com/wp-content/uploads/2016/01/test.png" alt="@lang('messages.hero_img_alt')">
                </div>
            </div>
        </div>
        <!-- End Main hero section -->

        <main class="flex body_wrapper">
            <!-- Section 1 -->
            <div class="fp-section light">

                <h3>@lang('messages.s1_free_license')</h3>
                <p>@lang('messages.s1_free_license_descr')</p>

                <div class="img-half">
                    <img class="mask-img hero-shadow" src="./img/browser-hero.svg" alt="@lang('messages.s1_img_alt')">
                </div>

            </div>
            <!-- End Section 1 -->

            <!-- Section 2 -->
            <div class="fp-section light">

                <h3>@lang('messages.s2_many_map_styles')</h3>
                <p>@lang('messages.s2_easy_editor')</p>

                <div class="img-half">
                    <img class="mask-img hero-shadow" src="./img/browser-hero.svg" alt="@lang('messages.s2_img_alt')">
                </div>

            </div>
            <!-- End Section 2 -->

            <!-- Section 3, first dark section, two text segments-->
            <div class="fp-section dark">

                <h3>@lang('messages.s3_easy_map')</h3>
                <p>@lang('messages.s3_fast_delivery')</p>

                <h3>@lang('messages.s3_no_license_fees')</h3>
                <p>@lang('messages.s3_free_osm_license')</p>

                <div class="img-half">
                    <img class="mask-img hero-shadow" src="./img/browser-hero.svg" alt="@lang('messages.s3_img_alt')">
                </div>

            </div>
            <!-- End Section 3 -->

            <!-- Intermediate standout-->
            <div class="fp-section-standout light">
                <h2>@lang('messages.s4_all_kinds_of_maps')</h2>
            </div>

            <!-- Section 4 -->
            <div class="fp-section light">

                <h3>@lang('messages.s4_all_formats')</h3>
                <p>@lang('messages.s4_see_our_quality')</p>

                <h3>@lang('messages.s4_service_heading')</h3>
                <p>@lang('messages.s4_service_desc')</p>

            </div>
            <!-- End Section 4 -->

            <!-- Section 5 -->
            <div class="fp-section light">

                <h3>@lang('messages.s5_cartograph_service')</h3>
                <p>@lang('messages.s5_service_text')</p>
            </div>
            <!-- End Section 5 -->

            <!-- Section 6 -->
            <div class="fp-section light">
                <h3 class="heading">@lang('messages.s6_labeling_service')</h3>
                <p>@lang('messages.s6_adress_search_text')</p>
            </div>
            <!-- End Section 6 -->            
        </main>

        <!-- Footer-->
        <footer>
            <div id="fp-footer">
                <h3>@lang('messages.fp_footer_text')</h3>
                <div class="button-lg round-corners-all">
                    <p>@lang('messages.fp_footer_action_btn')</p>
                </div>
            </div>
        </footer>
        <!-- End Footer -->

    </body>

</html>
