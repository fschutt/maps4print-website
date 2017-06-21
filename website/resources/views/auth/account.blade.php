@extends('layouts.app')

@section('page-title')
    @lang('login.my_account')
@endsection

@section('content')
<!-- <script type="text/javascript" src="https://unpkg.com/@angular/core@4.1.3"></script> -->
<link rel="stylesheet" href="{{ URL::asset('css/account.css')}}">
<div>
    <h1>@lang('account.hi_user') {{ Auth::user()->name }}</h1>
    <h2>@lang('account.ordered_maps')</h2>

    @foreach($orders as $index => $order)
        <h3>@lang('account.order') #{{ $order->id }}</h3> 
        @foreach($order->maps as $index => $map)
        <section>
            <div>
                <span class="slanted-right">
                    <span class="heading">
                        <h4>@lang('editor.map') "{{ $map->nice_name }}"</h4> 
                    </span>
                    <span>
                        <section class="order-information">
                            <span>
                                <p>@lang('account.status'): </p>
                                <p>@lang('account.status_ordered')</p>
                            </span>
                            <span>
                                <p>@lang('account.map_extents'): </p>
                                <p>{{ $map->width_mm }} x {{ $map->height_mm }} mm</p>
                            </span>
                            <span>
                                <p>@lang('account.map_scale'): </p>
                                <p>{{ $map->scale }}</p>
                            </span>
                            <span>
                                <p>@lang('account.map_delivery_time'): </p>
                                <p>ca. 30 min</p>
                            </span>
                        </section>
                        <section class="download-links">
                            <span>
                                <a href="{{ URL::to('account/order/') }}/{{ $order->id }}" 
                                   class="search round-corners-all on-dark-bg inverse">
                                   @lang('account.download_zip')
                                </a>
                                <a href="{{ URL::to('account/invoice/') }}/{{ $order->id }}" 
                                   class="search round-corners-all on-dark-bg inverse">
                                   @lang('account.invoice')
                                </a>
                                <a href="mailto:support@maps4print.com?&subject=[COMPLAINT][ORDER:{{ str_pad($order->id, 5,'0', STR_PAD_LEFT) }}] "
                                   class="search round-corners-all on-dark-bg inverse">
                                   @lang('account.report_error')
                                </a>
                            </span>
                        </section>
                    </span>

                    <!-- progress tracker -->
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
                    <!-- end progress tracker -->

                </span>
                <span class="style-image">
                    <!-- todo: exchange with map style art -->
                    <img src="{{ URL::asset('img/maps/map1.png') }}" />
                </span>
            </div>
        </section>
        @endforeach
    @endforeach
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
