@extends('layouts.app')

@section('page-title')
    @lang('tos.h1_title')
@endsection

@section('content')

<link rel="stylesheet" href="{{ URL::asset('css/terms_of_service.css')}}">

<div>  
    <h1>@lang('tos.h1_title')</h1>

    <section> 
        <h2>§1 @lang('tos.s1')</h2>
        <p>@lang('tos.s1_t1')</p>
        <section>
            <p>@lang('tos.s1_t2'): Felix Schütt</p>
            <span>
                <p>@lang('tos.s1_t3'):&nbsp;</p>
                <a href="tel:+49072745391819">@lang('tos.s1_t4')</a>
            </span>
            <span>
                <p>@lang('tos.s1_t5'):&nbsp;</p>
                <a href="mailto:@lang('tos.s1_t6')">@lang('tos.s1_t6')</a>
            </span>
        </section>

        <p>@lang('tos.s1_t7')</p>
        <p>@lang('tos.s1_t8')</p>
        <p>@lang('tos.s1_t9')</p>
    </section>

    <section> 
        <h2>§2 @lang('tos.s2')</h2>
        <p>@lang('tos.s2_t1')</p>
        <p>@lang('tos.s2_t2')</p>
        <p>@lang('tos.s2_t3')</p>
    </section>

    <section> 
        <h2>§3 @lang('tos.s3')</h2>
        <p>@lang('tos.s3_t1')</p>
    </section>

    <section>
        <h2>§4 @lang('tos.s4')</h2>
        <p>@lang('tos.s4_t1')</p>
        <section>
            <ul>
                <li>@lang('tos.s4_t2')</li>
                <li>@lang('tos.s4_t3')</li>
                <li>@lang('tos.s4_t4')</li>
                <li>@lang('tos.s4_t5')</li>
                <li>@lang('tos.s4_t6')</li>
            </ul>
        </section>
        <p>@lang('tos.s4_t7')</p>
        <p>@lang('tos.s4_t8')</p>
        <p>@lang('tos.s4_t9')</p>
    </section>

    <section>
        <h2>§5 @lang('tos.s5')</h2>
        <p>@lang('tos.s5_t1')</p>
        <p>@lang('tos.s5_t2')</p> 
    </section>
    
    <section>
        <h2>§6 @lang('tos.s6')</h2>
        <p>@lang('tos.s6_t1')</p>
        <p>@lang('tos.s6_t2')</p>
        <p>@lang('tos.s6_t3')</p>
        <p>@lang('tos.s6_t4')</p>
        <a href="@lang('tos.s6_t5')">@lang('tos.s6_t5')</a>
    </section>

    <section>
        <h2>§7 @lang('tos.s7')</h2>
        <p>@lang('tos.s7_t1')</p>
    </section>

    <section>
        <h2>§8 @lang('tos.s8')</h2>
        <p>@lang('tos.s8_t1')</p> 
    </section>
</div>

@endsection