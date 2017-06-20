@extends('editor')

@section('no-account-link')
    <a href="#" onclick="swap_view_register();">@lang('login.no_account')</a>
@endsection

@section('have-account-link')
    <a href="#" onclick="swap_view_login();">@lang('login.have_account')</a>
@endsection

@section('view-hidden')
    style="display:none;"
@endsection

@section('editor-content')
    @include('includes.register')
    @include('includes.login')
    <script type="text/javascript" src="{{ URL::asset('js/custom/editor_login.js')}}"></script>
@endsection