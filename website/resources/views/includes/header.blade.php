<header>

    <div>
        <a href="{{ url('/') }}">
            <span>
                <img src="{{ URL::asset('img/logo-white.svg') }}" 
                     rel="stylesheet" id="brand-logo" title="Maps4Print Logo"> 
             </span>
        </a>
    </div>

    <div>
        <nav id="desktop_menu">

            @if(Request::path() !== '/')
                <a href="{{ url('/') }}">@lang('login.homepage')</a>
            @endif

            <a href="{{ url('/editor/select-map') }}" {{ (Request::is('editor/select-map') ? 'class=active' : '') }}>@lang('login.editor')</a>
            <a href="{{ url('/services') }}" {{ (Request::is('services') ? 'class=active' : '') }}>@lang('login.services')</a>
            <a href="{{ url('/downloads') }}" {{ (Request::is('downloads') ? 'class=active' : '') }}>@lang('login.downloads')</a>

            @if (Auth::check())
                <a href="{{ url('/account') }}" {{ (Request::is('account') ? 'class=active' : '') }}>@lang('login.my_account')</a>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">@lang('login.logout')</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    {{ csrf_field() }}
                </form>
            @else
                <a href="{{ url('/login') }}" {{ (Request::is('login') ? 'class=active' : '') }}>@lang('login.login')</a>
                <a href="{{ url('/register') }}" {{ (Request::is('register') ? 'class=active' : '') }}>@lang('login.register')</a>
            @endif

        </nav>

        <nav id="mobile_menu">
            <a href="javascript:void(0)" onclick="toggle_desktop_menu()" id="mobile_drawer_icon" 
                {{ (Request::is('register') ? 'class=active' : '') }}>
                <i class="material-icons">menu</i>
            </a>
            <div id="mobile_flyout">
                @if(Request::path() !== '/')
                    <a href="{{ url('/') }}">@lang('login.homepage')</a>
                @endif

                <a href="{{ url('/editor/select-map') }}" {{ (Request::is('editor/select-map') ? 'class=active' : '') }}>@lang('login.editor')</a>
                <a href="{{ url('/services') }}" {{ (Request::is('services') ? 'class=active' : '') }}>@lang('login.services')</a>
                <a href="{{ url('/downloads') }}" {{ (Request::is('downloads') ? 'class=active' : '') }}>@lang('login.downloads')</a>

                @if (Auth::check())
                    <a href="{{ url('/account') }}" {{ (Request::is('account') ? 'class=active' : '') }}>@lang('login.my_account')</a>
                    <a href="javascript:void(0)" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">@lang('login.logout')</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                    </form>
                @else
                    <a href="{{ url('/login') }}" {{ (Request::is('login') ? 'class=active' : '') }}>@lang('login.login')</a>
                    <a href="{{ url('/register') }}" {{ (Request::is('register') ? 'class=active' : '') }}>@lang('login.register')</a>
                @endif
            </div>

            <script type="text/javascript">
                window.addEventListener('resize', normalize_resize);

                function normalize_resize() {
                    if (window.innerWidth > 837) {
                        var menu = document.getElementById("mobile_flyout");
                        var body = document.getElementsByTagName("body")[0];
                        menu.style.display = 'none';
                        body.style.overflowY = 'auto';
                    }
                }

                /// Toggle menu on mobile
                function toggle_desktop_menu() {

                    var menu = document.getElementById("mobile_flyout");
                    var icon = document.getElementById("mobile_drawer_icon");
                    var body = document.getElementsByTagName("body")[0];

                    if(menu.style.display == 'flex') {
                       /* hide menu */
                       menu.style.display = 'none';
                       body.style.pointerEvents = 'auto';
                       body.style.overflowY = 'auto';
                       icon.style.color = 'white';
                    } else {
                        /* show menu */
                       menu.style.display = 'flex';
                       body.style.pointerEvents = 'none';
                       body.style.overflowY = 'hidden';
                       icon.style.color = 'black';
                    }
                }
            </script>
        </nav>
    </div>

</header>