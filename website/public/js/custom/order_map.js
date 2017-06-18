
"use strict";
// stripe v2.js must be included before this file!
Stripe.setPublishableKey('pk_test_9XDMLkqRlBHHlrdP6JpvJq4h');
var form_wrapper = document.getElementById("form-wrapper");

// transfer form fields
var transfer_form = document.getElementById("transfer-form");
var transfer_bic = document.getElementById("transfer-bic");
var transfer_iban = document.getElementById("transfer-iban");
var transfer_state = document.getElementById("transfer-state");
var transfer_vat_id = document.getElementById("transfer-vat-id");
var transfer_errors = document.getElementById("transfer-checkout-errors");
var transfer_form_submit = document.getElementById("form-transfer-submit");

// credit card fields
var credit_card_form = document.getElementById("credit-card-form");
var credit_card_number = document.getElementById("credit-card-number");
var credit_card_expiration_month = document.getElementById("credit-card-expiration-month");
var credit_card_expiration_year = document.getElementById("credit-card-expiration-year");
var credit_card_cvc = document.getElementById("credit-card-cvc");
var credit_card_form_submit = document.getElementById("form-credit-card-submit");

// paypal form fields
var paypal_form = document.getElementById("paypal-form");
var paypal_country = document.getElementById("paypal-state");
var paypal_region = document.getElementById("paypal-region");
var paypal_region = document.getElementById("paypal-region");
var paypal_errors = document.getElementById("paypal-checkout-errors");
var paypal_form_submit = document.getElementById("form-paypal-submit");

// check that none of them is null

function select_payment() {
    var payment_switches = document.getElementsByName('payment[method]');
    for(var i=0; i<payment_switches.length; i++) {
        console.log(payment_switches[i].value);
    }
}

function select_payment_transfer() {
    form_transfer.style.display = "flex";
    form_credit_card.style.display = "none";
    form_paypal.style.display = "none";
}

function select_payment_credit_card() {
    form_credit_card.style.display = "flex";
    form_transfer.style.display = "none";
    form_paypal.style.display = "none";
}

function select_payment_paypal() {
    form_paypal.style.display = "flex";
    form_transfer.style.display = "none";
    form_credit_card.style.display = "none";
}

/// Checks if the checkout button is eligible for submission
function check_validate_form(name) {
    // todo: actually validate
    if (name == 'transfer') {
        check_btn(form_submit_transfer);
    } else if (name == 'credit-card') {
        check_btn(form_submit_credit_card);
    } else if (name == 'paypal') {
        check_btn(form_submit_paypal);
    }
}

function check_btn(element) {
    
    if (hasClass(element, 'disabled')) {
        removeClass(element, 'disabled');
    }

    /* if (hasClass(element, 'disabled')) {
        removeClass(element, 'disabled');
    } else { */
        // addClass(element, 'disabled');
    // }
}

function hasClass(ele,cls) {
  return ele.className.match(new RegExp('(\\s|^)'+cls+'(\\s|$)'));
}
 
function addClass(ele,cls) {  
  if (!hasClass(ele,cls)) ele.className += " "+cls;
}
 
function removeClass(ele,cls) {
  if (hasClass(ele,cls)) {      
    var reg = new RegExp('(\\s|^)'+cls+'(\\s|$)'); 
    ele.className=ele.className.replace(reg,' ');  
  }
}

/// get which payment option was actually selected
/// returns a string (the value of the selected option)
/// https://stackoverflow.com/questions/11821261
function get_selected(select) {
    var result = [];
    var options = select && select.options;
    var opt;

    for (var i=0, iLen=options.length; i<iLen; i++) {
        opt = options[i];

        if (opt.selected) {
          result.push(opt.value || opt.text);
        }
    }

    return result;
}

function proceed_checkout(event) {
    event.preventDefault();
    Stripe.card.createToken({
        number: 4242424242424242,
        cvc: 243,
        exp_month: 12,
        exp_year: 2020,
        address_zip: 76726,
    }, stripeResponseHandler);
}

function stripeResponseHandler(status, response) {
    if (response.error) {
        // translated error message
        console.log(errorMessages[response.error.code]);
    } else {
        var token = response.id;
        form_wrapper.innerHTML += ('<input type="hidden" name="stripeToken" value="' + token + '">');
        form_wrapper.submit();
    }
}
