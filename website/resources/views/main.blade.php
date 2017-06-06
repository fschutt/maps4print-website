<!doctype html>
<html lang="@lang('messages.app_lang')">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta charset='UTF-8'>

    <meta name='keywords' content="@lang('messages.app_keywords')" />
    <meta name='description' content="@lang('messages.app_desc')" />
    <meta http-equiv="language" content="@lang('messages.app_lang')" />

    <meta name='HandheldFriendly' content='True' />
    <meta http-equiv="Content-Type" content="text/html" />
    <meta name="reply-to" content="support@maps4print.com" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta name='date' content='May 21, 2017' />

    <title>@lang('messages.app_title')</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Patua+One" rel="stylesheet"> 
    <link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet"> 
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

    <!-- Styles -->
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('css/main.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('css/frontpage.css') }}">
    
    <!--[if lt IE 10]>
        <script type="text/javascript" src="{{ URL::asset('js/flexibility.js') }}"></script>    
    <![endif]-->

    <!-- DEBUG ONLY! -->
    <!-- <script type="text/javascript" src="{{ URL::asset('js/cssrefresh.js') }}"></script>  -->  
</head>

<body>

    <!-- Main hero section -->
    <div class="flex" id="main-hero">
        <div id="main-hero-wrapper">
            @include('includes.header')
            <div id="main-hero-content">
                <div class="margin-right">
                    <h1>@lang('messages.hero_title_heading')</h1>
                    <p>@lang('messages.hero_title_desc')</p>
                    <form>
                        <input type="text" class="input-field round-corners-all" placeholder= "@lang('messages.hero_search_text')" />
                        <div class="button-sm search on-dark-bg with-margin round-corners-all">
                            <i class="material-icons">search</i>
                        </div>
                    </form>
                </div>
                <span id="hero-map">
                    <img src="http://media.istockphoto.com/photos/map-of-europe-picture-id506318566?s=2048x2048"
                         alt="OSM Karte", title="OSM Karte", class="hero-shadow">
                    <span id="pdf-logo">
                        <img src="{{ URL::asset('img/adobe-pdf-icon.svg') }}"
                         alt="PDF Logo", title="PDF Logo">
                    </span>
                </span>
            </div>
        </div>
    </div>
    <!-- End Main hero section -->

    <main class="flex">

        <!-- Section 1 -->
        <div class="fp-section light">
            <div>
                <div class="margin-right">
                    <h3>@lang('messages.s1_free_license')</h3>
                    <p>@lang('messages.s1_free_license_descr')</p>
                </div>
                <span>
                    <img src="{{ URL::asset('img/test.png') }}"
                    alt="OSM Karte", title="OSM Karte">
                </span>
            </div>

        </div>
        <!-- End Section 1 -->

        <!-- Section 2 -->
        <div class="fp-section light">
            <div>
                <span class="margin-right">
                    <img src="{{ URL::asset('img/test.png') }}"
                    alt="OSM Karte", title="OSM Karte">
                </span>
                <div>
                    <h3>@lang('messages.s3_easy_map')</h3>
                    <p>@lang('messages.s3_fast_delivery')</p>
                </div>
            </div>
        </div>
        <!-- End Section 2 -->

        <!-- Section 3, first dark section, two text segments-->
        <div class="fp-section dark">
            <div>
                <div class="margin-right">
                    <section>
                        <h3>@lang('messages.s2_many_map_styles')</h3>
                        <p>@lang('messages.s2_easy_editor')</p>

                    </section>
                    <section>
                        <h3>@lang('messages.s3_no_license_fees')</h3>
                        <p>@lang('messages.s3_free_osm_license')</p>
                    </section>
                </div>
                <span>
                    <img src="http://media.istockphoto.com/photos/map-of-united-kingdom-picture-id522776896?s=2048x2048"
                         alt="OSM Karte", title="OSM Karte">
                </span>
            </div>
        </div>
        <!-- End Section 3 -->

        <!-- Intermediate standout-->
        <div class="fp-section standout light">
            <div>
                <div>
                    <h2>@lang('messages.s4_all_kinds_of_maps')</h2>
                </div>
            </div>
        </div>

        <!-- Section 4 -->
        <div class="fp-section light">
            <div>
                <div class="margin-right">
                    <section>
                        <h3>@lang('messages.s4_all_formats')</h3>
                        <p>@lang('messages.s4_see_our_quality')</p>
                    </section>
                    <section>
                        <h3>@lang('messages.s5_cartograph_service')</h3>
                        <p>@lang('messages.s5_service_text')</p>
                    </section>
                </div>
                <span>
                    <img src="https://image.shutterstock.com/z/stock-photo-logo-design-brand-designer-sketch-graphic-drawing-creative-creativity-draw-studying-work-tablet-530963695.jpg"
                         alt="Cartography", title="Cartography">
                </span>
            </div>
        </div>
        <!-- End Section 4 -->

        <!-- Section 5 -->
        <div class="fp-section light">
            <div>
                <div>
                    <h3>@lang('messages.s6_labeling_service')</h3>
                    <p>@lang('messages.s6_adress_search_text')</p>
                </div>
            </div>
        </div>
        <!-- End Section 5 -->

        <!-- Section 6 -->
        <div class="fp-section light">
            <div>
                <div>
                    <h3>@lang('messages.s4_service_heading')</h3>
                    <p>@lang('messages.s4_service_desc')</p>
                </div>
            </div>
        </div>
        <!-- End Section 6 -->            
    </main>

    <!-- Footer-->
    <footer class="flex">
        <div id="fp-footer">
            <h2>@lang('messages.fp_footer_text')</h2>
            <a href="{{ url('/editor') }}">
                <div class="search inverse on-dark-bg round-corners-all">
                    <p>@lang('messages.fp_footer_action_btn')</p>
                </div>
            </a>
        </div>

        @include('includes.footer')

    </footer>
    <!-- End Footer -->

</body>

</html>
