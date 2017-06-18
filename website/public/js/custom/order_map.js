
"use strict";
var form_wrapper = document.getElementById("form-wrapper");
var form_transfer = document.getElementById("form-transfer");
var form_credit_card = document.getElementById("form-credit-card");
var form_paypal = document.getElementById("form-paypal");
var form_submit_transfer = document.getElementById("form-transfer-submit");
var form_submit_credit_card = document.getElementById("form-credit-card-submit");
var form_submit_paypal = document.getElementById("form-paypal-submit");

Stripe.setPublishableKey('pk_test_9XDMLkqRlBHHlrdP6JpvJq4h');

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
