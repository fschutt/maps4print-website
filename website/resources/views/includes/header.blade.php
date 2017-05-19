<header>

    <img id="brand-logo">Logo</img>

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