@extends('editor')

@section('editor-content')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('css/select-style.css') }}" />
<link href="https://fonts.googleapis.com/css?family=Raleway:800&amp;subset=latin-ext" rel="stylesheet">
<script type="text/javascript">
	var transl_map_style = "@lang('editor.map_style')";
	var transl_map_scale = "@lang('editor.scale')";
	var areas = [];
	// if there are styles from a cookie / session, this will be filled
	var init_styles = {!! $maps_with_styles !!};
</script>
<meta name="csrf-token" content="{{ csrf_token() }}" />

<div id="m4p-select-style">
	<!--Map section-->
	@foreach($map_areas as $index => $area)
		@if(isset($area["available_styles"][$area["selected_style"]]))

			<script>
				areas[{{ $index }}] = {!! $area !!}
			</script>

		<section id="section_{{ $index }}">
			<div>
				<div class="image-slider noselect">
					<div class="image-slider-controls noselect">
						<i class="material-icons left noselect" id="arrow_left_{{ $index }}" onclick="left_style({{ $index }})">keyboard_arrow_left</i>
						<i class="material-icons right noselect" id="arrow_right_{{ $index }}" onclick="right_style({{ $index }})">keyboard_arrow_right</i>
					</div>
					<i class="material-icons zoom-control noselect" id="zoom_in_{{ $index }}" onclick="zoom_picture({{ $index }})">zoom_in</i>
					<div class="images noselect" >
						<img src="{{ $area['available_styles'][0]->preview_image_url }}" id="preview_image_{{ $index }}"/>
					</div> 
				</div>
				<div class="style-description">
					<div class="top">
						<h3 id="name_{{ $index }}">@lang('editor.map') "{{ $area->nice_name }}"</h3>
						<h4 id="heading_{{ $index }}">@lang('editor.map_style'): {{ $area->available_styles[0]->name }}</h4>
						<p id="description_{{ $index }}">{{ $area->available_styles[0]->description }}</p>
					</div>
					<div class="bottom">
						<pre id="scale_{{ $index }}">@lang('editor.scale'): 1:{{ $area->available_styles[0]->scale_min }} - 1:{{ $area->available_styles[0]->scale_max }}</pre>
						<h4 id="price_{{ $index }}">{{ round($area->price) }}€</h4>
					</div>
				</div>
				<div class="style-options" id="style_options_{{ $index }}">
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
					<label for="font_density_{{ $index }}">@lang('editor.font_density')</label>
					<select id="font_density_{{ $index }}" class="noselect" onchange="change_font_density({{ $index }})">
						<option value="default">@lang('editor.font_density_default')</option>
						<option value="many">@lang('editor.font_density_many')</option>
						<option value="lesser">@lang('editor.font_density_lesser')</option>
						<option value="admin">@lang('editor.font_density_only_admin')</option>
						<option value="streets">@lang('editor.font_density_only_streets')</option>
						<option value="none">@lang('editor.font_density_none')</option>
					</select> 

					<label for="symbol_set_{{ $index }}">@lang('editor.symbol_set')</label>
					<select id="symbol_set_{{ $index }}" class="noselect" onchange="change_symbol_set({{ $index }})">
						<option value="default">@lang('editor.symbol_set_default')</option>
						<option value="tourism">@lang('editor.symbol_set_tourism')</option>
						<option value="humanitarian">@lang('editor.symbol_set_humanitarian')</option>
						<option value="clubs">@lang('editor.symbol_set_clubs')</option>
						<option value="cycling">@lang('editor.symbol_set_cycling')</option>
						<option value="none">@lang('editor.symbol_set_none')</option>
					</select> 

					<span {!! $area->available_styles[$area->selected_style]->street_index_allowed ? "" : "style='display:none;'" !!} 
						  class="checkbox" onclick="toggle_street_index({{ $index }})">
						<i id="street_index_{{ $index }}" class="material-icons noselect">
						@if($area->available_styles[$area->selected_style]->options->street_index)
							check_box
						@else
							check_box_outline_blank
						@endif
						</i>
						<p>@lang('editor.street_index')</p>
					</span>
					<span {!! $area->available_styles[$area->selected_style]->hill_shading_allowed ? "" : "style='display:none;'" !!} 
						  class="checkbox" onclick="toggle_hill_shading({{ $index }})">
						<i id="hill_shading_{{ $index }}" class="material-icons noselect">
						@if($area->available_styles[$area->selected_style]->options->hill_shading)
							check_box
						@else
							check_box_outline_blank
						@endif
						</i>
						<p>@lang('editor.hill_shading')</p>
					</span>
					<span {!! $area->available_styles[$area->selected_style]->height_contours_allowed ? "" : "style='display:none;'" !!} 
						class="checkbox" onclick="toggle_height_contours({{ $index }})">
						<i id="height_contours_{{ $index }}" class="material-icons noselect">
						@if($area->available_styles[$area->selected_style]->options->height_contours)
							check_box
						@else
							check_box_outline_blank
						@endif
						</i>
						<p>@lang('editor.height_contours')</p>
					</span>
				</div>
			</div>
		</section>
		@else
		<section id="section_{{ $index }}">
			<div>
				<div class="style-description">
					<div class="top">
						<h3 id="name_{{ $index }}">{{ $area->nice_name }}</h3>
						<h4>@lang('editor.could_not_find_style')</h4>
						<p>@lang('editor.please_try_again')</p>
					</div>
				</div>
			</div>
		</section>
		@endif
	@endforeach

	<div id="m4p-checkout-errors">
	    @foreach($errors as $error)
	    <p>{{ $error }}</p>
	    @endforeach
	</div>

	<div id="checkout-container">
		<a href="{{ route('editor.select-map') }}" id="m4p-order-prev-step" class="round-corners-all noselect">
		<i class="material-icons">keyboard_arrow_left</i>@lang('editor.back_to_map_select')</a>
		<a href="javascript:void(0)" id="m4p-order-next-step" class="round-corners-all noselect" 
		   onclick="proceed_checkout()">
		   @lang('editor.next_step')</a>
	</div>
</div>

<script type="text/javascript" src="{{ URL::asset('js/custom/select_style.js')}}" ></script>

@endsection