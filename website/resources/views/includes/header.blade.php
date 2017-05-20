<header>

    <!--
        @if (Route::has('login'))
            <div class="top-right links">

            </div>
        @endif
    -->

    {{ HTML::image('img/logo-white.svg', 'Maps4Print Logo', array('id' => 'brand-logo', 'title' => 'Maps4Print Logo')) }}

    <nav>
        @if(Request::path() !== '/')
            <a href="{{ url('/') }}">Startseite</a>
        @endif
        <a href="{{ url('/editor') }}">Karteneditor</a>
        <a href="{{ url('/services') }}">Services</a>

        @if (Auth::check())
        <a href="{{ url('/account') }}">Mein Account</a>
        @else
        <a href="{{ url('/login') }}">Login</a>
        <a href="{{ url('/register') }}">Register</a>
        @endif
    </nav>
</header>