@extends('editor')

@section('editor-content')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('css/select-style.css') }}" />
<script type="text/javascript" src="{{ URL::asset('js/cssrefresh.js') }}"></script>

<div id="m4p-select-style">
	<!--Map section-->
	<section id="1">
		<div>
			<div class="image-slider">
				<div class="image-slider-controls">
					<i class="material-icons left">keyboard_arrow_left</i>
					<i class="material-icons right">keyboard_arrow_right</i>
				</div>
				<i class="material-icons zoom-control">zoom_in</i>
				<div class="images">
					<img id="img_s1_1" src="test.png" />
					<img id="img_s1_2" src="test.png" />
					<img id="img_s1_3" src="test.png" />
					<img id="img_s1_4" src="test.png" />
				</div> 
			</div>
			<div class="style-description">
				<div class="top">
					<h3>Karte 1</h3>
					<h4>Kartenstil "München"</h4>
					<p>Ein klassischer Ortsplan-Stil, vorgesehen für Stadtkarten, 
					   Faltkarte. Die Karte wurde von uns sehr detailliert ausgearbeitet und mit 
					   einem Suchgitter versehen, über das sich die einzelnen Straßen anhand eines 
					   Straßenregisters später in der Karte finden lassen. Besonders schön 
					   zu erkennen ist hier auch die durch ein Höhenrelief dargestellte 
					   Topografie rund um die im Oberharz gelegene Stadt.</p>
				</div>
				<div class="bottom">
					<pre>Maßstab: 5.000 - 10.000</pre>
					<h4>59€</h4>
				</div>
			</div>
			<div class="style-options">
				<label for="select_1_font">Schrift</label>
				<select id="select_1_font">
					<option value="raleway">Raleway</option>
					<option value="roboto">Roboto Normal</option>
					<option value="roboto">Roboto Condensed</option>
					<option value="roboto">Oswald</option>
					<option value="roboto">Archivo Black</option>
					<option value="roboto">Vollkorn</option>
					<option value="roboto">Yanone Kaffesatz</option>
					<option value="roboto">Asimov</option>
				</select> 
				<label for="select_1_icons">Icon Set</label>
				<select id="select_1_icons">
					<option value="traditional">Traditional</option>
					<option value="maki">Maki Icons</option>
					<option value="minimal">Minimal</option>
					<option value="none">No icons</option>
				</select> 

				<label for="select_1_font_density">Schriftdichte</label>
				<select id="select_1_font_density">
					<option value="normal">Normal</option>
					<option value="many">Viele Schriften</option>
					<option value="lesser">Weniger Schriften</option>
					<option value="administrative">Nur Administrativ</option>
					<option value="streets">Nur Straßen</option>
					<option value="none">Keine Schriften</option>
				</select> 

				<span class="checkbox">
					<i id="street-directory" class="material-icons">check_box</i>
					<p>Straßenverzeichnis</p>
				</span>
				<span class="checkbox">
					<i id="relief" class="material-icons">check_box_outline_blank</i>
					<p>Schummerung</p>
				</span>
				<span class="checkbox">
					<i id="lines" class="material-icons">check_box_outline_blank</i>
					<p>Höhenlinien</p>
				</span>
			</div>
		</div>
	</section>

	<div id="checkout-container">
		<a href="javascript:void(0)" id="m4p-order-next-step" class="round-corners-all noselect" 
		   onclick="proceed_checkout()">@lang('editor.next_step')</a>
	</div>
</div>
@endsection