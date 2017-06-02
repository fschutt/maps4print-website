@extends('layouts.app')

@section('content')
<!-- <script type="text/javascript" src="https://unpkg.com/@angular/core@4.1.3"></script> -->
<link rel="stylesheet" href="{{ URL::asset('css/account.css')}}">
<script type="text/javascript" src="{{ URL::asset('js/cssrefresh.js') }}"></script>
<div>  
    <h1>Admin Panel</h1>
    <h3>Karten TODO</h3>
    <h3>Karten In Rechnung</h3>
    <h3>Karten Erledigt</h3>
    <h3>Aufträge</h3>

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
                            <p>Wartezeit: </p>
                            <p>ca. 30 min</p>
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

                <span class="order-process-tracking">
                    <div class="progress-bar">
                        <span class="tracking" id="order-1" style="width: 0%;">
                            <p id="order-1-text">0%</p>
                        </span>
                    </div>
                    <div class="progress-bar tracking-fill round-corners-all">
                        <span class="bar round-corners-all" id="order-1-fill" style="width: 0%;">
                            <p>&bull;</p>
                        </span>
                    </div>
                </span>
            </span>
            <span class="style-image">
                <img src="{{ URL::asset('img/maps/map1.png') }}" />
            </span>
        </div>
    </section>

</div>


<script type="text/javascript">

    var current_percentage = 20;

    window.onload = function() {
        var tracking = document.getElementById('order-1');
        var tracking_text = document.getElementById('order-1-text');
        var tracking_bar = document.getElementById('order-1-fill');

        var text = (Math.floor(current_percentage) + '%');
        var num = (current_percentage + '%');

        tracking_text.innerHTML = text;
        tracking.style.width = num;
        tracking_bar.style.width = num;
    }

    // todo: get percentage xmlhttp

</script>

@endsection
