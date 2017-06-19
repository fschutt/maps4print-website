<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SepaController extends Controller
{
    public function handlePaymentCheckout {
        \Stripe\Stripe::setApiKey(config('stripe_'));

        $source = \Stripe\Source::create(array(
          "type" => "sepa_debit",
          "sepa_debit" => array("iban" => "DE89370400440532013000"),
          "currency" => "eur",
          "owner" => array(
            "name" => "Jenny Rosen",
          ),
        ));
    }

}
