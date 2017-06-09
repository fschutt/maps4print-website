@extends('editor')

@section('editor-content')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('css/select-style.css') }}" />
<script type="text/javascript">
	var transl_map_style = "@lang('editor.map_style')";
	var transl_map_scale = "@lang('editor.scale')";
</script>

<div id="m4p-select-style">
	<!--Map section-->
	@foreach($map_areas as $area)
		@if(isset($area["available_styles"][0]))
		<script>
			var area_{{ $area->id }} = {!! $area->available_styles !!};
			var current_area_style_{{ $area->id }} = 0;
		</script>
		<section id="section_{{ $area->id }}">
			<div>
				<div class="image-slider">
					<div class="image-slider-controls">
						<i class="material-icons left" id="arrow_left_{{ $area->id }}" onclick="left_style({{ $area->id }})">keyboard_arrow_left</i>
						<i class="material-icons right" id="arrow_right_{{ $area->id }}" onclick="right_style({{ $area->id }})">keyboard_arrow_right</i>
					</div>
					<i class="material-icons zoom-control" id="zoom_in_{{ $area->id }}" onclick="zoom_picture({{ $area->id }})">zoom_in</i>
					<div class="images" id="images_{{ $area->id }}">
						<img src="{{ $area['available_styles'][0]->preview_image_url }}" />
					</div> 
				</div>
				<div class="style-description">
					<div class="top">
						<h3 id="name_{{ $area->id }}">{{ $area->nice_name }}</h3>
						<h4 id="heading_{{ $area->id }}">@lang('editor.map_style'): {{ $area["available_styles"][0]->name }}</h4>
						<p id="content_{{ $area->id }}">{{ $area["available_styles"][0]->description }}</p>
					</div>
					<div class="bottom">
						<pre id="scale_{{ $area->id }}">@lang('editor.scale'): 1:{{ $area["available_styles"][0]->scale_min }} - 1:{{ $area["available_styles"][0]->scale_max }}</pre>
						<h4 id="price_{{ $area->id }}">59€</h4>
					</div>
				</div>
				<div class="style-options" id="style_options_{{ $area->id }}">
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
		@else
		<section id="section_{{ $area->id }}">
			<div>
				<div class="style-description">
					<div class="top">
						<h3 id="name_{{ $area->id }}">{{ $area->nice_name }}</h3>
						<h4>@lang('editor.could_not_find_style')</h4>
						<p>@lang('editor.please_try_again')</p>
					</div>
				</div>
			</div>
		</section>
		@endif
	@endforeach

	<div id="checkout-container">
		<a href="javascript:void(0)" id="m4p-order-next-step" class="round-corners-all noselect" 
		   onclick="proceed_checkout()">@lang('editor.next_step')</a>
	</div>
</div>


<script type="text/javascript">
	/// Displays a popover with an enlarged version of the image
	function zoom_picture(id) {
		var area_section = window["area_" + id];
		var area_style = window["current_area_style_" + id];
		var current_image_path = area_section[area_style];

		document.body.innerHTML += 
			'<div id="image-popover" onclick="remove_popover()"> \
				<span id="close-icon" onclick="remove_popover()"> \
					<i class="material-icons">close</i> \
				</span> \
				<div>		\
					<img src="' + current_image_path.preview_image_url + '"></img> \
				</div> \
			</div>';
	}

	/// Removes the popover
	function remove_popover() {
		document.getElementById("image-popover").outerHTML = "";
	}

	/// 
</script>
@endsection