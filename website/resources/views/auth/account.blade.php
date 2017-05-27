@extends('layouts.app')

@section('content')
<!-- <script type="text/javascript" src="https://unpkg.com/@angular/core@4.1.3"></script> -->
<link rel="stylesheet" href="{{ URL::asset('css/account.css')}}">
<script type="text/javascript" src="{{ URL::asset('js/cssrefresh.js') }}"></script>
<div>  
    <h1>Hallo, $user->surname</h1>
    <h3>Bestellte Karten</h3>

    <section>
        <div>
            <span class="slanted-right">
                <span class="heading">
                    <h4>Bestellung #1</h4> 
                </span>
                <span>
                    <section class="order-information">
                        <span>
                            <p>Status: </p>
                            <p>Bestellt</p>
                        </span>
                        <span>
                            <p>Kartenmaße: </p>
                            <p>120 x 1283 mm</p>
                        </span>
                        <span>
                            <p>Maßstab: </p>
                            <p>40000</p>
                        </span>
                        <span>
                            <p>Vorraussichtl. Wartezeit: </p>
                            <p>30 min</p>
                        </span>
                    </section>
                    <section class="download-links">
                        <span>
                            <a href="#" class="search round-corners-all on-dark-bg inverse">Datei herunterladen</a>
                            <a href="#" class="search round-corners-all on-dark-bg inverse">Rechnung</a>
                            <a href="#" class="search round-corners-all on-dark-bg inverse">Reklame</a>
                        </span>
                    </section>
                </span>
            </span>
            <span class="style-image">
                <img src="{{ URL::asset('img/maps/map1.png') }}" />
            </span>
        </div>
    </section>
</div>

@endsection
