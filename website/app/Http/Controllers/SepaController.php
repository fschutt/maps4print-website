<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SepaController extends Controller
{
    public function sepaCheckoutBegin(Request $request) {
        \Stripe\Stripe::setApiKey(config('app.stripe_api_public'));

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
