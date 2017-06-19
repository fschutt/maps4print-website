@extends('editor')

@include('includes.order_map_fields')

@section('editor-content')
	<link rel="stylesheet" type="text/css" href="{{ URL::asset('css/order-map.css') }}" />
	<script type="text/javascript" src="https://js.stripe.com/v2/"></script>
	<script src="https://www.paypalobjects.com/api/checkout.min.js"></script>
	
	<div id="m4p-order-map-container">
		<div id="m4p-order-billing-wrapper">
			<div id="m4p-billing-information">
				<h1>@lang('editor.order_map')</h1>
				<div id="m4p-billing-form-wrapper">
					<div id="checkout-price-overview">
						<h3>@lang('editor.items')</h3>

						@foreach($maps_with_styles as $index => $map)
						<section>
							<span>
								<p>@lang('editor.map') "{{ $map->nice_name }}"</p>
								<p>{{ $map->width_mm }} x {{ $map->height_mm }} mm</p>
								<p>Style "{{ $map->available_styles[$map->selected_style]->name }}"</p>
							</span>
							<strong>{{ number_format((float)$map->getPrice(), 2, '.', '') }}€</strong>
						</section>
						@endforeach

						<span id="total">
							<h4>Total:</h4>
							<?php $total = 0; foreach($maps_with_styles as $index => $map) { $total += $map->getPrice(); } ?>
							<h4>{{ number_format((float)$total, 2, '.', '') }}€</h4>
						</span>
					</div>
					<form id="form-wrapper" method="post" onsubmit="proceed_checkout(event)" accept-charset="UTF-8">
						<p>@lang('editor.pay_with')</p>

						<input type="hidden" name="stripeToken" />
						<input name="utf8" type="hidden" value="✓" />
						{{ csrf_field() }}

						<div id="payment-method-toggle" onchange="select_payment()">
							<span onclick="select_payment('transfer')">
								<input type="radio" name="payment[method]" id="payment-method-transfer" value="transfer" checked="checked" />
								<label for="payment-method-transfer">@lang('editor.transfer')</label>
							</span>
							<span onclick="select_payment('credit-card')">
								<input type="radio" name="payment[method]" id="payment-method-credit-card" value="credit-card" />
								<label for="payment-method-credit-card">@lang('editor.credit_card')</label>
							</span>
							<span onclick="select_payment('paypal')">
								<input type="radio" name="payment[method]" id="payment-method-paypal" value="paypal" />
								<label for="payment-method-paypal">@lang('editor.paypal')</label>
							</span>
						</div>

						<div id="transfer-form">
							<div class="transfer-name">
								<dl>
									<dt>
										<label for="transfer-name">@lang('editor.name') <i class="material-icons red">error</i></label>
									</dt>
									<dd>
									<input autocomplete="off" class="round-corners-all" id="transfer-name"
										   name="payment[transfer][name]" 
										   value="" maxlength="50" size="30" type="text" />						
									</dd>
								</dl>
							</div>

							<div class="transfer-iban">
								<dl>
									<dt>
										<label for="transfer-iban">@lang('editor.iban') <i class="material-icons red">error</i></label>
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
										<label for="transfer-country">@lang('editor.country') <i class="material-icons red">error</i>
										</label>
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
										<label for="transfer-region">
											@lang('editor.state')
											<small>@lang('editor.us_only')</small>
										</label>
									</dt>
									<dd>
										<select class="form-select select-state js-select-state" 
												name="payment[transfer][region-code-alpha3]" 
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
											   autocomplete="off" name="payment[transfer][vat-id]" value="" />
									</dd>
								</dl>
							</div>

							@yield('vat-id-notice')

							@yield('sepa-notice')

							<div id="transfer-errors">
								@if(isset($transfer_errors))
									@foreach($transfer_errors as $error)
									<span>{{ $error }}</span>
									@endforeach
								@endif
							</div>

							<input type="submit" id="transfer-form-submit" 
								   class="m4p-order-next-step round-corners-all noselect" 
								   value="@lang('editor.next_step')">   	
							</input>
						</div>

						<div id="credit-card-form" style="display:none;">
							<div class="credit-card-number">
								<dl>
									<dt>
										<label for="credit-card-number">
											@lang('editor.credit_card_number') <i class="material-icons red">error</i>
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
											@lang('editor.expiration')<small class="help-text">(MM/YY)</small>
											<i class="material-icons red">error</i>
										</label>
									</dt>
									<div>
										<dd>
											<select autocomplete="off" class="round-corners-all form-select select"
													name="payment[credit-card][expiration-month]"
													id="credit-card-expiration-month">
												@yield('select-cvc-month') <i class="material-icons red">error</i>
											</select>
										</dd>
										<p>&nbsp;/&nbsp;</p>
										<dd>
											<select autocomplete="off" class="round-corners-all form-select select" 
													name="payment[credit-card][expiration-year]"
													id="credit-card-expiration-year" >
													@yield('select-cvc-year') <i class="material-icons red">error</i>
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
											<i class="material-icons red">error</i>
										</label>
									</dt>
									<dd>
										<input autocomplete="off" class="round-corners-all" id="credit-card-cvc" 
											   name="" pattern="[\d]{3,4}" size="30" type="tel" maxlength="4">
										</input>
									</dd>
								</dl>
							</div>

							<div class="credit-card-country">
								<dl class="form-group country-form">
									<dt class="input-label">
										<label for="credit-card-country">@lang('editor.country') <i class="material-icons red">error</i></label>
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
											<small>@lang('editor.us_only')</small>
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
											@lang('editor.postal_code') <i class="material-icons red">error</i>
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

							<div id="credit-card-errors">
								@if(isset($credit_card_errors))
								@foreach($credit_card_errors as $index => $error)
								<span>{{ $error }}</span>
								@endforeach
								@endif
							</div>

							<input type="submit" id="credit-card-form-submit" 
								   class="m4p-order-next-step round-corners-all noselect" 
								   value="@lang('editor.next_step')">
							</input>
						</div>

						<div id="paypal-form" style="display:none;">
							<div class="paypal-state">
								<dl class="form-group country-form">
									<dt class="input-label">
										<label for="paypal-country">@lang('editor.country') <i class="material-icons red">error</i></label>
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
										<label for="paypal-region">
											@lang('editor.state')
											<small>@lang('editor.us_only')</small>
										</label>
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

							<div class="paypal-vat-id">
								<dl class="form-group vat-field prefilled">
									<dt class="input-label">
										<label for="paypal-vat-id">@lang('editor.vat_id')
											<small class="help-text js-vat-help-text">@lang('editor.sample_vat_id')</small>
										</label>
									</dt>
									<dd>
										<input id="paypal-vat-id" 
											   class="round-corners-all" type="text" 
											   autocomplete="off" name="payment[paypal][vat-id]" value="" />
									</dd>
								</dl>
							</div>

							@yield('vat-id-notice')

							<div id="paypal-errors">
								@if(isset($paypal_errors))
									@foreach($paypal_errors as $error)
									<span>{{ $error }}</span>
									@endforeach
								@endif
							</div>

							<div id="paypal-form-submit"></div>
							<!--
							<input type="submit" 
								   class="m4p-order-next-step round-corners-all noselect disabled" 
								   value="@lang('editor.go_to_paypal')"
								   id="paypal-form-submit-btn">
							</input>
							-->
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<script type="text/javascript">
		// stripe v2.js must be included before this file
		Stripe.setPublishableKey('{{ config("app.stripe_api_public") }}');
		console.log('pk: ' + '{{ config("app.stripe_api_public") }}')
		/// error response codes for stripe, todo: translate
		var errorMessages = {
		  incorrect_number: "@lang('editor.incorrect_number')",
		  invalid_number: "@lang('editor.invalid_number')",
		  invalid_expiry_month: "@lang('editor.invalid_expiry_month')",
		  invalid_expiry_year: "@lang('editor.invalid_expiry_year')",
		  invalid_cvc: "@lang('editor.invalid_cvc')",
		  expired_card: "@lang('editor.expired_card')",
		  incorrect_cvc: "@lang('editor.incorrect_cvc')",
		  incorrect_zip: "@lang('editor.incorrect_zip')",
		  card_declined: "@lang('editor.card_declined')",
		  missing: "@lang('editor.missing')",
		  processing_error: "@lang('editor.processing_error')",
		  rate_limit:  "@lang('editor.rate_limit')",
		};

		// Set up a url on your server to create the payment
		var PAYPAL_POST_URL_BEGIN = "{{ route('editor.checkout-paypal-begin')}}";
		var PAYPAL_POST_URL_DONE  = "{{ route('editor.checkout-paypal-done')}}";
		var CREDIT_CARD_POST_URL_BEGIN  = "{{ route('editor.checkout-credit-card-begin')}}";
		var SEPA_POST_URL_BEGIN  = "{{ route('editor.checkout-sepa-begin')}}";
	</script>

	@if(Lang::get('messages.app_lang') == 'de')
		<script>var cur_locale = 'de_DE';</script>
	@else 
		<script>var cur_locale = 'en_US';</script>
	@endif
	<script type="text/javascript" src="{{ URL::asset('js/custom/order_map.js')}}"></script>
@endsection

