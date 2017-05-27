@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ URL::asset('css/terms_of_service.css')}}">

<div>  
    <h1>@lang('privacy.h1_title')</h1>

    <section> 
        <h2>§1 @lang('privacy.s1')</h2>
        <p>@lang('privacy.s1_t1')</p>
        <p>@lang('privacy.s1_t2')</p>
        <p>@lang('privacy.s1_t3')</p>
    </section>

    <section> 
        <h2>§2 @lang('privacy.s2')</h2>
        <p>@lang('privacy.s2_t1')</p>
        <p>@lang('privacy.s2_t2')</p>
        <p>@lang('privacy.s2_t3')
            <a href="@lang('privacy.google_privacy_link')">@lang('privacy.google_privacy_link')</a>
        </p>
        <section>
            <h4>@lang('privacy.s2_t4')</h4>
        </section>
        <p>@lang('privacy.s2_t5')
            <a href="@lang('privacy.browser_plugin_link')">@lang('privacy.browser_plugin_link')</a>
        </p>

        <section>
            <h4>@lang('privacy.s2_t6')</h4>
        </section>
        <p>@lang('privacy.s2_t7')
            <a href="@lang('privacy.opt_out_cookie_link')">@lang('privacy.opt_out_cookie_link')</a>
        </p>

        <section>
            <h4>@lang('privacy.s2_t8')</h4>
        </section>
        <p>@lang('privacy.s2_t9')</p>
    </section>

    <!-- log in privacy -->
    <section>
        <h2>§3 @lang('privacy.s3')</h2>
        <p>@lang('privacy.s3_t1')</p>

        <!-- privacy facebook -->
        <section>
            <h4>@lang('privacy.s3_t2')</h4>
        </section>
        <p>@lang('privacy.s3_t3')</p>
        <p>@lang('privacy.s3_t4')<a href="https://www.facebook.com/policy.php">https://www.facebook.com/policy.php</a></p>
        <section>
            <ul>
                <li><strong>@lang('privacy.s3_t5')</strong>&nbsp;-&nbsp;@lang('privacy.s3_t6')</li>
                <li><strong>@lang('privacy.s3_t7')</strong>&nbsp;-&nbsp;@lang('privacy.s3_t8')</li>
            </ul>
        </section>

        <!-- privacy google+ -->
        <section>
            <h4>@lang('privacy.s3_t9')</h4>
        </section>
        <p>@lang('privacy.s3_t10')<a href="https://www.google.com/policies/privacy/">https://www.google.com/policies/privacy/</a></p>
        <p>@lang('privacy.s3_t11')</p>
        <section> 
            <ul>
                <li><strong>@lang('privacy.s3_t12')</strong>&nbsp;-&nbsp;@lang('privacy.s3_t13')</li>
                <li><strong>@lang('privacy.s3_t14')</strong>&nbsp;-&nbsp;@lang('privacy.s3_t15')</li>
            </ul>
        </section>
    </section>

    <section>
        <h2>§4 @lang('privacy.s4')</h2>
        <p>@lang('privacy.s4_t1')</p>
    </section>

    <section>
        <h2>§5 @lang('privacy.s5')</h2>
        <p>@lang('privacy.s5_t1')</p>
    </section>

    <section>
        <h2>§6 @lang('privacy.s6')</h2>
        <p>@lang('privacy.s6_t1')</p> 
        <p>@lang('privacy.s6_t2')</p> 
        <p>@lang('privacy.s6_t3')</p> 
    </section>

    <section>
        <h2>§7 @lang('privacy.s7')</h2>
        <p>@lang('privacy.s7_t1')</p>
        <section>
            <ul>
                <li>@lang('privacy.s7_t2')</li>
                <li>@lang('privacy.s7_t3')</li>
                <li>@lang('privacy.s7_t4')</li>
                <li>@lang('privacy.s7_t5')</li>
                <li>@lang('privacy.s7_t6')</li>
            </ul>
        </section>
        <p>@lang('privacy.s7_t7')</p> 
    </section>

    <section>
        <h2>§8 @lang('privacy.s8')</h2>
        <p>@lang('privacy.s8_t1')</p> 
    </section>

    <section>
        <h2>§9 @lang('privacy.s9')</h2>
        <p>@lang('privacy.s9_t1')</p> 
    </section>

    <section>
        <h2>§10 @lang('privacy.s10')</h2>
        <p>@lang('privacy.s10_t1')</p> 
        <p>@lang('privacy.s10_t2')</p> 
    </section>
</div>

@endsection