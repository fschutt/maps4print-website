<nav id="footer-content">
    <section>
        <a href="{{ url('/contact') }}">Kontakt</a>
        <a href="{{ url('/terms_of_service') }}">AGB</a>
        <a href="{{ url('/privacy') }}">Datenschutz</a>
        @if(Request::path() !== '/')
            <a href="{{ url('/') }}">Startseite</a>
        @endif
    </section>
    <section>
        <a href="{{ url('/editor') }}">Karteneditor</a>
        <a href="{{ url('/services') }}">Services</a>

        @if (Auth::check())
        <a href="{{ url('/account') }}">Mein Account</a>
        @else
        <a href="{{ url('/login') }}">Anmelden</a>
        <a href="{{ url('/register') }}">Registrieren</a>
        @endif
    </section>
</nav>