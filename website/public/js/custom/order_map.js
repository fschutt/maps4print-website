
"use strict";

var form_wrapper = document.getElementById("form-wrapper");

// transfer form fields
var transfer_form = document.getElementById("transfer-form");
var transfer_select_payment = document.getElementById("payment-method-transfer");
var transfer_name = document.getElementById("transfer-name");
var transfer_iban = document.getElementById("transfer-iban");
var transfer_country = document.getElementById("transfer-country");
var transfer_errors = document.getElementById("transfer-errors");
var transfer_vat_id = document.getElementById("transfer-vat-id");
var transfer_form_submit = document.getElementById("transfer-form-submit");

// credit card fields
var credit_card_form = document.getElementById("credit-card-form");
var credit_card_select_payment = document.getElementById("payment-method-credit-card");
var credit_card_number = document.getElementById("credit-card-number");
var credit_card_expiration_month = document.getElementById("credit-card-expiration-month");
var credit_card_expiration_year = document.getElementById("credit-card-expiration-year");
var credit_card_cvc = document.getElementById("credit-card-cvc");
var credit_card_postal_code = document.getElementById("credit-card-postal-code");
var credit_card_vat_id = document.getElementById("credit-card-vat-id");
var credit_card_errors = document.getElementById("credit-card-errors");
var credit_card_form_submit = document.getElementById("credit-card-form-submit");

// paypal form fields
var paypal_form = document.getElementById("paypal-form");
var paypal_select_payment = document.getElementById("payment-method-paypal");
var paypal_country = document.getElementById("paypal-country");
var paypal_region = document.getElementById("paypal-region");
var paypal_errors = document.getElementById("paypal-errors");
var paypal_vat_id = document.getElementById("paypal-vat-id");
var paypal_form_submit = document.getElementById("paypal-form-submit");
var paypal_form_submit_hidden = document.getElementById("paypal-form-submit-btn");

window.onload = function () {
    select_payment();
}

// returns string of what payment option is currently selected
function get_current_selected_payment() {
    var payment_switches = document.getElementsByName('payment[method]');
    for(var i=0; i<payment_switches.length; i++) {
        if (payment_switches[i].checked) {
            var cur_payment_method = payment_switches[i].value;
            return cur_payment_method;
        }
    }
}

// check that none of them is null
// takes an optional name if you want to select a specific payment version
function select_payment(optional_name) {

    hide_all_forms();

    // activate option if given
    if (optional_name !== undefined && optional_name !== null) {
        if (optional_name == 'transfer') {
            paypal_select_payment.checked = false;
            credit_card_select_payment.checked = false;
            transfer_select_payment.checked = true;
        } else if (optional_name == 'credit-card') {
            paypal_select_payment.checked = false;
            credit_card_select_payment.checked = true;
            transfer_select_payment.checked = false;
        } else if (optional_name == 'paypal') {
            paypal_select_payment.checked = true;
            credit_card_select_payment.checked = false;
            transfer_select_payment.checked = false;
        }
    }

    var cur_payment_method = get_current_selected_payment();

    if (cur_payment_method === null || cur_payment_method === undefined) {
        cur_payment_method = 'transfer';
    }

    if (cur_payment_method == 'transfer') {
        show_transfer_form();
    } else if (cur_payment_method == 'credit-card') {
        show_credit_card_form();
    } else if (cur_payment_method == 'paypal') {
        show_paypal_form();
    }
}

// resets everything, hides all forms
function hide_all_forms() {

    transfer_form.style.display = "none";
    credit_card_form.style.display = "none";
    paypal_form.style.display = "none";

    for (var i = 0, element; element = form_wrapper.elements[i++];) {
        element.required = false;
        if (element.type !== "submit") {
            mark_normal(element);
        }
    }
}

// show transfer form, set transfer fields to required
function show_transfer_form() {
    transfer_form.style.display = "flex";

    transfer_name.addEventListener("keyup", function() { check_proceed_checkout_btn('transfer'); });
    transfer_iban.addEventListener("keyup", function() { check_proceed_checkout_btn('transfer'); });
    transfer_country.addEventListener("keyup", function() { check_proceed_checkout_btn('transfer'); });

    transfer_name.required = true;
    transfer_iban.required = true;
    transfer_country.required = true;

    check_proceed_checkout_btn('transfer');
}

// show credit card form, set credit card fields to required
function show_credit_card_form() {
    credit_card_form.style.display = "flex";

    credit_card_number.addEventListener("keyup", function() { check_proceed_checkout_btn('credit-card'); });
    credit_card_expiration_month.addEventListener("change", function() { check_proceed_checkout_btn('credit-card'); });
    credit_card_expiration_year.addEventListener("change", function() { check_proceed_checkout_btn('credit-card'); });
    credit_card_cvc.addEventListener("keyup", function() { check_proceed_checkout_btn('credit-card'); });
    credit_card_postal_code.addEventListener("keyup", function() { check_proceed_checkout_btn('credit-card'); });

    credit_card_number.required = true;
    credit_card_expiration_month.required = true;
    credit_card_expiration_year.required = true;
    credit_card_cvc.required = true;
    credit_card_postal_code.required = true;

    check_proceed_checkout_btn('credit-card');
}

// show paypal form, set paypal fields to required
function show_paypal_form() {
    paypal_form.style.display = "flex";

    paypal_country.required = true;
    paypal_country.addEventListener("change", function() { check_proceed_checkout_btn('paypal'); });
    check_proceed_checkout_btn('paypal');
}

// sets the display to 
function check_proceed_checkout_btn(name) {

    if (name == 'transfer') {

        if (transfer_name.value == "") { 
            mark_normal(transfer_name);
        }

        if (check_is_iban(transfer_iban.value) === 1) {
            mark_green(transfer_iban); 
        } else {
            mark_red(transfer_iban);
        }

        if (transfer_iban.value == "") { 
            mark_normal(transfer_iban);
        }

        if (get_selected(transfer_country) == "") {
            mark_normal(transfer_country);
        }

    } else if (name == 'credit-card') {

        if (credit_card_number.value == "") { 
            mark_normal(credit_card_number);
        }

        if (get_selected(credit_card_expiration_year) == "") { 
            mark_normal(credit_card_expiration_year);
        }

        if (get_selected(credit_card_expiration_year) == "") {
            mark_normal(credit_card_expiration_year);
        }

        if (credit_card_cvc.value == "") {
            mark_normal(credit_card_cvc);
        }

        if (credit_card_postal_code.value == "") {
            mark_normal(credit_card_postal_code);
        }

    } else if (name == 'paypal') {

        if (paypal_country.value == "") { 
            mark_normal(paypal_country);
        }
    }
}

function enable_checkout(checkout_btn) {
    checkout_btn.disabled = false;
}

function disable_checkout(checkout_btn) {
    checkout_btn.disabled = true;
}

function mark_red(element) {
    element.style.border = "1px solid #F44336";
}

function mark_green(element) {
    element.style.border = "1px solid #87C900";
}

function mark_normal(element) {
    element.style.border = "1px solid #0d47a1";
}

/// Wrapper function for checkout
function proceed_checkout(event) {
    event.preventDefault();

    var cur_payment_method = get_current_selected_payment();

    if (cur_payment_method === null || cur_payment_method === undefined) {
        console.log("Error submitting form");
        return;
    }

    if (cur_payment_method === 'credit-card') {
        proceed_checkout_credit_card();
    } else if (cur_payment_method === 'transfer') {
        proceed_checkout_iban();
    } else if (cur_payment_method === 'paypal') {
        if (!form_wrapper.checkValidity()) {
            // should fail and trigger popups if the validation is incorrect
            form_wrapper.submit(); 
        } else {
            // paypal button handles submission itself (after payment is complete)
            return false;
        }
    }
}

/// PayPal checkout button setup
paypal.Button.render({
    env: 'sandbox',
    locale: cur_locale,
    style: { size: 'responsive', color: 'blue', shape: 'rect', label: 'pay' },
    validate: function (actions) { 
        validate_paypal_form(actions); 
        form_wrapper.addEventListener('change', function() { validate_paypal_form(actions); });
    },
    onClick: function () { click_paypal_btn(); },
    payment: function() { var res_payment = proceed_checkout_paypal(); return res_payment; },
    onAuthorize: function(data, actions) { var res_onAuthorize = paypal_handle_server_response_paypal(data, actions); return res_onAuthorize; }
}, '#paypal-form-submit');

function validate_paypal_form(actions) {
    // catch the event to not open the paypal form if the form is not valid
    // will fail to submit, triggering the HTML5 "please fill out this field" message
    // this will also cancel the paypal form
    if (!form_wrapper.checkValidity()) { 
        // submitting the form does not trigger the validity check
        // you have to find the submit button and click it
        return actions.disable();
    } else {
        return actions.enable();
    }
}

function click_paypal_btn() {
    if (!form_wrapper.checkValidity()) {
        paypal_form_submit_hidden.click();
    }
}

function proceed_checkout_iban() {
    Stripe.source.create({
      type: 'sepa_debit',
      sepa_debit: {
        iban: 'DE89370400440532013000',
      },
      currency: 'eur',
      owner: {
        name: 'Jenny Rosen',
      },
    }, stripe_handle_server_response_iban);
}

function proceed_checkout_credit_card() {
    Stripe.card.createToken({
        number: credit_card_number.value.trim(),
        cvc: credit_card_cvc.value,
        exp_month: parseInt(get_selected(credit_card_expiration_month)),
        exp_year: parseInt(get_selected(credit_card_expiration_year)),
        address_zip: credit_card_postal_code.value.trim(),
    }, stripe_handle_server_response_credit_card);
}

// creates the paypal checkout object on the server using the 
// secret key, then passes the response as an object back
function proceed_checkout_paypal() {

    return paypal.request.post(PAYPAL_POST_URL_BEGIN)
        .then(function(res) {
            if (res.error) {
                console.log(res.error);
            } else {
                return res.id;
            }
        });  
}

// handles callback from 
function stripe_handle_server_response_credit_card(status, response) {
    if (response.error) {
        var transl_error = errorMessages[response.error.code];
        // todo: match error and mark field red that didn't match
        credit_card_errors.innerHTML = "<span><p>" + transl_error + "</p></span>";
        return;
    } else {
        var token = response.id;
        form_wrapper.innerHTML += ('<input type="hidden" name="stripeToken" value="' + token + '">');
        form_wrapper.action = CREDIT_CARD_POST_URL_BEGIN;
        form_wrapper.submit();
    }
}

function paypal_handle_server_response_paypal(data, actions) {
        // Submit the form
        form_wrapper.innerHTML += ('<input type="hidden" name="paypalPaymentID" value="' + data.paymentID + '">');
        form_wrapper.innerHTML += ('<input type="hidden" name="paypalPayerID" value="' + data.payerID + '">');

        form_wrapper.action = PAYPAL_POST_URL_DONE;
        form_wrapper.submit();
}

function stripe_handle_server_response_iban(status, response) {

    // does not work if account is not eligible for SEPA

    if (response.error) {
        var transl_error = errorMessagesSepa[response.error.type];
        // todo: match error and mark field red that didn't match
        transfer_errors.innerHTML = "<span><p>" + transl_error + "</p></span>";
        return;
    } else {
        var token = response.id;
        form_wrapper.innerHTML += ('<input type="hidden" name="stripeToken" value="' + token + '">');
        form_wrapper.action = SEPA_POST_URL_BEGIN;
        form_wrapper.submit();
    }
}

/* ------------------------------- HELPERS ---------------------------------- */
function has_class(ele,cls) {
  return ele.className.match(new RegExp('(\\s|^)'+cls+'(\\s|$)'));
}
 
function add_class(ele,cls) {  
  if (!has_class(ele,cls)) ele.className += " "+cls;
}
 
function remove_class(ele,cls) {
  if (has_class(ele,cls)) {
    var reg = new RegExp('(\\s|^)'+cls+'(\\s|$)'); 
    ele.className=ele.className.replace(reg,' ');  
  }
}

// trim a string
if (!String.prototype.trim) {
    (function() {
        // Make sure we trim BOM and NBSP
        var rtrim = /^[\s\uFEFF\xA0]+|[\s\uFEFF\xA0]+$/g;
        String.prototype.trim = function() {
            return this.replace(rtrim, '');
        };
    })();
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

// https://stackoverflow.com/questions/21928083
/*
 * Returns 1 if the IBAN is valid 
 * Returns FALSE if the IBAN's length is not as should be (for CY the IBAN Should be 28 chars long starting with CY )
 * Returns any other number (checksum) when the IBAN is invalid (check digits do not match)
 */
function check_is_iban(input) {
    var CODE_LENGTHS = {
        AD: 24, AE: 23, AT: 20, AZ: 28, BA: 20, BE: 16, BG: 22, BH: 22, BR: 29,
        CH: 21, CR: 21, CY: 28, CZ: 24, DE: 22, DK: 18, DO: 28, EE: 20, ES: 24,
        FI: 18, FO: 18, FR: 27, GB: 22, GI: 23, GL: 18, GR: 27, GT: 28, HR: 21,
        HU: 28, IE: 22, IL: 23, IS: 26, IT: 27, JO: 30, KW: 30, KZ: 20, LB: 28,
        LI: 21, LT: 20, LU: 20, LV: 21, MC: 27, MD: 24, ME: 22, MK: 19, MR: 27,
        MT: 31, MU: 30, NL: 18, NO: 15, PK: 24, PL: 28, PS: 29, PT: 25, QA: 29,
        RO: 24, RS: 22, SA: 24, SE: 24, SI: 19, SK: 24, SM: 27, TN: 24, TR: 26
    };
    var iban = String(input).toUpperCase().replace(/[^A-Z0-9]/g, ''), // keep only alphanumeric characters
            code = iban.match(/^([A-Z]{2})(\d{2})([A-Z\d]+)$/), // match and capture (1) the country code, (2) the check digits, and (3) the rest
            digits;
    // check syntax and length
    if (!code || iban.length !== CODE_LENGTHS[code[1]]) {
        return false;
    }
    // rearrange country code and check digits, and convert chars to ints
    digits = (code[3] + code[1] + code[2]).replace(/[A-Z]/g, function (letter) {
        return letter.charCodeAt(0) - 55;
    });
    // final check
    return mod97(digits);
}

function mod97(string) {
    var checksum = string.slice(0, 2), fragment;
    for (var offset = 2; offset < string.length; offset += 7) {
        fragment = String(checksum) + string.substring(offset, offset + 7);
        checksum = parseInt(fragment, 10) % 97;
    }
    return checksum;
}