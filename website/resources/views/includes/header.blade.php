<header>

    <!--
        @if (Route::has('login'))
            <div class="top-right links">

            </div>
        @endif
    -->

    {{ HTML::image('img/logo-white.svg', 'Maps4Print Logo', array('id' => 'brand-logo', 'title' => 'Maps4Print Logo')) }}

    <nav>
        <a href="{{ url('/') }}">Startseite</a>
        <a href="{{ url('/') }}">Karteneditor</a>
        <a href="{{ url('/') }}">Services</a>

        @if (Auth::check())
        <a href="{{ url('/account') }}">Mein Account</a>
        @else
        <a href="{{ url('/login') }}">Login</a>
        <a href="{{ url('/register') }}">Register</a>
        @endif
        
    </nav>
</header>