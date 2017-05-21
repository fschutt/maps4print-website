<header>

    <a href="{{ url('/') }}">
    {{ HTML::image('img/logo-white.svg', 'Maps4Print Logo', 
       array('id' => 'brand-logo', 
       'title' => 'Maps4Print Logo')) }}
    </a>

    <nav>
        @if(Request::path() !== '/')
            <a href="{{ url('/') }}">Startseite</a>
        @endif

        <a href="{{ url('/editor') }}">Karteneditor</a>
        <a href="{{ url('/services') }}">Services</a>

        @if (Auth::check())
            <a href="{{ url('/account') }}">Mein Account</a>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
            </form>
        @else
            <a href="{{ url('/login') }}">Anmelden</a>
            <a href="{{ url('/register') }}">Registrieren</a>
        @endif
    </nav>
</header>