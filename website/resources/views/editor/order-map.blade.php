@extends('editor')

@section('editor-content')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('css/order-map.css') }}" />
<script type="text/javascript" src="{{ URL::asset('js/cssrefresh.js') }}"></script>

<div id="m4p-order-map-container">
	<h2>Karte bestellen</h2>
</div>
@endsection