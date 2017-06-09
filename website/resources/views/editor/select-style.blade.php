@extends('editor')

@section('editor-content')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('css/select-style.css') }}" />
<script type="text/javascript">
	var transl_map_style = "@lang('editor.map_style')";
	var transl_map_scale = "@lang('editor.scale')";
	var areas = [];
</script>

<div id="m4p-select-style">
	<!--Map section-->
	@foreach($map_areas as $area)
		@if(isset($area["available_styles"][0]))
		<script>
			areas[{{ $area->id }}] = {
				area: {!! $area !!},
				selected_style: 0,
			};
		</script>
		<section id="section_{{ $area->id }}">
			<div>
				<div class="image-slider noselect">
					<div class="image-slider-controls noselect">
						<i class="material-icons left noselect" id="arrow_left_{{ $area->id }}" onclick="left_style({{ $area->id }})">keyboard_arrow_left</i>
						<i class="material-icons right noselect" id="arrow_right_{{ $area->id }}" onclick="right_style({{ $area->id }})">keyboard_arrow_right</i>
					</div>
					<i class="material-icons zoom-control noselect" id="zoom_in_{{ $area->id }}" onclick="zoom_picture({{ $area->id }})">zoom_in</i>
					<div class="images noselect" >
						<img src="{{ $area['available_styles'][0]->preview_image_url }}" id="preview_image_{{ $area->id }}"/>
					</div> 
				</div>
				<div class="style-description">
					<div class="top">
						<h3 id="name_{{ $area->id }}">{{ $area->nice_name }}</h3>
						<h4 id="heading_{{ $area->id }}">@lang('editor.map_style'): {{ $area["available_styles"][0]->name }}</h4>
						<p id="description_{{ $area->id }}">{{ $area["available_styles"][0]->description }}</p>
					</div>
					<div class="bottom">
						<pre id="scale_{{ $area->id }}">@lang('editor.scale'): 1:{{ $area["available_styles"][0]->scale_min }} - 1:{{ $area["available_styles"][0]->scale_max }}</pre>
						<h4 id="price_{{ $area->id }}">59€</h4>
					</div>
				</div>
				<div class="style-options" id="style_options_{{ $area->id }}">
				<!--
					<label for="select_1_font">Schrift</label>
					<select id="select_1_font">
						<option value="raleway">Raleway</option>
						<option value="roboto_normal">Roboto Normal</option>
						<option value="roboto_condensed">Roboto Condensed</option>
						<option value="oswald">Oswald</option>
						<option value="archivo_black">Archivo Black</option>
						<option value="vollkorn">Vollkorn</option>
						<option value="yanone">Yanone Kaffesatz</option>
						<option value="asimov">Asimov</option>
					</select> 
					<label for="select_1_icons">Icon Set</label>
					<select id="select_1_icons">
						<option value="traditional">Traditional</option>
						<option value="maki">Maki Icons</option>
						<option value="minimal">Minimal</option>
						<option value="none">No icons</option>
					</select> 

					'street_index' => 'Straßenverzeichnis',
					'hill_shading' => 'Schummerung',
					'height_contours' => 'Höhenlinen',
					'gpx_tracks' => 'Tracks / Routen',
					'upload_routes' => 'Laden Sie hier Ihre Radrouten hoch',
				-->
					<label for="select_{{ $area->id }}_font_density">@lang('editor.font_density')</label>
					<select id="select_{{ $area->id }}_font_density">
						<option value="normal">@lang('editor.font_density_default')</option>
						<option value="many">@lang('editor.font_density_many')</option>
						<option value="lesser">@lang('editor.font_density_lesser')</option>
						<option value="admin">@lang('editor.font_density_only_admin')</option>
						<option value="streets">@lang('editor.font_density_only_streets')</option>
						<option value="none">@lang('editor.font_density_none')</option>
					</select> 

					<label for="select_{{ $area->id }}_icons">@lang('editor.symbol_set')</label>
					<select id="select_{{ $area->id }}_icons">
						<option value="default">@lang('editor.symbol_set_default')</option>
						<option value="tourism">@lang('editor.symbol_set_tourism')</option>
						<option value="humanitarian">@lang('editor.symbol_set_humanitarian')</option>
						<option value="clubs">@lang('editor.symbol_set_clubs')</option>
						<option value="cycling">@lang('editor.symbol_set_cycling')</option>
						<option value="none">@lang('editor.symbol_set_none')</option>
					</select> 

					<span class="checkbox">
						<i id="street-directory" class="material-icons">check_box</i>
						<p>@lang('editor.street_index')</p>
					</span>
					<span class="checkbox">
						<i id="relief" class="material-icons">check_box_outline_blank</i>
						<p>@lang('editor.hill_shading')</p>
					</span>
					<span class="checkbox">
						<i id="lines" class="material-icons">check_box_outline_blank</i>
						<p>@lang('editor.height_contours')</p>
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
		var current_area_style = areas[id].selected_style;
		var current_image_path = areas[id].area.available_styles[current_area_style].preview_image_url;

		document.body.innerHTML += 
			'<div id="image-popover" onclick="remove_popover()"> \
				<span id="close-icon" onclick="remove_popover()"> \
					<i class="material-icons">close</i> \
				</span> \
				<div>		\
					<img src="' + current_image_path + '"></img> \
				</div> \
			</div>';
	}

	/// Removes the popover
	function remove_popover() {
		document.getElementById("image-popover").remove();
	}

	/// Displays the left (previous) style from the current one
	function left_style(section_id) {
		var current_style = areas[section_id].selected_style;
		var max_area_styles = areas[section_id].area.available_styles.length;

		if (current_style == 0) {
			current_style = max_area_styles - 1;
		} else {
			current_style -= 1;
		}

		areas[section_id].selected_style = current_style;
		update_section(section_id);
	}

	/// Displays the right (next) style from the current one
	function right_style(section_id) {
		var current_style = areas[section_id].selected_style;
		var max_area_styles = areas[section_id].area.available_styles.length;

		if (current_style == (max_area_styles - 1)) {
			current_style = 0;
		} else {
			current_style += 1;
		}

		areas[section_id].selected_style = current_style;
		update_section(section_id);
	}

	/// Updates the display of an area 
	function update_section(section_id) {

		var current_style = areas[section_id].selected_style;

		var current_image_path = areas[section_id].area.available_styles[current_style].preview_image_url;
		var current_style_description = areas[section_id].area.available_styles[current_style].description;
		var current_style_name = areas[section_id].area.available_styles[current_style].name;

		document.getElementById(("preview_image_" + section_id)).src = current_image_path;
		document.getElementById(("heading_" + section_id)).innerHTML = transl_map_style + ": " + current_style_name;
		document.getElementById(("description_" + section_id)).innerHTML = current_style_description;
		document.getElementById(("scale_" + section_id));
	}

	Element.prototype.remove = function() {
	    this.parentElement.removeChild(this);
	}

	NodeList.prototype.remove = HTMLCollection.prototype.remove = function() {
	    for(var i = this.length - 1; i >= 0; i--) {
	        if(this[i] && this[i].parentElement) {
	            this[i].parentElement.removeChild(this[i]);
	        }
	    }
	}

</script>
@endsection