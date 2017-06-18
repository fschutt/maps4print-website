@extends('editor')

@include('includes.order_map_fields')

@section('editor-content')
	<link rel="stylesheet" type="text/css" href="{{ URL::asset('css/order-map.css') }}" />
	<script type="text/javascript" src="https://js.stripe.com/v2/"></script>
	<script type="text/javascript">
		/// error response codes for stripe, todo: translate
		var errorMessages = {
		  incorrect_number: "The card number is incorrect.",
		  invalid_number: "The card number is not a valid credit card number.",
		  invalid_expiry_month: "The card's expiration month is invalid.",
		  invalid_expiry_year: "The card's expiration year is invalid.",
		  invalid_cvc: "The card's security code is invalid.",
		  expired_card: "The card has expired.",
		  incorrect_cvc: "The card's security code is incorrect.",
		  incorrect_zip: "The card's zip code failed validation.",
		  card_declined: "The card was declined.",
		  missing: "There is no card on a customer that is being charged.",
		  processing_error: "An error occurred while processing the card.",
		  rate_limit:  "An error occurred due to requests hitting the API too quickly. Please let us know if you're consistently running into this error."
		};
	</script>
	<script type="text/javascript" src="{{ URL::asset('js/custom/order_map.js')}}"></script>

	<div id="m4p-order-map-container">
		<div id="m4p-order-billing-wrapper">
			<div id="m4p-billing-information">

				<h1>@lang('editor.order_map')</h1>
				<p>@lang('editor.pay_with')</p>

				<form id="form-wrapper" method="post" onsubmit="proceed_checkout(event)" 
					  action="{{ route('editor.order-map') }}" accept-charset="UTF-8">
					<input type="hidden" name="stripeToken" />
					<input name="utf8" type="hidden" value="✓" />
					{{ csrf_field() }}

					<div id="payment-method-toggle" onclick="select_payment()">
						<span>
							<input type="radio" name="payment[method]" id="payment-method-transfer" value="transfer" checked="checked" />
							<label for="payment-method-transfer">@lang('editor.transfer')</label>
						</span>
						<span>
							<input type="radio" name="payment[method]" id="payment-method-credit-card" value="credit-card" />
							<label for="payment-method-credit-card">@lang('editor.credit_card')</label>
						</span>
						<span>
							<input type="radio" name="payment[method]" id="payment-method-paypal" value="paypal" />
							<label for="payment-method-paypal">@lang('editor.paypal')</label>
						</span>
					</div>

					<div id="transfer-form" style="display:none;">
						<div class="transfer-bic">
							<dl>
								<dt>
									<label for="transfer-bic">@lang('editor.bic')</label>
								</dt>
								<dd>
								<input autocomplete="off" class="round-corners-all" id="transfer-bic"
									   name="payment[transfer][bic]" 
									   value="" maxlength="50" size="30" type="text" />						
								</dd>
							</dl>
						</div>

						<div class="transfer-iban">
							<dl>
								<dt>
									<label for="transfer-iban">@lang('editor.iban')</label>
								</dt>
								<dd>
								<input autocomplete="off" class="round-corners-all" id="transfer-iban" 
									   name="payment[transfer][iban]"  value=""
									   maxlength="34" size="30" type="text" />						
								</dd>
							</dl>
						</div>

						<div class="transfer-state">
							<dl class="form-group country-form">
								<dt class="input-label">
									<label for="transfer-country">@lang('editor.country')</label>
								</dt>
								<dd>
									<select class="form-select select-country js-select-country" 
											name="payment[transfer][country-code-alpha3]"
											id="transfer-country">
										@yield('select-country-list')
									</select>
								</dd>
							</dl>
							<dl class="form-group state-form">
								<dt class="input-label">
									<label for="transfer-region">@lang('editor.state')</label>
								</dt>
								<dd>
									<select class="form-select select-state js-select-state" 
											name="billing[billing_address][region-code-alpha3]" 
											id="transfer-region">
										@yield('select-region-list')
									</select>
								</dd>
							</dl>
						</div>

						<div class="transfer-vat-id">
							<dl class="form-group vat-field prefilled">
								<dt class="input-label">
									<label for="transfer-vat-id">@lang('editor.vat_id')
										<small class="help-text js-vat-help-text">
										@lang('editor.sample_vat_id')
										</small>
									</label>
								</dt>
								<dd>
									<input id="transfer-vat-id" 
										   class="round-corners-all" type="text" 
										   autocomplete="off" name="billing[vat_code]" value="" />
								</dd>
							</dl>
						</div>

						@yield('vat-id-notice')

						@if(isset($transfer_errors))
						<div id="transfer-checkout-errors">
							@foreach($transfer_errors as $error)
							<span>{{ $error }}</span>
							@endforeach
						</div>
						@endif

						<input type="submit" id="form-transfer-submit" 
							   class="m4p-order-next-step round-corners-all noselect disabled" 
							   value="@lang('editor.next_step')">   	
						</input>
					</div>

					<div id="credit-card-form" style="display:none;">
						<div class="credit-card-number">
							<dl>
								<dt>
									<label for="credit-card-number">
										@lang('editor.credit_card_number')
									</label>
								</dt>
								<dd>
									<input autocomplete="off" class="round-corners-all"  
									   	   name="" size="30" type="text" id="credit-card-number" />
									<img id="credit-cards-placeholder" src="{{ URL::asset('img/card-brands.svg') }}" 
										 title="Visa, Mastercard, American Express, Discover, JCB, Diners Club" />
								</dd>
							</dl>
						</div>

						<div class="credit-card-extras">
							<dl class="expiration-form">
								<dt class="input-label">
									<label for="credit-card-expiration-month">
										@lang('editor.expiration')
										<small class="help-text">(MM/YY)</small>
									</label>
								</dt>
								<div>
									<dd>
										<select autocomplete="off" class="round-corners-all form-select select"
												name="payment[credit-card][expiration-month]"
												id="credit-card-expiration-month">
											@yield('select-cvc-month')
										</select>
									</dd>
									<p>/</p>
									<dd>
										<select autocomplete="off" class="round-corners-all form-select select" 
												name="payment[credit-card][expiration-year]"
												id="credit-card-expiration-year" >
												@yield('select-cvc-year')
										</select>
									</dd>
								</div>
							</dl>
							<dl class="cvc-form">
								<dt class="input-label">
									<label for="credit-card-cvc">
										Card Validation Code
										<small class="cvc-hint-questionmark" alt="Card Validation Code">
										(?)
										<span class="cvc-hint">
											<img src="{{ URL::asset('img/cvc.svg') }}" alt="Card Validation Code" />
										</span>
										</small>
									</label>
								</dt>
								<dd>
									<input autocomplete="off" class="round-corners-all" id="credit-card-cvc" 
										   name="" pattern="[\d]{3,4}" size="30" type="text" >
									</input>
								</dd>
							</dl>
						</div>

						<div class="credit-card-country">
							<dl class="form-group country-form">
								<dt class="input-label">
									<label for="credit-card-country">@lang('editor.country')</label>
								</dt>
								<dd>
									<select class="form-select select-country" 
											name="payment[credit-card][country-code-alpha3]"
											id="credit-card-country">
										@yield('select-country-list')
									</select>
								</dd>
							</dl>
							<dl class="form-group country-form">
								<dt class="input-label">
									<label for="credit-card-region">
										@lang('editor.state')
									</label>
								</dt>
								<dd>
									<select class="form-select select-region" 
											name="payment[credit-card][region-code-alpha3]" 
											id="credit-card-region">
										@yield('select-region-list')
									</select>
								</dd>
							</dl>
						</div>

						<div class="credit-card-postal-code">	
							<dl class="form-group postal-code-form">
								<dt class="input-label">
									<label for="credit-card-postal-code">
										@lang('editor.postal_code')
									</label>
								</dt>
								<dd>
									<input autocomplete="off" class="round-corners-all" 
										   name="payment[credit-card][postal-code]" value=""
										   size="30" type="text"
										   id="credit-card-postal-code" >
									</input>
								</dd>
							</dl>
						</div>

						<div class="credit-card-vat-id">
							<dl class="form-group vat-field prefilled">
								<dt class="input-label">
									<label for="credit-card-vat-id">@lang('editor.vat_id')
										<small class="help-text js-vat-help-text">@lang('editor.sample_vat_id')</small>
									</label>
								</dt>
								<dd>
									<input id="credit-card-vat-id" 
										   class="round-corners-all" type="text" autocomplete="off"
										   name="payment[credit-card][vat-id]" value="" >
									</input>
								</dd>
							</dl>
						</div>

						@yield('vat-id-notice')

						@if(isset($credit_card_errors))
						<div id="credit-card-checkout-errors">
							@foreach($credit_card_errors as $error)
							<span>{{ $error }}</span>
							@endforeach
						</div>
						@endif

						<input type="submit" id="credit-card-form-submit" 
							   class="m4p-order-next-step round-corners-all disabled noselect" 
							   value="@lang('editor.next_step')">
						</input>
					</div>

					<div id="paypal-form" style="display:none;">
						<div class="paypal-state">
							<dl class="form-group country-form">
								<dt class="input-label">
									<label for="paypal-country">@lang('editor.country')</label>
								</dt>
								<dd>
									<select id="paypal-country" 
											class="form-select select-country js-select-country" 
											name="payment[paypal][country-code-alpha3]">
										@yield('select-country-list')
									</select>
								</dd>
							</dl>
							<dl class="form-group state-form">
								<dt class="input-label">
									<label for="paypal-region">@lang('editor.state')</label>
								</dt>
								<dd>
									<select class="form-select select-state js-select-state" 
											name="payment[paypal][region-code-alpha3]"
											id="paypal-region">
										@yield('select-region-list')
									</select>
								</dd>
							</dl>
						</div>

						<div class="transfer-vat-id">
							<dl class="form-group vat-field prefilled">
								<dt class="input-label">
									<label for="transfer-vat-code">@lang('editor.vat_id')
										<small class="help-text js-vat-help-text">@lang('editor.sample_vat_id')</small>
									</label>
								</dt>
								<dd>
									<input id="transfer-vat-code" 
										   class="round-corners-all" type="text" 
										   autocomplete="off" name="billing[vat_code]" value="" />
								</dd>
							</dl>
						</div>

						@yield('vat-id-notice')

						@if(isset($paypal_errors))
						<div id="paypal-checkout-errors">
							@foreach($paypal_errors as $error)
							<span>{{ $error }}</span>
							@endforeach
						</div>
						@endif

						<input type="submit" 
							   class="m4p-order-next-step round-corners-all noselect disabled" 
							   value="@lang('editor.go_to_paypal')"
							   id="paypal-form-submit">
						</input>
					</div>
				</form>
			</div>

			<div id="checkout-price-overview">
				<h3>@lang('editor.items')</h3>

				@foreach($maps_with_styles as $index => $map)
				<span>
					<p>@lang('editor.map') "{{ $map->nice_name }}"</p>
					<p>{{ $map->width_mm }} x {{ $map->height_mm }} mm</p>
					<p>Style "{{ $map->available_styles[$map->selected_style]->name }}"</p>
					<strong>{{ number_format((float)$map->getPrice(), 2, '.', '') }}€</strong>
				</span>
				@endforeach

				<span id="total">
					<h4>Total:</h4>
					<?php $total = 0; foreach($maps_with_styles as $index => $map) { $total += $map->getPrice(); } ?>
					<h4>{{ number_format((float)$total, 2, '.', '') }}€</h4>
				</span>
			</div>
		</div>
	</div>
@endsection

