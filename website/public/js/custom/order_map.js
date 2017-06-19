
"use strict";

// stripe v2.js must be included before this file
Stripe.setPublishableKey('pk_test_9XDMLkqRlBHHlrdP6JpvJq4h');

var form_wrapper = document.getElementById("form-wrapper");

// transfer form fields
var transfer_form = document.getElementById("transfer-form");
var transfer_select_payment = document.getElementById("payment-method-transfer");
var transfer_bic = document.getElementById("transfer-bic");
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

window.onload = function () {
    disable_checkout(transfer_form_submit);
    disable_checkout(credit_card_form_submit);
    disable_checkout(paypal_form_submit);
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

    transfer_bic.addEventListener("keyup", function() { check_proceed_checkout_btn('transfer'); });
    transfer_iban.addEventListener("keyup", function() { check_proceed_checkout_btn('transfer'); });
    transfer_country.addEventListener("keyup", function() { check_proceed_checkout_btn('transfer'); });

    transfer_bic.required = true;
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

    // validate transfer form as far as possible
    var should_validate = true;

    if (name == 'transfer') {

        if (check_is_bic(transfer_bic.value)) { 
            mark_green(transfer_bic);
        } else {
            mark_red(transfer_bic);
            should_validate = false; 
        } 

        if (transfer_bic.value == "") { 
            mark_normal(transfer_bic);
            should_validate = false; 
        }

        if (check_is_iban(transfer_iban.value) === 1) {
            mark_green(transfer_iban); 
        } else {
            mark_red(transfer_iban);
            should_validate = false;
        }

        if (transfer_iban.value == "") { 
            mark_normal(transfer_iban);
            should_validate = false; 
        }

        if (get_selected(transfer_country) == "") {
            mark_normal(transfer_country);
            should_validate = false; 
        }

        // disable or enable checkout button
        if (should_validate) {
            enable_checkout(transfer_form_submit);
            return;
        } else {
            disable_checkout(transfer_form_submit);
            return;
        }

    } else if (name == 'credit-card') {

        if (credit_card_number.value == "") { 
            mark_normal(credit_card_number);
            should_validate = false; 
        }

        if (get_selected(credit_card_expiration_year) == "") { 
            mark_normal(credit_card_expiration_year);
            should_validate = false; 
        }

        if (get_selected(credit_card_expiration_year) == "") {
            mark_normal(credit_card_expiration_year);
            should_validate = false; 
        }

        if (credit_card_cvc.value == "") {
            mark_normal(credit_card_cvc);
            should_validate = false; 
        }

        if (credit_card_postal_code.value == "") {
            mark_normal(credit_card_postal_code);
            should_validate = false; 
        }

        // disable or enable checkout button
        if (should_validate) {
            enable_checkout(credit_card_form_submit);
            return;
        } else {
            disable_checkout(credit_card_form_submit);
            return;
        }

    } else if (name == 'paypal') {

        if (paypal_country.value == "") { 
            mark_normal(paypal_country);
            should_validate = false; 
        }

        // disable or enable checkout button
        if (should_validate) {
            enable_checkout(paypal_form_submit);
            return;
        } else {
            disable_checkout(paypal_form_submit);
            return;
        }
    }
}

function enable_checkout(checkout_btn) {
    checkout_btn.disabled = false;
    remove_class(checkout_btn, 'disabled');
}

function disable_checkout(checkout_btn) {
    checkout_btn.disabled = true;
    add_class(checkout_btn, 'disabled');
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

    } else if (cur_payment_method === 'paypal') {

    }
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

// handles callback from 
function stripe_handle_server_response_credit_card(status, response) {
    if (response.error) {
        var transl_error = errorMessages[response.error.code];
        // todo: match error and mark field red that didn't match
        credit_card_errors.innerHTML = "<span><p>" + transl_error + "</p></span>";
        disable_checkout(credit_card_form_submit);
        return;
    } else {
        var token = response.id;
        form_wrapper.innerHTML += ('<input type="hidden" name="stripeToken" value="' + token + '">');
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

// https://gist.github.com/Fedik/f050c65fa6cc93973fc65df9d00357f5
/**
 * BIC is the business identifier code (ISO 9362). This BIC check is not a guarantee for authenticity.
 *
 * BIC pattern: BBBBCCLLbbb (8 or 11 characters long; bbb is optional)
 *
 * BIC definition in detail:
 * - First 4 characters - bank code (only letters)
 * - Next 2 characters - ISO 3166-1 alpha-2 country code (only letters)
 * - Next 2 characters - location code (letters and digits)
 *   a. shall not start with '0' or '1'
 *   b. second character must be a letter ('O' is not allowed) or one of the following digits ('0' for test (therefore not allowed), '1' for passive participant and '2' for active participant)
 * - Last 3 characters - branch code, optional (shall not start with 'X' except in case of 'XXX' for primary office) (letters and digits)
 */
function check_is_bic(value) {
    return /^([A-Z]{6}[A-Z2-9][A-NP-Z1-2])(X{3}|[A-WY-Z0-9][A-Z0-9]{2})?$/.test( value.toUpperCase() );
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