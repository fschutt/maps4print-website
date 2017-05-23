<header>

    <a href="{{ url('/') }}">
        <img src="{{ URL::asset('img/logo-white.svg') }}" 
         rel="stylesheet" id="brand-logo" title="Maps4Print Logo"> 
    </a>

    <nav>
        @if(Request::path() !== '/')
            <a href="{{ url('/') }}">Startseite</a>
        @endif

        <a href="{{ url('/editor') }}" {{ (Request::is('editor') ? 'class=active' : '') }}>Karteneditor</a>
        <a href="{{ url('/services') }}" {{ (Request::is('services') ? 'class=active' : '') }}>Services</a>

        @if (Auth::check())
            <a href="{{ url('/account') }}" {{ (Request::is('account') ? 'class=active' : '') }}>Mein Account</a>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
            </form>
        @else
            <a href="{{ url('/login') }}" {{ (Request::is('login') ? 'class=active' : '') }}>Anmelden</a>
            <a href="{{ url('/register') }}" {{ (Request::is('register') ? 'class=active' : '') }}>Registrieren</a>
        @endif
    </nav>
</header>