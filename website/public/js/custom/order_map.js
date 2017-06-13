
var form_transfer = document.getElementById("form-transfer");
var form_credit_card = document.getElementById("form-credit-card");
var form_paypal = document.getElementById("form-paypal");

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