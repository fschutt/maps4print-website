@extends('layouts.app')

@section('page-title')
    @lang('contact.contact')
@endsection

@section('content')

<link rel="stylesheet" href="{{ URL::asset('css/terms_of_service.css')}}">

<div>  
    <h1>@lang('contact.contact')</h1>
    <section>
        <address>
            Maps4Print<br>
            76726 Germersheim<br>
            Geschwister-Scholl-Str. 25<br>
            @lang('contact.country')<br>
        </address>
    </section>

    <section>
        <p>@lang('contact.owner'): Felix Schütt<br/>
           IBAN: DE27 5486 2500 0001 0055 29<br/>
           BIC: GENODE61SUW<br/>
           USt-ID: DE311210128</p>
    </section>

    <section>
        <span>
            <p>@lang('tos.s1_t3'):&nbsp;</p>
            <a href="tel:+49072745391819">@lang('tos.s1_t4') (Mo - Fr 09:00 - 15:00)</a>
        </span>
        <span>
            <p>@lang('tos.s1_t5'):&nbsp;</p>
            <a href="mailto:@lang('tos.s1_t6')">@lang('tos.s1_t6')</a>
        </span>
    </section>
    <section> 
        <span id="contact-map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2606.516898303575!2d8.35536131541592!3d49.20972348385884!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4797ad973ab1039f%3A0x3aca10f426777548!2sGeschwister-Scholl-Stra%C3%9Fe+25%2C+76726+Germersheim!5e0!3m2!1sde!2sde!4v1495540140205" 
            width="100%" height="500px" frameborder="0" style="border:0" allowfullscreen></iframe>
        </span>
    </section>

</div>
@endsection