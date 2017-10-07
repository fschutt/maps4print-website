<nav id="footer-content">
    <section>
        <a href="{{ url('/contact') }}">@lang('contact.contact')</a>
        <a href="{{ url('/terms_of_service') }}">@lang('login.tos')</a>
        <a href="{{ url('/privacy') }}">@lang('login.privacy')</a>
        <a href="{{ url('/downloads') }}">@lang('login.downloads')</a>
        @if(Request::path() !== '/')
            <a href="{{ url('/') }}">@lang('login.homepage')</a>
        @endif
    </section>
    <section>
        <a href="{{ url('/editor/select-map') }}">@lang('login.editor')</a>
        <a href="{{ url('/services') }}">@lang('login.services')</a>

        @if (Auth::check())
        <a href="{{ url('/account') }}">@lang('login.my_account')</a>
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">@lang('login.logout')</a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            {{ csrf_field() }}
        </form>
        @else
        <a href="{{ url('/login') }}">@lang('login.login')</a>
        <a href="{{ url('/register') }}">@lang('login.register')</a>
        @endif
    </section>
</nav>